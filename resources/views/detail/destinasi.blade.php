@extends('layouts.app')

@section('content')
<section class="max-w-4xl mx-auto p-6">

    <h1 class="text-3xl font-bold mb-4">
        {{ $destinasi->nama_destinasi }}
    </h1>

    <p class="text-gray-600 mb-2">
        📍 {{ $destinasi->alamat ?? '-' }}
    </p>

    <p class="text-gray-600 mb-4">
        ⏰ {{ $destinasi->jam_buka ?? '-' }}
    </p>

    @if ($destinasi->gambar)
        <img src="{{ asset('storage/' . $destinasi->gambar) }}"
             class="rounded mb-6 w-full h-64 object-cover">
    @endif

    <p class="text-gray-700 leading-relaxed mb-6">
        {{ $destinasi->deskripsi }}
    </p>

    {{-- GOOGLE MAPS --}}
    @if (!empty($destinasi->latitude) && !empty($destinasi->longitude))
        <iframe
            class="w-full h-[300px] rounded-lg"
            style="border:0"
            loading="lazy"
            allowfullscreen
            src="https://www.google.com/maps?q={{ $destinasi->latitude }},{{ $destinasi->longitude }}&hl=id&z=15&output=embed">
        </iframe>
    @else
        <p class="text-gray-500 italic">
            Lokasi belum tersedia
        </p>
    @endif

</section>
@endsection
