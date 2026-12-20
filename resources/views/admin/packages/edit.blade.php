@extends('layouts.admin')

@section('title', 'Edit Paket')
@section('page_title', 'Edit Paket Fotografi')

@section('content')
<div class="card-studio p-4">
    <form action="{{ route('admin.packages.update', $package) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.packages._form', ['package' => $package])
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-studio">Perbarui Paket</button>
            <a href="{{ route('admin.packages.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
