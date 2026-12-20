@extends('layouts.admin')

@section('title', 'Tambah Pelanggan')
@section('page_title', 'Tambah Pelanggan')

@section('content')
<div class="card-studio p-4" style="max-width: 720px;">
    <form action="{{ route('admin.customers.store') }}" method="POST">
        @csrf
        @include('admin.customers._form')
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-studio">Simpan Pelanggan</button>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
