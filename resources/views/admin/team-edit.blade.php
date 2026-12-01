@extends('layouts.app')

@section('title', 'Edit Master Regu')
@section('page-title', 'Edit Master Regu Piket')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">PENGORGANISASIAN PIKET</p>
        <h1>Edit {{ $team->nama_regu }}</h1>
        <p>Ubah gedung penugasan atau ketua regu untuk regu ini.</p>
    </div>
    <a class="button button-secondary" href="{{ route('teams.index') }}">
        <i data-lucide="arrow-left"></i>Kembali ke Daftar Regu
    </a>
</div>

<section class="split-grid">
<div class="surface surface-pad">
    <div class="surface-heading">
        <div>
            <h2>Perbarui Data Regu</h2>
            <p>Pastikan penugasan gedung sudah sesuai dengan area toilet.</p>
        </div>
        <i data-lucide="shield-alert"></i>
    </div>

    <form class="form-stack" method="post" action="{{ route('teams.update', $team->id) }}">
        @csrf
        @method('put')

        <label class="field">
            <span>Nama Regu</span>
            <input name="nama_regu" value="{{ old('nama_regu', $team->nama_regu) }}" required maxlength="100">
        </label>

        <label class="field">
            <span>Gedung Tanggung Jawab</span>
            <select name="gedung_id" required>
                @foreach ($buildings as $b)
                    <option value="{{ $b->id }}" {{ old('gedung_id', $team->gedung_id) == $b->id ? 'selected' : '' }}>
                        {{ $b->nama_gedung }}
                    </option>
                @endforeach
            </select>
        </label>

        <label class="field">
            <span>Ketua Regu (Siswa)</span>
            <select name="ketua_siswa_id">
                <option value="">-- Tidak Ada Ketua --</option>
                @foreach ($students as $s)
                    <option value="{{ $s->id }}" {{ old('ketua_siswa_id', $team->ketua_siswa_id) == $s->id ? 'selected' : '' }}>
                        {{ $s->nama_lengkap }} ({{ $s->rombel }})
                    </option>
                @endforeach
            </select>
        </label>

        <label class="field">
            <span>Keterangan / Deskripsi Tugas</span>
            <input name="keterangan" value="{{ old('keterangan', $team->keterangan) }}" maxlength="255">
        </label>

        <div style="display:flex; gap:10px; margin-top:8px">
            <button class="button button-primary" type="submit">
                <i data-lucide="save"></i>Simpan Perubahan
            </button>
            <a href="{{ route('teams.index') }}" class="button button-secondary">
                Batal
            </a>
        </div>
    </form>
</div>

<div class="surface surface-pad">
    <div class="surface-heading">
        <div>
            <h2>Daftar Regu {{ $team->leader?->rombel ?? $team->nama_regu }}</h2>
            <p>Total {{ $buildingTeams->count() }} / 6 gedung terdaftar (klik Edit untuk atur satu per satu).</p>
        </div>
        <span class="badge badge-blue">{{ $buildingTeams->count() }} / 6 Regu</span>
    </div>

    <div style="display:flex; flex-direction:column; gap:8px; margin-top:12px;">
        @forelse ($buildingTeams as $bt)
            <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; padding:12px 16px; border:1px solid {{ $bt->id === $team->id ? 'var(--accent)' : 'var(--line)' }}; border-radius:8px; background:{{ $bt->id === $team->id ? 'var(--accent-subtle)' : 'var(--surface)' }};">
                <div>
                    <div style="display:flex; align-items:center; gap:8px;">
                        <strong style="font-family:'Manrope',sans-serif; color:var(--accent); font-size:14px;">{{ $bt->nama_regu }}</strong>
                        <span class="badge" style="font-size:11px;">{{ $bt->building?->nama_gedung ?? '-' }}</span>
                        @if ($bt->id === $team->id)
                            <span class="badge badge-blue" style="font-size:11px;">Sedang Diedit</span>
                        @endif
                    </div>
                    <div style="margin-top:4px; font-size:13px; color:var(--text-secondary);">
                        Ketua: <strong>{{ $bt->leader?->nama_lengkap ?? '- Belum diset -' }}</strong>
                        @if ($bt->leader?->rombel)
                            <small style="color:var(--text-muted)">({{ $bt->leader->rombel }})</small>
                        @endif
                    </div>
                </div>

                @if ($bt->id !== $team->id)
                    <a href="{{ route('teams.edit', $bt->id) }}" class="button button-secondary button-small">
                        <i data-lucide="pencil"></i>Edit
                    </a>
                @endif
            </div>
        @empty
            <p style="color:var(--text-muted); font-size:13px;">Belum ada regu di gedung ini.</p>
        @endforelse
    </div>
</div>
</section>
@endsection
