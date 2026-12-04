<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Piket PS ({{ $rayon }}) · ResikKita</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h1 { font-size: 16px; margin: 0 0 4px; color: #165B43; }
        .meta { font-size: 10px; color: #555; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; }
        th { background: #165B43; color: #fff; font-size: 10px; text-transform: uppercase; }
        tr:nth-child(even) td { background: #f8fafc; }
    </style>
</head>
<body>
    <h1>Laporan Rekap Kebersihan & Presensi Piket — Pembimbing Siswa (PS)</h1>
    <div class="meta">SMK Wikrama Bogor · Rayon: {{ $rayon }} · Periode: {{ $startDate }} s.d. {{ $endDate }}</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Siswa</th>
                <th>Rombel</th>
                <th>Rayon</th>
                <th>Regu / Lokasi Toilet</th>
                <th>Presensi</th>
                <th>Status Kebersihan</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reports as $i => $r)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $r['tanggal'] }}</td>
                    <td>{{ $r['student_name'] }}</td>
                    <td>{{ $r['rombel'] ?: '-' }}</td>
                    <td>{{ $r['rayon'] ?: '-' }}</td>
                    <td>{{ $r['team'] }} · {{ $r['building'] }} ({{ $r['room'] }})</td>
                    <td>{{ $r['status_kehadiran'] }}</td>
                    <td>{{ $r['status_kebersihan'] }}</td>
                    <td>{{ $r['catatan'] ?: '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="9" style="text-align:center;">Tidak ada data laporan untuk {{ $rayon }} pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
