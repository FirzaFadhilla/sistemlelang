<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Item;
// Tambahkan model Deposit di sini agar bisa dipakai
use App\Models\Deposit; 
use Illuminate\Http\Request;

class BidController extends Controller
{
    public function store(Request $request)
    {
        $itemId = $request->input('item_id');
        $bidPrice = $request->input('bid_price');

        // 🌟 TAMBAHAN KUNCI GANDA DEPOSIT DI SINI 🌟
        // Cek apakah user yang sedang login sudah ada di tabel deposit untuk item ini
        $hasDeposit = Deposit::where('user_id', auth()->id())
                             ->where('item_id', $itemId)
                             ->exists();

        // Jika belum deposit, langsung tolak dan kirim pesan error
        if (!$hasDeposit) {
            return response()->json(['error' => 'Akses ditolak! Anda harus membayar uang jaminan terlebih dahulu.'], 403);
        }
        // 🌟 ===================================== 🌟


        $item = Item::findOrFail($itemId);
        $highest = $item->bids()->max('bid_price');

        // Validasi harga
        if ($bidPrice <= ($highest ?? $item->starting_price)) {
            return response()->json(['error' => 'Bid harus lebih tinggi dari Rp ' . number_format($highest ?? $item->starting_price, 0, ',', '.')], 422);
        }

        // Simpan langsung ke database
        Bid::create([
            'item_id' => $itemId,
            'bidder_name' => auth()->user()->nama,
            'bid_price' => $bidPrice,
        ]);

        // Kembalikan respons sukses tanpa event apapun
        return response()->json(['success' => true]);
    }
}