@extends('backend.v_layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="card-title mb-4">Tambah Barang Lelang Baru</h4>

            <form action="{{ route('backend.item.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                 <label class="form-label">Gambar Barang</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            <div class="mb-3">
    <label class="form-label">Pilih Kategori</label>
    <select name="kategori_id" class="form-control @error('kategori_id') is-invalid @enderror" required>
        <option value="">-- Pilih Kategori --</option>
        @foreach($kategoris as $k)
            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
        @endforeach
    </select>
    @error('kategori_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga Awal (Rp)</label>
                    <input type="number" name="starting_price" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Waktu Berakhir Lelang</label>
                    <input type="datetime-local" name="auction_end" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Barang</label>
                    <textarea name="description" class="form-control" rows="5" required></textarea>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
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