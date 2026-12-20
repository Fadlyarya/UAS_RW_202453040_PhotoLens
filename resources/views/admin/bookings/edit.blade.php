@extends('layouts.admin')

@section('title', 'Edit Booking')
@section('page_title', 'Edit Booking #' . $booking->id)

@section('content')
<div class="card-studio p-4" style="max-width: 820px;">
    <form action="{{ route('admin.bookings.update', $booking) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.bookings._form', ['booking' => $booking])
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-studio">Perbarui Booking</button>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
