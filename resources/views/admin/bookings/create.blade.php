@extends('layouts.admin')

@section('title', 'Tambah Booking')
@section('page_title', 'Tambah Booking')

@section('content')
<div class="card-studio p-4" style="max-width: 820px;">
    <form action="{{ route('admin.bookings.store') }}" method="POST">
        @csrf
        @include('admin.bookings._form')
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-studio">Simpan Booking</button>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
