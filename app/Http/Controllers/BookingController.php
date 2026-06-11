<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Client;
use App\Models\Event;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $bookings = Booking::with([
        'client',
        'event'
    ])->get();

    return view('bookings.index',
        compact('bookings'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $clients = Client::all();
    $events = Event::all();

    return view('bookings.create',
        compact('clients', 'events'));
}
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'client_id' => 'required',
        'event_id' => 'required'
    ]);

    Booking::create([
        'client_id' => $request->client_id,
        'event_id' => $request->event_id
    ]);

    return redirect()
        ->route('bookings.index')
        ->with('success',
        'Booking created successfully');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function report()
{
    $bookings = Booking::with([
        'client',
        'event'
    ])->get();

    return view(
        'bookings.report',
        compact('bookings')
    );
}
}
