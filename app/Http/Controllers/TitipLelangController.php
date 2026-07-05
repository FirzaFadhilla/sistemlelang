<?php

namespace App\Http\Controllers;

use App\Models\TitipLelang;
use App\Models\Kategori;
use App\Models\Item; 
use Illuminate\Http\Request;

class TitipLelangController extends Controller
{
    // Menampilkan halaman form titip lelang
    public function create()
    {
        $kategoris = Kategori::all();
        
        // Ambil data items agar layout welcome.blade.php tidak error saat di-extend
        $items = Item::latest()->get(); 

        // Kirim $items ke view bersama dengan $kategoris
        return view('frontend.titip', compact('kategoris', 'items'));
    }

    // Memproses data yang dikirim customer
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_id' => 'required|integer',
            'harga_awal'  => 'required|integer|min:1000',
            'deskripsi'   => 'required|string',
            'foto_barang' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'file_ktp'    => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'file_ttd'    => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'persetujuan' => 'accepted' // Wajib dicentang
        ], [
            'persetujuan.accepted' => 'Anda wajib menyetujui syarat keaslian barang!'
        ]);

        if ($request->hasFile('foto_barang') && $request->hasFile('file_ktp') && $request->hasFile('file_ttd')) {
            
            // 1. Upload Foto Barang
            $fileBarang = $request->file('foto_barang');
            $namaBarang = time() . '_barang_' . $fileBarang->getClientOriginalName();
            $fileBarang->storeAs('public/titip_lelang/barang', $namaBarang);

            // 2. Upload KTP
            $fileKtp = $request->file('file_ktp');
            $namaKtp = time() . '_ktp_' . $fileKtp->getClientOriginalName();
            $fileKtp->storeAs('public/titip_lelang/ktp', $namaKtp);

            // 3. Upload TTD
            $fileTtd = $request->file('file_ttd');
            $namaTtd = time() . '_ttd_' . $fileTtd->getClientOriginalName();
            $fileTtd->storeAs('public/titip_lelang/ttd', $namaTtd);

            TitipLelang::create([
                'user_id'     => auth()->id(),
                'kategori_id' => $request->kategori_id,
                'nama_barang' => $request->nama_barang,
                'harga_awal'  => $request->harga_awal,
                'deskripsi'   => $request->deskripsi,
                'foto_barang' => 'barang/' . $namaBarang,
                'file_ktp'    => 'ktp/' . $namaKtp,
                'file_ttd'    => 'ttd/' . $namaTtd,
                'status'      => 'pending'
            ]);
        }

        return back()->with('success', 'Pengajuan barang dan dokumen identitas Anda berhasil dikirim! Tim kami akan segera meninjaunya.');
    }

    // ================= BAGIAN ADMIN ================= //

    // 1. Menampilkan daftar titipan di halaman Admin
    public function adminIndex()
    {
        // Pastikan hanya admin yang bisa mengakses
        if (auth()->user()->role == '2') {
            abort(403, 'Anda bukan admin.');
        }

        // Ambil data titipan beserta relasi user dan kategori
        $titipan = TitipLelang::with(['user', 'kategori'])->latest()->get();
        return view('backend.v_titip.index', compact('titipan'));
    }

    // ---------------------------------------------------------
    // 2. FUNGSI ADMIN: ACC Dokumen (Tahap 1)
    // ---------------------------------------------------------
    public function approveDokumen($id)
    {
        $titip = TitipLelang::findOrFail($id);
        $titip->update(['status' => 'menunggu_barang']);

        return back()->with('success', 'Dokumen di-ACC. Sistem sekarang meminta Customer mengirimkan barang fisiknya.');
    }

    // ---------------------------------------------------------
    // 3. FUNGSI CUSTOMER: Mengirimkan Nomor Resi
    // ---------------------------------------------------------
    public function kirimResi(Request $request, $id)
    {
        $request->validate([
            'resi_ke_admin' => 'required|string|max:255'
        ]);

        $titip = TitipLelang::findOrFail($id);
        $titip->update([
            'resi_ke_admin' => $request->resi_ke_admin,
            'status'        => 'barang_dikirim'
        ]);

        return back()->with('success', 'Berhasil! Nomor resi telah dikirim ke Admin. Silakan pantau status barang Anda.');
    }

    // ---------------------------------------------------------
    // 4. FUNGSI ADMIN: Terima Barang & Tayangkan (Tahap Akhir)
    // ---------------------------------------------------------
    public function approveFinal($id)
    {
        $titip = TitipLelang::findOrFail($id);
        
        // A. Ubah status titipan menjadi disetujui
        $titip->update(['status' => 'disetujui']);

        // B. PINDAHKAN KE TABEL BARANG LELANG UTAMA AGAR LIVE!
        Item::create([
            'user_id'        => $titip->user_id,
            'kategori_id'    => $titip->kategori_id,
            'name'           => $titip->nama_barang,
            'description'    => "Barang Titipan dari: " . $titip->user->nama . "\n\n" . $titip->deskripsi,
            'starting_price' => $titip->harga_awal,
            'image'          => 'titip_lelang/' . $titip->foto_barang, 
            'auction_end'    => now()->addDays(7), 
            'status'         => 'dibuka' // Sesuaikan dengan enum status di tabel Item Anda
        ]);

        return back()->with('success', 'Barang fisik diterima dan berhasil ditayangkan secara Live di halaman utama lelang!');
    }

    // ---------------------------------------------------------
    // 5. FUNGSI ADMIN: Tolak Pengajuan
    // ---------------------------------------------------------
    public function reject($id)
    {
        $titip = TitipLelang::findOrFail($id);
        $titip->update(['status' => 'ditolak']);

        return back()->with('success', 'Pengajuan titip lelang berhasil ditolak.');
    }
}