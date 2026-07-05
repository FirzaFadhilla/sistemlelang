@extends('backend.v_layouts.app')

@section('content')
<div class="col-12">
    <a href="{{ route('backend.kategori.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Kategori
    </a>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Data Kategori Barang</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Kategori</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kategoris as $kategori)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $kategori->nama_kategori }}</td>
                            <td>
                                <form action="{{ route('backend.kategori.destroy', $kategori->id) }}" method="POST">
                                    <a href="{{ route('backend.kategori.edit', $kategori->id) }}" class="btn btn-warning btn-sm text-white">Edit</a>
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus kategori ini?')">Hapus</button>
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