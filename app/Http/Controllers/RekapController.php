<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use App\Models\TitipLelang;

class RekapController extends Controller
{


public function index()
{
    $judul = "Rekap Data LelangKu";
    
    // Hitung total untuk kartu ringkasan
    $total_barang = Item::count();
    $total_transaksi = Transaction::where('status', 'completed')->count();
    $total_titipan = TitipLelang::count();

    // Ambil 5 data terbaru untuk tabel
    $barang = Item::with('kategori')->latest()->take(5)->get();
    $transaksi = Transaction::with(['item', 'user'])->latest()->take(5)->get();
    $titipan = TitipLelang::with(['user', 'kategori'])->latest()->take(5)->get();

    return view('backend.v_rekap.index', compact(
        'judul', 'total_barang', 'total_transaksi', 'total_titipan', 
        'barang', 'transaksi', 'titipan'
    ));
}
public function exportPdf()
    {
        $judul = "LAPORAN REKAPITULASI LELANG";

        // Hitung total untuk laporan
        $total_barang = \App\Models\Item::count();
        $total_transaksi = \App\Models\Transaction::where('status', 'completed')->count();
        $total_titipan = \App\Models\TitipLelang::count();

        // Ambil SEMUA data (tanpa limit 5 seperti di halaman index) agar laporan cetak PDF-nya lengkap
        $barang = \App\Models\Item::with('kategori')->latest()->get();
        $transaksi = \App\Models\Transaction::with(['item', 'user'])->latest()->get();
        $titipan = \App\Models\TitipLelang::with(['user', 'kategori'])->latest()->get();

        // Cetak view ke dalam PDF (Menggunakan library Barryvdh DomPDF)
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('backend.v_rekap.pdf', compact(
            'judul', 'total_barang', 'total_transaksi', 'total_titipan', 
            'barang', 'transaksi', 'titipan'
        ));

        // Menggunakan stream() agar file terbuka di browser, ganti ke download() jika ingin langsung terunduh otomatis
        return $pdf->stream('Laporan_Rekap_Lelang.pdf');
    }

}
