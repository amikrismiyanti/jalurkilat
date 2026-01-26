@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto">

    <h2 class="text-2xl font-bold text-emerald-800 mb-6">
        Edit Destinasi
    </h2>

    <div class="bg-white rounded-2xl shadow p-6">
        <form action="{{ route('admin.destinasi.update', $destinasi->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium mb-1">Nama Destinasi</label>
                <input type="text" name="nama_destinasi"
                       value="{{ $destinasi->nama_destinasi }}"
                       class="w-full border rounded-lg px-4 py-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Alamat</label>
                <input type="text" name="alamat"
                       value="{{ $destinasi->alamat }}"
                       class="w-full border rounded-lg px-4 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Jam Buka</label>
                <input type="text" name="jam_buka"
                       value="{{ $destinasi->jam_buka }}"
                       class="w-full border rounded-lg px-4 py-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Deskripsi</label>
                <textarea name="deskripsi"
                          rows="4"
                          class="w-full border rounded-lg px-4 py-2">{{ $destinasi->deskripsi }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Latitude</label>
                    <input type="text" name="latitude"
                           value="{{ $destinasi->latitude }}"
                           class="w-full border rounded-lg px-4 py-2">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Longitude</label>
                    <input type="text" name="longitude"
                           value="{{ $destinasi->longitude }}"
                           class="w-full border rounded-lg px-4 py-2">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Gambar</label>
                <input type="file" name="gambar"
                       class="w-full border rounded-lg px-4 py-2">

                @if($destinasi->gambar)
                    <img src="{{ asset('storage/'.$destinasi->gambar) }}"
                         class="mt-3 w-40 rounded-lg shadow">
                @endif
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('admin.destinasi.index') }}"
                   class="px-5 py-2 border rounded-lg">
                    Kembali
                </a>
                <button class="px-6 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700">
                    Update
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
