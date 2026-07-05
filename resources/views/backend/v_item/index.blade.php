@extends('backend.v_layouts.app')

@section('content')

<div class="col-12">

    <a href="{{ route('backend.item.create') }}">
        <button class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Tambah Barang
        </button>
    </a>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Data Barang Lelang</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th> <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Harga Awal</th>
                            <th>Bid Tertinggi</th>
                            <th>Waktu Berakhir</th>
                            <th>Status</th>
                            <th width="220px">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            
                            <td>
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="Gambar" class="img-thumbnail" style="width: 70px; height: 70px; object-fit: cover;">
                                @else
                                    <span class="badge bg-secondary">No Image</span>
                                @endif
                            </td>

                            <td>{{ $item->name }}</td>
                            
                            <td>
    <span class="badge bg-info">
        {{ $item->kategori->nama_kategori ?? 'Tanpa Kategori' }}
    </span>
</td>

                            <td>Rp {{ number_format($item->starting_price, 0, ',', '.') }}</td>

                            <td>
                                @php
                                    $highest = $item->bids->max('bid_price');
                                @endphp
                                Rp {{ number_format($highest ?? $item->starting_price, 0, ',', '.') }}
                            </td>

                            <td>{{ \Carbon\Carbon::parse($item->auction_end)->format('d/m/Y H:i') }}</td>

                            <td>
                                @if(now() > $item->auction_end)
                                    <span class="badge bg-danger">Selesai</span>
                                @else
                                    <span class="badge bg-success">Aktif</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('backend.item.show', $item->id) }}" class="btn btn-info btn-sm text-white">Detail</a>
                                <a href="{{ route('backend.item.edit', $item->id) }}" class="btn btn-warning btn-sm text-white">Edit</a>

                                <form action="{{ route('backend.item.destroy', $item->id) }}" method="POST" style="display:inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
        </div>
    </div>
</div>

@endsection

