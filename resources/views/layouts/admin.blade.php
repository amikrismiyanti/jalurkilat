<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin | Jalur Kilat</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

{{-- ADMIN NAVBAR --}}
<nav class="bg-emerald-800 text-white shadow">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center h-16">

            <span class="font-semibold text-lg">
                Admin Jalur Kilat
            </span>

            <ul class="flex gap-6 text-sm items-center">
    <li>
        <a href="{{ route('admin.dashboard') }}" class="hover:underline">
            Dashboard
        </a>
    </li>
    <li>
        <a href="{{ route('admin.event.index') }}" class="hover:underline">
            Event
        </a>
    </li>
    <li>
        <a href="{{ route('admin.destinasi.index') }}" class="hover:underline">
            Destinasi
        </a>
    </li>
    <li>
        <a href="{{ route('admin.artikel.index') }}" class="hover:underline">
            Artikel
        </a>
    </li>

    {{-- LOGOUT --}}
    <li>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit"
                class="bg-emerald-600 hover:bg-emerald-700 px-4 py-2 rounded-md text-white transition">
                Logout
            </button>
        </form>
    </li>
</ul>

        </div>
    </div>
</nav>

<main class="max-w-7xl mx-auto px-6 py-8">
    @yield('content')
</main>

</body>
</html>
