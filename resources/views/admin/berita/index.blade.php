@extends('layouts.admin')

@section('title', 'Kelola Berita — JUMIANG GIS')
@section('page_title', 'Berita & Informasi Wisata')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <p class="text-muted small mb-0">Kelola berita, pengumuman, dan artikel informasi wisata Pantai Jumiang.</p>
    <a href="{{ route('admin.berita.create') }}" class="btn btn-teal rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i> Tulis Berita
    </a>
</div>

<div class="card card-coastal p-3 mb-3">
    <form method="GET" action="{{ route('admin.berita.index') }}" class="row g-2">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari judul atau penulis...">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-teal flex-grow-1">Filter</button>
            <a href="{{ route('admin.berita.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card card-coastal overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>No</th>
                    <th>Judul Berita</th>
                    <th>Tanggal Publikasi</th>
                    <th>Penulis</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($beritas as $berita)
                    <tr>
                        <td>{{ ($beritas->firstItem() ?? 1) + $loop->index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $berita->gambarUrl() }}" alt="{{ $berita->judul }}" class="rounded border" style="width: 48px; height: 40px; object-fit: cover;">
                                <div>
                                    <div class="fw-semibold">{{ $berita->judul }}</div>
                                    <small class="text-muted"><code>{{ $berita->slug }}</code></small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $berita->tanggal_publikasi?->format('d M Y') }}</td>
                        <td>
                            <div>{{ $berita->authorDisplayName() }}</div>
                            @if ($berita->penulis)
                                <small class="text-muted">User: {{ $berita->penulis->username }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $berita->status_publikasi === 'published' ? 'bg-success' : 'bg-secondary' }} rounded-pill">
                                {{ ucfirst($berita->status_publikasi) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.berita.show', $berita) }}" class="btn btn-sm btn-outline-secondary" title="Detail"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.berita.edit', $berita) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                <button type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteBeritaModal"
                                    data-url="{{ route('admin.berita.destroy', $berita) }}"
                                    data-name="{{ $berita->judul }}"
                                    title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada berita.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">{{ $beritas->links() }}</div>

<div class="modal fade" id="deleteBeritaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus Berita</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body small">
                Apakah Anda yakin ingin menghapus berita <strong id="deleteBeritaName"></strong>?
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                <form id="deleteBeritaForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-4">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('deleteBeritaModal');
    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            document.getElementById('deleteBeritaForm').action = btn.getAttribute('data-url');
            document.getElementById('deleteBeritaName').textContent = btn.getAttribute('data-name');
        });
    }
});
</script>
@endpush
