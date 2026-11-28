@extends('layouts.admin')

@section('title', 'Kelola Data Lokasi — JUMIANG GIS')
@section('page_title', 'Data Lokasi & Koordinat')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <p class="text-muted small mb-0">Kelola titik koordinat wisata, fasilitas, parkir, kuliner, UMKM, dan akses jalan (PostGIS SRID 4326).</p>
    <a href="{{ route('admin.lokasi.create') }}" class="btn btn-teal rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Lokasi
    </a>
</div>

<div class="card card-coastal p-3 mb-3">
    <form method="GET" action="{{ route('admin.lokasi.index') }}" class="row g-2 align-items-end">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama lokasi atau alamat...">
        </div>
        <div class="col-md-3">
            <select name="kategori" class="form-select form-select-sm">
                <option value="">Semua Kategori</option>
                @foreach ($kategoris as $kat)
                    <option value="{{ $kat->id }}" @selected(request('kategori') == $kat->id)>{{ $kat->nama_kategori }}</option>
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
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-teal flex-grow-1">Filter</button>
            <a href="{{ route('admin.lokasi.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card card-coastal overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Lokasi</th>
                    <th>Kategori</th>
                    <th>Latitude</th>
                    <th>Longitude</th>
                    <th>Status</th>
                    <th>Tanggal Dibuat</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($lokasis as $lokasi)
                    <tr>
                        <td>{{ ($lokasis->firstItem() ?? 1) + $loop->index }}</td>
                        <td>
                            <img src="{{ $lokasi->fotoUrl() }}" alt="{{ $lokasi->nama_lokasi }}" class="rounded border" style="width: 52px; height: 42px; object-fit: cover;">
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $lokasi->nama_lokasi }}</div>
                            <div class="text-muted">{{ str($lokasi->alamat)->limit(40) }}</div>
                        </td>
                        <td>
                            <span class="badge rounded-pill" style="background-color: {{ $lokasi->kategori?->warna ?? '#0f766e' }}">
                                <i class="bi {{ $lokasi->kategori?->ikon ?? 'bi-geo-alt' }} me-1"></i>{{ $lokasi->kategori?->nama_kategori }}
                            </span>
                        </td>
                        <td><code>{{ $lokasi->latitude }}</code></td>
                        <td><code>{{ $lokasi->longitude }}</code></td>
                        <td>
                            <span class="badge {{ $lokasi->status_publikasi === 'published' ? 'bg-success' : 'bg-secondary' }} rounded-pill">
                                {{ ucfirst($lokasi->status_publikasi) }}
                            </span>
                            @if ($lokasi->is_unggulan)
                                <span class="badge bg-warning text-dark rounded-pill">Unggulan</span>
                            @endif
                        </td>
                        <td class="text-muted text-nowrap">{{ $lokasi->created_at?->format('d M Y') }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.lokasi.show', $lokasi) }}" class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.lokasi.edit', $lokasi) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if (auth()->user()->isAdmin())
                                    <button type="button"
                                        class="btn btn-sm btn-outline-danger btn-delete-lokasi"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteLokasiModal"
                                        data-url="{{ route('admin.lokasi.destroy', $lokasi) }}"
                                        data-name="{{ $lokasi->nama_lokasi }}"
                                        title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Belum ada data lokasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3 d-flex justify-content-center">
    {{ $lokasis->links() }}
</div>

@if (auth()->user()->isAdmin())
    {{-- Modal Konfirmasi Hapus --}}
    <div class="modal fade" id="deleteLokasiModal" tabindex="-1" aria-labelledby="deleteLokasiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold text-danger" id="deleteLokasiModalLabel">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus Lokasi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small">
                    Apakah Anda yakin ingin menghapus lokasi <strong id="deleteLokasiName"></strong>? Seluruh data fasilitas dan UMKM yang terhubung pada lokasi ini juga akan terhapus.
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <form id="deleteLokasiForm" method="POST" action="">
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
    const modalEl = document.getElementById('deleteLokasiModal');
    if (modalEl) {
        modalEl.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('deleteLokasiForm').action = button.getAttribute('data-url');
            document.getElementById('deleteLokasiName').textContent = button.getAttribute('data-name');
        });
    }
});
</script>
@endpush
