@extends('layouts.admin')

@section('title', 'Edit Foto Galeri')
@section('page_title', 'Edit Foto Galeri')

@section('content')
<div class="card-studio p-4">
    <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.galleries._form', ['gallery' => $gallery])
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-studio">Perbarui Foto</button>
            <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
