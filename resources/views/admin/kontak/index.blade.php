@extends('layouts.admin')

@section('content')
<h2 class="text-xl font-bold mb-4">Pesan Masuk</h2>

<table class="w-full border">
    <tr class="bg-gray-100">
        <th class="border p-2">Nama</th>
        <th class="border p-2">Email</th>
        <th class="border p-2">Pesan</th>
        <th class="border p-2">Aksi</th>
    </tr>

    @foreach($pesan as $p)
    <tr>
        <td class="border p-2">{{ $p->nama }}</td>
        <td class="border p-2">{{ $p->email }}</td>
        <td class="border p-2">{{ $p->pesan }}</td>
        <td class="border p-2">
            <form action="{{ route('admin.kontak.destroy', $p->id) }}"
                  method="POST">
                @csrf
                @method('DELETE')
                <button class="text-red-600">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
