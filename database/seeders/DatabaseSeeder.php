<?php

namespace Database\Seeders;

use App\Models\Artikel;
use App\Models\ChatMessage;
use App\Models\ChatThread;
use App\Models\KategoriMasalah;
use App\Models\Kelas;
use App\Models\Konselor;
use App\Models\Pelanggaran;
use App\Models\PengajuanKonseling;
use App\Models\SesiKonseling;
use App\Models\Siswa;
use App\Models\SuratPanggilan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with realistic dummy data for
     * local development. Does not touch the existing Admin user.
     */
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'Guru BK', 'guard_name' => 'web']);

        collect([
            'akademik' => 'Kesulitan mengikuti pelajaran atau menurunnya prestasi belajar.',
            'pribadi' => 'Masalah kepercayaan diri, emosi, atau pengembangan diri siswa.',
            'sosial' => 'Konflik pertemanan, perundungan, atau kesulitan bersosialisasi.',
            'karir' => 'Kebingungan memilih jurusan kuliah atau rencana karier.',
            'lainnya' => 'Isu di luar kategori lain yang memerlukan bimbingan konselor.',
        ])->each(fn (string $keterangan, string $nama) => KategoriMasalah::firstOrCreate(
            ['nama' => $nama],
            ['keterangan' => $keterangan]
        ));

        $kelas = Kelas::factory(6)->create();

        $siswa = $kelas->flatMap(
            fn (Kelas $k) => Siswa::factory(10)->create(['kelas_id' => $k->id])
        );

        $konselor = Konselor::factory(4)->create();

        $konselor->each(function (Konselor $k) {
            $user = User::factory()->create([
                'name' => $k->nama,
                'email' => Str::slug($k->nama, '.').'@konseling.sch.id',
                'password' => Hash::make('password'),
                'konselor_id' => $k->id,
            ]);
            $user->assignRole('Guru BK');
        });

        PengajuanKonseling::factory(20)->create()->each(function (PengajuanKonseling $p) use ($siswa) {
            $s = $siswa->random();
            $p->update([
                'siswa_id' => $s->id,
                'nama' => $s->nama,
                'nisn' => $s->nisn,
                'kelas' => $s->kelas->nama_kelas,
            ]);
        });

        PengajuanKonseling::factory(10)->create();

        SesiKonseling::factory(40)->create([
            'siswa_id' => fn () => $siswa->random()->id,
            'konselor_id' => fn () => $konselor->random()->id,
        ]);

        $pelanggaran = Pelanggaran::factory(25)->create([
            'siswa_id' => fn () => $siswa->random()->id,
            'konselor_id' => fn () => $konselor->random()->id,
        ]);

        collect(range(1, 12))->each(function () use ($siswa, $konselor, $pelanggaran) {
            $s = $siswa->random();
            $terkait = $pelanggaran->where('siswa_id', $s->id)->first();

            SuratPanggilan::factory()->create([
                'siswa_id' => $s->id,
                'konselor_id' => $konselor->random()->id,
                'pelanggaran_id' => $terkait?->id,
            ]);
        });

        $this->seedArtikel();
        $this->seedChat($siswa->random(15), $konselor);
    }

    private function seedArtikel(): void
    {
        $artikel = [
            [
                'judul' => 'Mengelola Stres Menjelang Ujian',
                'status' => 'published',
                'color' => '#2563EB',
                'icon' => 'clock',
                'ringkasan' => 'Stres menjelang ujian adalah respons tubuh yang wajar, namun perlu dikelola agar tidak mengganggu performa belajar. Kenali gejalanya dan terapkan strategi mengatasinya berikut ini.',
                'paragraf' => [
                    'Stres menjelang ujian adalah reaksi alami tubuh terhadap tekanan (respons "fight-or-flight") dan dialami hampir semua siswa. Dalam kadar wajar, stres justru dapat meningkatkan fokus. Namun jika berlebihan, stres dapat menimbulkan gejala fisik seperti jantung berdebar, sulit tidur, sakit kepala, serta gejala kognitif seperti sulit berkonsentrasi dan pikiran kosong saat mengerjakan soal.',
                    'Salah satu penyebab utama stres ujian adalah persiapan yang menumpuk di menit-menit terakhir. Strategi yang lebih efektif adalah membagi materi ke dalam sesi belajar bertahap (spaced repetition) selama beberapa hari atau minggu, dibandingkan belajar semalam suntuk yang justru menurunkan kualitas tidur dan daya ingat.',
                    'Teknik relaksasi sederhana seperti pernapasan diafragma (menarik napas dalam melalui hidung selama 4 hitungan, menahan 4 hitungan, mengembuskan perlahan 4 hitungan) terbukti membantu menurunkan detak jantung dan menenangkan pikiran dalam waktu singkat sebelum atau saat ujian berlangsung.',
                    'Tidur cukup (7-9 jam per malam bagi remaja), asupan makanan bergizi, serta aktivitas fisik ringan seperti jalan kaki atau peregangan turut menjaga kestabilan suasana hati dan daya konsentrasi selama masa ujian.',
                    'Mengubah cara pandang terhadap ujian, dari "ancaman yang harus ditakuti" menjadi "kesempatan untuk menunjukkan hasil belajar", juga membantu meredakan kecemasan. Jika stres terasa sangat mengganggu hingga memengaruhi pola makan, tidur, atau muncul rasa panik berlebihan, segera konsultasikan kondisi tersebut kepada Guru BK agar mendapat pendampingan yang tepat.',
                ],
            ],
            [
                'judul' => 'Cara Membangun Kepercayaan Diri di Sekolah',
                'status' => 'published',
                'color' => '#DB2777',
                'icon' => 'star',
                'ringkasan' => 'Kepercayaan diri adalah keterampilan yang dapat dilatih, bukan sekadar bawaan lahir. Berikut langkah-langkah praktis membangun rasa percaya diri di lingkungan sekolah.',
                'paragraf' => [
                    'Dalam ilmu psikologi, kepercayaan diri erat kaitannya dengan konsep self-efficacy, yaitu keyakinan seseorang terhadap kemampuannya menyelesaikan suatu tugas. Kepercayaan diri bukan berarti bebas dari rasa takut atau ragu, melainkan tetap berani bertindak meskipun rasa itu ada.',
                    'Sumber kepercayaan diri yang paling kuat adalah mastery experience, yaitu pengalaman berhasil menyelesaikan tugas atau tantangan, sekecil apa pun. Oleh karena itu, menetapkan target-target kecil yang realistis dan mencatat setiap pencapaian harian dapat membangun fondasi rasa percaya diri secara bertahap.',
                    'Membandingkan diri secara berlebihan dengan pencapaian orang lain justru dapat menurunkan rasa percaya diri. Fokuslah pada perkembangan diri sendiri dari waktu ke waktu, bukan pada pencapaian orang lain yang berada di luar kendali kita.',
                    'Berlatih keterampilan sosial secara bertahap, misalnya mulai dari berbicara di kelompok kecil sebelum tampil di depan kelas, serta menerima kritik sebagai masukan untuk berkembang (bukan sebagai serangan pribadi), akan melatih mental menghadapi situasi yang menantang.',
                    'Lingkungan sekolah yang suportif turut berperan besar. Dukungan dari guru, wali kelas, dan teman sebaya menciptakan ruang yang aman bagi siswa untuk mencoba, gagal, dan mencoba lagi. Jika rasa tidak percaya diri sudah membuat siswa menghindari kegiatan akademik atau sosial secara signifikan, pendampingan dari Guru BK sangat dianjurkan.',
                ],
            ],
            [
                'judul' => 'Tips Memilih Jurusan Kuliah yang Tepat',
                'status' => 'published',
                'color' => '#059669',
                'icon' => 'cap',
                'ringkasan' => 'Memilih jurusan kuliah sebaiknya didasarkan pada pemahaman diri yang matang, bukan tren sesaat. Simak tahapan yang dapat membantu proses pengambilan keputusan.',
                'paragraf' => [
                    'Langkah pertama memilih jurusan kuliah adalah melakukan penilaian diri (self-assessment): mengenali minat, bakat, nilai-nilai pribadi, serta mata pelajaran yang paling dikuasai dan dinikmati selama di sekolah. Pemahaman diri ini menjadi dasar yang lebih kuat dibandingkan sekadar mengikuti pilihan teman atau tren yang sedang populer.',
                    'Bila tersedia, ikuti tes minat dan bakat atau layanan penelusuran minat di sekolah sebagai bahan pertimbangan tambahan, bukan sebagai satu-satunya penentu keputusan.',
                    'Lakukan riset menyeluruh terhadap kandidat jurusan pilihan: mata kuliah inti yang akan dipelajari, prospek dan jalur karier lulusannya, akreditasi program studi, serta pengalaman langsung dari kakak kelas atau alumni yang sudah menempuh jurusan tersebut.',
                    'Pertimbangkan pula faktor realistis seperti kemampuan biaya pendidikan, lokasi kampus, dan daya tampung, agar keputusan yang diambil dapat benar-benar dijalani.',
                    'Diskusikan pilihan secara terbuka dengan orang tua dan Guru BK untuk menyelaraskan harapan dan mendapatkan sudut pandang tambahan. Perlu diingat bahwa jurusan kuliah bukan satu-satunya penentu masa depan; banyak jalur karier bersifat fleksibel dan dapat berkembang seiring waktu.',
                ],
            ],
            [
                'judul' => 'Mengenali dan Mencegah Perundungan di Sekolah',
                'status' => 'published',
                'color' => '#DC2626',
                'icon' => 'shield',
                'ringkasan' => 'Perundungan (bullying) adalah tindakan agresif berulang yang berdampak serius bagi korban. Pahami bentuk, ciri-ciri, dan langkah pencegahannya di lingkungan sekolah.',
                'paragraf' => [
                    'Perundungan atau bullying adalah tindakan agresif yang dilakukan secara berulang dan melibatkan ketimpangan kekuatan antara pelaku dan korban. Bentuknya beragam: fisik (memukul, mendorong), verbal (mengejek, menghina), relasional/sosial (mengucilkan, menyebar rumor), hingga siber (perundungan melalui media digital).',
                    'Siswa yang menjadi korban sering menunjukkan perubahan perilaku, seperti menjadi lebih pendiam atau murung, prestasi akademik menurun drastis, enggan berangkat ke sekolah, atau tiba-tiba menarik diri dari lingkungan pertemanan tanpa sebab yang jelas.',
                    'Peran saksi (bystander) sangat menentukan. Sebagian besar kejadian perundungan dapat dicegah atau dihentikan lebih cepat jika siswa yang menyaksikannya berani melapor kepada guru, wali kelas, atau Guru BK, alih-alih membiarkan atau justru ikut menonton.',
                    'Pencegahan perundungan yang efektif memerlukan kombinasi antara kebijakan sekolah yang tegas, edukasi tentang empati dan keberagaman sejak dini, serta budaya keterbukaan yang membuat siswa merasa aman untuk bicara.',
                    'Sekolah, melalui Guru BK, menyediakan layanan pendampingan baik bagi siswa yang menjadi korban, saksi, maupun pelaku perundungan, karena ketiganya memerlukan pendekatan penanganan yang berbeda agar masalah dapat diselesaikan secara tuntas.',
                ],
            ],
            [
                'judul' => 'Pentingnya Manajemen Waktu bagi Pelajar',
                'status' => 'published',
                'color' => '#D97706',
                'icon' => 'clock',
                'ringkasan' => 'Manajemen waktu yang baik membantu pelajar tetap produktif secara akademik tanpa mengorbankan waktu istirahat dan kesehatan mental. Berikut teknik-teknik praktis yang bisa diterapkan.',
                'paragraf' => [
                    'Banyak siswa merasa waktu dalam sehari tidak pernah cukup untuk belajar, mengerjakan tugas, beristirahat, dan menjalani kegiatan lain secara seimbang. Persoalannya sering kali bukan pada jumlah waktu yang tersedia, melainkan pada bagaimana waktu tersebut dikelola.',
                    'Salah satu teknik yang dapat diterapkan adalah matriks prioritas, yaitu memilah tugas berdasarkan tingkat kepentingan dan urgensinya, sehingga tugas yang benar-benar mendesak dan penting dikerjakan lebih dulu, bukan yang terasa paling mudah atau menyenangkan.',
                    'Teknik time blocking, yakni menjadwalkan blok waktu khusus untuk setiap aktivitas (belajar, mengerjakan tugas, istirahat), atau teknik Pomodoro dengan sesi fokus 25 menit diselingi istirahat singkat, dapat membantu menjaga konsistensi belajar tanpa membuat siswa kelelahan.',
                    'Kebiasaan menunda pekerjaan (prokrastinasi) sering dipicu oleh rasa perfeksionis atau kurangnya motivasi di awal. Memecah tugas besar menjadi langkah-langkah kecil yang lebih mudah dimulai dapat membantu mengurangi kecenderungan menunda.',
                    'Manajemen waktu yang sehat tetap menyisakan ruang untuk istirahat, tidur cukup, dan kegiatan non-akademik. Melakukan evaluasi mingguan terhadap jadwal yang sudah dijalani juga membantu siswa terus menyesuaikan strategi belajarnya agar lebih efektif.',
                ],
            ],
            [
                'judul' => 'Membangun Komunikasi Sehat dengan Orang Tua',
                'status' => 'draft',
                'color' => '#7C3AED',
                'icon' => 'chat',
                'ringkasan' => 'Komunikasi terbuka antara siswa dan orang tua berperan penting bagi kesehatan mental dan perkembangan remaja. Simak cara membangunnya secara bertahap.',
                'paragraf' => [
                    'Tidak sedikit siswa merasa canggung, takut dihakimi, atau enggan bercerita kepada orang tua mengenai masalah yang dihadapi, baik di sekolah maupun dalam pergaulan. Kondisi ini wajar terjadi seiring masa remaja yang identik dengan pencarian jati diri dan kemandirian.',
                    'Padahal, komunikasi dua arah yang terbuka memungkinkan orang tua memahami kondisi anak secara lebih akurat dan memberikan dukungan yang sesuai kebutuhan, alih-alih hanya menduga-duga atau bereaksi berlebihan saat masalah sudah membesar.',
                    'Salah satu teknik komunikasi yang efektif adalah menggunakan kalimat "saya merasa..." (I-statement) untuk menyampaikan perasaan tanpa terkesan menyalahkan, misalnya "Saya merasa tertekan dengan jadwal belajar yang padat" dibandingkan menyalahkan pihak lain secara langsung.',
                    'Memulai dari percakapan ringan sehari-hari, bukan hanya saat ada masalah besar, membuat komunikasi terasa lebih alami dan membangun rasa saling percaya secara bertahap antara siswa dan orang tua.',
                    'Bila komunikasi terasa buntu meski sudah diupayakan, siswa maupun orang tua dapat meminta bantuan Guru BK sebagai pihak ketiga yang netral untuk menjembatani dan memfasilitasi dialog yang lebih konstruktif.',
                ],
            ],
            [
                'judul' => 'Mengatasi Rasa Cemas Berlebihan',
                'status' => 'draft',
                'color' => '#0891B2',
                'icon' => 'heart',
                'ringkasan' => 'Rasa cemas sesekali adalah hal wajar, namun jika berlebihan dan menetap dapat mengganggu keseharian. Kenali perbedaannya dan pelajari teknik mengelola kecemasan.',
                'paragraf' => [
                    'Rasa cemas adalah respons alami tubuh terhadap situasi yang dianggap mengancam atau tidak pasti, dan pada kadar wajar justru berguna sebagai sinyal kewaspadaan. Kecemasan menjadi perlu diwaspadai apabila muncul secara berlebihan, terus-menerus, dan mulai mengganggu aktivitas belajar, tidur, atau pola makan sehari-hari.',
                    'Gejala kecemasan dapat berupa fisik (jantung berdebar, sesak napas, gemetar) maupun kognitif (pikiran berputar pada skenario terburuk, sulit fokus, mudah panik).',
                    'Teknik pernapasan 4-7-8 (tarik napas 4 hitungan, tahan 7 hitungan, embuskan 8 hitungan) serta teknik grounding 5-4-3-2-1 (mengenali lima hal yang dilihat, empat yang didengar, tiga yang disentuh, dua yang dicium, satu yang dirasakan) efektif membantu menenangkan sistem saraf saat kecemasan muncul.',
                    'Menuliskan perasaan dalam jurnal harian dan membatasi paparan pemicu kecemasan yang berlebihan, seperti perbandingan sosial di media sosial, juga membantu siswa lebih mengenali dan mengelola pola emosinya.',
                    'Apabila gejala kecemasan menetap lebih dari dua minggu dan mulai mengganggu fungsi sehari-hari secara signifikan, siswa sangat dianjurkan untuk berkonsultasi dengan Guru BK agar dapat dilakukan asesmen awal dan, bila diperlukan, dirujuk ke tenaga profesional yang lebih kompeten.',
                ],
            ],
            [
                'judul' => 'Kiat Bergaul Sehat di Lingkungan Sekolah',
                'status' => 'published',
                'color' => '#4D7C0F',
                'icon' => 'people',
                'ringkasan' => 'Lingkaran pertemanan yang sehat mendukung perkembangan sosial dan emosional siswa. Kenali ciri pertemanan yang sehat serta cara menjaganya di lingkungan sekolah.',
                'paragraf' => [
                    'Lingkungan pertemanan memiliki pengaruh besar terhadap sikap, kebiasaan, dan bahkan pilihan-pilihan yang diambil siswa sehari-hari, baik di dalam maupun di luar sekolah.',
                    'Pertemanan yang sehat dicirikan oleh sikap saling mendukung dalam hal positif, menghargai batasan pribadi masing-masing, komunikasi yang jujur, serta tidak bersifat posesif atau mengendalikan satu sama lain.',
                    'Untuk membangun pertemanan yang sehat, siswa dapat mulai aktif dalam kegiatan ekstrakurikuler atau organisasi sekolah, berani memulai percakapan dengan teman baru, dan melatih diri menjadi pendengar yang baik.',
                    'Penting untuk mengenali tanda-tanda pertemanan yang tidak sehat, seperti tekanan untuk melakukan hal yang bertentangan dengan nilai pribadi (peer pressure), manipulasi emosional, atau hubungan yang membuat seseorang terus-menerus merasa tidak nyaman.',
                    'Berani menjauh dari lingkungan pertemanan yang merugikan bukanlah tanda kegagalan sosial, melainkan bentuk penghargaan terhadap diri sendiri. Jika mengalami kesulitan dalam hal ini, siswa dapat mencari dukungan dan pendampingan dari Guru BK.',
                ],
            ],
        ];

        foreach ($artikel as $item) {
            $slug = Artikel::generateUniqueSlug($item['judul']);

            Artikel::updateOrCreate(
                ['judul' => $item['judul']],
                [
                    'ringkasan' => $item['ringkasan'],
                    'konten' => collect($item['paragraf'])->map(fn (string $p) => "<p>{$p}</p>")->implode(''),
                    'gambar_sampul' => $this->generatePosterImage($item['judul'], $slug, $item['color'], $item['icon']),
                    'penulis' => 'Tim Bimbingan Konseling',
                    'status' => $item['status'],
                    'published_at' => $item['status'] === 'published' ? fake()->dateTimeBetween('-2 months', 'now') : null,
                ]
            );
        }
    }

    /**
     * Buat gambar poster secara lokal (GD + font bundel dompdf + ikon
     * gambar tangan sendiri), tanpa mengambil gambar dari sumber eksternal.
     */
    private function generatePosterImage(string $title, string $slug, string $hexColor, string $icon): string
    {
        $width = 1200;
        $height = 675;
        $splitY = 420;

        $image = imagecreatetruecolor($width, $height);

        [$r, $g, $b] = sscanf($hexColor, '#%02x%02x%02x');
        [$dr, $dg, $db] = $this->shade($r, $g, $b, -0.45);
        [$lr, $lg, $lb] = $this->shade($r, $g, $b, 0.35);

        $main = imagecolorallocate($image, $r, $g, $b);
        $darkColor = imagecolorallocate($image, $dr, $dg, $db);
        $white = imagecolorallocate($image, 255, 255, 255);

        // Panel ilustrasi (atas) & panel judul (bawah)
        imagefilledrectangle($image, 0, 0, $width, $splitY, $main);
        imagefilledrectangle($image, 0, $splitY, $width, $height, $darkColor);

        // Lingkaran dekoratif transparan di panel ilustrasi
        $soft = imagecolorallocatealpha($image, $lr, $lg, $lb, 100);
        $soft2 = imagecolorallocatealpha($image, 255, 255, 255, 112);
        imagefilledellipse($image, 90, -20, 260, 260, $soft);
        imagefilledellipse($image, $width - 60, $splitY - 40, 300, 300, $soft2);
        imagefilledellipse($image, $width - 260, 60, 140, 140, $soft);

        // Badge kategori
        imagefilledrectangle($image, 60, 50, 220, 100, $white);

        // Ikon ilustrasi utama
        [$lr2, $lg2, $lb2] = $this->shade($r, $g, $b, 0.55);
        $accent = imagecolorallocate($image, $lr2, $lg2, $lb2);
        $this->drawIcon($image, $icon, (int) ($width * 0.76), (int) ($splitY / 2) + 10, 120, $white, $accent);

        $font = base_path('vendor/dompdf/dompdf/lib/fonts/DejaVuSans-Bold.ttf');

        if (is_file($font)) {
            imagettftext($image, 18, 0, 84, 82, $darkColor, $font, 'ARTIKEL BK');
            $this->drawWrappedText($image, $font, $title, $white, 38, $width - 120, 60, $splitY + 70);
            imagettftext($image, 15, 0, 60, $height - 40, $accent, $font, 'BIMBINGAN KONSELING SEKOLAH');
        } else {
            imagestring($image, 4, 84, 65, 'ARTIKEL BK', $darkColor);
            imagestring($image, 5, 60, $splitY + 60, $title, $white);
        }

        Storage::disk('public')->makeDirectory('artikel');
        $path = 'artikel/'.$slug.'.jpg';
        imagejpeg($image, storage_path('app/public/'.$path), 88);
        imagedestroy($image);

        return $path;
    }

    /**
     * Gambar ikon flat sederhana (jam, bintang, topi wisuda, perisai, hati,
     * gelembung obrolan, orang) menggunakan primitif GD murni.
     */
    private function drawIcon($image, string $type, int $cx, int $cy, int $r, int $fg, int $accent): void
    {
        switch ($type) {
            case 'clock':
                imagefilledellipse($image, $cx, $cy, $r * 2, $r * 2, $fg);
                imagesetthickness($image, 8);
                imageellipse($image, $cx, $cy, (int) ($r * 1.8), (int) ($r * 1.8), $accent);
                imageline($image, $cx, $cy, $cx, $cy - (int) ($r * 0.55), $accent);
                imageline($image, $cx, $cy, $cx + (int) ($r * 0.4), $cy, $accent);
                imagesetthickness($image, 1);
                break;

            case 'star':
                imagefilledpolygon($image, $this->starPoints($cx, $cy, $r, (int) ($r * 0.42), 5), $fg);
                imagefilledpolygon($image, $this->starPoints($cx, $cy, (int) ($r * 0.55), (int) ($r * 0.22), 5), $accent);
                break;

            case 'cap':
                imagefilledpolygon($image, [
                    $cx, $cy - $r,
                    $cx + $r, $cy - (int) ($r * 0.25),
                    $cx, $cy + (int) ($r * 0.5),
                    $cx - $r, $cy - (int) ($r * 0.25),
                ], $fg);
                imagefilledrectangle($image, $cx - (int) ($r * 0.35), $cy + (int) ($r * 0.5), $cx + (int) ($r * 0.35), $cy + (int) ($r * 0.5) + 22, $fg);
                imagesetthickness($image, 5);
                imageline($image, $cx + $r, $cy - (int) ($r * 0.25), $cx + $r, $cy + (int) ($r * 0.55), $accent);
                imagesetthickness($image, 1);
                imagefilledellipse($image, $cx + $r, $cy + (int) ($r * 0.55) + 8, 18, 18, $accent);
                break;

            case 'shield':
                imagefilledpolygon($image, [
                    $cx - $r, $cy - (int) ($r * 0.7),
                    $cx, $cy - $r,
                    $cx + $r, $cy - (int) ($r * 0.7),
                    $cx + $r, $cy + (int) ($r * 0.2),
                    $cx, $cy + $r,
                    $cx - $r, $cy + (int) ($r * 0.2),
                ], $fg);
                imagesetthickness($image, 10);
                imageline($image, $cx - (int) ($r * 0.4), $cy, $cx - (int) ($r * 0.05), $cy + (int) ($r * 0.35), $accent);
                imageline($image, $cx - (int) ($r * 0.05), $cy + (int) ($r * 0.35), $cx + (int) ($r * 0.45), $cy - (int) ($r * 0.3), $accent);
                imagesetthickness($image, 1);
                break;

            case 'heart':
                imagefilledellipse($image, $cx - (int) ($r * 0.5), $cy - (int) ($r * 0.25), $r, $r, $fg);
                imagefilledellipse($image, $cx + (int) ($r * 0.5), $cy - (int) ($r * 0.25), $r, $r, $fg);
                imagefilledpolygon($image, [
                    $cx - $r, $cy - (int) ($r * 0.15),
                    $cx + $r, $cy - (int) ($r * 0.15),
                    $cx, $cy + $r,
                ], $fg);
                imagesetthickness($image, 6);
                imageline($image, $cx - (int) ($r * 0.5), $cy, $cx - (int) ($r * 0.15), $cy, $accent);
                imageline($image, $cx - (int) ($r * 0.15), $cy, $cx, $cy - (int) ($r * 0.35), $accent);
                imageline($image, $cx, $cy - (int) ($r * 0.35), $cx + (int) ($r * 0.2), $cy + (int) ($r * 0.2), $accent);
                imageline($image, $cx + (int) ($r * 0.2), $cy + (int) ($r * 0.2), $cx + (int) ($r * 0.5), $cy, $accent);
                imagesetthickness($image, 1);
                break;

            case 'chat':
                imagefilledellipse($image, $cx - (int) ($r * 0.35), $cy - (int) ($r * 0.1), (int) ($r * 1.7), (int) ($r * 1.3), $fg);
                imagefilledellipse($image, $cx + (int) ($r * 0.55), $cy + (int) ($r * 0.35), (int) ($r * 1.15), (int) ($r * 0.9), $accent);
                imagefilledellipse($image, $cx - (int) ($r * 0.6), $cy - (int) ($r * 0.15), 14, 14, $accent);
                imagefilledellipse($image, $cx - (int) ($r * 0.3), $cy - (int) ($r * 0.15), 14, 14, $accent);
                imagefilledellipse($image, $cx, $cy - (int) ($r * 0.15), 14, 14, $accent);
                break;

            case 'people':
            default:
                imagefilledellipse($image, $cx - (int) ($r * 0.55), $cy - (int) ($r * 0.35), (int) ($r * 0.8), (int) ($r * 0.8), $accent);
                imagefilledellipse($image, $cx + (int) ($r * 0.55), $cy - (int) ($r * 0.35), (int) ($r * 0.8), (int) ($r * 0.8), $accent);
                imagefilledellipse($image, $cx - (int) ($r * 0.55), $cy + (int) ($r * 0.45), (int) ($r * 1.2), (int) ($r * 1.1), $fg);
                imagefilledellipse($image, $cx + (int) ($r * 0.55), $cy + (int) ($r * 0.45), (int) ($r * 1.2), (int) ($r * 1.1), $fg);
                imagefilledellipse($image, $cx, $cy, (int) ($r * 0.9), (int) ($r * 0.9), $fg);
                break;
        }
    }

    private function starPoints(int $cx, int $cy, int $outerR, int $innerR, int $points): array
    {
        $coords = [];

        for ($i = 0; $i < $points * 2; $i++) {
            $radius = $i % 2 === 0 ? $outerR : $innerR;
            $angle = M_PI * $i / $points - M_PI / 2;
            $coords[] = (int) ($cx + $radius * cos($angle));
            $coords[] = (int) ($cy + $radius * sin($angle));
        }

        return $coords;
    }

    /**
     * Sesuaikan kecerahan warna RGB. $percent positif -> lebih terang,
     * negatif -> lebih gelap.
     */
    private function shade(int $r, int $g, int $b, float $percent): array
    {
        $adjust = fn (int $c): int => (int) max(0, min(255, $c + ($percent >= 0 ? (255 - $c) * $percent : $c * $percent)));

        return [$adjust($r), $adjust($g), $adjust($b)];
    }

    private function drawWrappedText($image, string $font, string $text, int $color, int $size, int $canvasWidth, int $x, int $y): void
    {
        $words = explode(' ', $text);
        $lines = [];
        $line = '';

        foreach ($words as $word) {
            $candidate = trim($line.' '.$word);
            $box = imagettfbbox($size, 0, $font, $candidate);
            $lineWidth = $box[2] - $box[0];

            if ($lineWidth > $canvasWidth - ($x * 2) && $line !== '') {
                $lines[] = $line;
                $line = $word;
            } else {
                $line = $candidate;
            }
        }
        $lines[] = $line;

        foreach ($lines as $i => $l) {
            imagettftext($image, $size, 0, $x, $y + ($i * ($size + 18)), $color, $font, $l);
        }
    }

    private function seedChat($siswaSubset, $konselor): void
    {
        $siswaSubset->each(function (Siswa $s) use ($konselor) {
            $k = $konselor->random();

            $thread = ChatThread::create([
                'siswa_id' => $s->id,
                'konselor_id' => $k->id,
                'status' => fake()->randomElement(['baru', 'dibalas', 'ditutup']),
            ]);

            $user = User::where('konselor_id', $k->id)->first();

            $keluhan = fake()->randomElement([
                'Akhir-akhir ini saya susah fokus belajar karena banyak pikiran, Bu/Pak.',
                'Saya lagi ada masalah sama teman sekelas dan bingung harus gimana.',
                'Saya merasa cemas terus menjelang ujian semester ini.',
                'Saya masih bingung mau lanjut kuliah ambil jurusan apa.',
                'Belakangan ini saya sering merasa kurang percaya diri di kelas.',
            ]);

            $balasanKedua = fake()->randomElement([
                'Baik, terima kasih sudah mau cerita. Boleh dijelaskan lebih detail sejak kapan ini terjadi?',
                'Saya mengerti perasaanmu. Coba ceritakan lebih lanjut supaya Bapak/Ibu bisa bantu carikan solusinya.',
                'Terima kasih sudah terbuka. Kalau berkenan, kita bisa jadwalkan sesi konseling langsung ya.',
            ]);

            $messages = [
                ['sender_type' => Siswa::class, 'sender_id' => $s->id, 'message' => 'Selamat pagi Bu/Pak, saya ingin berkonsultasi.'],
                ['sender_type' => User::class, 'sender_id' => $user?->id ?? 0, 'message' => 'Selamat pagi, silakan ceritakan apa yang sedang kamu alami.'],
                ['sender_type' => Siswa::class, 'sender_id' => $s->id, 'message' => $keluhan],
                ['sender_type' => User::class, 'sender_id' => $user?->id ?? 0, 'message' => $balasanKedua],
            ];

            $lastAt = now()->subMinutes(fake()->numberBetween(5, 500));

            foreach ($messages as $m) {
                ChatMessage::create($m + [
                    'chat_thread_id' => $thread->id,
                    'read_at' => fake()->boolean(70) ? $lastAt : null,
                    'created_at' => $lastAt,
                    'updated_at' => $lastAt,
                ]);
                $lastAt = $lastAt->clone()->addMinutes(fake()->numberBetween(1, 30));
            }

            $thread->update(['last_message_at' => $lastAt]);
        });
    }
}
