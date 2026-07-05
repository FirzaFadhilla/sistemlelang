<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Kategori; // Pastikan ini di-import
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        // 1. Buat query dasar untuk mengambil item
        $query = Item::query();

        // 2. LOGIKA FILTER KATEGORI: Jika ada parameter 'kategori' di URL
        if ($request->has('kategori') && $request->kategori != '') {
            // Catatan: Sesuaikan 'kategori_id' dengan nama kolom foreign key di tabel items Anda (misal: id_kategori)
            $query->where('kategori_id', $request->kategori); 
        }

        // 3. LOGIKA FITUR SEARCH: Jika ada kata kunci pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // 4. Eksekusi query untuk mengambil data terbaru
        $items = $query->latest()->get();
        
        // Ambil semua kategori untuk kebutuhan dropdown navbar & filter bar
        $kategoris = Kategori::all(); 

        return view('frontend.welcome', compact('items', 'kategoris'));
    }

    public function show($id)
{
    // 1. Ambil data satu barang yang sedang dibuka
    $item = Item::with(['bids' => function($query) {
        $query->latest();
    }, 'kategori'])->findOrFail($id);

    // 2. Ambil semua kategori (untuk navbar)
    $kategoris = Kategori::all(); 

    // 3. Ambil daftar barang lainnya (untuk daftar lelang di bawah)
    $items = Item::where('id', '!=', $id) // Kecuali barang yang sedang dibuka
                 ->where('auction_end', '>', now())
                 ->latest()
                 ->take(3) // Ambil 3 saja sebagai rekomendasi
                 ->get();

    return view('frontend.detail', compact('item', 'kategoris', 'items'));
}
}