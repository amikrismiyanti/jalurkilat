@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto">

    <!-- HEADER -->
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-emerald-800">
            Edit Event
        </h2>
        <p class="text-sm text-gray-500">
            Perbarui informasi event yang sudah ada
        </p>
    </div>

    <!-- FORM CARD -->
    <div class="bg-white rounded-2xl shadow p-6">

        <form action="{{ route('admin.event.update', $event->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf
            @method('PUT')

            <!-- NAMA EVENT -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Event
                </label>
                <input type="text"
                       name="nama_event"
                       value="{{ old('nama_event', $event->nama_event) }}"
                       required
                       class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-emerald-200">
            </div>

            <!-- TANGGAL -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Tanggal Event
                </label>
                <input type="date"
                       name="tanggal"
                       value="{{ old('tanggal', $event->tanggal) }}"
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
                       value="{{ old('lokasi', $event->lokasi) }}"
                       required
                       class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-emerald-200">
            </div>

            <!-- DESKRIPSI -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Deskripsi Event
                </label>
                <textarea name="deskripsi"
                          rows="4"
                          class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-emerald-200">{{ old('deskripsi', $event->deskripsi) }}</textarea>
            </div>

            <!-- GAMBAR -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Gambar Event
                </label>

                @if($event->gambar)
                    <div class="mb-3">
                        <p class="text-xs text-gray-500 mb-1">Gambar saat ini:</p>
                        <img src="{{ asset('storage/'.$event->gambar) }}"
                             class="w-32 rounded-lg shadow">
                    </div>
                @endif

                <input type="file"
                       name="gambar"
                       accept="image/*"
                       class="w-full border rounded-lg px-4 py-2 bg-white">

                <p class="text-xs text-gray-500 mt-1">
                    Upload gambar baru jika ingin mengganti
                </p>
            </div>

            <!-- BUTTON -->
            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('admin.event.index') }}"
                   class="px-5 py-2 rounded-lg border text-gray-600 hover:bg-gray-100">
                    Kembali
                </a>

                <button type="submit"
                        class="px-6 py-2 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 shadow">
                    Update Event
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
