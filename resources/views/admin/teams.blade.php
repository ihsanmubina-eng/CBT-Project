{{-- Manajemen Regu Rombel: tambah regu (bisa semua gedung), filter ketua per rombel, & daftar kartu per rombel --}}
@extends('layouts.app')

@section('title', 'Regu Rombel')
@section('page-title', 'Manajemen Regu Rombel Piket')

@section('content')
<div class="page-heading">
    <div>
        <p class="eyebrow">PENGORGANISASIAN PIKET</p>
        <h1>Regu Rombel</h1>
        <p>Kelola pembagian regu rombel piket, penetapan wilayah gedung tanggung jawab, dan ketua regu siswa.</p>
    </div>
</div>

<section class="content-grid" style="margin-bottom:24px">
    <div class="surface surface-pad">
        <div class="surface-heading">
            <div>
                <h2>Tambah Regu Rombel</h2>
                <p>Kunci regu rombel ke gedung tertentu dan tetapkan ketua siswa.</p>
            </div>
            <i data-lucide="shield-plus"></i>
        </div>
        <form class="form-stack" method="post" action="{{ route('teams.store') }}">
            @csrf
            <label class="field">
                <span>Nama Regu Rombel</span>
                <select name="nama_regu" id="nama_regu_select" required>
                    <option value="" disabled {{ old('nama_regu') ? '' : 'selected' }}>-- Pilih Rombel --</option>
                    @foreach ($rombels as $rombel)
                        <option value="{{ $rombel }}" {{ old('nama_regu') === $rombel ? 'selected' : '' }}>
                            {{ $rombel }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="field">
                <span>Gedung Tanggung Jawab</span>
                <select name="gedung_id" required>
                    <option value="all" {{ old('gedung_id', 'all') === 'all' ? 'selected' : '' }}>Semua Gedung ({{ $buildings->count() }} Gedung Otomatis)</option>
                    @foreach ($buildings as $b)
                        <option value="{{ $b->id }}" {{ old('gedung_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->nama_gedung }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="field">
                <span>Ketua Regu (Siswa)</span>
                <select name="ketua_siswa_id" id="ketua_siswa_select">
                    <option value="">-- Pilih Ketua Regu (Opsional) --</option>
                    @foreach ($students as $s)
                        <option value="{{ $s->id }}" data-rombel="{{ $s->rombel }}" {{ old('ketua_siswa_id') == $s->id ? 'selected' : '' }}>
                            {{ $s->nama_lengkap }} ({{ $s->rombel }})
                        </option>
                    @endforeach
                </select>
            </label>

            <label class="field">
                <span>Keterangan / Deskripsi Tugas</span>
                <input name="keterangan" value="{{ old('keterangan') }}" placeholder="Contoh: Bertanggung jawab atas toilet lt 1 & lt 2" maxlength="255">
            </label>

            <button class="button button-primary" type="submit">
                <i data-lucide="plus"></i>Simpan Regu Rombel
            </button>
        </form>
    </div>

    <div class="surface surface-pad">
        <div class="surface-heading">
            <div>
                <h2>Informasi Relasi Regu</h2>
                <p>Prinsip keterikatan data sistem ResikKita.</p>
            </div>
            <i data-lucide="info"></i>
        </div>
        <div style="display:flex; flex-direction:column; gap:16px; font-size:13px; color:var(--text-secondary)">
            <div style="display:flex; gap:12px; align-items:flex-start">
                <i data-lucide="building-2" style="color:var(--text-muted); flex-shrink:0; margin-top:2px"></i>
                <div>
                    <strong>1 Regu = 1 Gedung</strong>
                    <p style="margin:2px 0 0; color:var(--text-muted); font-size:12.5px">Setiap regu hanya bertugas di 1 wilayah gedung tertentu untuk memudahkan kontrol dan pengawasan kebersihan.</p>
                </div>
            </div>
            <div style="display:flex; gap:12px; align-items:flex-start">
                <i data-lucide="user-check" style="color:var(--text-muted); flex-shrink:0; margin-top:2px"></i>
                <div>
                    <strong>Ketua Regu Bertanggung Jawab</strong>
                    <p style="margin:2px 0 0; color:var(--text-muted); font-size:12.5px">Ketua regu dipilih dari siswa aktif sebagai koordinator dan penanggung jawab kelengkapan laporan regu.</p>
                </div>
            </div>
            <div style="display:flex; gap:12px; align-items:flex-start">
                <i data-lucide="calendar-check" style="color:var(--text-muted); flex-shrink:0; margin-top:2px"></i>
                <div>
                    <strong>Terkunci ke Jadwal Piket</strong>
                    <p style="margin:2px 0 0; color:var(--text-muted); font-size:12.5px">Jadwal piket harian toilet secara otomatis terikat ke ID Master Regu ini melalui relasi database.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="surface surface-pad">
    <div class="surface-heading">
        <div>
            <h2>Daftar Regu Rombel</h2>
            <p>Total {{ $teams->count() }} regu terdaftar dalam {{ $teamsByRombel->count() }} rombel (maksimal 6 regu per rombel).</p>
        </div>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(460px, 1fr)); gap:16px; margin-top:16px;">
        @forelse ($teamsByRombel as $rombel => $rombelTeams)
            <div style="border:1px solid var(--line); border-radius:12px; background:var(--surface); overflow:hidden;">
                <div style="display:flex; align-items:center; justify-content:space-between; padding:12px 16px; background:var(--canvas); border-bottom:1px solid var(--line);">
                    <div style="display:flex; align-items:center; gap:8px;">
                        <i data-lucide="users" style="width:16px; height:16px; color:var(--accent)"></i>
                        <strong style="font-family:'Manrope',sans-serif; font-size:15px;">Rombel {{ $rombel }}</strong>
                    </div>
                    <span class="badge badge-blue">{{ $rombelTeams->count() }} / 6 Regu</span>
                </div>

                <div style="padding:12px 16px; display:flex; flex-direction:column; gap:8px;">
                    @foreach ($rombelTeams as $t)
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; padding:12px; border:1px solid var(--line); border-radius:8px;">
                            <div>
                                <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                                    <span style="font-family:'Manrope',sans-serif; font-weight:700; color:var(--accent); font-size:14px;">{{ $t->nama_regu }}</span>
                                    <span class="badge badge-blue" style="font-size:11px;">
                                        <i data-lucide="building" style="width:12px; height:12px;"></i> {{ $t->building->nama_gedung ?? '-' }}
                                    </span>
                                    <span class="badge" style="font-size:11px;">{{ $t->schedules_count }} Jadwal</span>
                                </div>
                                <div style="margin-top:4px; font-size:13px; color:var(--text-secondary); display:flex; align-items:center; gap:6px;">
                                    <i data-lucide="user-check" style="width:13px; height:13px; color:var(--accent)"></i>
                                    <span>Ketua: <strong>{{ $t->leader?->nama_lengkap ?? '- Belum diset -' }}</strong></span>
                                </div>
                            </div>

                            <div style="display:inline-flex; gap:6px; flex-shrink:0;">
                                <a href="{{ route('teams.edit', $t->id) }}" class="button button-secondary button-small" title="Edit Regu">
                                    <i data-lucide="pencil"></i>Edit
                                </a>
                                <form method="post" action="{{ route('teams.delete', $t->id) }}" onsubmit="return confirm('Hapus master regu ini?');">
                                    @csrf
                                    @method('delete')
                                    <button class="button button-danger button-small" type="submit" title="Hapus Regu" {{ $t->schedules_count > 0 ? 'disabled' : '' }}>
                                        <i data-lucide="trash-2"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div style="grid-column:1 / -1; text-align:center; padding:32px; color:var(--text-muted); border:1px dashed var(--line); border-radius:10px;">
                Belum ada master regu yang ditambahkan.
            </div>
        @endforelse
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.jQuery && $.fn.DataTable) {
            $('#teams-table').DataTable({
                pageLength: 10,
                language: {
                    search: "Cari regu:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ regu",
                    infoEmpty: "Tidak ada data regu",
                    zeroRecords: "Regu tidak ditemukan",
                    paginate: { first: "Awal", last: "Akhir", next: "→", previous: "←" }
                }
            });
        }
    });

    (function () {
        const rombelSelect = document.getElementById('nama_regu_select');
        const leaderSelect = document.getElementById('ketua_siswa_select');
        if (!rombelSelect || !leaderSelect) return;

        function filterLeaders() {
            const selectedRombel = rombelSelect.value;
            Array.from(leaderSelect.options).forEach((opt) => {
                if (!opt.value) {
                    opt.hidden = false;
                    return;
                }
                opt.hidden = Boolean(selectedRombel) && opt.dataset.rombel !== selectedRombel;
            });

            const current = leaderSelect.selectedOptions[0];
            if (current && current.value && current.hidden) {
                leaderSelect.value = '';
            }
        }

        rombelSelect.addEventListener('change', filterLeaders);
        filterLeaders();
    })();
</script>
@endsection
