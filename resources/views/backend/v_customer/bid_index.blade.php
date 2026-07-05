@extends('backend.v_layouts.app')
@section('title', 'Lelang Yang Diikuti')
@section('content')

<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Customer /</span> Lelang Yang Diikuti</h4>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white pt-4 pb-2">
        <h5 class="fw-bold text-dark"><i class="bx bx-gavel text-primary me-2"></i> Status Penawaran Aktif Anda</h5>
    </div>
    
    <div class="table-responsive text-nowrap px-4 pb-4">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Harga Pasar Saat Ini</th>
                    <th>Bid Tertinggi Anda</th>
                    <th>Sisa Waktu</th>
                    <th>Status Posisi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @forelse($lelangDiikuti as $item)
                    @php
                        $myHighestBid = $item->bids()->where('bidder_name', Auth::user()->nama)->max('bid_price');
                        $liveHighestBid = $item->bids()->max('bid_price');
                        $isCurrentHighest = ($myHighestBid == $liveHighestBid);
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ asset('storage/' . $item->image) }}" class="rounded" style="width: 45px; height: 45px; object-fit: cover;">
                                <span class="fw-bold text-dark">{{ $item->name }}</span>
                            </div>
                        </td>
                        <td class="fw-bold text-primary">Rp {{ number_format($liveHighestBid, 0, ',', '.') }}</td>
                        <td class="fw-bold text-dark">Rp {{ number_format($myHighestBid, 0, ',', '.') }}</td>
                        <td><small class="text-muted"><i class="bx bx-time me-1"></i>{{ \Carbon\Carbon::parse($item->auction_end)->diffForHumans(null, true) }} lagi</small></td>
                        <td>
                            @if($isCurrentHighest)
                                <span class="badge bg-label-success"><i class="bx bx-trending-up me-1"></i> Tertinggi (Aman)</span>
                            @else
                                <span class="badge bg-label-danger"><i class="bx bx-error-circle me-1"></i> Tersalip!</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('lelang.show', $item->id) }}" class="btn btn-xs btn-outline-primary fw-bold" target="_blank">
                                <i class="bx bx-link-external me-1"></i> Pantau / Bid
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Anda tidak sedang mengikuti penawaran lelang manapun.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection