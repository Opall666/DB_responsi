<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    /**
     * Display a listing of the resource dengan Search & Filter
     */
    public function index(Request $request)
    {
        // Query dasar dengan eager loading
        $query = Event::with('category');

        // 1. SEARCH: Filter berdasarkan judul
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('title', 'LIKE', "%{$search}%");
        }

        // 2. FILTER KATEGORI
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // 3. FILTER STATUS (Upcoming / Past / All)
        if ($request->filled('status')) {
            if ($request->status === 'upcoming') {
                $query->where('date', '>=', now());
            } elseif ($request->status === 'past') {
                $query->where('date', '<', now());
            }
        }

        // Eksekusi query dengan pagination
        $events = $query->latest()->paginate(10)->withQueryString();

        // Ambil semua kategori untuk dropdown filter
        $categories = Category::all();

        return view('admin.events.index', compact('events', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     * CREATE - Menampilkan form tambah event
     */
    public function create()
    {
        // Ambil semua kategori untuk dropdown
        $categories = Category::all();
        
        return view('admin.events.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     * CREATE - Menyimpan data event baru
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:1',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle upload poster (opsional)
        if ($request->hasFile('poster')) {
            $posterPath = $request->file('poster')->store('posters', 'public');
            $validated['poster_path'] = $posterPath;
        }

        // Simpan data ke database
        Event::create($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Data Event berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     * READ - Menampilkan detail event (opsional)
     */
    public function show(Event $event)
    {
        return view('admin.events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified resource.
     * UPDATE - Menampilkan form edit event
     */
    public function edit(Event $event)
    {
        $categories = Category::all();
        
        return view('admin.events.edit', compact('event', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     * UPDATE - Mengupdate data event
     */
    public function update(Request $request, Event $event)
    {
        // Validasi input
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:1',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle upload poster baru (opsional)
        if ($request->hasFile('poster')) {
            // Hapus poster lama jika ada
            if ($event->poster_path) {
                Storage::disk('public')->delete($event->poster_path);
            }
            
            // Upload poster baru
            $posterPath = $request->file('poster')->store('posters', 'public');
            $validated['poster_path'] = $posterPath;
        }

        // Update data
        $event->update($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Rincian data event berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     * DELETE - Menghapus data event
     */
    public function destroy(Event $event)
    {
        // Hapus poster jika ada
        if ($event->poster_path) {
            Storage::disk('public')->delete($event->poster_path);
        }

        // Hapus event
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Data event berhasil dihapus secara permanen.');
    }
}