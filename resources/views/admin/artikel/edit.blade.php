@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto">

    <!-- HEADER -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-indigo-800">
            Edit Artikel
        </h2>
        <p class="text-sm text-gray-500">
            Perbarui artikel budaya & informasi Jalur Kilat
        </p>
    </div>

    <!-- FORM -->
    <div class="bg-white shadow rounded-2xl p-6">
        <form action="{{ route('admin.artikel.update', $artikel->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf
            @method('PUT')

            <!-- JUDUL -->
            <div>
                <label class="block font-medium mb-1">
                    Judul Artikel
                </label>
                <input type="text"
                       name="judul"
                       value="{{ old('judul', $artikel->judul) }}"
                       class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200"
                       required>
            </div>

            <!-- ISI -->
            <div>
                <label class="block font-medium mb-1">
                    Isi Artikel
                </label>
                <textarea name="isi"
                          rows="6"
                          class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200"
                          required>{{ old('isi', $artikel->isi) }}</textarea>
            </div>

            <!-- TANGGAL -->
            <div>
                <label class="block font-medium mb-1">
                    Tanggal
                </label>
                <input type="date"
                       name="tanggal"
                       value="{{ old('tanggal', $artikel->tanggal) }}"
                       class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200"
                       required>
            </div>

            <!-- GAMBAR -->
            <div>
                <label class="block font-medium mb-1">
                    Gambar Artikel
                </label>
                <input type="file"
                       name="gambar"
                       class="w-full border rounded-lg px-3 py-2">

                @if($artikel->gambar)
                    <div class="mt-3">
                        <p class="text-sm text-gray-500 mb-1">
                            Gambar saat ini:
                        </p>
                        <img src="{{ asset('storage/'.$artikel->gambar) }}"
                             class="w-40 rounded-lg shadow">
                    </div>
                @endif
            </div>

            <!-- ACTION -->
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('admin.artikel.index') }}"
                   class="px-4 py-2 border rounded-lg hover:bg-gray-100">
                    Kembali
                </a>

                <button type="submit"
                        class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 shadow">
                    Update Artikel
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
