@extends('backend.v_layouts.app')

@section('title', $judul ?? 'Detail Pengguna')

@section('content')
<!-- contentAwal -->

<div class="row">
    <div class="col-lg-6 col-md-8 mx-auto">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">{{ $judul ?? 'Detail User' }}</h4>
                <a href="{{ route('backend.user.index') }}" class="btn btn-sm btn-light">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
            
            <div class="card-body">
                
                <div class="text-center mb-4">
                    {{-- Tampilkan Foto Profil --}}
                    @if ($show->foto)
                        <img src="{{ asset('storage/img-user/' . $show->foto) }}" 
                             alt="{{ $show->nama }}" 
                             class="rounded-circle border border-3 border-secondary" 
                             style="width: 150px; height: 150px; object-fit: cover;">
                    @else
                        <img src="{{ asset('assets/images/users/default.png') }}" 
                             alt="{{ $show->foto }}"
                             class="rounded-circle border border-3 border-secondary" 
                             style="width: 150px; height: 150px; object-fit: cover;">
                    @endif
                    <h5 class="mt-3 mb-1">{{ $show->nama }}</h5>
                    <p class="text-muted">{{ $show->email }}</p>
                </div>

                <div class="border-top pt-3">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td style="width: 30%;"><strong>Role</strong></td>
                            <td>:</td>
                            <td>
                                @if ($show->role == 1)
                                <span class="badge bg-success text-white">Super Admin</span>
                                @elseif($show->role == 0)
                                <span class="badge bg-primary text-white">Admin</span>
                                @else
                                <span class="badge bg-info text-white">User Biasa</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Status Akun</strong></td>
                            <td>:</td>
                            <td>
                                @if ($show->status == 1)
                                <span class="badge bg-success text-white">Aktif</span>
                                @elseif($show->status == 0)
                                <span class="badge bg-danger text-white">NonAktif</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Nomor HP</strong></td>
                            <td>:</td>
                            <td>{{ $show->hp ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Bergabung Sejak</strong></td>
                            <td>:</td>
                            <td>{{ $show->created_at->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Terakhir Diperbarui</strong></td>
                            <td>:</td>
                            <td>{{ $show->updated_at->diffForHumans() }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card-footer text-center">
                <a href="{{ route('backend.user.edit', $show->id_akun) }}" class="btn btn-warning text-white">
                    <i class="far fa-edit"></i> Edit Data
                </a>
            </div>
        </div>
    </div>
</div>

<!-- contentAkhir -->
@endsection