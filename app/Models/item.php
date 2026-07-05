<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
    'kategori_id','user_id','name', 'image', 'description', 'starting_price', 'auction_end'
];

    public function bids()
    {
        return $this->hasMany(Bid::class);
    }

    public function kategori()
{
    return $this->belongsTo(Kategori::class, 'kategori_id');
}
}