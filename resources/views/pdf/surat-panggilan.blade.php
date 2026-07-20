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
        <p>Nomor: {{ $surat->nomor_surat }}</p>
    </div>

    <table class="data">
        <tr>
            <td class="label">Nama Siswa</td>
            <td>: {{ $surat->siswa->nama }}</td>
        </tr>
        <tr>
            <td class="label">NISN</td>
            <td>: {{ $surat->siswa->nisn }}</td>
        </tr>
        <tr>
            <td class="label">Kelas</td>
            <td>: {{ $surat->siswa->kelas->nama_kelas ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Orang Tua/Wali</td>
            <td>: {{ $surat->siswa->nama_ortu ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Perihal</td>
            <td>: {{ $surat->perihal }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Surat</td>
            <td>: {{ $surat->tanggal_surat->translatedFormat('d F Y') }}</td>
        </tr>
        @if ($surat->tanggal_pertemuan)
            <tr>
                <td class="label">Jadwal Pertemuan</td>
                <td>: {{ $surat->tanggal_pertemuan->translatedFormat('d F Y, H:i') }} WIB</td>
            </tr>
        @endif
        @if ($surat->pelanggaran)
            <tr>
                <td class="label">Terkait Pelanggaran</td>
                <td>: {{ $surat->pelanggaran->tanggal_kejadian->translatedFormat('d F Y') }} - {{ ucfirst($surat->pelanggaran->kategori) }} - {{ $surat->pelanggaran->deskripsi }}</td>
            </tr>
        @endif
    </table>

    <div class="isi">
        <p>Dengan hormat,</p>
        <p>
            Sehubungan dengan {{ str($surat->perihal)->lower() }} yang dialami oleh putra/putri Bapak/Ibu di
            sekolah, dengan uraian sebagai berikut:
        </p>
        <p><em>{{ $surat->keterangan ?: '-' }}</em></p>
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
                {{ $surat->konselor->nama }}
            </td>
        </tr>
    </table>
</body>
</html>
