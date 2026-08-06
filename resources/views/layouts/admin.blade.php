<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

      @vite('resources/css/admin.css')
</head>

<body>

<div class="sidebar">

    <h2>Admin Panel</h2>

    <a href="/admin/dashboard">Dashboard</a>

    <a href="/balita">Data Balita</a>

    <a href="/data-latih">Data Latih</a>

    {{-- TAMBAHKAN DI SINI --}}
    <a href="{{ route('evaluasi.model') }}">Evaluasi Model</a>

    <form action="/logout" method="POST">
        @csrf

        <button type="submit">
            Logout
        </button>

    </form>

</div>

</div>

<div class="content">

    @yield('content')

</div>

</body>
</html>