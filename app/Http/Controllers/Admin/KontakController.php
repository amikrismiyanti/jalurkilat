<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kontak;

class KontakController extends Controller
{
    public function index()
    {
        return view('admin.kontak.index', [
            'pesan' => Kontak::latest()->get()
        ]);
    }

    public function destroy($id)
    {
        Kontak::findOrFail($id)->delete();
        return back();
    }
}
