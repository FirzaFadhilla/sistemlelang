<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Bid;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
{
    // Judul halaman
    $judul = "Dashboard Lelang";

    // Total barang lelang
    $total_item = Item::count();

    // Total bid
    $total_bid = Bid::count();

    // Lelang aktif
    $lelang_aktif = Item::where('auction_end', '>', now())->count();

    // Lelang selesai
    $lelang_selesai = Item::where('auction_end', '<=', now())->count();

    // Barang dengan bid terbanyak
    $item_populer = Bid::select('item_id', DB::raw('COUNT(*) as total_bid'))
                        ->groupBy('item_id')
                        ->orderByDesc('total_bid')
                        ->with('item')
                        ->take(5)
                        ->get();

    // Bid per bulan
    $bid_per_bulan = Bid::select(
                        DB::raw("DATE_FORMAT(created_at, '%Y-%m') as bulan"),
                        DB::raw("COUNT(*) as total")
                    )
                    ->groupBy('bulan')
                    ->orderBy('bulan')
                    ->get();

    return view('backend.v_beranda.index', compact(
        'judul',
        'total_item',
        'total_bid',
        'lelang_aktif',
        'lelang_selesai',
        'item_populer',
        'bid_per_bulan'
    ));
}
}