@extends('layouts.admin')

@section('title', 'Kelola Fasilitas — JUMIANG GIS')
@section('page_title', 'Data Fasilitas Wisata')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <p class="text-muted small mb-0">Kelola fasilitas umum kawasan Pantai Jumiang seperti toilet umum, musala, tempat parkir, dan gazebo.</p>
    <a href="{{ route('admin.fasilitas.create') }}" class="btn btn-teal rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Fasilitas
    </a>
</div>

<div class="card card-coastal p-3 mb-3">
    <form method="GET" action="{{ route('admin.fasilitas.index') }}" class="row g-2">
        <div class="col-md-3">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari fasilitas...">
        </div>
        <div class="col-md-3">
            <select name="lokasi" class="form-select form-select-sm">
                <option value="">Semua Lokasi</option>
                @foreach ($lokasis as $lok)
                    <option value="{{ $lok->id }}" @selected(request('lokasi') == $lok->id)>{{ $lok->nama_lokasi }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="kondisi" class="form-select form-select-sm">
                <option value="">Semua Kondisi</option>
                @foreach (\App\Models\Fasilitas::KONDISI_OPTIONS as $key => $label)
                    <option value="{{ $key }}" @selected(request('kondisi') === $key)>{{ $label }}</option>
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
            <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card card-coastal overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>No</th>
                    <th>Fasilitas</th>
                    <th>Jenis</th>
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($fasilitas as $item)
                    <tr>
                        <td>{{ ($fasilitas->firstItem() ?? 1) + $loop->index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $item->fotoUrl() }}" alt="{{ $item->nama_fasilitas }}" class="rounded border" style="width: 46px; height: 40px; object-fit: cover;">
                                <span class="fw-semibold">{{ $item->nama_fasilitas }}</span>
                            </div>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $item->jenis_fasilitas }}</span></td>
                        <td>{{ $item->lokasi?->nama_lokasi ?? '-' }}</td>
                        <td><span class="badge {{ $item->kondisiBadgeClass() }} rounded-pill">{{ $item->kondisiLabel() }}</span></td>
                        <td>
                            <span class="badge {{ $item->status_publikasi === 'published' ? 'bg-success' : 'bg-secondary' }} rounded-pill">
                                {{ ucfirst($item->status_publikasi) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.fasilitas.show', $item) }}" class="btn btn-sm btn-outline-secondary" title="Detail"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.fasilitas.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                <button type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteFasilitasModal"
                                    data-url="{{ route('admin.fasilitas.destroy', $item) }}"
                                    data-name="{{ $item->nama_fasilitas }}"
                                    title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data fasilitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">{{ $fasilitas->links() }}</div>

<div class="modal fade" id="deleteFasilitasModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold text-danger"><i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus Fasilitas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body small">
                Apakah Anda yakin ingin menghapus fasilitas <strong id="deleteFasilitasName"></strong>?
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                <form id="deleteFasilitasForm" method="POST" action="">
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
    const modalEl = document.getElementById('deleteFasilitasModal');
    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            document.getElementById('deleteFasilitasForm').action = btn.getAttribute('data-url');
            document.getElementById('deleteFasilitasName').textContent = btn.getAttribute('data-name');
        });
    }
});
</script>
@endpush
