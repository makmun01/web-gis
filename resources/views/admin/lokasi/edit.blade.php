@extends('layouts.admin')

@section('title', 'Edit Lokasi — JUMIANG GIS')
@section('page_title', 'Edit Data Lokasi')

@section('content')
<div class="card card-coastal p-4">
    <form action="{{ route('admin.lokasi.update', $lokasi) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.lokasi._form', ['lokasi' => $lokasi])

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('admin.lokasi.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-teal rounded-pill px-4">
                <i class="bi bi-save me-1"></i> Perbarui Lokasi
            </button>
        </div>
    </form>
</div>
@endsection
