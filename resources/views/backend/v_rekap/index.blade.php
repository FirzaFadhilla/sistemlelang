@extends('backend.v_layouts.app')
@section('title', 'Rekap Lelang')
@section('content')
<div class="container-fluid">

    <h3 class="mb-4 fw-bold">{{ $judul ?? 'Rekap Data Lelang' }}</h3>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-body">
                    <h5 class="text-white"><i class="bx bx-box me-2"></i>Total Barang Lelang</h5>
                    <h2 class="text-white fw-bold m-0">{{ $total_barang ?? 0 }} <small class="fs-6 fw-normal">Item</small></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-body">
                    <h5 class="text-white"><i class="bx bx-transfer me-2"></i>Total Transaksi</h5>
                    <h2 class="text-white fw-bold m-0">{{ $total_transaksi ?? 0 }} <small class="fs-6 fw-normal">Selesai</small></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-info shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-body">
                    <h5 class="text-white"><i class="bx bx-package me-2"></i>Total Titip Lelang</h5>
                    <h2 class="text-white fw-bold m-0">{{ $total_titipan ?? 0 }} <small class="fs-6 fw-normal">Pengajuan</small></h2>
                </div>
            </div>
        </div>
    </div>

    <a href="{{ route('backend.rekap.pdf') }}" class="btn btn-danger mb-4 fw-bold shadow-sm" target="_blank">
        <i class="fas fa-file-pdf me-1"></i> Export PDF
    </a>

    <div class="card shadow-sm border-0 mb-4 rounded-4">
        <div class="card-header bg-white pt-4">
            <h5 class="fw-bold m-0"><i class="bx bx-box text-primary me-2"></i>5 Data Barang Lelang Terbaru</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga Awal</th>
                        <th>Waktu Berakhir</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barang as $b)
                    <tr>
                        <td class="fw-bold">{{ $b->name }}</td>
                        <td>{{ $b->kategori->nama_kategori ?? 'Umum' }}</td>
                        <td class="text-primary fw-bold">Rp {{ number_format($b->starting_price, 0, ',', '.') }}</td>
                        <td>{{ \Carbon\Carbon::parse($b->auction_end)->format('d M Y, H:i') }}</td>
                        <td>
                            @if(\Carbon\Carbon::parse($b->auction_end)->isFuture())
                                <span class="badge bg-label-success">Aktif</span>
                            @else
                                <span class="badge bg-label-secondary">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted">Belum ada data barang lelang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4 rounded-4">
        <div class="card-header bg-white pt-4">
            <h5 class="fw-bold m-0"><i class="bx bx-transfer text-success me-2"></i>5 Data Transaksi Terbaru</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Barang</th>
                        <th>Pemenang</th>
                        <th>Total Harga</th>
                        <th>Tujuan Pengiriman</th>
                        <th>Status Transaksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $tx)
                    <tr>
                        <td class="fw-bold">{{ $tx->item->name ?? '-' }}</td>
                        <td>{{ $tx->user->nama ?? 'Anonim' }}</td>
                        <td class="text-success fw-bold">Rp {{ number_format($tx->total_price, 0, ',', '.') }}</td>
                        <td>{{ $tx->nama_penerima ?? '-' }}</td>
                        <td>
                            @if($tx->status == 'completed')
                                <span class="badge bg-label-success">Lunas</span>
                            @else
                                <span class="badge bg-label-warning">Proses</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted">Belum ada data transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4 rounded-4">
        <div class="card-header bg-white pt-4">
            <h5 class="fw-bold m-0"><i class="bx bx-package text-info me-2"></i>5 Pengajuan Titip Lelang Terbaru</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Pengaju</th>
                        <th>Barang Titipan</th>
                        <th>Harga Awal</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($titipan as $t)
                    <tr>
                        <td>{{ $t->user->nama ?? 'Anonim' }}</td>
                        <td class="fw-bold">{{ $t->nama_barang }}</td>
                        <td class="text-primary fw-bold">Rp {{ number_format($t->harga_awal, 0, ',', '.') }}</td>
                        <td>{{ $t->created_at->format('d M Y') }}</td>
                        <td>
                            @if($t->status == 'pending')
                                <span class="badge bg-label-warning">Menunggu</span>
                            @elseif($t->status == 'disetujui')
                                <span class="badge bg-label-success">Disetujui</span>
                            @else
                                <span class="badge bg-label-danger">Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted">Belum ada data titip lelang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-danger shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-body">
                <h5 class="text-white"><i class="bx bx-money-withdraw me-2"></i>Keuntungan Platform (5%)</h5>
                @php
                    $totalFee = \App\Models\Transaction::where('status', 'completed')->sum('admin_fee');
                @endphp
                <h2 class="text-white fw-bold m-0">Rp {{ number_format($totalFee, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>

</div>
@endsection