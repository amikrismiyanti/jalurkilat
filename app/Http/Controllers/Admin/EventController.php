<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        return view('admin.event.index', [
            'events' => Event::all()
        ]);
    }

    public function create()
    {
        return view('admin.event.create');
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);
        return view('admin.event.edit', compact('event'));
    }

 public function store(Request $request)
{
    $data = $request->validate([
        'nama_event' => 'required',
        'tanggal'    => 'required|date',
        'lokasi'     => 'required',
        'deskripsi'  => 'nullable',
        'gambar'     => 'image|nullable|max:2048',
    ]);

    if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')->store('event', 'public');
    }

    Event::create($data);

    return redirect()->route('admin.event.index');
}


    public function update(Request $request, Event $event)
    {
        $data = $request->validate([
            'nama_event' => 'required',
            'lokasi' => 'required',
            'gambar' => 'image|nullable|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            if ($event->gambar) {
                Storage::disk('public')->delete($event->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('event', 'public');
        }

        $event->update($data);
        return redirect()->route('admin.event.index');
    }

    public function destroy(Event $event)
{
    // hapus gambar jika ada
    if ($event->gambar) {
        Storage::disk('public')->delete($event->gambar);
    }

    $event->delete();

    return redirect()->route('admin.event.index')
        ->with('success', 'Event berhasil dihapus');
}

}
