<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
<meta http-equiv="Pragma" content="no-cache" />
<meta http-equiv="Expires" content="0" />
        <!-- Fonts -->
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Scripts -->
@vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-light">

<div class="container-fluid">

    <!-- Top Navbar -->
    <div class="bg-dark text-white p-3 mb-4 d-flex justify-content-between align-items-center">

        <div>
            <strong>Event Management System</strong>
        </div>

        <div>

            <a href="/dashboard" class="btn btn-light btn-sm">Dashboard</a>
            <a href="/events" class="btn btn-light btn-sm">Events</a>
            <a href="/clients" class="btn btn-light btn-sm">Clients</a>
            <a href="/bookings" class="btn btn-light btn-sm">Bookings</a>
            <a href="/report" class="btn btn-light btn-sm">Reports</a>

            <form method="POST"
                  action="{{ route('logout') }}"
                  class="d-inline">
                @csrf
                <button class="btn btn-danger btn-sm">
                    Logout
                </button>
            </form>

        </div>

    </div>

    <!-- Page Content -->
    <div class="p-3">
        @yield('content')
    </div>

</div>

</body>
</html>
