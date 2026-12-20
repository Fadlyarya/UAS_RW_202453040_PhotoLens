@extends('layouts.admin')

@section('title', 'Tambah Paket')
@section('page_title', 'Tambah Paket Fotografi')

@section('content')
<div class="card-studio p-4">
    <form action="{{ route('admin.packages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.packages._form')
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-studio">Simpan Paket</button>
            <a href="{{ route('admin.packages.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
