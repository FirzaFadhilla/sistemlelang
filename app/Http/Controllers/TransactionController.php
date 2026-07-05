<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // 1. Proses Pelunasan 100% & Upload Bukti (Customer)
    public function completePayment(Request $request)
    {
        // Validasi form dan file gambar
        $request->validate([
            'nama_penerima' => 'required|string',
            'alamat' => 'required|string',
            'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Maksimal 2MB
        ]);

        $transaction = Transaction::findOrFail($request->transaction_id);

        // Proses upload gambar
        if ($request->hasFile('bukti_transfer')) {
            $file = $request->file('bukti_transfer');
            $filename = time() . '_' . $file->getClientOriginalName();
            
            // Simpan ke storage/app/public/bukti_transfer
            $file->storeAs('public/bukti_transfer', $filename); 
            
            // Update database dengan status 'waiting_approval' (Menunggu ACC Admin)
            // Contoh di dalam fungsi pelunasan/upload bukti:
$transaction->update([
    'nama_penerima' => $request->nama_penerima,
    'no_hp'         => $request->no_hp,          // <--- Simpan No HP
    'alamat'        => $request->alamat,
    'nama_kurir'    => $request->nama_kurir,     // <--- Simpan Nama Kurir Dummy
    'status'        => 'waiting_approval'
]);
        }

        return back()->with('success', 'Bukti pembayaran dan data pengiriman berhasil dikirim! Menunggu ACC dari Admin.');
    }

    // 2. ACC Pembayaran & Konfirmasi Pengiriman (Admin)
    public function approvePayment($id)
    {
        // Cari data transaksi berdasarkan ID
        $transaction = Transaction::findOrFail($id);
        
        // Ubah status menjadi 'completed' (Lunas & Barang Dikirim)
        $transaction->update([
            'status' => 'completed'
        ]);

        return back()->with('success', 'Pembayaran berhasil di-ACC! Barang resmi dinyatakan siap dikirim.');
    }

    // Menampilkan halaman Verifikasi Pembayaran di Admin
    public function adminIndex()
    {
        // Ambil data transaksi beserta relasi item dan usernya
        $allTransactions = Transaction::with(['item', 'user'])->latest()->get();
        
        return view('backend.v_transaksi.index', compact('allTransactions'));
    }
}