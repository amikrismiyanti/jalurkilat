@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto">

    <h2 class="text-2xl font-bold mb-6 text-indigo-800">
        Tambah Destinasi
    </h2>

    <div class="bg-white rounded-xl shadow p-6">
        <form action="{{ route('admin.destinasi.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium">Nama Destinasi</label>
                <input type="text" name="nama_destinasi"
                       class="w-full border rounded px-3 py-2" required>
            </div>

            <div>
                <label class="block font-medium">Alamat</label>
                <input type="text" name="alamat"
                       class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block font-medium">Jam Buka</label>
                <input type="text" name="jam_buka"
                       class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block font-medium">Deskripsi</label>
                <textarea name="deskripsi"
                          class="w-full border rounded px-3 py-2"
                          rows="4"></textarea>
            </div>

            <div>
                <label class="block font-medium">Latitude</label>
                <input type="text" name="latitude"
                       class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block font-medium">Longitude</label>
                <input type="text" name="longitude"
                       class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block font-medium">Gambar</label>
                <input type="file" name="gambar"
                       class="w-full border rounded px-3 py-2">
            </div>

            <div class="flex justify-end gap-2 pt-4">
                <a href="{{ route('admin.destinasi.index') }}"
                   class="px-4 py-2 border rounded">
                    Kembali
                </a>

                <button class="bg-indigo-600 text-white px-5 py-2 rounded">
                    Simpan
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
