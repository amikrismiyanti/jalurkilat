@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-emerald-800">
            Data Event Budaya
        </h2>

        <a href="{{ route('admin.event.create') }}"
           class="bg-emerald-600 text-white px-5 py-2 rounded-lg shadow hover:bg-emerald-700 transition">
            + Tambah Event
        </a>
    </div>

    <!-- LIST EVENT -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @forelse($events as $e)
            <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">

                <!-- GAMBAR -->
                <div class="h-44 bg-gray-100 overflow-hidden">
                    <img
                        src="{{ $e->gambar
                            ? asset('storage/' . $e->gambar)
                            : asset('images/default-event.jpg') }}"
                        alt="{{ $e->nama_event }}"
                        class="w-full h-full object-cover">
                </div>

                <!-- ISI -->
                <div class="p-5">
                    <h3 class="text-lg font-semibold text-emerald-800 mb-1">
                        {{ $e->nama_event }}
                    </h3>

                    <p class="text-sm text-gray-600 mb-4">
                        📍 {{ $e->lokasi ?? 'Lokasi belum diisi' }}
                    </p>

                    <!-- AKSI -->
                    <div class="flex items-center justify-between">
                        <a href="{{ route('admin.event.edit', $e->id) }}"
                           class="text-sm text-blue-600 hover:underline">
                            ✏️ Edit
                        </a>

                        <form action="{{ route('admin.event.destroy', $e->id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus event ini?')">
                            @csrf
                            @method('DELETE')

                            <button
                                class="text-sm text-red-600 hover:underline">
                                🗑 Hapus
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        @empty
            <p class="text-gray-500 col-span-full text-center">
                Belum ada data event.
            </p>
        @endforelse

    </div>
</div>
@endsection
