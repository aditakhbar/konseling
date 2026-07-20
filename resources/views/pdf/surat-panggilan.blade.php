<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Panggilan Orang Tua</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; color: #1a1a1a; }
        .kop { text-align: center; border-bottom: 3px solid #1a1a1a; padding-bottom: 10px; margin-bottom: 20px; }
        .kop h1 { margin: 0; font-size: 16px; }
        .kop p { margin: 2px 0; font-size: 11px; }
        .judul { text-align: center; margin-bottom: 20px; }
        .judul h2 { margin: 0; text-decoration: underline; font-size: 14px; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table.data td { padding: 4px 8px; vertical-align: top; }
        table.data td.label { width: 160px; }
        .isi { margin-top: 15px; line-height: 1.6; text-align: justify; }
        .ttd { margin-top: 60px; width: 100%; }
        .ttd td { width: 50%; text-align: center; vertical-align: top; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>{{ config('app.name') }}</h1>
        <p>Surat Panggilan Orang Tua/Wali Siswa</p>
    </div>

    <div class="judul">
        <h2>SURAT PANGGILAN ORANG TUA/WALI</h2>
        <p>Nomor: {{ str_pad($pelanggaran->id, 4, '0', STR_PAD_LEFT) }}/BK/{{ $pelanggaran->tanggal_kejadian->format('Y') }}</p>
    </div>

    <table class="data">
        <tr>
            <td class="label">Nama Siswa</td>
            <td>: {{ $pelanggaran->siswa->nama }}</td>
        </tr>
        <tr>
            <td class="label">NISN</td>
            <td>: {{ $pelanggaran->siswa->nisn }}</td>
        </tr>
        <tr>
            <td class="label">Kelas</td>
            <td>: {{ $pelanggaran->siswa->kelas->nama_kelas ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Orang Tua/Wali</td>
            <td>: {{ $pelanggaran->siswa->nama_ortu ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Kejadian</td>
            <td>: {{ $pelanggaran->tanggal_kejadian->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Kategori</td>
            <td>: {{ ucfirst($pelanggaran->kategori) }}</td>
        </tr>
        <tr>
            <td class="label">Poin Pelanggaran</td>
            <td>: {{ $pelanggaran->poin_pelanggaran }}</td>
        </tr>
    </table>

    <div class="isi">
        <p>Dengan hormat,</p>
        <p>
            Sehubungan dengan permasalahan yang dialami oleh putra/putri Bapak/Ibu di sekolah,
            dengan uraian sebagai berikut:
        </p>
        <p><em>{{ $pelanggaran->deskripsi }}</em></p>
        @if ($pelanggaran->tindak_lanjut)
            <p>Tindak lanjut yang telah/akan dilakukan pihak sekolah:</p>
            <p><em>{{ $pelanggaran->tindak_lanjut }}</em></p>
        @endif
        <p>
            Kami mengharapkan kehadiran Bapak/Ibu untuk berdiskusi lebih lanjut mengenai hal
            tersebut demi kebaikan bersama. Atas perhatian dan kerja samanya, kami ucapkan
            terima kasih.
        </p>
    </div>

    <table class="ttd">
        <tr>
            <td></td>
            <td>
                {{ now()->translatedFormat('d F Y') }}<br>
                Konselor/Guru BK,<br><br><br><br>
                {{ $pelanggaran->konselor->nama }}
            </td>
        </tr>
    </table>
</body>
</html>
