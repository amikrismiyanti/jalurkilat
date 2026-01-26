@extends('layouts.app')

@section('content')

<section class="space-y-10">

    {{-- ================= HEADER ================= --}}
    <div>
        <h1 class="text-3xl font-bold text-emerald-800">
            Destinasi Wisata
        </h1>
        <div class="w-20 h-1 bg-amber-500 mt-2 rounded"></div>
        <p class="text-sm text-gray-600 mt-2">
            Keindahan alam dan wisata budaya Kuantan Singingi
        </p>
    </div>

    {{-- ================= SEARCH ================= --}}
    <form method="GET"
          class="bg-white rounded-2xl shadow-md border border-gray-100 p-6">

        <div class="flex flex-col sm:flex-row gap-4 items-end">

            {{-- INPUT SEARCH --}}
            <div class="w-full sm:w-72">
                <label class="text-sm font-medium text-gray-700 mb-1 block">
                    Cari Destinasi
                </label>

                <div class="relative">
                    <span class="absolute inset-y-0 left-4 flex items-center text-gray-400">
                        🔍
                    </span>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Nama destinasi atau lokasi..."
                        class="w-full pl-11 pr-4 py-3 text-sm border border-gray-300 rounded-xl
                               focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                    >
                </div>
            </div>

            {{-- BUTTON --}}
            <button
                type="submit"
                class="w-full sm:w-auto bg-emerald-700 text-white px-6 py-3 rounded-xl
                       text-sm font-medium hover:bg-emerald-800 transition"
            >
                Terapkan
            </button>

        </div>
    </form>

    {{-- ================= GRID DESTINASI ================= --}}
    @if($destinasi->isEmpty())
        <div class="text-center py-24 text-gray-500">
            <p class="text-xl font-medium">Destinasi belum tersedia</p>
            <p class="text-sm mt-2">
                Informasi wisata akan segera diperbarui
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

            @foreach ($destinasi as $d)
                <div class="bg-white rounded-2xl shadow hover:shadow-xl transition overflow-hidden border border-gray-100">

                    {{-- GAMBAR --}}
                    <div class="aspect-[4/3] overflow-hidden">
                        <img
                            src="{{ $d->gambar
                                ? asset('storage/' . $d->gambar)
                                : asset('images/default-destinasi.jpg') }}"
                            alt="{{ $d->nama_destinasi }}"
                            class="w-full h-full object-cover hover:scale-105 transition duration-300"
                        >
                    </div>

                    {{-- ISI --}}
                    <div class="p-6 space-y-2">
                        <h3 class="text-lg font-semibold text-gray-800">
                            {{ $d->nama_destinasi }}
                        </h3>

                        <p class="text-sm text-gray-500">
                            📍 {{ $d->alamat }}
                        </p>

                        @if(!empty($d->jam_buka))
                            <p class="text-sm text-gray-600">
                                ⏰ {{ $d->jam_buka }}
                            </p>
                        @endif

                        <a
                            href="{{ route('destinasi.detail', $d->id) }}"
                            class="inline-flex items-center mt-4 text-emerald-700 text-sm font-medium hover:text-emerald-900 transition"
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
            {{ $destinasi->withQueryString()->links() }}
        </div>
    @endif

</section>

@endsection
