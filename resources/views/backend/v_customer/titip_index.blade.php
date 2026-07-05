@extends('backend.v_layouts.app')
@section('title', 'Titip Lelang Saya')
@section('content')

<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Customer /</span> Titip Lelang Saya</h4>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white pt-4 pb-2 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold text-dark m-0"><i class="bx bx-package text-primary me-2"></i> Riwayat Pengajuan Barang</h5>
        <a href="{{ route('titip.create') }}" class="btn btn-primary btn-sm fw-bold"><i class="bx bx-plus me-1"></i> Tambah Titipan Baru</a>
    </div>
    
    <div class="table-responsive text-nowrap px-4 pb-4">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga Awal</th>
                    <th>Foto</th>
                    <th>Status Pengajuan</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @forelse($titipan as $t)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong class="text-dark">{{ $t->nama_barang }}</strong></td>
                        <td><span class="badge bg-label-secondary">{{ $t->kategori->nama_kategori ?? 'Umum' }}</span></td>
                        <td class="fw-bold text-primary">Rp {{ number_format($t->harga_awal, 0, ',', '.') }}</td>
                        <td>
                            <img src="{{ asset('storage/titip_lelang/' . $t->foto_barang) }}" class="rounded shadow-sm" style="width: 50px; height: 50px; object-fit: cover;">
                        </td>
                        <td>
                            @if($t->status == 'pending')
                                <span class="badge bg-label-warning"><i class="bx bx-time-five me-1"></i> Menunggu Konfirmasi</span>
                            @elseif($t->status == 'disetujui')
                                <span class="badge bg-label-success"><i class="bx bx-check-circle me-1"></i> Disetujui & Tayang</span>
                            @else
                                <span class="badge bg-label-danger"><i class="bx bx-x-circle me-1"></i> Ditolak</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Anda belum pernah menitipkan barang untuk dilelang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection