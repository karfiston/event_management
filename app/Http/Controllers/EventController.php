<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::all();

    return view('events.index',
        compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
        'name' => 'required',
        'date' => 'required|date',
        'location' => 'required'
    ]);

    Event::create([
        'name' => $request->name,
        'date' => $request->date,
        'location' => $request->location
    ]);

    return redirect()
           ->route('events.index')
           ->with('success',
           'Event added successfully');;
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
    public function edit(Event $event)
    {
        return view('events.edit',
        compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,
                       Event $event)
    {
        $event->update([
        'name' => $request->name,
        'date' => $request->date,
        'location' => $request->location
    ]);

    return redirect()
            ->route('events.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
{
    $event->delete();

    return redirect()
            ->route('events.index');
}
}
