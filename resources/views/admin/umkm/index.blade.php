@extends('layouts.admin')

@section('title', 'Kelola UMKM — JUMIANG GIS')
@section('page_title', 'Data UMKM & Kuliner')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <p class="text-muted small mb-0">Informasi pelaku usaha kuliner, makanan ringan, oleh-oleh, dan kerajinan pesisir sekitar Pantai Jumiang.</p>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('admin.umkm.create') }}" class="btn btn-teal rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i> Tambah UMKM
        </a>
    @endif
</div>

<div class="card card-coastal p-3 mb-3">
    <form method="GET" action="{{ route('admin.umkm.index') }}" class="row g-2">
        <div class="col-md-3">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari usaha atau pemilik...">
        </div>
        <div class="col-md-3">
            <select name="jenis" class="form-select form-select-sm">
                <option value="">Semua Jenis Usaha</option>
                @foreach ($jenisList as $jenis)
                    <option value="{{ $jenis }}" @selected(request('jenis') === $jenis)>{{ $jenis }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="lokasi" class="form-select form-select-sm">
                <option value="">Semua Lokasi</option>
                @foreach ($lokasis as $lok)
                    <option value="{{ $lok->id }}" @selected(request('lokasi') == $lok->id)>{{ $lok->nama_lokasi }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-teal flex-grow-1">Filter</button>
            <a href="{{ route('admin.umkm.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card card-coastal overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>No</th>
                    <th>Nama Usaha</th>
                    <th>Jenis Usaha</th>
                    <th>Pemilik &amp; Kontak</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($umkms as $umkm)
                    <tr>
                        <td>{{ ($umkms->firstItem() ?? 1) + $loop->index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $umkm->fotoUrl() }}" alt="{{ $umkm->nama_usaha }}" class="rounded border" style="width: 46px; height: 40px; object-fit: cover;">
                                <div>
                                    <div class="fw-semibold">{{ $umkm->nama_usaha }}</div>
                                    @if ($umkm->is_rekomendasi)
                                        <span class="badge bg-warning text-dark rounded-pill">Rekomendasi</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-success bg-opacity-10 text-success rounded-pill">{{ $umkm->jenis_usaha }}</span></td>
                        <td>
                            <div>{{ $umkm->nama_pemilik }}</div>
                            <small class="text-muted">{{ $umkm->nomor_telepon ?: '-' }}</small>
                        </td>
                        <td>{{ $umkm->lokasi?->nama_lokasi ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $umkm->status_publikasi === 'published' ? 'bg-success' : 'bg-secondary' }} rounded-pill">
                                {{ ucfirst($umkm->status_publikasi) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.umkm.show', $umkm) }}" class="btn btn-sm btn-outline-secondary" title="Detail"><i class="bi bi-eye"></i></a>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('admin.umkm.edit', $umkm) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <button type="button"
                                        class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteUmkmModal"
                                        data-url="{{ route('admin.umkm.destroy', $umkm) }}"
                                        data-name="{{ $umkm->nama_usaha }}"
                                        title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data UMKM.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">{{ $umkms->links() }}</div>

@if (auth()->user()->isAdmin())
    <div class="modal fade" id="deleteUmkmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus UMKM</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small">
                    Apakah Anda yakin ingin menghapus UMKM <strong id="deleteUmkmName"></strong>?
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteUmkmForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger rounded-pill px-4">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('deleteUmkmModal');
    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            document.getElementById('deleteUmkmForm').action = btn.getAttribute('data-url');
            document.getElementById('deleteUmkmName').textContent = btn.getAttribute('data-name');
        });
    }
});
</script>
@endpush
