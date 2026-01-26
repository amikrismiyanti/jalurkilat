@extends('layouts.app')

@section('content')

<div class="space-y-24">

    {{-- ================= HERO SECTION (SOFT VERSION) ================= --}}
<section class="relative bg-gradient-to-br from-emerald-700 to-emerald-800 text-white rounded-3xl px-10 py-12 md:px-14 md:py-14">

    <div class="max-w-3xl">
        <h1 class="text-3xl md:text-4xl font-bold leading-tight">
            Jelajahi Budaya & Alam <br class="hidden md:block">
            Kuantan Singingi
        </h1>

        <p class="text-emerald-100 mt-4 max-w-2xl">
            Temukan event budaya, destinasi alam, dan cerita lokal
            yang merepresentasikan kekayaan Kuansing.
        </p>

        <div class="mt-8 flex flex-wrap gap-4">
            <a href="#event"
               class="bg-white text-emerald-700 px-6 py-3 rounded-xl font-medium hover:bg-emerald-50 transition">
                🎉 Lihat Event
            </a>

            <a href="#destinasi"
               class="border border-white/70 px-6 py-3 rounded-xl text-white hover:bg-white hover:text-emerald-700 transition">
                🌿 Jelajahi Destinasi
            </a>
        </div>
    </div>

</section>

    {{-- ================= EVENT ================= --}}
    <section id="event">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-emerald-800">
                Event Budaya Terbaru
            </h2>
            <a href="/event" class="text-sm text-emerald-600 hover:underline">
                Lihat semua →
            </a>
        </div>

        @if($events->isEmpty())
            <p class="text-gray-500 italic">
                Belum ada event budaya yang tersedia.
            </p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($events as $e)
                    <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">

                        <div class="aspect-[4/3] bg-gray-100">
                            <img
                                src="{{ $e->gambar ? asset('storage/'.$e->gambar) : asset('images/default-event.jpg') }}"
                                alt="{{ $e->nama_event }}"
                                class="w-full h-full object-cover">
                        </div>

                        <div class="p-5">
                            <h4 class="text-lg font-semibold text-gray-800">
                                {{ $e->nama_event }}
                            </h4>

                            <p class="text-sm text-gray-600 mt-1">
                                📅 {{ $e->tanggal }}
                            </p>
                            <p class="text-sm text-gray-500">
                                📍 {{ $e->lokasi }}
                            </p>

                            <a href="{{ route('event.detail', $e->id) }}"
                               class="inline-block mt-4 text-sm text-emerald-600 font-medium hover:underline">
                                Lihat Detail →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ================= DESTINASI ================= --}}
    <section id="destinasi">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-emerald-800">
                Destinasi Alam & Budaya
            </h2>
            <a href="/destinasi" class="text-sm text-emerald-600 hover:underline">
                Jelajahi semua →
            </a>
        </div>

        @if($destinasi->isEmpty())
            <p class="text-gray-500 italic">
                Destinasi belum tersedia.
            </p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($destinasi as $d)
                    <div class="bg-white rounded-2xl shadow hover:shadow-md transition overflow-hidden">

                        <div class="aspect-square bg-gray-100">
                            <img
                                src="{{ $d->gambar ? asset('storage/'.$d->gambar) : asset('images/default-destinasi.jpg') }}"
                                alt="{{ $d->nama_destinasi }}"
                                class="w-full h-full object-cover">
                        </div>

                        <div class="p-4">
                            <h4 class="font-semibold text-gray-800">
                                {{ $d->nama_destinasi }}
                            </h4>
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $d->alamat }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- =====================================================
        ARTIKEL TERBARU
    ===================================================== --}}
    <section>
        <div class="flex justify-between items-end mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    Artikel Terbaru
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Informasi & cerita menarik seputar Kuantan Singingi
                </p>
            </div>

            <a href="{{ route('artikel') }}"
               class="text-sm font-medium text-emerald-700 hover:underline">
                Baca semua →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($artikel as $a)
                <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">

                    <img
                        src="{{ $a->gambar ? asset('storage/'.$a->gambar) : asset('images/default-artikel.jpg') }}"
                        alt="{{ $a->judul }}"
                        class="h-44 w-full object-cover"
                    >

                    <div class="p-6">
                        <h4 class="font-semibold text-gray-800 mb-2">
                            {{ $a->judul }}
                        </h4>

                        <p class="text-sm text-gray-600 mb-4">
                            {{ Str::limit(strip_tags($a->isi), 100) }}
                        </p>

                        <a href="{{ route('artikel.detail', $a->id) }}"
                           class="text-sm font-medium text-emerald-700 hover:underline">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

</div>

@endsection
