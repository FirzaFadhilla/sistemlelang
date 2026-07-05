<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TitipLelang extends Model
{
    use HasFactory;

    // 1. DAFTARKAN KOLOM YANG BISA DIISI (Termasuk user_id agar tidak ditolak sistem)
    protected $fillable = [
        'user_id',
        'kategori_id',
        'nama_barang',
        'harga_awal',
        'deskripsi',
        'foto_barang',
        'file_ktp',
        'file_ttd',
        'status',
        'resi_ke_admin'
    ];

    // 2. RELASI KE TABEL USERS (Ini yang membuat nama Anda bisa terbaca!)
    public function user()
    {
        // Pastikan model User Anda ada di App\Models\User
        return $this->belongsTo(User::class, 'user_id');
    }

    // 3. RELASI KE TABEL KATEGORI (Agar nama kategori juga terbaca)
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}