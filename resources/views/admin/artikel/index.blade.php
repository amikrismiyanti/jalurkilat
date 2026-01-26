@extends('layouts.admin')

@section('content')
<div class="max-w-6xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-indigo-800">
                Data Artikel
            </h2>
            <p class="text-sm text-gray-500">
                Kelola artikel budaya & informasi Jalur Kilat
            </p>
        </div>

        <a href="{{ route('admin.artikel.create') }}"
           class="bg-indigo-600 text-white px-5 py-2 rounded-lg hover:bg-indigo-700 shadow">
            + Tambah Artikel
        </a>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="p-4 text-left">Judul</th>
                    <th class="p-4 text-left">Tanggal</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($artikel as $a)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-4 font-medium">
                        {{ $a->judul }}
                    </td>

                    <td class="p-4">
                        {{ $a->created_at->translatedFormat('d F Y') }}
                    </td>

                    <td class="p-4 text-center space-x-2">
                        <a href="{{ route('admin.artikel.edit', $a->id) }}"
                           class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                            Edit
                        </a>

                        <form action="{{ route('admin.artikel.destroy', $a->id) }}"
                              method="POST"
                              class="inline">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus artikel ini?')"
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="p-6 text-center text-gray-500">
                        Belum ada artikel
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
