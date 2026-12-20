@extends('layouts.admin')

@section('title', 'Detail Admin')
@section('page_title', 'Detail Admin')

@section('content')
<div class="card-studio p-4" style="max-width: 640px;">
    <dl class="row mb-4">
        <dt class="col-sm-4 text-muted">Nama</dt>
        <dd class="col-sm-8 fw-medium">{{ $user->name }}</dd>

        <dt class="col-sm-4 text-muted">Email</dt>
        <dd class="col-sm-8">{{ $user->email }}</dd>

        <dt class="col-sm-4 text-muted">Terdaftar Sejak</dt>
        <dd class="col-sm-8">{{ $user->created_at->format('d M Y H:i') }}</dd>

        <dt class="col-sm-4 text-muted">Terakhir Diperbarui</dt>
        <dd class="col-sm-8">{{ $user->updated_at->format('d M Y H:i') }}</dd>
    </dl>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-studio">Edit</a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>
@endsection
