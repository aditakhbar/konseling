<?php

namespace Database\Seeders;

use App\Models\Artikel;
use App\Models\ChatThread;
use App\Models\Kelas;
use App\Models\Konselor;
use App\Models\LoginHistory;
use App\Models\Pelanggaran;
use App\Models\PengajuanKonseling;
use App\Models\SesiKonseling;
use App\Models\Siswa;
use App\Models\SuratPanggilan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Data dummy untuk eksplorasi/demo lokal — JANGAN dijalankan di server
 * produksi. DatabaseSeeder (role, akun Admin, kategori masalah) tetap
 * jadi satu-satunya seeder yang aman dipakai di produksi; seeder ini
 * menumpuk data contoh di atasnya, khusus untuk dev/demo.
 *
 * Jalankan: php artisan db:seed --class=DummyDataSeeder
 * (atau php artisan migrate:fresh --seed=DummyDataSeeder untuk mulai bersih)
 */
class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(DatabaseSeeder::class);

        $kelas = Kelas::factory()->count(6)->create();
        $konselors = Konselor::factory()->count(3)->create();

        // Akun Guru BK, satu per konselor, password sama-sama "password"
        // biar gampang dicoba login.
        $guruBkByKonselorId = $konselors->mapWithKeys(function (Konselor $konselor, int $i) {
            $user = User::firstOrCreate(
                ['email' => "gurubk{$i}@konseling.test"],
                ['name' => $konselor->nama, 'password' => Hash::make('password'), 'konselor_id' => $konselor->id]
            );
            $user->konselor_id = $konselor->id;
            $user->save();
            $user->syncRoles(['Guru BK']);

            return [$konselor->id => $user];
        });

        $siswas = $kelas->flatMap(fn (Kelas $k) => Siswa::factory()->count(5)->create([
            'kelas_id' => $k->id,
            'must_change_password' => false,
        ]));

        // Sesi konseling
        $siswas->random(15)->each(fn (Siswa $siswa) => SesiKonseling::factory()->create([
            'siswa_id' => $siswa->id,
            'konselor_id' => $konselors->random()->id,
        ]));

        // Pelanggaran, sebagian dilanjutkan jadi surat panggilan
        $pelanggarans = $siswas->random(12)->map(fn (Siswa $siswa) => Pelanggaran::factory()->create([
            'siswa_id' => $siswa->id,
            'konselor_id' => $konselors->random()->id,
        ]));

        $pelanggarans->random(5)->each(fn (Pelanggaran $pelanggaran) => SuratPanggilan::factory()->create([
            'siswa_id' => $pelanggaran->siswa_id,
            'konselor_id' => $pelanggaran->konselor_id,
            'pelanggaran_id' => $pelanggaran->id,
        ]));
        collect(range(1, 3))->each(fn () => SuratPanggilan::factory()->create([
            'siswa_id' => $siswas->random()->id,
            'konselor_id' => $konselors->random()->id,
        ]));

        // Pengajuan konseling: campur status DAN "asal" pengajuan biar
        // daftar & dashboard variatif, sekaligus mewakili skenario nyata:
        //
        // 1) Paling umum: siswa login lalu isi form layanan sendiri, jadi
        //    siswa_id (+nama/nisn/kelas) sudah otomatis ikut kesimpan sejak
        //    submit (lihat FrontendController::simpanPengajuan()). Guru BK
        //    tidak perlu isi ulang apapun saat Tindak Lanjuti — field Nama/
        //    NISN/Jenis Kelamin/Kelas otomatis ketutup karena siswa_id sudah
        //    terisi.
        $siswas->random(5)->each(fn (Siswa $siswa) => PengajuanKonseling::factory()->create([
            'nama' => $siswa->nama,
            'nisn' => $siswa->nisn,
            'kelas' => $siswa->kelas->nama_kelas,
            'siswa_id' => $siswa->id,
            'status' => 'baru',
        ]));

        // 2) Siswa yang benar-benar belum ada di database sama sekali
        //    (nama/NISN acak, tidak nyambung ke siapapun) — staf/wali kelas
        //    yang catatkan manual untuk siswa yang belum pernah terdaftar.
        PengajuanKonseling::factory()->count(3)->create(['status' => 'baru']);

        // 3) Kebetulan siswanya SUDAH terdaftar (nama & NISN sama persis
        //    dengan salah satu siswa yang ada), tapi siswa_id sengaja
        //    dikosongkan — mensimulasikan pengajuan yang dicatat staf tanpa
        //    lewat akun login siswa, sehingga staf harus mencari & memilih
        //    sendiri siswanya lewat dropdown "Siswa Terdaftar" saat klik
        //    Tindak Lanjuti (bukan otomatis kepilih).
        $siswas->random(2)->each(fn (Siswa $siswa) => PengajuanKonseling::factory()->create([
            'nama' => $siswa->nama,
            'nisn' => $siswa->nisn,
            'kelas' => $siswa->kelas->nama_kelas,
            'status' => 'baru',
        ]));

        // Beberapa "diproses": sudah dilirik/ditinjau staf tapi belum
        // ditindaklanjuti maupun ditolak. Campur juga siswa_id-nya biar
        // kedua skenario di atas kelihatan di status ini juga.
        $siswas->random(2)->each(fn (Siswa $siswa) => PengajuanKonseling::factory()->create([
            'nama' => $siswa->nama,
            'nisn' => $siswa->nisn,
            'kelas' => $siswa->kelas->nama_kelas,
            'siswa_id' => $siswa->id,
            'status' => 'diproses',
        ]));
        PengajuanKonseling::factory()->count(1)->create(['status' => 'diproses']);

        PengajuanKonseling::factory()->count(3)->create([
            'status' => 'ditolak',
            'catatan_admin' => 'Sudah tertangani lewat jalur lain, tidak perlu ditindaklanjuti.',
        ]);
        $siswas->random(5)->each(function (Siswa $siswa) use ($konselors) {
            $sesi = SesiKonseling::factory()->create([
                'siswa_id' => $siswa->id,
                'konselor_id' => $konselors->random()->id,
                'status' => 'terjadwal',
            ]);

            PengajuanKonseling::factory()->create([
                'nama' => $siswa->nama,
                'nisn' => $siswa->nisn,
                'kelas' => $siswa->kelas->nama_kelas,
                'siswa_id' => $siswa->id,
                'sesi_konseling_id' => $sesi->id,
                'status' => 'ditindaklanjuti',
            ]);
        });

        // Chat: beberapa percakapan dengan status & pesan campuran, termasuk
        // yang belum dibaca staf supaya badge notifikasi kelihatan jalan.
        $pesanSiswa = [
            'Bu, saya mau curhat soal nilai ulangan yang turun terus.',
            'Permisi bu, saya lagi ada masalah sama teman sekelas.',
            'Bu, boleh minta saran soal pilihan jurusan kuliah?',
            'Assalamualaikum bu, saya izin cerita soal kondisi di rumah.',
            'Bu, akhir-akhir ini saya susah fokus belajar.',
            'Halo bu, ada waktu buat konsultasi sebentar?',
        ];
        $pesanKonselor = [
            'Halo, terima kasih sudah cerita ya. Boleh diceritakan lebih lengkap?',
            'Baik, ibu/bapak dengarkan dulu ya. Sejak kapan ini dirasakan?',
            'Terima kasih infonya, nanti kita bahas lebih lanjut pas sesi konseling ya.',
            'Oke, ibu/bapak coba bantu carikan solusinya ya.',
        ];

        collect(range(1, 8))->each(function (int $i) use ($siswas, $konselors, $guruBkByKonselorId, $pesanSiswa, $pesanKonselor) {
            $siswa = $siswas->random();
            $konselor = $konselors->random();
            $status = fake()->randomElement(['baru', 'ditangani', 'ditangani', 'selesai']);

            $thread = ChatThread::create([
                'siswa_id' => $siswa->id,
                'konselor_id' => $konselor->id,
                'status' => $status,
                'last_message_at' => now()->subHours(fake()->numberBetween(1, 48)),
            ]);

            $thread->messages()->create([
                'sender_type' => Siswa::class,
                'sender_id' => $siswa->id,
                'message' => fake()->randomElement($pesanSiswa),
                'read_at' => $status !== 'baru' ? now() : null,
            ]);

            if ($status !== 'baru') {
                $thread->messages()->create([
                    'sender_type' => User::class,
                    'sender_id' => $guruBkByKonselorId[$konselor->id]->id,
                    'message' => fake()->randomElement($pesanKonselor),
                    'read_at' => now(),
                ]);

                if ($status === 'ditangani' && fake()->boolean(50)) {
                    // Pesan susulan yang belum dibaca staf.
                    $thread->messages()->create([
                        'sender_type' => Siswa::class,
                        'sender_id' => $siswa->id,
                        'message' => 'Baik bu, terima kasih. Saya coba dulu ya.',
                        'read_at' => null,
                    ]);
                }
            }
        });

        // Artikel: konten asli seputar Bimbingan & Konseling (bukan lorem
        // ipsum), supaya halaman artikel publik representatif kalau didemokan.
        // Beberapa terbit, satu draft, satu terjadwal tayang di masa depan.
        $artikelData = [
            [
                'judul' => 'Tips Mengelola Stres Menjelang Ujian',
                'ringkasan' => 'Stres menjelang ujian itu wajar, tapi bisa dikelola. Kenali tandanya dan coba beberapa cara sederhana ini sebelum berdampak ke kesehatan dan performa belajar.',
                'konten' => <<<'HTML'
                    <p>Menjelang ujian, wajar jika muncul rasa cemas, sulit tidur, atau susah fokus belajar. Stres dalam kadar wajar justru bisa membuat kita lebih waspada dan siap, tapi kalau berlebihan malah mengganggu konsentrasi dan kesehatan.</p>
                    <h2>Kenali tandanya</h2>
                    <p>Beberapa tanda stres berlebihan antara lain: susah tidur atau tidur berlebihan, mudah marah, jantung berdebar saat memikirkan ujian, sakit kepala atau sakit perut tanpa sebab medis yang jelas, dan menghindar dari belajar padahal waktunya semakin dekat.</p>
                    <h2>Beberapa cara mengelolanya</h2>
                    <ul>
                        <li><strong>Buat jadwal belajar realistis.</strong> Bagi materi ke sesi-sesi pendek (misalnya teknik 25 menit belajar, 5 menit istirahat) daripada memaksakan belajar semalaman menjelang hari-H.</li>
                        <li><strong>Cukup tidur.</strong> Tidur membantu otak menyimpan informasi yang baru dipelajari. Begadang justru membuat materi yang sudah dipelajari lebih sulit diingat.</li>
                        <li><strong>Latihan napas dalam.</strong> Tarik napas perlahan lewat hidung selama 4 hitungan, tahan 4 hitungan, embuskan 4 hitungan. Ulangi beberapa kali saat cemas mulai muncul.</li>
                        <li><strong>Hindari membandingkan diri dengan teman.</strong> Setiap orang punya cara dan kecepatan belajar masing-masing.</li>
                        <li><strong>Bicara dengan orang lain.</strong> Cerita ke orang tua, wali kelas, atau Guru BK bisa meringankan beban pikiran, bahkan sebelum masalahnya "selesai".</li>
                    </ul>
                    <p>Kalau rasa cemas terasa terlalu berat sampai mengganggu aktivitas sehari-hari, jangan ragu datang ke ruang BK. Guru BK bisa membantu mencari strategi belajar dan mengelola kecemasan yang sesuai dengan kondisi masing-masing siswa.</p>
                    HTML,
            ],
            [
                'judul' => 'Pentingnya Bimbingan Karier Sejak SMA',
                'ringkasan' => 'Memilih jurusan kuliah atau arah karier bukan keputusan yang harus diambil sendirian di menit-menit terakhir. Inilah alasan bimbingan karier penting dimulai sejak SMA.',
                'konten' => <<<'HTML'
                    <p>Banyak siswa baru serius memikirkan "mau jadi apa" saat sudah mendekati kelulusan, padahal proses mengenali minat, bakat, dan pilihan jalur pendidikan lanjutan sebaiknya dimulai lebih awal. Di sinilah layanan bimbingan karier di BK berperan.</p>
                    <h2>Kenapa perlu dimulai dari sekarang</h2>
                    <p>Bimbingan karier bukan cuma soal menentukan jurusan kuliah. Prosesnya mencakup mengenali minat dan kekuatan diri, memahami berbagai pilihan jalur setelah SMA (kuliah, politeknik, sekolah vokasi, hingga dunia kerja), dan melatih kemampuan mengambil keputusan secara mandiri, bukan sekadar ikut-ikutan teman atau tren.</p>
                    <h2>Yang bisa dilakukan siswa</h2>
                    <ul>
                        <li>Ikuti tes minat bakat atau psikotes penjurusan yang biasanya difasilitasi sekolah lewat BK.</li>
                        <li>Aktif bertanya ke Guru BK soal gambaran program studi, prospek kerja, atau jalur masuk perguruan tinggi.</li>
                        <li>Coba berbagai kegiatan ekstrakurikuler atau organisasi untuk mengenali potensi diri di luar nilai akademik.</li>
                        <li>Diskusikan pilihan dengan orang tua, tapi tetap jadikan diri sendiri sebagai pengambil keputusan utama.</li>
                    </ul>
                    <p>Layanan bimbingan karier di sekolah tersedia untuk semua siswa, bukan hanya yang sudah kelas XII. Semakin awal proses eksplorasi ini dimulai, semakin siap siswa membuat pilihan yang benar-benar sesuai dengan dirinya.</p>
                    HTML,
            ],
            [
                'judul' => 'Cara Membangun Kepercayaan Diri di Sekolah',
                'ringkasan' => 'Percaya diri bukan bakat bawaan, tapi kebiasaan yang bisa dilatih. Berikut beberapa langkah sederhana yang bisa dicoba di lingkungan sekolah sehari-hari.',
                'konten' => <<<'HTML'
                    <p>Rasa minder atau kurang percaya diri di sekolah itu umum dialami, apalagi saat harus tampil di depan kelas, bergabung dengan kelompok baru, atau menghadapi kegagalan. Kabar baiknya, kepercayaan diri bisa dibangun secara bertahap.</p>
                    <h2>Langkah-langkah yang bisa dicoba</h2>
                    <ul>
                        <li><strong>Kenali kelebihan diri sendiri.</strong> Tuliskan hal-hal yang sudah pernah dicapai atau dikuasai, sekecil apa pun. Ini membantu melihat diri secara lebih seimbang, tidak hanya fokus pada kekurangan.</li>
                        <li><strong>Mulai dari langkah kecil.</strong> Berani bertanya satu kali di kelas, atau menyapa teman baru duluan, adalah latihan yang efektif sebelum mencoba hal yang lebih menantang.</li>
                        <li><strong>Ubah cara bicara ke diri sendiri.</strong> Ganti "aku pasti gagal" dengan "aku belum coba, jadi belum tahu hasilnya".</li>
                        <li><strong>Terlibat di kegiatan sekolah.</strong> Ekstrakurikuler, OSIS, atau lomba adalah tempat berlatih tampil dan bekerja sama tanpa tekanan sebesar ujian.</li>
                        <li><strong>Terima bahwa gagal itu bagian dari proses.</strong> Kesalahan bukan tanda ketidakmampuan, tapi kesempatan belajar.</li>
                    </ul>
                    <p>Kalau rasa tidak percaya diri sudah sampai membuat siswa menghindari sekolah, malas bergaul, atau merasa rendah diri terus-menerus, ini saat yang tepat untuk cerita ke Guru BK. Prosesnya akan lebih ringan kalau tidak dihadapi sendirian.</p>
                    HTML,
            ],
            [
                'judul' => 'Mengenal Layanan Bimbingan Konseling',
                'ringkasan' => 'Banyak yang mengira BK cuma tempat siswa "bermasalah" dipanggil. Padahal layanan bimbingan konseling terbuka untuk semua siswa. Kenali fungsi dan cara mengaksesnya.',
                'konten' => <<<'HTML'
                    <p>Bimbingan dan Konseling (BK) sering disalahpahami sebagai tempat siswa "bermasalah" dipanggil untuk ditegur. Padahal, layanan BK di sekolah jauh lebih luas dan terbuka untuk semua siswa, bukan hanya yang melanggar aturan.</p>
                    <h2>Empat bidang layanan BK</h2>
                    <ul>
                        <li><strong>Pribadi</strong> — membantu siswa memahami dan mengembangkan potensi diri, mengelola emosi, serta menghadapi masalah pribadi.</li>
                        <li><strong>Sosial</strong> — membantu siswa membangun hubungan yang sehat dengan teman, guru, dan lingkungan sekitar.</li>
                        <li><strong>Belajar (akademik)</strong> — membantu siswa mengatasi kesulitan belajar dan mengembangkan cara belajar yang efektif.</li>
                        <li><strong>Karier</strong> — membantu siswa merencanakan masa depan, termasuk pilihan studi lanjut dan arah karier.</li>
                    </ul>
                    <h2>Bagaimana cara mengaksesnya</h2>
                    <p>Siswa bisa datang langsung ke ruang BK kapan saja, dijadwalkan lewat wali kelas, atau mengisi formulir pengajuan konseling yang tersedia di sekolah/aplikasi ini. Semua percakapan dengan Guru BK bersifat rahasia (asas kerahasiaan) — informasi pribadi siswa tidak akan disebarluaskan tanpa izin, kecuali menyangkut keselamatan siswa itu sendiri atau orang lain.</p>
                    <p>Jadi, tidak perlu menunggu sampai punya "masalah besar" untuk datang ke BK. Sekadar butuh teman bicara, bingung menentukan pilihan, atau ingin berkembang lebih baik pun, layanan ini terbuka untuk semua siswa.</p>
                    HTML,
            ],
            [
                'judul' => 'Menjaga Kesehatan Mental Selama Masa Sekolah',
                'ringkasan' => 'Kesehatan mental sama pentingnya dengan kesehatan fisik. Kenali tanda-tanda yang perlu diwaspadai dan kapan sebaiknya mencari bantuan.',
                'konten' => <<<'HTML'
                    <p>Masa sekolah, terutama remaja, adalah periode penuh perubahan: tekanan akademik, pencarian jati diri, hubungan pertemanan, sampai tuntutan dari keluarga. Wajar kalau di masa ini kesehatan mental jadi lebih mudah terganggu bila tidak dijaga.</p>
                    <h2>Tanda-tanda yang perlu diperhatikan</h2>
                    <ul>
                        <li>Perubahan mood yang signifikan dan berlangsung lama (bukan sekadar naik-turun sesekali).</li>
                        <li>Menarik diri dari teman dan kegiatan yang biasanya disukai.</li>
                        <li>Sulit tidur atau justru tidur berlebihan.</li>
                        <li>Nilai atau performa sekolah menurun drastis tanpa sebab yang jelas.</li>
                        <li>Sering merasa lelah, putus asa, atau tidak berharga.</li>
                    </ul>
                    <h2>Cara menjaganya sehari-hari</h2>
                    <p>Beberapa kebiasaan sederhana yang membantu: tidur cukup, tetap aktif bergerak, menjaga hubungan dengan teman dan keluarga, meluangkan waktu untuk hobi, serta tidak memendam masalah sendirian.</p>
                    <p>Kalau tanda-tanda di atas dirasakan cukup berat atau berlangsung lama, sebaiknya jangan ditunda untuk cerita ke orang tua, wali kelas, atau Guru BK. Meminta bantuan bukan tanda lemah — itu langkah yang berani dan penting untuk kesehatan diri sendiri.</p>
                    HTML,
            ],
        ];

        // Gambar sampul dibuat khusus lewat storage/app/public/artikel/*.jpg
        // (dibuat manual, bukan lorem picsum) supaya nama filenya sesuai
        // slug hasil Str::slug(judul) dan bisa dipasangkan otomatis di sini.
        collect($artikelData)->each(fn (array $a) => Artikel::create([
            'judul' => $a['judul'],
            'konten' => $a['konten'],
            'ringkasan' => $a['ringkasan'],
            'gambar_sampul' => 'artikel/'.\Illuminate\Support\Str::slug($a['judul']).'.jpg',
            'penulis' => 'Tim BK',
            'status' => 'published',
            'published_at' => now()->subDays(fake()->numberBetween(1, 60)),
        ]));

        Artikel::create([
            'judul' => 'Mengatasi Perundungan (Bullying) di Lingkungan Sekolah',
            'konten' => <<<'HTML'
                <p>Perundungan atau bullying masih menjadi salah satu masalah serius di lingkungan sekolah, baik dalam bentuk fisik, verbal (ejekan, hinaan), sosial (dikucilkan), maupun cyberbullying lewat media sosial.</p>
                <p>Draft: perlu tambahan data/contoh kasus dan alur pelaporan resmi sebelum diterbitkan ke publik.</p>
                HTML,
            'ringkasan' => 'Panduan mengenali dan menyikapi perundungan di sekolah, baik sebagai korban, saksi, maupun pihak yang perlu melapor. (Masih draft, belum ditinjau.)',
            'gambar_sampul' => 'artikel/mengatasi-perundungan-bullying-di-lingkungan-sekolah.jpg',
            'penulis' => 'Tim BK',
            'status' => 'draft',
        ]);

        Artikel::create([
            'judul' => 'Membangun Kebiasaan Belajar yang Efektif',
            'konten' => <<<'HTML'
                <p>Belajar lama belum tentu belajar efektif. Banyak siswa menghabiskan waktu berjam-jam membaca ulang catatan, tapi materinya tetap sulit diingat saat ujian. Berikut beberapa kebiasaan belajar yang lebih efektif dan didukung banyak siswa yang sudah mencobanya.</p>
                <h2>Beberapa kebiasaan yang bisa dicoba</h2>
                <ul>
                    <li><strong>Belajar aktif, bukan sekadar membaca.</strong> Coba jelaskan ulang materi dengan kata-kata sendiri, atau ajarkan ke teman — cara ini terbukti membantu materi lebih menempel di ingatan.</li>
                    <li><strong>Sesi belajar singkat tapi rutin.</strong> Belajar 30–45 menit setiap hari lebih efektif daripada belajar 5 jam sekali dalam seminggu.</li>
                    <li><strong>Kerjakan latihan soal.</strong> Mengerjakan soal membantu mengetahui bagian mana yang benar-benar sudah dipahami dan mana yang belum.</li>
                    <li><strong>Atur lingkungan belajar.</strong> Tempat yang tenang dan bebas gangguan gawai membuat waktu belajar lebih efektif meski durasinya singkat.</li>
                    <li><strong>Istirahat yang cukup.</strong> Otak butuh waktu istirahat untuk memproses dan menyimpan informasi yang baru dipelajari.</li>
                </ul>
                <p>Kalau sudah mencoba berbagai cara tapi kesulitan belajar tetap terasa berat, siswa bisa berkonsultasi dengan Guru BK untuk mencari strategi belajar yang lebih sesuai dengan gaya belajar masing-masing.</p>
                HTML,
            'ringkasan' => 'Belajar lama belum tentu efektif. Kenali kebiasaan belajar yang lebih efisien dan terbukti membantu materi lebih mudah diingat.',
            'gambar_sampul' => 'artikel/membangun-kebiasaan-belajar-yang-efektif.jpg',
            'penulis' => 'Tim BK',
            'status' => 'published',
            'published_at' => now()->addWeek(),
        ]);

        // Riwayat login: contoh untuk KEDUA guard (staf & siswa) biar
        // halaman Riwayat Login representatif untuk dua peran, bukan cuma staf.
        $admin = User::where('email', 'admin@konseling.com')->first();
        $guruBkByKonselorId->values()->push($admin)->each(function (User $user) {
            LoginHistory::create([
                'guard' => 'web',
                'loginable_type' => User::class,
                'loginable_id' => $user->id,
                'identifier' => $user->email,
                'status' => 'success',
                'ip_address' => fake()->ipv4(),
                'user_agent' => fake()->userAgent(),
            ]);
        });
        LoginHistory::create([
            'guard' => 'web',
            'identifier' => 'staf.tidak.dikenal@contoh.test',
            'status' => 'failed',
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
        ]);

        $siswas->random(10)->each(fn (Siswa $siswa) => LoginHistory::create([
            'guard' => 'siswa',
            'loginable_type' => Siswa::class,
            'loginable_id' => $siswa->id,
            'identifier' => $siswa->nisn,
            'status' => 'success',
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
        ]));
        collect(range(1, 3))->each(fn () => LoginHistory::create([
            'guard' => 'siswa',
            // NISN asal yang salah/belum terdaftar, jadi tidak nyambung ke siapapun.
            'identifier' => fake()->numerify('00########'),
            'status' => 'failed',
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
        ]));

        $this->command?->info('Data dummy selesai dibuat. Login staf contoh: gurubk0@konseling.test / password (dst. gurubk1, gurubk2).');
    }
}
