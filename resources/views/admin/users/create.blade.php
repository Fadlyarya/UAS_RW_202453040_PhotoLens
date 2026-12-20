@extends('layouts.admin')

@section('title', 'Tambah Admin')
@section('page_title', 'Tambah Admin')
@section('page_subtitle', 'Buat akun administrator baru')

@section('content')
<div class="card-studio p-4" style="max-width: 680px;">
    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf
        @include('admin.users._form')
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-studio">Simpan Admin</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
