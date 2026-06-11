@extends('layouts.app')

@section('content')

<a href="{{ route('events.create') }}"
   class="btn btn-primary mb-3">
   Add Event
</a>
@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif

<table class="table table-bordered">

    <tr>
        <th>Name</th>
        <th>Date</th>
        <th>Location</th>
        <th>Actions</th>
    </tr>

    @foreach($events as $event)

    <tr>

        <td>{{ $event->name }}</td>
        <td>{{ $event->date }}</td>
        <td>{{ $event->location }}</td>

        <td>
            <a href="{{ route('events.edit',
        $event->event_id) }}"
   class="btn btn-warning btn-sm">
   Edit
</a>
<form action="{{ route('events.destroy',
        $event->event_id) }}"
      method="POST"
      style="display:inline">

    @csrf
    @method('DELETE')

    <button class="btn btn-danger btn-sm">
        Delete
    </button>

</form>
        </td>

    </tr>

    @endforeach

</table>

@endsection