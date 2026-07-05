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

            // Simpan ke folder public/bukti_transfer
            $file->storeAs('public/bukti_transfer', $filename);

            // Update database termasuk nama filenya
            $transaction->update([
                'nama_penerima'  => $request->nama_penerima,
                'no_hp'          => $request->no_hp,
                'alamat'         => $request->alamat,
                'nama_kurir'     => $request->nama_kurir,
                'bukti_transfer' => $filename, // <--- TAMBAHKAN BARIS INI (Wajib pakai Koma)
                'status'         => 'waiting_approval'
            ]);
        }
        return back()->with('success', 'Bukti pembayaran dan data pengiriman berhasil dikirim! Menunggu ACC dari Admin.');
    }

    // 2. ACC Pembayaran & Konfirmasi Pengiriman (Admin)
    public function approvePayment($id)
    {
        // 1. Cari data transaksi dan ubah status jadi lunas
        $transaction = \App\Models\Transaction::findOrFail($id);
        $transaction->update(['status' => 'completed']);

        // ========================================================
        // LOGIKA SUNTIK DANA (BARANG TITIPAN VS BARANG ADMIN)
        // ========================================================
        
        $item = \App\Models\Item::find($transaction->item_id); 
        $admin = auth()->user(); // Ambil data admin yang sedang login

        if ($item) {
            // SKENARIO A: BARANG TITIPAN CUSTOMER
            if ($item->user_id != null) {
                $pemilikBarang = \App\Models\User::find($item->user_id);
                
                if ($pemilikBarang) {
                    $persentaseAdmin = 10; 
                    $potonganAdmin = $transaction->total_price * ($persentaseAdmin / 100);
                    $danaBersihDiterima = $transaction->total_price - $potonganAdmin;
                    
                    // 1. Suntik bersih ke dompet Customer
                    $pemilikBarang->update([
                        'saldo' => $pemilikBarang->saldo + $danaBersihDiterima 
                    ]);

                    // 2. Suntik Admin Fee ke dompet Admin
                    if ($admin) {
                        $admin->update([
                            'saldo' => $admin->saldo + $potonganAdmin
                        ]);
                    }
                }
            } 
            // SKENARIO B: BARANG MILIK ADMIN SENDIRI
            else {
                // 100% uang masuk ke dompet Admin
                if ($admin) {
                    $admin->update([
                        'saldo' => $admin->saldo + $transaction->total_price
                    ]);
                }
            }
        }

        return back()->with('success', 'Pembayaran di-ACC! Saldo telah disalurkan dengan tepat.');
    }

    // Menampilkan halaman Verifikasi Pembayaran di Admin
    public function adminIndex()
    {
        // Ambil data transaksi beserta relasi item dan usernya
        $allTransactions = Transaction::with(['item', 'user'])->latest()->get();
        
        return view('backend.v_transaksi.index', compact('allTransactions'));
    }
}