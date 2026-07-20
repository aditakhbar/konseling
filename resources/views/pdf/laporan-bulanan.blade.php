<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Bulanan BK</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; color: #1a1a1a; }
        .kop { text-align: center; border-bottom: 3px solid #1a1a1a; padding-bottom: 10px; margin-bottom: 20px; }
        .kop h1 { margin: 0; font-size: 16px; }
        .judul { text-align: center; margin-bottom: 20px; }
        .judul h2 { margin: 0; text-decoration: underline; font-size: 14px; }
        table.ringkasan { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.ringkasan th, table.ringkasan td { border: 1px solid #999; padding: 6px 8px; text-align: left; }
        table.ringkasan th { background: #eee; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>{{ config('app.name') }}</h1>
        <p>Laporan Kegiatan Bimbingan &amp; Konseling</p>
    </div>

    <div class="judul">
        <h2>LAPORAN BULANAN BK</h2>
        <p>
            Periode: {{ $bulanLabel }} {{ $tahun }}
            @if ($konselor)
                &mdash; Konselor: {{ $konselor->nama }}
            @endif
        </p>
    </div>

    <table class="ringkasan">
        <thead>
            <tr><th colspan="2">Sesi Konseling (per status)</th></tr>
        </thead>
        <tbody>
            @forelse ($ringkasan['sesi_konseling'] as $status => $total)
                <tr><td>{{ ucfirst($status) }}</td><td>{{ $total }}</td></tr>
            @empty
                <tr><td colspan="2">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="ringkasan">
        <thead>
            <tr><th colspan="2">Kasus/Pelanggaran (per kategori)</th></tr>
        </thead>
        <tbody>
            @forelse ($ringkasan['pelanggaran'] as $kategori => $total)
                <tr><td>{{ ucfirst($kategori) }}</td><td>{{ $total }}</td></tr>
            @empty
                <tr><td colspan="2">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="ringkasan">
        <thead>
            <tr><th colspan="2">Ringkasan Layanan Lain</th></tr>
        </thead>
        <tbody>
            <tr><td>Home Visit</td><td>{{ $ringkasan['home_visit'] }}</td></tr>
            <tr><td>Bimbingan Klasikal</td><td>{{ $ringkasan['bimbingan_klasikal'] }}</td></tr>
            <tr><td>Konseling Kelompok</td><td>{{ $ringkasan['konseling_kelompok'] }}</td></tr>
            <tr><td>Alih Tangan Kasus</td><td>{{ $ringkasan['alih_tangan_kasus'] }}</td></tr>
        </tbody>
    </table>

    <p>Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}</p>
</body>
</html>
