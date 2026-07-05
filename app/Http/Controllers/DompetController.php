<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PencairanDana;
use App\Models\Kategori; 
use App\Models\Item; // <--- 1. TAMBAHKAN MODEL ITEM
use Illuminate\Support\Facades\Auth;

class DompetController extends Controller
{
    // 1. Menampilkan Halaman Dompet & Riwayat Penarikan
    public function index()
    {
        $user = Auth::user();
        
        // Ambil riwayat penarikan dana user ini dari yang terbaru
        $riwayat = PencairanDana::where('user_id', $user->id)->latest()->get();
        
        // Ambil data Kategori dan Item agar layout welcome.blade.php tidak error
        $kategoris = Kategori::all();
        $items = Item::latest()->get(); // <--- 2. AMBIL DATA ITEMS
        
        // 3. Tambahkan 'items' ke dalam compact()
        return view('frontend.dompet', compact('user', 'riwayat', 'kategoris', 'items'));
    }

    // 2. Memproses Request Tarik Dana
    public function tarikDana(Request $request)
    {
        $user = Auth::user();

        // Validasi inputan form
        $request->validate([
            'nominal'        => 'required|integer|min:10000', 
            'nama_bank'      => 'required|string',
            'nomor_rekening' => 'required|string',
            'atas_nama'      => 'required|string',
        ]);

        if ($request->nominal > $user->saldo) {
            return back()->with('error', 'Saldo Anda tidak mencukupi untuk penarikan ini!');
        }

        // Potong saldo
        $user->update([
            'saldo' => $user->saldo - $request->nominal
        ]);

        PencairanDana::create([
            'user_id'        => $user->id,
            'nominal'        => $request->nominal,
            'nama_bank'      => $request->nama_bank,
            'nomor_rekening' => $request->nomor_rekening,
            'atas_nama'      => $request->atas_nama,
            'status'         => 'pending'
        ]);

        return back()->with('success', 'Permintaan penarikan dana berhasil dikirim! Silakan tunggu Admin memproses transfer ke rekening Anda.');
    }
}