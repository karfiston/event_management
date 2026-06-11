@extends('layouts.app')

@section('content')

<form action="{{ route('events.update',$event->event_id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <input type="text"
           name="name"
           value="{{ $event->name }}"
           class="form-control mb-2">

    <input type="date"
           name="date"
           value="{{ $event->date }}"
           class="form-control mb-2">

    <input type="text"
           name="location"
           value="{{ $event->location }}"
           class="form-control mb-2">

    <button class="btn btn-warning">
        Update
    </button>

</form>

@endsection