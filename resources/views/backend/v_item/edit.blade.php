@extends('backend.v_layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="card-title mb-4">Edit Barang Lelang</h4>

            {{-- Tambahkan enctype agar bisa upload gambar --}}
            <form action="{{ route('backend.item.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Gambar Barang (Biarkan kosong jika tidak ingin mengubah)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    @if($item->image)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $item->image) }}" alt="Gambar" width="100" class="img-thumbnail">
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
                </div>

                {{-- BAGIAN KATEGORI --}}
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoris as $k)
                            <option value="{{ $k->id }}" {{ $item->kategori_id == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga Awal (Rp)</label>
                    <input type="number" name="starting_price" class="form-control" value="{{ $item->starting_price }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Waktu Berakhir Lelang</label>
                    <input type="datetime-local" name="auction_end" class="form-control" 
                           value="{{ date('Y-m-d\TH:i', strtotime($item->auction_end)) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Barang</label>
                    <textarea name="description" class="form-control" rows="5" required>{{ $item->description }}</textarea>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Data
                    </button>
                    <a href="{{ route('backend.item.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection