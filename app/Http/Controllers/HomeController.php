<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Category;
use App\Models\Partner; // ← TAMBAHKAN INI
use Illuminate\Http\Request;


class HomeController extends Controller
{
    /**
     * Menampilkan halaman utama dengan filter kategori
     */
    public function index(Request $request)
    {
        // 1. Ambil semua kategori untuk filter tabs
        $categories = Category::all();

        // 2. Query dasar dengan Eager Loading untuk menghindari N+1 problem
        //    Hanya tampilkan event yang belum kedaluwarsa (date >= hari ini)
        //    Urutkan berdasarkan tanggal terdekat
        $query = Event::with('category')
            ->where('date', '>=', now())
            ->orderBy('date', 'asc');

        // 3. Filter berdasarkan kategori jika ada parameter ?category=...
        if ($request->has('category') && $request->category !== '') {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // 4. Eksekusi query
        $events = $query->get();

        // 5. Ambil kategori yang sedang aktif (untuk highlight tab)
        $activeCategory = $request->category;

        // 3. AMBIL DATA PARTNERS ← TAMBAHKAN INI
        $partners = Partner::latest()->take(6)->get();

        return view('welcome', compact('events', 'categories', 'activeCategory', 'partners'));
    }

        /**
     * Halaman Kategori - Menampilkan semua kategori dengan jumlah event
     */
    public function kategori(Request $request)
    {
        $query = Category::withCount(['events' => function($q) {
            $q->where('date', '>=', now());
        }]);

        // Search kategori
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'LIKE', "%{$search}%");
        }

        $categories = $query->latest()->paginate(12);
        
        // Hitung total semua kategori dan event
        $totalCategories = Category::count();
        $totalEvents = Event::where('date', '>=', now())->count();

        return view('kategori', compact('categories', 'totalCategories', 'totalEvents'));
    }

    /**
     * Halaman Tentang Kami
     */
    public function tentangKami()
    {
        $stats = [
            'events' => Event::where('date', '>=', now())->count(),
            'partners' => \App\Models\Partner::count(),
            'tickets' => \App\Models\Transaction::where('status', 'Success')->count(),
            'categories' => Category::count(),
        ];

        return view('tentang-kami', compact('stats'));
    }

    /**
     * Halaman Cara Kerja (Cara Pesan & Cara Bayar)
     */
    public function caraKerja()
    {
        return view('cara-kerja');
    }
    
        public function syaratKetentuan()
    {
        return view('syarat-ketentuan');
    }

    public function kebijakanPrivasi()
    {
        return view('kebijakan-privasi');
    }
}
