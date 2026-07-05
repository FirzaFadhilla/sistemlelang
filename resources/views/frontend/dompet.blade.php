@extends('backend.v_layouts.app')

@section('content')
<div class="container py-5 mt-5">
    
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark"><i class="fas fa-wallet text-success me-2"></i> Dompet Saya</h2>
        <p class="text-muted">Kelola saldo pendapatan dari hasil lelang Anda di sini.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success fw-bold text-center rounded-4 mb-4 shadow-sm">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger fw-bold text-center rounded-4 mb-4 shadow-sm">
            <i class="fas fa-times-circle me-1"></i> {{ session('error') }}
        </div>
    @endif

    <div class="row justify-content-center">
        <!-- ================= KIRI: KARTU SALDO & FORM TARIK ================= -->
        <div class="col-lg-5 mb-4">
            
            <!-- Kartu Saldo -->
            <div class="card shadow border-0 mb-4 bg-gradient" style="border-radius: 20px; background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);">
                <div class="card-body p-4 text-white">
                    <p class="mb-1 text-light"><i class="fas fa-money-bill-wave me-1"></i> Total Saldo Tersedia</p>
                    <h2 class="fw-bold mb-3">Rp {{ number_format($user->saldo, 0, ',', '.') }}</h2>
                    <small class="text-light opacity-75">Saldo ini dapat dicairkan ke rekening bank Anda.</small>
                </div>
            </div>

            <!-- Form Tarik Tunai -->
            <div class="card shadow-sm border-0" style="border-radius: 20px;">
                <div class="card-header bg-white pt-4 pb-0 border-0">
                    <h5 class="fw-bold"><i class="fas fa-hand-holding-usd text-primary me-2"></i> Tarik Dana</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('customer.dompet.tarik') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nominal Penarikan (Rp)</label>
                            <input type="number" name="nominal" class="form-control form-control-lg" required min="10000" max="{{ $user->saldo }}" placeholder="Min. 10000">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Bank / E-Wallet</label>
                            <input type="text" name="nama_bank" class="form-control" required placeholder="Contoh: BCA / GoPay / Mandiri">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nomor Rekening / HP</label>
                            <input type="text" name="nomor_rekening" class="form-control" required placeholder="Masukkan nomor yang valid">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Atas Nama (Pemilik Rekening)</label>
                            <input type="text" name="atas_nama" class="form-control" required placeholder="Contoh: Firza Chaereska">
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm" style="border-radius: 12px;" {{ $user->saldo < 10000 ? 'disabled' : '' }}>
                            <i class="fas fa-paper-plane me-1"></i> Ajukan Pencairan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- ================= KANAN: RIWAYAT PENARIKAN ================= -->
        <div class="col-lg-7">
            <div class="card shadow-sm border-0" style="border-radius: 20px;">
                <div class="card-header bg-white pt-4 pb-0 border-0">
                    <h5 class="fw-bold"><i class="fas fa-history text-secondary me-2"></i> Riwayat Penarikan Dana</h5>
                </div>
                <div class="card-body p-4">
                    
                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-nowrap">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Tujuan</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayat as $r)
                                    <tr>
                                        <td>{{ $r->created_at->format('d M Y, H:i') }}</td>
                                        <td>
                                            <strong class="d-block text-dark">{{ $r->nama_bank }}</strong>
                                            <small class="text-muted">{{ $r->nomor_rekening }} ({{ $r->atas_nama }})</small>
                                        </td>
                                        <td class="fw-bold text-danger">- Rp {{ number_format($r->nominal, 0, ',', '.') }}</td>
                                        <td>
                                            @if($r->status == 'pending')
                                                <span class="badge bg-warning text-dark"><i class="fas fa-clock"></i> Diproses Admin</span>
                                            @elseif($r->status == 'success')
                                                <span class="badge bg-success"><i class="fas fa-check"></i> Berhasil Transfer</span>
                                            @else
                                                <span class="badge bg-danger"><i class="fas fa-times"></i> Ditolak/Gagal</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">
                                            <i class="fas fa-receipt fa-2x mb-2 text-light"></i><br>
                                            Belum ada riwayat penarikan dana.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection