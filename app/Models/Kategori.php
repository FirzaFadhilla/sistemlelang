<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategoris';
    protected $fillable = ['nama_kategori'];

    // Relasi ke Item (Satu kategori punya banyak barang lelang)
    public function items()
    {
        return $this->hasMany(Item::class, 'kategori_id');
    }
}