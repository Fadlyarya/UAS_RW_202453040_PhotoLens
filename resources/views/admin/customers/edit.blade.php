@extends('layouts.admin')

@section('title', 'Edit Pelanggan')
@section('page_title', 'Edit Pelanggan')

@section('content')
<div class="card-studio p-4" style="max-width: 720px;">
    <form action="{{ route('admin.customers.update', $customer) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.customers._form', ['customer' => $customer])
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-studio">Perbarui Pelanggan</button>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
