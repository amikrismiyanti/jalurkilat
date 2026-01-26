<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Destinasi;
use App\Models\Artikel;
use App\Models\Kontak;
use Illuminate\Http\Request;


class FrontendController extends Controller
{
    public function home()
{
    return view('pages.home', [
        'events' => Event::latest()->take(3)->get(),
        'destinasi' => Destinasi::latest()->take(5)->get(),
        'artikel' => Artikel::latest()->take(2)->get(),
    ]);
}

public function event(Request $request)
{
    $query = Event::query();

    // SEARCH NAMA EVENT
    if ($request->filled('search')) {
        $query->where('nama_event', 'like', '%' . $request->search . '%');
    }

    // FILTER LOKASI
    if ($request->filled('lokasi')) {
        $query->where('lokasi', $request->lokasi);
    }

    // URUTKAN EVENT TERDEKAT
    $events = $query->orderBy('tanggal', 'asc')->paginate(9);

    // LIST LOKASI UNTUK DROPDOWN
    $lokasiList = Event::select('lokasi')
        ->whereNotNull('lokasi')
        ->distinct()
        ->pluck('lokasi');

    return view('pages.event', compact('events', 'lokasiList'));
}


public function destinasi(Request $request)
{
    $query = Destinasi::query();

    // SEARCH DESTINASI
    if ($request->filled('search')) {
        $query->where('nama_destinasi', 'like', '%' . $request->search . '%')
              ->orWhere('alamat', 'like', '%' . $request->search . '%');
    }

    $destinasi = $query->latest()->paginate(9);

    return view('pages.destinasi', compact('destinasi'));
}

public function artikel(Request $request)
{
    $query = Artikel::query();

    // SEARCH JUDUL / ISI
    if ($request->filled('search')) {
        $query->where('judul', 'like', '%' . $request->search . '%')
              ->orWhere('isi', 'like', '%' . $request->search . '%');
    }

    $artikel = $query->latest()->paginate(9);

    return view('pages.artikel', compact('artikel'));
}


public function tentang()
{
    return view('pages.tentang');
}

public function eventDetail($id)
{
    return view('detail.event', [
        'event' => Event::findOrFail($id)
    ]);
}


public function destinasiDetail($id)
{
    $destinasi = Destinasi::findOrFail($id);

    return view('detail.destinasi', compact('destinasi'));
}
public function artikelDetail($id)
{
    return view('detail.artikel', [
        'artikel' => Artikel::findOrFail($id)
    ]);
}

public function kontak()
{
    return view('pages.kontak');
}

public function kontakStore(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'email' => 'required|email',
        'pesan' => 'required',
    ]);

    Kontak::create($request->all());

    return back()->with('success', 'Pesan berhasil dikirim');
}
}
