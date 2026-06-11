@extends('layouts.app')

@section('content')

<h3>Bookings</h3>

@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

<a href="{{ route('bookings.create') }}"
class="btn btn-primary mb-3">

New Booking

</a>

<table class="table table-bordered">

    <tr>

        <th>ID</th>
        <th>Client</th>
        <th>Event</th>

    </tr>

    @foreach($bookings as $booking)

    <tr>

        <td>{{ $booking->booking_id }}</td>

        <td>
            {{ $booking->client->name }}
        </td>

        <td>
            {{ $booking->event->name }}
        </td>

    </tr>

    @endforeach

</table>

@endsection