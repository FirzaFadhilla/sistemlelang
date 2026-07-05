<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // Daftar kolom yang diizinkan untuk diisi
   protected $fillable = [
    'item_id', 'user_id', 'total_price', 'admin_fee', 
    'nama_penerima', 'alamat', 'bukti_transfer', 'status',
    'no_hp', 'nama_kurir' // <--- Pastikan 2 ini sudah ditambahkan
];

    /**
     * Relasi ke tabel Item (Barang Lelang)
     * 1 Transaksi milik 1 Item
     */
    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    /**
     * Relasi ke tabel User (Pemenang)
     * 1 Transaksi milik 1 User
     */
    public function user()
    {
        // Sesuaikan 'User::class' dengan nama model user Anda jika berbeda (misal: Akun::class)
        return $this->belongsTo(User::class, 'user_id'); 
    }
}