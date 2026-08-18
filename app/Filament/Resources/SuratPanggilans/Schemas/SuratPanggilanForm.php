<?php

namespace App\Filament\Resources\SuratPanggilans\Schemas;

use App\Models\Pelanggaran;
use App\Models\SuratPanggilan;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class SuratPanggilanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nomor_surat')
                    ->label('No. Surat')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->helperText('Contoh format: SP-001/BK/' . now()->format('Y')),
                Select::make('siswa_id')
                    ->label('Siswa')
                    ->relationship('siswa', 'nama')
                    ->searchable()
                    ->preload()
                    ->live()
                    // pelanggaran_id di bawah cuma menampilkan pelanggaran
                    // milik siswa yang dipilih di sini — kalau siswa diganti,
                    // pilihan pelanggaran lama (milik siswa sebelumnya) harus
                    // ikut dikosongkan, supaya tidak kesimpan surat panggilan
                    // untuk siswa A yang "terkait pelanggaran" milik siswa B.
                    ->afterStateUpdated(fn (Set $set) => $set('pelanggaran_id', null))
                    ->required(),
                Select::make('konselor_id')
                    ->label('Konselor')
                    ->relationship('konselor', 'nama')
                    ->default(fn () => auth()->user()?->lockedKonselorId())
                    ->disabled(fn () => filled(auth()->user()?->lockedKonselorId()))
                    ->dehydrated()
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('pelanggaran_id')
                    ->label('Terkait Pelanggaran (opsional)')
                    ->options(function (Get $get, ?SuratPanggilan $record) {
                        // Pelanggaran punya isolasi per-konselor di semua tempat lain
                        // (daftar Pelanggaran, Sesi Konseling, daftar Siswa) — dropdown
                        // ini dulu nunjukin pelanggaran dari konselor manapun buat
                        // siswa yang sama, nyimpang dari itu. Admin tetap lihat semua
                        // (lihat Pelanggaran::scopeVisibleToScopedKonselor()).
                        $options = Pelanggaran::query()
                            ->when($get('siswa_id'), fn ($query, $siswaId) => $query->where('siswa_id', $siswaId))
                            ->visibleToScopedKonselor()
                            ->orderByDesc('tanggal_kejadian')
                            ->get()
                            ->mapWithKeys(fn (Pelanggaran $pelanggaran) => [
                                $pelanggaran->id => $pelanggaran->tanggal_kejadian->format('d/m/Y') . ' - ' . ucfirst($pelanggaran->kategori) . ' - ' . str($pelanggaran->deskripsi)->limit(30),
                            ])
                            ->all();

                        // Kalau pelanggaran yang sudah tersimpan di record ini ada di
                        // luar cakupan konselor yang login (mis. surat dibuat Admin,
                        // atau data dari sebelum isolasi ini ada), tetap sertakan
                        // sebagai opsi. Tanpa ini, field required-nya "kehilangan"
                        // nilai begitu form dibuka dan gagal disimpan walau cuma
                        // field lain (mis. status) yang diedit — bukan berarti Guru
                        // BK jadi bisa GANTI ke pelanggaran di luar cakupannya,
                        // cuma nilai lama yang sudah ada tidak dipaksa hilang.
                        if ($record?->pelanggaran_id !== null && ! isset($options[$record->pelanggaran_id])) {
                            $pelanggaranLuarCakupan = Pelanggaran::find($record->pelanggaran_id);

                            if ($pelanggaranLuarCakupan) {
                                $options[$pelanggaranLuarCakupan->id] = $pelanggaranLuarCakupan->tanggal_kejadian->format('d/m/Y') . ' - ' . ucfirst($pelanggaranLuarCakupan->kategori) . ' - ' . str($pelanggaranLuarCakupan->deskripsi)->limit(30) . ' (di luar cakupan Anda)';
                            }
                        }

                        return $options;
                    })
                    ->searchable(),
                TextInput::make('perihal')
                    ->required()
                    ->columnSpanFull(),
                DatePicker::make('tanggal_surat')
                    ->required()
                    ->default(now()),
                DateTimePicker::make('tanggal_pertemuan')
                    ->label('Jadwal Pertemuan')
                    ->native(false)
                    ->displayFormat('d/m/Y H:i:s'),
                Select::make('status')
                    ->options([
                        'belum_dikirim' => 'Belum Dikirim',
                        'terkirim' => 'Terkirim',
                        'hadir' => 'Hadir',
                        'tidak_hadir' => 'Tidak Hadir',
                    ])
                    ->default('belum_dikirim')
                    ->required(),
                Textarea::make('keterangan')
                    ->columnSpanFull(),
            ]);
    }
}
