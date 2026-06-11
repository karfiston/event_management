@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header">
        Add Event
    </div>

    <div class="card-body">

        <form action="{{ route('events.store') }}"
              method="POST">

            @csrf

            <div class="mb-3">
                <label>Event Name</label>

                <input type="text"
                       name="name"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Date</label>

                <input type="date"
                       name="date"
                       class="form-control">
            </div>

            <div class="mb-3">
                <label>Location</label>

                <input type="text"
                       name="location"
                       class="form-control">
            </div>

            <button class="btn btn-success">
                Save Event
            </button>

        </form>

    </div>

</div>

@endsection