<?php

namespace App\Events;

use App\Models\Bid;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

// WAJIB tambahkan "implements ShouldBroadcast" agar dikirim ke Pusher
class BidPlaced implements ShouldBroadcast 
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $bid; // Data yang akan dikirim ke frontend

    /**
     * Create a new event instance.
     */
    public function __construct(Bid $bid)
    {
        $this->bid = $bid;
    }

    /**
     * Tentukan channel tempat event ini disiarkan.
     */
    public function broadcastOn()
    {
        // Harus sama dengan: pusher.subscribe('auction.{{ $item->id }}')
        return new Channel('auction.' . $this->bid->item_id);
    }

    /**
     * Tentukan nama event-nya.
     */
    public function broadcastAs()
    {
        // Harus sama dengan: channel.bind('bid.new', ...) di frontend
        return 'bid.new';
    }
}