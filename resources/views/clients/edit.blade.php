@extends('layouts.app')

@section('content')

<form action="{{ route('clients.update',
        $client->client_id) }}"
      method="POST">

    @csrf
    @method('PUT')

    <input type="text"
           name="name"
           value="{{ $client->name }}"
           class="form-control mb-2">

    <input type="text"
           name="phone"
           value="{{ $client->phone }}"
           class="form-control mb-2">

    <button class="btn btn-warning">
        Update Client
    </button>

</form>

@endsection