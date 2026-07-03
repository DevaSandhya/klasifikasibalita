<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    @vite('resources/css/app.css')
</head>
<body>

<div class="dashboard">

    {{-- Sidebar --}}
    @include('components.sidebar')

    <div class="main-wrapper">

        {{-- Navbar --}}
        @include('components.navbar')

        <main class="main-content">
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>