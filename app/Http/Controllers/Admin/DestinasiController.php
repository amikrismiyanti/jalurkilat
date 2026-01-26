<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Destinasi;
use Illuminate\Support\Facades\Storage;

class DestinasiController extends Controller
{
    /**
     * TAMPILKAN SEMUA DESTINASI
     */
    public function index()
    {
        return view('admin.destinasi.index', [
            'destinasi' => Destinasi::all()
        ]);
    }

    /**
     * FORM TAMBAH DESTINASI
     */
    public function create()
    {
        return view('admin.destinasi.create');
    }

    /**
     * SIMPAN DESTINASI BARU
     */
   public function store(Request $r)
{
    $data = $r->validate([
        'nama_destinasi' => 'required',
        'alamat' => 'nullable',
        'jam_buka' => 'nullable',
        'deskripsi' => 'nullable',
        'latitude' => 'nullable|numeric',
        'longitude' => 'nullable|numeric',
        'gambar' => 'nullable|image'
    ]);

    if ($r->hasFile('gambar')) {
        $data['gambar'] = $r->file('gambar')->store('destinasi', 'public');
    }

    Destinasi::create($data);

    return redirect()->route('admin.destinasi.index')
        ->with('success', 'Destinasi berhasil ditambahkan');
}

public function edit($id)
{
    $destinasi = Destinasi::findOrFail($id);
    return view('admin.destinasi.edit', compact('destinasi'));
}

    /**
     * UPDATE DESTINASI
     */
   public function update(Request $r, Destinasi $destinasi)
{
    $data = $r->validate([
        'nama_destinasi' => 'required',
        'alamat' => 'nullable',
        'jam_buka' => 'nullable',
        'deskripsi' => 'nullable',
        'latitude' => 'nullable|numeric',
        'longitude' => 'nullable|numeric',
        'gambar' => 'nullable|image'
    ]);

    if ($r->hasFile('gambar')) {
        if ($destinasi->gambar) {
            Storage::disk('public')->delete($destinasi->gambar);
        }
        $data['gambar'] = $r->file('gambar')->store('destinasi', 'public');
    }

    $destinasi->update($data);

    return redirect()->route('admin.destinasi.index')
        ->with('success', 'Destinasi berhasil diupdate');
}

    /**
     * HAPUS DESTINASI
     */
    public function destroy(Destinasi $destinasi)
    {
        if ($destinasi->gambar) {
            Storage::disk('public')->delete($destinasi->gambar);
        }

        $destinasi->delete();

        return back()->with('success', 'Destinasi berhasil dihapus');
    }
}
