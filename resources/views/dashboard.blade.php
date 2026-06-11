@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <!-- Header -->
    <div class="mb-4">
        <h2 class="fw-bold">Dashboard Overview</h2>
        <p class="text-muted">Welcome to your Event Management System</p>
    </div>

    <!-- Stats Cards -->
    <div class="row">

        <!-- Events -->
        <div class="col-md-4 mb-4">
            <div class="card shadow border-0 bg-primary text-white">
                <div class="card-body">
                    <h6>Total Events</h6>
                    <h2 class="fw-bold">{{ $events }}</h2>
                </div>
            </div>
        </div>

        <!-- Clients -->
        <div class="col-md-4 mb-4">
            <div class="card shadow border-0 bg-success text-white">
                <div class="card-body">
                    <h6>Total Clients</h6>
                    <h2 class="fw-bold">{{ $clients }}</h2>
                </div>
            </div>
        </div>

        <!-- Bookings -->
        <div class="col-md-4 mb-4">
            <div class="card shadow border-0 bg-warning text-dark">
                <div class="card-body">
                    <h6>Total Bookings</h6>
                    <h2 class="fw-bold">{{ $bookings }}</h2>
                </div>
            </div>
        </div>

    </div>

    <!-- Quick Actions + Recent Bookings -->
    <div class="row">

        <!-- Quick Actions -->
        <div class="col-md-4 mb-4">
            <div class="card shadow">
                <div class="card-header bg-dark text-white">
                    Quick Actions
                </div>

                <div class="card-body d-grid gap-2">

                    <a href="/events" class="btn btn-primary">
                        ➕ Manage Events
                    </a>

                    <a href="/clients" class="btn btn-success">
                        👤 Manage Clients
                    </a>

                    <a href="/bookings" class="btn btn-warning">
                        📅 Manage Bookings
                    </a>

                    <a href="/report" class="btn btn-info">
                        📊 View Reports
                    </a>

                </div>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="col-md-8 mb-4">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    Recent Bookings
                </div>

                <div class="card-body">

                    <table class="table table-striped">

                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Event</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($recentBookings as $booking)

                            <tr>
                                <td>{{ $booking->client->name }}</td>
                                <td>{{ $booking->event->name }}</td>
                            </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>
            </div>
        </div>

    </div>

</div>

@endsection