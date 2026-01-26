<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Destinasi;
use App\Models\Artikel;
use App\Models\Kontak;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalEvent' => Event::count(),
            'totalDestinasi' => Destinasi::count(),
            'totalArtikel' => Artikel::count(),
            'totalKontak' => Kontak::count(),
            'kontakTerbaru' => Kontak::latest()->take(3)->get(),
        ]);
    }
}
