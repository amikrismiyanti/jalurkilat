@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-emerald-800">
                Data Destinasi
            </h2>
            <p class="text-sm text-gray-500">
                Kelola destinasi wisata Jalur Kilat
            </p>
        </div>

        <a href="{{ route('admin.destinasi.create') }}"
           class="bg-emerald-600 text-white px-5 py-2 rounded-lg hover:bg-emerald-700 shadow">
            + Tambah Destinasi
        </a>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-4 text-left">Nama</th>
                    <th class="p-4 text-left">Alamat</th>
                    <th class="p-4 text-left">Jam Buka</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($destinasi as $d)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-4 font-medium">
                        {{ $d->nama_destinasi }}
                    </td>
                    <td class="p-4">
                        {{ $d->alamat ?? '-' }}
                    </td>
                    <td class="p-4">
                        {{ $d->jam_buka ?? '-' }}
                    </td>
                    <td class="p-4 text-center space-x-2">
                        <a href="{{ route('admin.destinasi.edit', $d->id) }}"
                           class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                            Edit
                        </a>

                        <form action="{{ route('admin.destinasi.destroy', $d->id) }}"
                              method="POST"
                              class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus destinasi ini?')"
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-6 text-center text-gray-500">
                        Belum ada data destinasi
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
