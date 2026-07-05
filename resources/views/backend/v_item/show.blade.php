@extends('backend.v_layouts.app')

@section('content')

<div class="row">
    <div class="col-12">

        <a href="{{ route('backend.item.index') }}">
            <button type="button" class="btn btn-secondary mb-3">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
        </a>

        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="card-title mb-4">Detail Barang Lelang</h4>
                
                @if($item->image)
                    <div class="text-center mb-4">
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="img-fluid rounded shadow-sm" style="max-height: 300px; object-fit: cover;">
                    </div>
                @else
                    <div class="alert alert-secondary text-center">Tidak ada gambar untuk barang ini.</div>
                @endif
    
                <div class="table-responsive">
                    <table class="table table-striped">
                        <tr>
                            <th width="200px">ID</th>
                            <td>{{ $item->id }}</td>
                        </tr>
                        <tr>
                            <th>Nama Barang</th>
                            <td>{{ $item->name }}</td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $item->description }}</td>
                        </tr>
                        <tr>
                            <th>Harga Awal</th>
                            <td>Rp {{ number_format($item->starting_price, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Bid Tertinggi</th>
                            <td>
                                @php
                                    $highest = $item->bids->max('bid_price');
                                @endphp
                                <span class="badge bg-primary fs-6">
                                    Rp {{ number_format($highest ?? $item->starting_price, 0, ',', '.') }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Waktu Berakhir</th>
                            <td>{{ $item->auction_end }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if(now() > $item->auction_end)
                                    <span class="badge bg-danger">Selesai</span>
                                @else
                                    <span class="badge bg-success">Aktif</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>

                <a href="{{ route('backend.item.edit', $item->id) }}" class="btn btn-warning mt-3">
                    <i class="fas fa-edit"></i> Edit Barang
                </a>

                <hr class="my-5">

                <!-- ================= MULAI BAGIAN LIVE BID ================= -->
                <div class="row">
                    <!-- Kolom Riwayat Penawaran -->
                    <div class="col-md-7">
                        <h5 class="mb-3"><i class="fas fa-history text-primary"></i> Riwayat Penawaran</h5>
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-sm table-bordered table-hover">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>Waktu</th>
                                        <th>Nama Penawar</th>
                                        <th>Nominal Bid</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Mengambil data bid dan diurutkan dari yang terbesar --}}
                                    @forelse($item->bids()->orderBy('bid_price', 'desc')->get() as $bid)
                                    <tr>
                                        <td class="text-muted">{{ $bid->created_at->diffForHumans() }}</td>
                                        <td class="fw-bold">{{ $bid->bidder_name }}</td>
                                        <td class="text-success fw-bold">Rp {{ number_format($bid->bid_price, 0, ',', '.') }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-3 text-muted">Belum ada penawaran masuk.</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Kolom Form Penawaran -->
                    <div class="col-md-5">
                        <h5 class="mb-3"><i class="fas fa-gavel text-primary"></i> Ajukan Penawaran</h5>
                        
                        @if(now() <= $item->auction_end)
                            <div class="card border-primary">
                                <div class="card-body bg-light">
                                    <form id="backendBidForm">
                                        @csrf
                                        <input type="hidden" name="item_id" value="{{ $item->id }}">
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Nominal Bid Baru</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-primary text-white">Rp</span>
                                                <input type="number" name="bid_price" class="form-control form-control-lg" placeholder="Masukkan harga..." required>
                                            </div>
                                            <small class="text-muted">Harus lebih tinggi dari: Rp {{ number_format($highest ?? $item->starting_price, 0, ',', '.') }}</small>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary w-100 fw-bold">
                                            Bid Sekarang
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-danger text-center">
                                <i class="fas fa-times-circle"></i> Waktu lelang untuk barang ini sudah berakhir.
                            </div>
                        @endif
                    </div>
                </div>
                <!-- ================= AKHIR BAGIAN LIVE BID ================= -->

            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
{{-- Script AJAX agar saat ngebid tidak pindah halaman dan langsung me-reload data terbaru --}}
<script>
document.getElementById('backendBidForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    let formData = new FormData(this);
    let submitBtn = this.querySelector('button[type="submit"]');
    let originalText = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

    // Pastikan route ini sesuai dengan route yang Anda buat di web.php
    fetch('{{ route("bid.store") }}', {
        method: 'POST',
        body: formData, 
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok) throw data;
        return data;
    })
    .then(data => {
        if (data.error) {
            alert(data.error);
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        } else {
            // Sukses! Reload halaman untuk memunculkan bid di tabel riwayat
            window.location.reload();
        }
    })
    .catch(err => {
        console.error("Error Detail:", err);
        alert('Terjadi kesalahan! Pastikan harga lebih tinggi dari bid saat ini.');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
});
</script>
@endpush