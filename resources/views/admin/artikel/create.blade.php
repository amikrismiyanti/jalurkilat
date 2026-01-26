@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto">

    <!-- HEADER -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-indigo-800">
            Tambah Artikel
        </h2>
        <p class="text-sm text-gray-500">
            Tambahkan artikel budaya & informasi Jalur Kilat
        </p>
    </div>

    <!-- FORM -->
    <div class="bg-white rounded-2xl shadow p-6">
        <form action="{{ route('admin.artikel.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf

            <!-- JUDUL -->
            <div>
                <label class="block font-medium mb-1">
                    Judul Artikel
                </label>
                <input type="text" name="judul"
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
                          required></textarea>
            </div>

            <!-- TANGGAL -->
            <div>
                <label class="block font-medium mb-1">
                    Tanggal
                </label>
                <input type="date" name="tanggal"
                       class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200"
                       required>
            </div>

            <!-- GAMBAR -->
            <div>
                <label class="block font-medium mb-1">
                    Gambar Artikel
                </label>
                <input type="file" name="gambar"
                       class="w-full border rounded-lg px-3 py-2">
                <p class="text-xs text-gray-500 mt-1">
                    Format: JPG, PNG • Max 2MB
                </p>
            </div>

            <!-- ACTION -->
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('admin.artikel.index') }}"
                   class="px-4 py-2 border rounded-lg hover:bg-gray-100">
                    Kembali
                </a>

                <button type="submit"
                        class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 shadow">
                    Simpan Artikel
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
