@extends('layouts.admin')

@section('title', 'Kelola Kategori — JUMIANG GIS')
@section('page_title', 'Data Kategori Spasial')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <p class="text-muted small mb-0">Kelola kategori objek wisata, fasilitas umum, area parkir, kuliner, UMKM, dan akses jalan.</p>
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-teal rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
    </a>
</div>

<div class="card card-coastal p-3 mb-3">
    <form method="GET" action="{{ route('admin.kategori.index') }}" class="row g-2">
        <div class="col-md-6">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama kategori...">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-teal flex-grow-1">Cari</button>
            <a href="{{ route('admin.kategori.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card card-coastal overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>Kategori</th>
                    <th>Ikon &amp; Warna</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Lokasi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($kategoris as $kat)
                    <tr>
                        <td class="fw-semibold">{{ $kat->nama_kategori }}</td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2" style="background-color: {{ $kat->warna }}">
                                <i class="bi {{ $kat->ikon }} me-1"></i>{{ $kat->ikon }}
                            </span>
                        </td>
                        <td class="text-muted">{{ str($kat->deskripsi)->limit(70) }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $kat->lokasi_count }} lokasi</span></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.kategori.edit', $kat) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                <button type="button"
                                    class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteKategoriModal"
                                    data-url="{{ route('admin.kategori.destroy', $kat) }}"
                                    data-name="{{ $kat->nama_kategori }}"
                                    data-count="{{ $kat->lokasi_count }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">{{ $kategoris->links() }}</div>

<div class="modal fade" id="deleteKategoriModal" tabindex="-1" aria-labelledby="deleteKategoriModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0">
                <h5 class="modal-title fw-bold text-danger" id="deleteKategoriModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus Kategori
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body small">
                <p class="mb-2">Apakah Anda yakin ingin menghapus kategori <strong id="deleteKategoriName"></strong>?</p>
                <div id="deleteKategoriWarn" class="alert alert-warning py-2 d-none mb-0">
                    Kategori ini masih digunakan oleh <strong id="deleteKategoriCount"></strong> lokasi sehingga tidak dapat dihapus sebelum lokasi dipindahkan.
                </div>
            </div>
            <div class="modal-footer border-top-0">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                <form id="deleteKategoriForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-4">Hapus Kategori</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('deleteKategoriModal');
    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function (event) {
            const btn = event.relatedTarget;
            const count = parseInt(btn.getAttribute('data-count') || '0', 10);
            document.getElementById('deleteKategoriForm').action = btn.getAttribute('data-url');
            document.getElementById('deleteKategoriName').textContent = btn.getAttribute('data-name');
            document.getElementById('deleteKategoriCount').textContent = count;
            const warn = document.getElementById('deleteKategoriWarn');
            if (count > 0) {
                warn.classList.remove('d-none');
            } else {
                warn.classList.add('d-none');
            }
        });
    }
});
</script>
@endpush
