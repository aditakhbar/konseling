<?php

namespace App\Filament\Resources\PengajuanKonselings;

use App\Models\Kelas;
use App\Models\Konselor;
use App\Models\PengajuanKonseling;
use App\Models\SesiKonseling;
use App\Models\Siswa;
use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

/**
 * Aksi "Tindak Lanjuti" & "Tolak" dipakai bersama oleh tabel daftar pengajuan
 * dan halaman detail (view), supaya logikanya tidak dobel.
 */
class PengajuanKonselingActions
{
    public static function tindakLanjuti(): Action
    {
        return Action::make('tindakLanjuti')
            ->label('Tindak Lanjuti')
            ->icon(Heroicon::OutlinedArrowRightCircle)
            ->color('success')
            ->visible(fn (PengajuanKonseling $record) => in_array($record->status, ['baru', 'diproses']))
            ->schema([
                Select::make('siswa_id')
                    ->label('Siswa Terdaftar')
                    ->options(fn () => Siswa::orderBy('nama')->pluck('nama', 'id'))
                    ->default(fn (PengajuanKonseling $record) => $record->siswa_id)
                    // Kalau pengajuan ini sudah pasti berasal dari akun siswa
                    // yang login (siswa_id sudah terisi), kunci field-nya —
                    // jangan biarkan staf iseng ganti ke siswa lain dan salah
                    // atribusi kasus. Cuma bisa dipilih bebas kalau memang
                    // belum jelas siapa pengaju-nya (siswa_id masih kosong,
                    // misal pengajuan lama/manual).
                    ->disabled(fn (PengajuanKonseling $record) => filled($record->siswa_id))
                    ->dehydrated()
                    ->searchable()
                    ->live()
                    ->helperText(fn (PengajuanKonseling $record) => filled($record->siswa_id)
                        ? 'Pengajuan ini sudah terhubung ke akun siswa yang login, tidak bisa diganti ke siswa lain.'
                        : 'Kosongkan jika siswa belum terdaftar, lalu isi data siswa baru di bawah.'),
                TextInput::make('siswa_nama')
                    ->label('Nama Siswa Baru')
                    ->default(fn (PengajuanKonseling $record) => $record->nama)
                    ->required(fn (Get $get) => blank($get('siswa_id')))
                    ->visible(fn (Get $get) => blank($get('siswa_id'))),
                TextInput::make('siswa_nisn')
                    ->label('NISN')
                    ->default(fn (PengajuanKonseling $record) => $record->nisn)
                    ->required(fn (Get $get) => blank($get('siswa_id')))
                    ->visible(fn (Get $get) => blank($get('siswa_id')))
                    // Kolom siswas.nisn unik di database — tanpa validasi ini,
                    // NISN yang sudah dipakai siswa lain akan lolos form dan
                    // baru gagal saat Siswa::create() dengan error SQL mentah.
                    // ignoreRecord harus false: field ini bukan atribut milik
                    // $record (PengajuanKonseling), jadi Filament tidak boleh
                    // coba "kecualikan ID record saat ini" saat query ke
                    // tabel siswas — itu dua tabel berbeda.
                    ->unique(table: 'siswas', column: 'nisn', ignoreRecord: false),
                Select::make('siswa_jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options(['L' => 'Laki-laki', 'P' => 'Perempuan'])
                    ->required(fn (Get $get) => blank($get('siswa_id')))
                    ->visible(fn (Get $get) => blank($get('siswa_id'))),
                Select::make('siswa_kelas_id')
                    ->label('Kelas')
                    ->options(fn () => Kelas::orderBy('nama_kelas')->pluck('nama_kelas', 'id'))
                    // Kolom pengajuan_konselings.kelas cuma teks bebas (mis.
                    // "X-B"), bukan relasi ke tabel kelas — kalau kebetulan
                    // cocok persis dengan salah satu nama_kelas yang ada,
                    // pilih otomatis biar staf tidak perlu pilih ulang manual.
                    ->default(fn (PengajuanKonseling $record) => Kelas::where('nama_kelas', $record->kelas)->value('id'))
                    ->searchable()
                    ->required(fn (Get $get) => blank($get('siswa_id')))
                    ->visible(fn (Get $get) => blank($get('siswa_id'))),
                Select::make('konselor_id')
                    ->label('Konselor')
                    ->options(fn () => Konselor::orderBy('nama')->pluck('nama', 'id'))
                    ->default(fn () => auth()->user()?->lockedKonselorId())
                    ->disabled(fn () => filled(auth()->user()?->lockedKonselorId()))
                    ->dehydrated()
                    ->searchable()
                    ->required(),
                DateTimePicker::make('jadwal')
                    ->default(fn (PengajuanKonseling $record) => $record->jadwal_diinginkan)
                    ->native(false)
                    ->displayFormat('d/m/Y H:i:s')
                    ->required(),
                Textarea::make('catatan')
                    ->default(fn (PengajuanKonseling $record) => $record->keluhan)
                    ->columnSpanFull(),
            ])
            ->action(function (array $data, PengajuanKonseling $record): void {
                try {
                    $sudahDiprosesPihakLain = self::withLockedPendingRecord($record, function (PengajuanKonseling $record) use ($data): void {
                        // ->disabled() pada field siswa_id cuma pengaman di sisi
                        // client; kalau pengajuan ini sudah pasti berasal dari
                        // siswa yang login (siswa_id sudah terisi di record),
                        // jangan percaya sama sekali nilai yang dikirim client —
                        // selalu pakai siswa_id asli dari record supaya tidak
                        // bisa dialihkan ke siswa lain lewat request yang
                        // dimanipulasi.
                        $siswaId = $record->siswa_id ?: ($data['siswa_id'] ?? null);

                        if (blank($siswaId)) {
                            // ->unique() di field siswa_nisn cuma cek "happy path"
                            // sesaat form disubmit. Kalau dua pengajuan BEDA
                            // ditindaklanjuti dengan NISN baru yang sama nyaris
                            // bersamaan, keduanya bisa lolos cek itu dan baru
                            // benar-benar ditolak di sini oleh unique constraint
                            // kolom siswas.nisn — ditangkap di catch block di bawah
                            // supaya tidak crash dengan error SQL mentah.
                            $siswaId = Siswa::create([
                                'nama' => $data['siswa_nama'],
                                'nisn' => $data['siswa_nisn'],
                                'jenis_kelamin' => $data['siswa_jenis_kelamin'],
                                'kelas_id' => $data['siswa_kelas_id'],
                            ])->id;
                        }

                        // ->disabled() pada field konselor_id cuma pengaman di sisi
                        // client; timpa ulang di sini supaya request yang
                        // dimanipulasi tidak bisa menindaklanjuti atas nama
                        // konselor lain.
                        $lockedKonselorId = auth()->user()?->lockedKonselorId();
                        $konselorId = $lockedKonselorId ?? $data['konselor_id'];

                        $sesi = SesiKonseling::create([
                            'siswa_id' => $siswaId,
                            'konselor_id' => $konselorId,
                            'jadwal' => $data['jadwal'],
                            'kategori_masalah' => $record->kategori_masalah,
                            'status' => 'terjadwal',
                            'catatan' => $data['catatan'] ?? $record->keluhan,
                        ]);

                        $record->update([
                            'siswa_id' => $siswaId,
                            'sesi_konseling_id' => $sesi->id,
                            'status' => 'ditindaklanjuti',
                        ]);
                    });
                } catch (UniqueConstraintViolationException $e) {
                    Notification::make()
                        ->title('NISN sudah dipakai')
                        ->body('NISN ini baru saja didaftarkan lewat pengajuan lain yang diproses bersamaan. Silakan muat ulang halaman dan periksa kembali datanya.')
                        ->danger()
                        ->send();

                    return;
                }

                if ($sudahDiprosesPihakLain) {
                    self::notifySudahDiprosesPihakLain();
                }
            });
    }

    public static function tolak(): Action
    {
        return Action::make('tolak')
            ->label('Tolak')
            ->icon(Heroicon::OutlinedXCircle)
            ->color('danger')
            ->requiresConfirmation()
            ->visible(fn (PengajuanKonseling $record) => in_array($record->status, ['baru', 'diproses']))
            ->schema([
                Textarea::make('catatan_admin')
                    ->label('Alasan Penolakan')
                    ->required(),
            ])
            ->action(function (array $data, PengajuanKonseling $record): void {
                // Dikunci juga sama seperti tindakLanjuti(): kalau "Tolak" dan
                // "Tindak Lanjuti" diklik nyaris bersamaan pada pengajuan yang
                // sama, jangan sampai "Tolak" menimpa status pengajuan yang
                // barusan berhasil dapat sesi_konseling_id dari aksi lain.
                $sudahDiprosesPihakLain = self::withLockedPendingRecord($record, function (PengajuanKonseling $record) use ($data): void {
                    $record->update([
                        'status' => 'ditolak',
                        'catatan_admin' => $data['catatan_admin'],
                    ]);
                });

                if ($sudahDiprosesPihakLain) {
                    self::notifySudahDiprosesPihakLain();
                }
            });
    }

    /**
     * Kunci baris $record (lockForUpdate, dalam transaksi) dan pastikan
     * statusnya masih 'baru'/'diproses' sebelum $callback dijalankan.
     * Dipakai oleh tindakLanjuti() dan tolak() supaya keduanya tidak bisa
     * saling menimpa saat diklik nyaris bersamaan pada pengajuan yang sama.
     *
     * Return true kalau pengajuan sudah keburu diproses (atau dihapus) pihak
     * lain ($callback TIDAK dijalankan), false kalau $callback berhasil
     * dijalankan.
     */
    private static function withLockedPendingRecord(PengajuanKonseling $record, callable $callback): bool
    {
        return DB::transaction(function () use ($record, $callback): bool {
            // firstOrFail() bisa melempar ModelNotFoundException kalau
            // pengajuan ini keburu dihapus (mis. lewat DeleteBulkAction) oleh
            // staf lain sesaat sebelum baris ini terkunci — perlakukan sama
            // seperti "sudah diproses pihak lain" alih-alih membiarkan error
            // mentah lolos ke pengguna.
            try {
                $record = PengajuanKonseling::whereKey($record->getKey())->lockForUpdate()->firstOrFail();
            } catch (ModelNotFoundException) {
                return true;
            }

            if (! in_array($record->status, ['baru', 'diproses'], true)) {
                return true;
            }

            $callback($record);

            return false;
        });
    }

    private static function notifySudahDiprosesPihakLain(): void
    {
        Notification::make()
            ->title('Pengajuan ini sudah ditindaklanjuti oleh Guru BK lain')
            ->body('Silakan muat ulang halaman untuk melihat status terbaru.')
            ->warning()
            ->send();
    }
}
