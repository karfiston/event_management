@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">
        New Booking
    </div>

    <div class="card-body">

        <form action="{{ route('bookings.store') }}"
              method="POST">

            @csrf

            <div class="mb-3">

                <label>Client</label>

                <select name="client_id"
                        class="form-control">

                    <option value="">
                        Select Client
                    </option>

                    @foreach($clients as $client)

                    <option
                    value="{{ $client->client_id }}">

                        {{ $client->name }}

                    </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label>Event</label>

                <select name="event_id"
                        class="form-control">

                    <option value="">
                        Select Event
                    </option>

                    @foreach($events as $event)

                    <option
                    value="{{ $event->event_id }}">

                        {{ $event->name }}

                    </option>

                    @endforeach

                </select>

            </div>

            <button
            class="btn btn-success">

            Save Booking

            </button>

        </form>

    </div>

</div>

@endsection