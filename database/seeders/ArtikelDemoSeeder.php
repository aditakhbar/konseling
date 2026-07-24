<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;

class ArtikelDemoSeeder extends Seeder
{
    /**
     * Seed beberapa artikel contoh bertema BK supaya halaman
     * "Artikel & Cerita" tidak kosong saat didemokan.
     */
    public function run(): void
    {
        $artikels = [
            [
                'judul' => '5 Cara Mengelola Stres Menjelang Ujian',
                'ringkasan' => 'Rasa cemas menjelang ujian itu wajar. Berikut beberapa cara sederhana yang bisa dicoba agar tetap tenang dan fokus belajar.',
                'penulis' => 'Siti Aminah, S.Pd',
                'gambar_sampul' => 'artikel/stres-ujian.svg',
                'published_at' => now()->subDays(2),
                'konten' => <<<'HTML'
                    <p>Menjelang ujian, wajar jika kamu merasa cemas atau khawatir tidak siap. Namun, stres yang berlebihan justru bisa membuat konsentrasi belajar menurun. Berikut beberapa cara yang bisa dicoba untuk mengelola stres menjelang ujian.</p>
                    <h2>1. Buat Jadwal Belajar yang Realistis</h2>
                    <p>Bagi materi ke dalam sesi-sesi kecil setiap hari, jangan menumpuk semuanya di malam terakhir. Belajar sedikit demi sedikit jauh lebih efektif daripada sistem kebut semalam.</p>
                    <h2>2. Istirahat yang Cukup</h2>
                    <p>Tidur minimal 7-8 jam sehari. Otak butuh istirahat untuk menyimpan informasi yang sudah dipelajari ke dalam ingatan jangka panjang.</p>
                    <h2>3. Latihan Pernapasan</h2>
                    <p>Saat mulai merasa panik, coba tarik napas dalam-dalam selama 4 detik, tahan 4 detik, lalu buang perlahan selama 4 detik. Ulangi beberapa kali sampai tubuh terasa lebih rileks.</p>
                    <h2>4. Jangan Bandingkan Diri dengan Teman</h2>
                    <p>Setiap orang punya cara dan kecepatan belajar yang berbeda. Fokus pada progres dirimu sendiri.</p>
                    <h2>5. Ceritakan Kekhawatiranmu</h2>
                    <p>Jangan dipendam sendiri. Kamu bisa bercerita ke teman, orang tua, atau <a href="/layanan">mengajukan sesi konseling</a> dengan Guru BK kapan saja.</p>
                    <blockquote>Ingat, nilai ujian penting, tapi kesehatan mentalmu jauh lebih penting.</blockquote>
                    HTML,
            ],
            [
                'judul' => 'Pentingnya Konseling bagi Kesehatan Mental Remaja',
                'ringkasan' => 'Konseling bukan hanya untuk siswa yang bermasalah. Ini ruang aman bagi siapa saja yang ingin bercerita dan berkembang.',
                'penulis' => 'Tim BK SMKN 2 Guguak',
                'gambar_sampul' => 'artikel/kesehatan-mental.svg',
                'published_at' => now()->subDays(5),
                'konten' => <<<'HTML'
                    <p>Banyak yang mengira layanan bimbingan konseling (BK) hanya diperuntukkan bagi siswa yang "bermasalah". Padahal, konseling adalah ruang aman bagi <strong>semua siswa</strong> untuk bercerita, berkembang, dan menemukan solusi atas berbagai tantangan yang dihadapi.</p>
                    <h2>Kenapa Konseling Itu Penting?</h2>
                    <ul>
                        <li>Membantu mengenali dan mengelola emosi dengan lebih baik.</li>
                        <li>Memberi ruang aman dan rahasia untuk bercerita tanpa dihakimi.</li>
                        <li>Membantu menemukan solusi atas masalah akademik, sosial, maupun pribadi.</li>
                        <li>Mendukung perencanaan masa depan, termasuk pilihan karier dan studi lanjut.</li>
                    </ul>
                    <h2>Kerahasiaan Terjamin</h2>
                    <p>Semua yang kamu ceritakan ke Guru BK dijaga kerahasiaannya, kecuali menyangkut keselamatanmu yang mengharuskan pelibatan pihak lain seperti orang tua atau wali kelas.</p>
                    <p>Jadi, jangan ragu untuk datang. Kamu tidak harus menunggu punya "masalah besar" untuk mengajukan konseling.</p>
                    HTML,
            ],
            [
                'judul' => 'Mengenal Program Keahlian di SMK Negeri 2 Guguak',
                'ringkasan' => 'Bingung menentukan arah setelah lulus? Yuk kenali lebih dekat program keahlian yang tersedia di sekolah kita.',
                'penulis' => 'Siti Aminah, S.Pd',
                'gambar_sampul' => 'artikel/program-keahlian.svg',
                'published_at' => now()->subDays(9),
                'konten' => <<<'HTML'
                    <p>Salah satu tugas penting di masa SMK adalah mulai memikirkan arah karier setelah lulus. Untuk membantu itu, yuk kenali lebih dekat program keahlian yang ada di sekolah kita.</p>
                    <h2>Program Keahlian yang Tersedia</h2>
                    <ul>
                        <li><strong>Multimedia</strong> &mdash; desain grafis, editing video, dan produksi konten digital.</li>
                        <li><strong>Teknik Komputer dan Jaringan</strong> &mdash; instalasi jaringan, perakitan komputer, dan troubleshooting.</li>
                        <li><strong>Rekayasa Perangkat Lunak</strong> &mdash; dasar pemrograman dan pengembangan aplikasi.</li>
                        <li><strong>Otomatisasi Tata Kelola Perkantoran</strong> &mdash; administrasi dan manajemen perkantoran modern.</li>
                        <li><strong>Akuntansi dan Keuangan Lembaga</strong> &mdash; dasar akuntansi dan pengelolaan keuangan.</li>
                    </ul>
                    <h2>Bagaimana Menentukan Pilihan yang Tepat?</h2>
                    <p>Coba kenali dulu minat dan kekuatanmu. Suka utak-atik komputer? Suka desain? Atau lebih tertarik ke hitung-hitungan keuangan? Guru BK siap membantu melalui sesi <a href="/layanan">bimbingan karier</a> untuk mengeksplorasi pilihan yang paling sesuai dengan minat dan potensimu.</p>
                    HTML,
            ],
            [
                'judul' => 'Menghadapi Perundungan (Bullying): Kenali dan Laporkan',
                'ringkasan' => 'Perundungan bisa terjadi di mana saja, termasuk di sekolah. Kenali tanda-tandanya dan jangan takut untuk melapor.',
                'penulis' => 'Tim BK SMKN 2 Guguak',
                'gambar_sampul' => 'artikel/anti-bullying.svg',
                'published_at' => now()->subDays(14),
                'konten' => <<<'HTML'
                    <p>Perundungan atau bullying bisa terjadi dalam berbagai bentuk: fisik, verbal, sosial, hingga secara daring (cyberbullying). Penting bagi kita semua untuk mengenali tanda-tandanya dan berani bertindak.</p>
                    <h2>Tanda-Tanda Seseorang Mengalami Bullying</h2>
                    <ul>
                        <li>Tiba-tiba menarik diri dari pergaulan atau kegiatan sekolah.</li>
                        <li>Prestasi akademik menurun drastis.</li>
                        <li>Sering terlihat cemas, murung, atau takut ke sekolah.</li>
                        <li>Ada luka atau barang yang rusak/hilang tanpa penjelasan jelas.</li>
                    </ul>
                    <h2>Apa yang Bisa Kamu Lakukan?</h2>
                    <p>Jika kamu mengalami atau melihat temanmu mengalami perundungan, jangan diam. Segera laporkan ke wali kelas, Guru BK, atau melalui <a href="/chat">Chat BK</a> di situs ini. Setiap laporan akan ditindaklanjuti dengan hati-hati dan kerahasiaan identitas pelapor tetap dijaga.</p>
                    <blockquote>Sekolah adalah ruang aman untuk belajar dan berkembang &mdash; bukan tempat untuk saling menyakiti.</blockquote>
                    HTML,
            ],
            [
                'judul' => 'Menyiapkan Diri untuk Dunia Kerja Setelah Lulus SMK',
                'ringkasan' => 'Lulus SMK bukan akhir, tapi awal babak baru. Berikut beberapa hal yang bisa dipersiapkan sejak sekarang.',
                'penulis' => 'Siti Aminah, S.Pd',
                'gambar_sampul' => 'artikel/dunia-kerja.svg',
                'published_at' => now()->subDays(20),
                'konten' => <<<'HTML'
                    <p>Sebagai siswa SMK, kamu punya bekal keterampilan praktis yang siap diterapkan di dunia kerja. Namun, kesiapan itu perlu dipersiapkan sejak sekarang, bukan menunggu hari kelulusan tiba.</p>
                    <h2>Hal-Hal yang Bisa Dipersiapkan</h2>
                    <ul>
                        <li>Perkuat kompetensi sesuai jurusan melalui praktik dan PKL (Praktik Kerja Lapangan).</li>
                        <li>Mulai membuat CV/portofolio sederhana dari sekarang.</li>
                        <li>Latih soft skill seperti komunikasi, kedisiplinan, dan kerja sama tim.</li>
                        <li>Cari tahu apakah ingin langsung bekerja, membuka usaha sendiri, atau melanjutkan kuliah.</li>
                    </ul>
                    <p>Kalau kamu masih bingung menentukan arah setelah lulus, jangan ragu untuk konsultasi dengan Guru BK. Kami siap membantu memetakan potensi dan peluang yang sesuai dengan minatmu.</p>
                    HTML,
            ],
        ];

        foreach ($artikels as $data) {
            Artikel::firstOrCreate(
                ['judul' => $data['judul']],
                [
                    'ringkasan' => $data['ringkasan'],
                    'konten' => $data['konten'],
                    'penulis' => $data['penulis'],
                    'gambar_sampul' => $data['gambar_sampul'],
                    'status' => 'published',
                    'published_at' => $data['published_at'],
                ]
            );
        }

        $this->command?->info(count($artikels).' artikel contoh berhasil disiapkan.');
    }
}
