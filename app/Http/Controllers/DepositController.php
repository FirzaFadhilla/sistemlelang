<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Deposit;
use Illuminate\Http\Request;

class DepositController extends Controller
{
    public function store(Request $request)
    {
        $item = Item::findOrFail($request->item_id);
        
        // Hitung 10% dari harga awal
        $depositAmount = $item->starting_price * 0.10;

        // Simpan data deposit ke database (Simulasi langsung sukses/paid)
        Deposit::create([
            'user_id' => auth()->id(), // Mengambil id_akun user yang login
            'item_id' => $item->id,
            'amount' => $depositAmount,
            'status' => 'paid'
        ]);

        return back()->with('success', 'Deposit berhasil dibayar! Sekarang Anda bisa melakukan penawaran.');
    }
}