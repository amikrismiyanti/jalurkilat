@extends('layouts.app')

@section('content')

<section class="max-w-6xl mx-auto px-4 py-6">

    {{-- JUDUL --}}
    <div class="mb-10 text-center">
        <h1 class="text-3xl font-bold text-emerald-800">
            Kontak Kami
        </h1>
        <div class="w-24 h-1 bg-amber-500 mt-3 mx-auto rounded"></div>
        <p class="text-sm text-gray-600 mt-3">
            Sampaikan saran, pertanyaan, atau kerja sama terkait budaya Kuantan Singingi
        </p>
    </div>

    {{-- GRID --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">

        {{-- KIRI : INFO + MAP --}}
        <div class="space-y-6">

            {{-- INFO KONTAK --}}
            <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
                <h3 class="text-lg font-semibold text-emerald-800 mb-4">
                    Info Kontak
                </h3>

                <ul class="space-y-3 text-gray-700 text-sm">
                    <li class="flex items-start gap-3">
                        📍
                        <span>
                            Taluk Kuantan, Kabupaten Kuantan Singingi
                        </span>
                    </li>
                    <li class="flex items-start gap-3">
                        📧
                        <span>
                            support@jalurkilat.com
                        </span>
                    </li>
                    <li class="flex items-start gap-3">
                        📱
                        <span>
                            Instagram: <strong>@jalurkilat</strong>
                        </span>
                    </li>
                    <li class="flex items-start gap-3">
                        🕘
                        <span>
                            Jam Respons: 09.00 – 17.00 WIB
                        </span>
                    </li>
                </ul>
            </div>

            {{-- GOOGLE MAPS --}}
            <div class="bg-white rounded-xl shadow border border-gray-100 overflow-hidden">
                <iframe
                    class="w-full h-72"
                    frameborder="0"
                    scrolling="no"
                    marginheight="0"
                    marginwidth="0"
                    src="https://www.google.com/maps?q=Taluk+Kuantan,+Kuantan+Singingi&output=embed"
                    allowfullscreen
                    loading="lazy">
                </iframe>
            </div>

        </div>

        {{-- KANAN : FORM --}}
        <div class="bg-white p-8 rounded-xl shadow border border-gray-100">

            @if(session('success'))
                <div class="mb-4 bg-emerald-100 text-emerald-800 p-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('kontak.store') }}" method="POST" class="space-y-5">
                @csrf

                {{-- NAMA --}}
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">
                        Nama
                    </label>
                    <input
                        type="text"
                        name="nama"
                        placeholder="Nama lengkap"
                        class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-emerald-600 focus:outline-none"
                        required
                    >
                </div>

                {{-- EMAIL --}}
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">
                        Email
                    </label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Alamat email"
                        class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-emerald-600 focus:outline-none"
                        required
                    >
                </div>

                {{-- PESAN --}}
                <div>
                    <label class="text-sm font-medium text-gray-700 block mb-1">
                        Pesan
                    </label>
                    <textarea
                        name="pesan"
                        rows="5"
                        placeholder="Tuliskan pesan Anda..."
                        class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-emerald-600 focus:outline-none"
                        required
                    ></textarea>
                </div>

                {{-- BUTTON --}}
                <div class="pt-2">
                    <button
                        type="submit"
                        class="bg-emerald-700 text-white px-6 py-3 rounded-lg hover:bg-emerald-800 transition font-medium w-full"
                    >
                        Kirim Pesan
                    </button>
                </div>
            </form>

        </div>

    </div>

</section>

@endsection
