@extends('layouts.app')

@section('content')

<h3>Clients</h3>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<a href="{{ route('clients.create') }}"
   class="btn btn-primary mb-3">
   Add Client
</a>

<table class="table table-bordered">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Actions</th>
    </tr>

    @foreach($clients as $client)

    <tr>

        <td>{{ $client->client_id }}</td>
        <td>{{ $client->name }}</td>
        <td>{{ $client->phone }}</td>

        <td>

            <a href="{{ route('clients.edit',
            $client->client_id) }}"
            class="btn btn-warning btn-sm">
            Edit
            </a>

            <form action="{{ route('clients.destroy',
            $client->client_id) }}"
            method="POST"
            style="display:inline">

                @csrf
                @method('DELETE')

                <button
                class="btn btn-danger btn-sm">
                Delete
                </button>

            </form>

        </td>

    </tr>

    @endforeach

</table>

@endsection