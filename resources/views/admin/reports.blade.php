{{-- Halaman Rekap Laporan Kebersihan, Laporan PS berbasis Rayon, dan Export PDF per Rombel --}}
@extends('layouts.app')

@section('title', 'Rekap Laporan & PS')
@section('page-title', 'Rekap Laporan & Laporan PS')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">REKAPITULASI & PELAPORAN</p>
        <h1>Rekap Laporan & Laporan PS</h1>
        <p>Filter rekap kebersihan toilet & presensi per Rayon (untuk Pembimbing Siswa / PS) atau cetak PDF jadwal per Rombel.</p>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <a class="button button-secondary" href="{{ route('reports.ps-pdf', ['bulan' => $selectedMonth, 'minggu_ke' => $selectedWeek, 'rayon' => $selectedRayon]) }}">
            <i data-lucide="file-text"></i>Download PDF Laporan PS ({{ $selectedRayon ?: 'Semua Rayon' }})
        </a>
        <a class="button button-primary" href="{{ route('reports.rombel-pdf', ['rombel' => $selectedRombel]) }}">
            <i data-lucide="printer"></i>Download PDF Jadwal {{ $selectedRombel ?: 'Semua Rombel' }}
        </a>
    </div>
</div>

<section class="metric-grid" aria-label="Ringkasan laporan" style="margin-bottom:20px">
    <div class="metric"><div><div class="metric-label">Total Laporan</div><div class="metric-value">{{ $summary['total'] }}</div></div><div class="metric-icon"><i data-lucide="clipboard-list"></i></div></div>
    <div class="metric"><div><div class="metric-label">Siswa Hadir</div><div class="metric-value">{{ $summary['hadir'] }}</div></div><div class="metric-icon"><i data-lucide="user-check"></i></div></div>
    <div class="metric"><div><div class="metric-label">Toilet Bersih</div><div class="metric-value">{{ $summary['bersih'] }}</div></div><div class="metric-icon"><i data-lucide="sparkles"></i></div></div>
    <div class="metric"><div><div class="metric-label">Perlu Dibersihkan / Rusak</div><div class="metric-value">{{ $summary['perlu_bersih'] + $summary['rusak'] }}</div></div><div class="metric-icon"><i data-lucide="alert-triangle"></i></div></div>
</section>

<section class="surface surface-pad" style="margin-bottom:20px">
    <div class="surface-heading">
        <div>
            <h2>Filter Rekap & Cetak PDF</h2>
            <p>Pilih Rayon untuk Laporan PS, atau Rombel untuk PDF Jadwal Piket per Rombel.</p>
        </div>
    </div>
    <form class="form-grid" method="get" action="{{ route('reports.index') }}">
        <label class="field">
            <span>Bulan</span>
            <select name="bulan">
                <option value="">-- Semua Bulan --</option>
                @foreach ($months as $num => $name)
                    <option value="{{ $num }}" @selected((string) $selectedMonth === (string) $num)>{{ $name }}</option>
                @endforeach
            </select>
        </label>
        <label class="field">
            <span>Minggu Ke (1–4)</span>
            <select name="minggu_ke">
                <option value="">-- Semua Minggu --</option>
                @foreach (range(1, 4) as $w)
                    <option value="{{ $w }}" @selected((string) $selectedWeek === (string) $w)>Minggu {{ $w }}</option>
                @endforeach
            </select>
        </label>
        <label class="field">
            <span>Rayon (Laporan Pembimbing Siswa / PS)</span>
            <select name="rayon">
                <option value="">-- Semua Rayon --</option>
                @foreach ($rayons as $rayon)
                    <option value="{{ $rayon }}" @selected($selectedRayon === $rayon)>{{ $rayon }}</option>
                @endforeach
            </select>
        </label>
        <label class="field">
            <span>Rombel (Untuk PDF Jadwal per Rombel)</span>
            <select name="rombel">
                <option value="">-- Semua Rombel --</option>
                @foreach ($rombels as $r)
                    <option value="{{ $r }}" @selected($selectedRombel === $r)>{{ $r }}</option>
                @endforeach
            </select>
        </label>
        <label class="field">
            <span>Gedung</span>
            <select name="gedung_id">
                <option value="">-- Semua Gedung --</option>
                @foreach ($buildings as $b)
                    <option value="{{ $b->id }}" @selected((string) $selectedBuilding === (string) $b->id)>{{ $b->nama_gedung }}</option>
                @endforeach
            </select>
        </label>
        <div class="form-actions" style="display:flex; align-items:flex-end; gap:8px;">
            <button class="button button-primary" type="submit"><i data-lucide="filter"></i>Terapkan Filter</button>
            <a class="button button-secondary" href="{{ route('reports.index') }}">Reset</a>
        </div>
    </form>
</section>

<section class="surface surface-pad">
    <div class="surface-heading">
        <div>
            <h2>Detail Rekap Laporan</h2>
            <p>{{ count($reports) }} data ditemukan ({{ $periodLabel }}).</p>
        </div>
    </div>
    <div class="table-wrap">
        <table class="data-table js-datatable">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Minggu</th>
                    <th>Regu / Lokasi</th>
                    <th>Siswa Petugas</th>
                    <th>Rayon</th>
                    <th>Presensi</th>
                    <th>Kebersihan</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reports as $report)
                    <tr>
                        <td>{{ $report['tanggal'] }}</td>
                        <td>Minggu {{ $report['minggu_ke'] }}</td>
                        <td><strong>{{ $report['team'] }} · {{ $report['building'] }}</strong><small>{{ $report['room'] }}</small></td>
                        <td><strong>{{ $report['student_name'] }}</strong><small>{{ $report['rombel'] ?: '-' }}</small></td>
                        <td>{{ $report['rayon'] ?: '-' }}</td>
                        <td><span class="badge {{ $report['status_kehadiran'] === 'Hadir' ? 'badge-success' : 'badge-danger' }}">{{ $report['status_kehadiran'] }}</span></td>
                        <td><span class="badge {{ $report['status_kebersihan'] === 'Bersih' ? 'badge-success' : ($report['status_kebersihan'] === 'Rusak' ? 'badge-danger' : 'badge-warn') }}">{{ $report['status_kebersihan'] }}</span></td>
                        <td>{{ $report['catatan'] ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8"><div class="empty-state">Belum ada laporan pada filter yang dipilih.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
