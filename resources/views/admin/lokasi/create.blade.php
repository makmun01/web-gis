@extends('layouts.admin')

@section('title', 'Tambah Lokasi — JUMIANG GIS')
@section('page_title', 'Tambah Data Lokasi')

@section('content')
<div class="card card-coastal p-4">
    <form action="{{ route('admin.lokasi.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.lokasi._form')

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('admin.lokasi.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
            <button type="submit" class="btn btn-teal rounded-pill px-4">
                <i class="bi bi-save me-1"></i> Simpan Lokasi
            </button>
        </div>
    </form>
</div>
@endsection
