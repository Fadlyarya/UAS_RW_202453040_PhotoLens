@extends('layouts.admin')

@section('title', 'Edit Admin')
@section('page_title', 'Edit Admin')
@section('page_subtitle', 'Perbarui informasi akun administrator')

@section('content')
<div class="card-studio p-4" style="max-width: 680px;">
    <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.users._form', ['user' => $user])
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-studio">Perbarui Admin</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
