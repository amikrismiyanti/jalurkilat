@extends('layouts.app')

@section('content')

<section class="max-w-5xl mx-auto px-4 py-6">

    {{-- JUDUL --}}
    <div class="mb-10 text-center">
        <h1 class="text-3xl font-bold text-emerald-800">
            Tentang Jalur Kilat
        </h1>
        <div class="w-24 h-1 bg-amber-500 mt-3 mx-auto rounded"></div>
        <p class="text-sm text-gray-600 mt-3">
            Sistem Informasi Pariwisata dan Budaya Kuantan Singingi
        </p>
    </div>

    {{-- KONTEN --}}
    <div class="bg-white p-8 rounded-xl shadow-md border border-gray-100 space-y-6 text-gray-700 leading-relaxed">

        <p>
            <strong class="text-emerald-700">Jalur Kilat</strong> merupakan sebuah
            sistem informasi pariwisata dan budaya yang dikembangkan
            untuk memperkenalkan berbagai
            <span class="font-medium text-emerald-700">
                event, destinasi wisata, serta kekayaan budaya
                Kabupaten Kuantan Singingi
            </span>
            kepada masyarakat luas.
        </p>

        <p>
            Kabupaten Kuantan Singingi, yang dikenal dengan sebutan
            <em class="font-medium">Negeri Jalur</em>, memiliki kekayaan
            budaya dan tradisi yang masih terjaga hingga saat ini.
            Salah satu warisan budaya yang terkenal adalah
            <strong>Pacu Jalur</strong>, selain berbagai kesenian daerah,
            adat istiadat, serta kearifan lokal masyarakatnya.
        </p>

        <p>
            Melalui platform <strong class="text-emerald-700">Jalur Kilat</strong>,
            diharapkan masyarakat dapat dengan mudah memperoleh
            informasi yang <span class="font-medium">edukatif, informatif,
            dan terpercaya</span>. Selain itu, sistem ini juga diharapkan
            mampu mendukung pelestarian budaya serta pengembangan
            sektor pariwisata daerah secara berkelanjutan.
        </p>

    </div>

</section>

@endsection
