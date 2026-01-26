@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-2">
    Dashboard Admin
</h1>

<p class="text-gray-600 mb-8">
    Selamat datang di Sistem Admin Jalur Kilat
</p>

{{-- ================= RINGKASAN DATA ================= --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">

    <div class="bg-white p-5 rounded-xl shadow">
        <p class="text-sm text-gray-500">Total Event</p>
        <h3 class="text-3xl font-bold text-blue-600">
            {{ $totalEvent }}
        </h3>
    </div>

    <div class="bg-white p-5 rounded-xl shadow">
        <p class="text-sm text-gray-500">Total Destinasi</p>
        <h3 class="text-3xl font-bold text-green-600">
            {{ $totalDestinasi }}
        </h3>
    </div>

    <div class="bg-white p-5 rounded-xl shadow">
        <p class="text-sm text-gray-500">Total Artikel</p>
        <h3 class="text-3xl font-bold text-purple-600">
            {{ $totalArtikel }}
        </h3>
    </div>

    <div class="bg-white p-5 rounded-xl shadow">
        <p class="text-sm text-gray-500">Pesan Masuk</p>
        <h3 class="text-3xl font-bold text-red-600">
            {{ $totalKontak }}
        </h3>
    </div>

</div>

{{-- ================= QUICK ACTION ================= --}}
<div class="bg-white p-6 rounded-xl shadow mb-10">
    <h2 class="font-semibold mb-4">
        Aksi Cepat
    </h2>

    <div class="flex flex-wrap gap-4">
        <a href="{{ route('admin.event.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            + Tambah Event
        </a>

        <a href="{{ route('admin.destinasi.create') }}"
           class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
            + Tambah Destinasi
        </a>

        <a href="{{ route('admin.artikel.create') }}"
           class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">
            + Tambah Artikel
        </a>
    </div>
</div>

{{-- ================= PESAN TERBARU ================= --}}
<div class="bg-white p-6 rounded-xl shadow">
    <h2 class="font-semibold mb-4">
        Pesan Kontak Terbaru
    </h2>

    @forelse($kontakTerbaru as $k)
        <div class="border-b py-2">
            <p class="font-medium">{{ $k->nama }}</p>
            <p class="text-sm text-gray-500">
                {{ Str::limit($k->pesan, 60) }}
            </p>
        </div>
    @empty
        <p class="text-sm text-gray-500">
            Belum ada pesan masuk
        </p>
    @endforelse
</div>

@endsection
