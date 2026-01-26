<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Jalur Kilat') }}</title>

    {{-- VITE --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F7F3EE] text-gray-800 font-sans antialiased">

<!-- ================= NAVBAR ================= -->
<nav class="bg-white shadow-sm border-b border-emerald-700 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center h-16">

            {{-- LOGO --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <span class="text-xl font-bold tracking-wide text-emerald-800">
                    JALUR <span class="text-amber-600">KILAT</span>
                </span>
                <span class="hidden sm:inline text-xs text-gray-500">
                    Kuantan Singingi
                </span>
            </a>

            {{-- MENU DESKTOP --}}
            <ul class="hidden md:flex items-center gap-8 text-sm font-medium">
                @php
                    $menu = [
                        ['label'=>'Beranda','route'=>'home'],
                        ['label'=>'Event','route'=>'event'],
                        ['label'=>'Destinasi','route'=>'destinasi'],
                        ['label'=>'Artikel','route'=>'artikel'],
                        ['label'=>'Tentang','route'=>'tentang'],
                        ['label'=>'Kontak','route'=>'kontak'],
                    ];
                @endphp

                @foreach($menu as $m)
                    <li>
                        <a href="{{ route($m['route']) }}"
                           class="transition
                           {{ request()->routeIs($m['route']) 
                                ? 'text-emerald-700 font-semibold border-b-2 border-emerald-700 pb-1'
                                : 'hover:text-emerald-700' }}">
                            {{ $m['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>

            {{-- MOBILE BUTTON --}}
            <button id="mobileBtn" class="md:hidden text-emerald-800 text-2xl">
                ☰
            </button>

        </div>
    </div>

    {{-- MOBILE MENU --}}
    <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-200">
        <ul class="px-6 py-4 space-y-3 text-sm font-medium">
            @foreach($menu as $m)
                <li>
                    <a href="{{ route($m['route']) }}"
                       class="block py-2
                       {{ request()->routeIs($m['route'])
                            ? 'text-emerald-700 font-semibold'
                            : 'text-gray-700 hover:text-emerald-700' }}">
                        {{ $m['label'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</nav>

<!-- ================= CONTENT ================= -->
<main class="max-w-7xl mx-auto px-6 py-12 min-h-[70vh]">
    @yield('content')
</main>

<!-- ================= FOOTER ================= -->
<footer class="bg-white border-t border-emerald-700">
    <div class="max-w-7xl mx-auto px-6 py-10 text-sm text-gray-600
                flex flex-col md:flex-row justify-between items-center gap-4">

        <p class="font-medium text-emerald-800">
            © {{ date('Y') }} Jalur Kilat
        </p>

        <p class="text-xs text-gray-500">
            Portal Budaya, Event & Destinasi Kuantan Singingi
        </p>

        <p class="text-xs text-gray-400">
            Built for academic purpose only
        </p>
    </div>
</footer>

{{-- MOBILE MENU SCRIPT --}}
<script>
    document.getElementById('mobileBtn').addEventListener('click', function () {
        document.getElementById('mobileMenu').classList.toggle('hidden');
    });
</script>

</body>
</html>
