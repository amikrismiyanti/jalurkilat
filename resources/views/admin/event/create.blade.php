@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto">

    <!-- HEADER -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-emerald-800">
            Tambah Event Budaya
        </h2>
        <p class="text-sm text-gray-500">
            Lengkapi informasi event yang akan ditampilkan ke pengguna
        </p>
    </div>

    <!-- FORM -->
    <div class="bg-white rounded-2xl shadow p-6">

        <form action="{{ route('admin.event.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf

            <!-- NAMA EVENT -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Event
                </label>
                <input type="text"
                       name="nama_event"
                       required
                       placeholder="Contoh: Festival Budaya Nusantara"
                       class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-emerald-200">
            </div>

            <!-- TANGGAL -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Tanggal Event
                </label>
                <input type="date"
                       name="tanggal"
                       required
                       class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-emerald-200">
            </div>

            <!-- LOKASI -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Lokasi
                </label>
                <input type="text"
                       name="lokasi"
                       required
                       placeholder="Contoh: Alun-Alun Kota"
                       class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-emerald-200">
            </div>

            <!-- DESKRIPSI -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Deskripsi Event
                </label>
                <textarea name="deskripsi"
                          rows="4"
                          placeholder="Deskripsi singkat tentang event"
                          class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-emerald-200"></textarea>
            </div>

            <!-- GAMBAR -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Gambar Event
                </label>
                <input type="file"
                       name="gambar"
                       accept="image/*"
                       class="w-full border rounded-lg px-4 py-2 bg-white">
                <p class="text-xs text-gray-500 mt-1">
                    Format JPG / PNG, maksimal 2MB
                </p>
            </div>

            <!-- TOMBOL -->
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('admin.event.index') }}"
                   class="px-5 py-2 rounded-lg border text-gray-600 hover:bg-gray-100">
                    Batal
                </a>

                <button type="submit"
                        class="px-6 py-2 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 shadow">
                    Simpan Event
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
