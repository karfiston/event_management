<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Client;
use App\Models\Booking;

class DashboardController extends Controller

{
    public function index()
{
    $events = Event::count();
    $clients = Client::count();
    $bookings = Booking::count();

    $recentBookings = Booking::with(['client','event'])
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'events',
        'clients',
        'bookings',
        'recentBookings'
    ));
}
}
