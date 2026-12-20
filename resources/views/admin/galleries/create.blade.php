@extends('layouts.admin')

@section('title', 'Upload Foto Galeri')
@section('page_title', 'Upload Foto Galeri')

@section('content')
<div class="card-studio p-4">
    <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.galleries._form')
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-studio">Simpan Foto</button>
            <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
