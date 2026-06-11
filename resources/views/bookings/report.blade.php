@extends('layouts.app')

@section('content')

<h3>Booking Report</h3>

<button
onclick="window.print()"
class="btn btn-success mb-3">

Print Report

</button>

<table class="table table-bordered">

<tr>

    <th>Booking ID</th>
    <th>Client</th>
    <th>Event</th>

</tr>

@foreach($bookings as $booking)

<tr>

    <td>{{ $booking->booking_id }}</td>

    <td>{{ $booking->client->name }}</td>

    <td>{{ $booking->event->name }}</td>

</tr>

@endforeach

</table>

@endsection