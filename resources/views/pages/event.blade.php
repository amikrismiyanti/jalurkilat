@extends('layouts.app')

@section('content')

<section class="space-y-10">

    {{-- ================= HEADER ================= --}}
    <div>
        <h1 class="text-3xl font-bold text-emerald-800">
            Daftar Event
        </h1>
        <div class="w-20 h-1 bg-amber-500 mt-2 rounded"></div>
        <p class="text-sm text-gray-600 mt-2">
            Agenda budaya dan kegiatan masyarakat Kuantan Singingi
        </p>
    </div>

  {{-- ================= FILTER & SEARCH ================= --}}
<form method="GET"
      class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 flex flex-col md:flex-row gap-4 md:items-end">

    {{-- SEARCH --}}
    <div class="flex-1">
        <label class="text-sm font-medium text-gray-700 mb-1 block">
            Cari Event
        </label>
        <div class="relative">
            <span class="absolute inset-y-0 left-4 flex items-center text-gray-400">
                🔍
            </span>
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Nama event atau kata kunci..."
                class="w-full pl-11 pr-4 py-3 text-sm border border-gray-300 rounded-xl
                       focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
            >
        </div>
    </div>

    {{-- FILTER LOKASI --}}
    <div class="w-full md:w-56">
        <label class="text-sm font-medium text-gray-700 mb-1 block">
            Lokasi
        </label>
        <select
            name="lokasi"
            class="w-full py-3 px-4 text-sm border border-gray-300 rounded-xl
                   focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
        >
            <option value="">Semua Lokasi</option>
            @foreach($lokasiList ?? [] as $lok)
                <option value="{{ $lok }}" {{ request('lokasi') == $lok ? 'selected' : '' }}>
                    {{ $lok }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- BUTTON --}}
    <div class="w-full md:w-auto">
        <button
            type="submit"
            class="w-full md:w-auto bg-emerald-700 text-white px-8 py-3 rounded-xl
                   font-medium hover:bg-emerald-800 transition shadow"
        >
            Terapkan
        </button>
    </div>

</form>


    {{-- ================= GRID EVENT ================= --}}
    @if($events->isEmpty())
        <div class="text-center py-24 text-gray-500">
            <p class="text-xl font-medium">Belum ada event</p>
            <p class="text-sm mt-2">
                Agenda budaya akan segera diperbarui
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

            @foreach ($events as $e)
                @php
                    $tanggal = \Carbon\Carbon::parse($e->tanggal);
                    $isUpcoming = $tanggal->isFuture();
                @endphp

                <div class="bg-white rounded-2xl shadow hover:shadow-xl transition overflow-hidden border border-gray-100 relative">

                    {{-- STATUS --}}
                    <span class="absolute top-4 left-4 text-xs px-3 py-1 rounded-full
                        {{ $isUpcoming ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-200 text-gray-600' }}">
                        {{ $isUpcoming ? 'Akan Datang' : 'Selesai' }}
                    </span>

                    {{-- GAMBAR --}}
                    <div class="aspect-[4/3] overflow-hidden">
                        <img
                            src="{{ $e->gambar
                                ? asset('storage/' . $e->gambar)
                                : asset('images/default-event.jpg') }}"
                            alt="{{ $e->nama_event }}"
                            class="w-full h-full object-cover hover:scale-105 transition duration-300"
                        >
                    </div>

                    {{-- ISI --}}
                    <div class="p-6 space-y-2">
                        <h3 class="text-lg font-semibold text-gray-800">
                            {{ $e->nama_event }}
                        </h3>

                        <p class="text-sm text-gray-600">
                            📅 {{ $tanggal->translatedFormat('d F Y') }}
                        </p>

                        <p class="text-sm text-gray-500">
                            📍 {{ $e->lokasi }}
                        </p>

                        <a
                            href="{{ route('event.detail', $e->id) }}"
                            class="inline-flex items-center mt-4 bg-emerald-700 text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-emerald-800 transition"
                        >
                            Lihat Detail
                            <span class="ml-1">→</span>
                        </a>
                    </div>
                </div>
            @endforeach

        </div>

        {{-- ================= PAGINATION ================= --}}
        <div class="pt-10">
            {{ $events->withQueryString()->links() }}
        </div>
    @endif

</section>

@endsection
