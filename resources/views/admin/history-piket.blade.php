{{-- Halaman History Piket & Edit Absen Lampau (Koreksi khusus Admin) --}}
@extends('layouts.app')

@section('title', 'History Piket')
@section('page-title', 'History Piket & Absen Lampau')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">RIWAYAT PELAKSANAAN</p>
        <h1>History Piket & Absen Lampau</h1>
        <p>Pantau riwayat laporan kebersihan & kehadiran siswa terdahulu. Koreksi absen lampau hanya dapat dilakukan oleh Admin.</p>
    </div>
</div>

<section class="surface surface-pad" style="margin-bottom:20px">
    <form class="form-grid" method="get" action="{{ route('history.piket') }}">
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
        <div class="form-actions" style="display:flex; align-items:flex-end; gap:8px;">
            <button class="button button-primary" type="submit"><i data-lucide="filter"></i>Tampilkan</button>
            <a class="button button-secondary" href="{{ route('history.piket') }}">Reset</a>
        </div>
    </form>
</section>

<section class="surface surface-pad">
    <div class="surface-heading">
        <div>
            <h2>Daftar History Piket</h2>
            <p>{{ count($piketLogs) }} catatan ditemukan.</p>
        </div>
    </div>
    <div class="table-wrap">
        <table class="data-table js-datatable">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Regu / Lokasi</th>
                    <th>Siswa</th>
                    <th>Presensi</th>
                    <th>Kebersihan</th>
                    <th>Status Koreksi</th>
                    @if (auth()->user()?->role === 'Admin')
                        <th style="width:90px">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($piketLogs as $log)
                    <tr>
                        <td>{{ $log['tanggal_fmt'] }}<small>{{ $log['waktu_kirim'] }} WIB</small></td>
                        <td><strong>{{ $log['team'] }} · {{ $log['building'] }}</strong><small>{{ $log['room'] }}</small></td>
                        <td><strong>{{ $log['student_name'] }}</strong><small>{{ $log['rombel'] ?: '-' }} {{ $log['rayon'] ? '· ' . $log['rayon'] : '' }}</small></td>
                        <td>
                            <span class="badge {{ $log['status_kehadiran'] === 'Hadir' ? 'badge-success' : ($log['status_kehadiran'] === 'Tidak Hadir' ? 'badge-danger' : 'badge-warn') }}">
                                {{ $log['status_kehadiran'] }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $log['status_kebersihan'] === 'Bersih' ? 'badge-success' : ($log['status_kebersihan'] === 'Rusak' ? 'badge-danger' : 'badge-warn') }}">
                                {{ $log['status_kebersihan'] }}
                            </span>
                        </td>
                        <td>
                            @if ($log['dikoreksi_oleh'])
                                <span class="badge badge-blue">Dikoreksi</span>
                                <small>Oleh {{ $log['dikoreksi_oleh'] }} ({{ $log['waktu_koreksi'] }})<br>Alasan: {{ $log['alasan_koreksi'] }}</small>
                            @else
                                <span class="badge">Terkunci</span>
                            @endif
                        </td>
                        @if (auth()->user()?->role === 'Admin')
                            <td>
                                <button class="row-link" type="button" data-open-dialog="edit-piket-{{ $log['id'] }}" data-dialog-key="piket-{{ $log['id'] }}" title="Edit Absen Lampau">
                                    <i data-lucide="pencil"></i>
                                </button>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="{{ auth()->user()?->role === 'Admin' ? 7 : 6 }}"><div class="empty-state">Belum ada riwayat piket pada rentang tanggal ini.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if (auth()->user()?->role === 'Admin')
        @foreach ($piketLogs as $log)
            <dialog class="edit-dialog" id="edit-piket-{{ $log['id'] }}" data-edit-dialog data-dialog-key="piket-{{ $log['id'] }}">
                <div class="dialog-head">
                    <div>
                        <p class="eyebrow">KOREKSI ABSEN LAMPAU</p>
                        <h2>Edit {{ $log['student_name'] }} ({{ $log['tanggal_fmt'] }})</h2>
                    </div>
                    <button class="icon-button" type="button" data-dialog-close aria-label="Tutup"><i data-lucide="x"></i></button>
                </div>
                <form class="dialog-form" method="post" action="{{ route('history.piket.update', $log['id']) }}">
                    @csrf @method('PATCH')
                    <div class="dialog-body">
                        <label class="field">
                            <span>Status Kehadiran (Absen Lampau)</span>
                            <select name="status_kehadiran" required>
                                @foreach (['Hadir', 'Izin', 'Sakit', 'Tidak Hadir'] as $att)
                                    <option value="{{ $att }}" @selected($log['status_kehadiran'] === $att)>{{ $att }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="field">
                            <span>Status Kebersihan Toilet</span>
                            <select name="status_kebersihan" required>
                                @foreach (['Bersih', 'Perlu dibersihkan', 'Rusak', 'Tidak Bertugas'] as $clean)
                                    <option value="{{ $clean }}" @selected($log['status_kebersihan'] === $clean)>{{ $clean }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="field">
                            <span>Catatan</span>
                            <input name="catatan" value="{{ $log['catatan'] }}" maxlength="500">
                        </label>
                        <label class="field">
                            <span>Alasan Koreksi (Wajib)</span>
                            <input name="alasan_koreksi" value="{{ $log['alasan_koreksi'] }}" placeholder="Contoh: Siswa ternyata hadir / salah input" required maxlength="255">
                        </label>
                    </div>
                    <div class="dialog-footer">
                        <button class="button button-secondary" type="button" data-dialog-close>Batal</button>
                        <button class="button button-primary" type="submit"><i data-lucide="check"></i>Simpan Koreksi</button>
                    </div>
                </form>
            </dialog>
        @endforeach
    @endif
</section>
@endsection
