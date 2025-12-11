<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Pastikan ini ada

class EventMitraController extends Controller
{
    // DAFTAR EVENT SAYA
    public function index(Request $request)
    {
        $filterableColumns = ['status'];
        $searchableColumns = ['nama_event', 'lokasi'];

        $events = Event::where('user_id', Auth::id()) // Gunakan Auth::id()
            ->filter($request, $filterableColumns, $searchableColumns)
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('pages.mitra.events.index', compact('events'));
    }

    // FORM TAMBAH
    public function create()
    {
        return view('pages.mitra.events.create');
    }

    // PROSES SIMPAN
    public function store(Request $request)
    {
        $request->validate([
            'nama_event' => 'required|string|max:255',
            'tanggal'    => 'required|date',
            'lokasi'     => 'required|string',
            'deskripsi'  => 'required|string',
        ]);

        Event::create([
            'user_id'    => Auth::id(), // Gunakan Auth::id()
            'nama_event' => $request->nama_event,
            'tanggal'    => $request->tanggal,
            'lokasi'     => $request->lokasi,
            'deskripsi'  => $request->deskripsi,
            'kategori'   => 'umum',
            'status'     => 'pending',
        ]);

        return redirect()->route('mitra.events.index')->with('success', 'Event berhasil diajukan!');
    }

    /**
     * Menampilkan form edit event.
     */
    public function edit($id)
    {
        // 1. Cari event berdasarkan ID
        $event = Event::findOrFail($id);

        // 2. (KEAMANAN) Pastikan event ini milik Mitra yang sedang login
        // PERBAIKAN: Gunakan Auth::id() agar konsisten dan bebas error
        if ($event->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengedit event ini.');
        }

        // 3. Tampilkan view edit
        return view('pages.mitra.events.edit', compact('event'));
    }

    /**
     * Menyimpan perubahan edit ke database.
     */
    public function update(Request $request, $id)
    {
        // 1. Cari event & Validasi Kepemilikan
        $event = Event::findOrFail($id);
        
        // PERBAIKAN: Gunakan Auth::id()
        if ($event->user_id !== Auth::id()) {
            abort(403);
        }

        // 2. Validasi Input
        $request->validate([
            'nama_event' => 'required|string|max:255',
            'tanggal'    => 'required|date',
            'lokasi'     => 'required|string|max:255',
            'deskripsi'  => 'required|string',
        ]);

        // 3. Update Data
        $event->update([
            'nama_event' => $request->nama_event,
            'tanggal'    => $request->tanggal,
            'lokasi'     => $request->lokasi,
            'deskripsi'  => $request->deskripsi,
            'status'     => 'pending', // Reset ke pending
        ]);

        // 4. Redirect
        return redirect()->route('mitra.events.index')->with('success', 'Event berhasil diperbarui!');
    }

    // HAPUS EVENT
    public function destroy($id)
    {
        // Gunakan Auth::id()
        $event = Event::where('user_id', Auth::id())->findOrFail($id);
        $event->delete();
        
        return back()->with('success', 'Event berhasil dihapus.');
    }
}