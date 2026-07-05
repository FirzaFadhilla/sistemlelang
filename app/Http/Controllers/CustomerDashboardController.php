<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\TitipLelang;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CustomerDashboardController extends Controller
{
    // 1. Menampilkan Riwayat Barang yang Dititipkan oleh Customer Terkait
    public function titipLelang()
    {
        $titipan = TitipLelang::with('kategori')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('backend.v_customer.titip_index', compact('titipan'));
    }

    // 2. Menampilkan Daftar Lelang Aktif yang Sedang Di-bid oleh Customer Terkait
    public function lelangDiikuti()
    {
        $userNama = auth()->user()->nama;

        $lelangDiikuti = Item::where('auction_end', '>', Carbon::now())
            ->whereHas('bids', function ($query) use ($userNama) {
                $query->where('bidder_name', $userNama);
            })->latest()->get();

        return view('backend.v_customer.bid_index', compact('lelangDiikuti'));
    }
}