<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Jadwal Piket {{ $rombel }} · ResikKita</title>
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
    <h1>Jadwal Piket Kebersihan Toilet — {{ $rombel }}</h1>
    <div class="meta">SMK Wikrama Bogor · Sistem Monitoring Kebersihan ResikKita (Siklus Minggu 1–4)</div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Hari</th>
                <th>Minggu</th>
                <th>Regu</th>
                <th>Gedung & Toilet</th>
                <th>Nama Siswa</th>
                <th>NIS</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($schedules as $i => $s)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $s['day'] }}</td>
                    <td>Minggu {{ $s['week'] }}</td>
                    <td>{{ $s['team'] }}</td>
                    <td>{{ $s['building'] }} · {{ $s['room'] }}</td>
                    <td>{{ $s['student_name'] }}</td>
                    <td>{{ $s['nis'] ?: '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;">Belum ada jadwal aktif untuk {{ $rombel }}.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
