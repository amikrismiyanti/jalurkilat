@extends('layouts.app')

@section('content')
<section class="max-w-4xl mx-auto p-6">
    <h1 class="text-3xl font-bold mb-2">
        {{ $artikel->judul }}
    </h1>

    <p class="text-gray-500 mb-6">
        {{ $artikel->tanggal }}
    </p>

    @if ($artikel->gambar)
        <img src="{{ asset('storage/' . $artikel->gambar) }}"
             class="rounded mb-6 w-full h-64 object-cover">
    @endif
    <article class="text-gray-700 leading-relaxed">
        {{ $artikel->isi }}
    </article>
</section>
@endsection
