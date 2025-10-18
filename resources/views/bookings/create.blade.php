 <!-- resources/views/bookings/create.blade.php -->
@extends('layout')

@section('content')
    <h1>Book a Room</h1>
    <form method="POST" action="{{ route('booking.store') }}">
        @csrf
        <!-- Room selection, date picker, etc. -->
    </form>
@endsection
