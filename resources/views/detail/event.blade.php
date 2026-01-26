@extends('layouts.app')

@section('content')
<section class="max-w-4xl mx-auto p-6">
    <h1 class="text-3xl font-bold mb-4">
        {{ $event->nama_event }}
    </h1>

    <p class="text-gray-600 mb-2">
        📍 {{ $event->lokasi }}
    </p>

    <p class="text-gray-600 mb-4">
        📅 {{ $event->tanggal }}
    </p>

    @if ($event->gambar)
        <img src="{{ asset('storage/' . $event->gambar) }}"
             class="rounded mb-6 w-full h-64 object-cover">
    @endif

    <p class="text-gray-700 leading-relaxed">
        {{ $event->deskripsi }}
    </p>
</section>
@endsection
