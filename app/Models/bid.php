<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bid extends Model 
{
    protected $fillable = [
        'item_id', 
        'bidder_name', 
        'bid_price'
    ]; 

    // 🌟 TAMBAHKAN FUNGSI RELASI INI 🌟
    public function item()
    {
        // Artinya: Setiap 1 data bid, dimiliki oleh 1 Item (berdasarkan item_id)
        return $this->belongsTo(Item::class, 'item_id');
    }
}