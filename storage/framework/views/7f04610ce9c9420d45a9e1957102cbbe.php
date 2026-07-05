

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Titip Lelang - LelangKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background-color: #f4f7fa; font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="py-5">

<div class="container py-5 mt-5">
    
    <div class="text-center mb-4">
        <h2 class="fw-bold text-dark"><i class="fas fa-box-open text-primary me-2"></i> Titip Lelang & Riwayat</h2>
        <p class="text-muted">Punya barang hobi atau koleksi? Jadikan uang dengan melelangnya di sini!</p>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success fw-bold text-center rounded-4 mb-4">
            <i class="fas fa-check-circle me-1"></i> <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-lg-5 mb-4">
            <div class="alert alert-info shadow-sm mb-4" style="border-radius: 15px; border-left: 5px solid #0dcaf0;">
                <h6 class="fw-bold mb-2"><i class="fas fa-info-circle me-1"></i> Cara Kerja Titip Lelang:</h6>
                <ol class="mb-0 small" style="padding-left: 1rem; line-height: 1.6;">
                    <li>Isi form pengajuan & upload dokumen identitas.</li>
                    <li>Tunggu Admin mengecek kelengkapan foto.</li>
                    <li>Jika di-ACC, <b>Anda wajib mengirimkan barang ke Gudang Admin</b> ke alamat: <br>
                        <b class="text-primary">Jl. LelangKu No. 12, Jakarta Timur 11223</b> <br>
                        Lalu masukkan nomor resi pengiriman di menu riwayat.
                    </li>
                    <li>Setelah barang fisik sampai dan lolos QC, barang akan <b>Live</b> di halaman lelang!</li>
                </ol>
            </div>

            <div class="card shadow-sm border-0" style="border-radius: 20px;">
                <div class="card-body p-4">
                    <form id="formTitip" action="<?php echo e(route('titip.store')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control" required placeholder="Contoh: Hotwheels Rare 2010">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Kategori</label>
                                <select name="kategori_id" class="form-select" required>
                                    <option value="" selected disabled>-- Pilih Kategori --</option>
                                    <?php $kategoris = \App\Models\Kategori::all(); ?>
                                    <?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($k->id); ?>"><?php echo e($k->nama_kategori); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Harga Awal (Rp)</label>
                                <input type="number" name="harga_awal" class="form-control" required placeholder="Contoh: 150000">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Deskripsi Barang</label>
                            <textarea name="deskripsi" class="form-control" rows="3" required placeholder="Jelaskan kondisi barang, kelengkapan, minus..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold"><i class="fas fa-image text-primary me-1"></i> Foto Barang Asli</label>
                            <input type="file" name="foto_barang" class="form-control" required accept="image/*">
                            <small class="text-muted">Format JPG/PNG. Pastikan foto jelas dan terang.</small>
                        </div>
                        <div class="row mt-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small"><i class="fas fa-id-card text-info me-1"></i> Foto KTP Asli</label>
                                <input type="file" name="file_ktp" class="form-control form-control-sm" required accept="image/*">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold small"><i class="fas fa-pen-nib text-info me-1"></i> Foto Tanda Tangan</label>
                                <input type="file" name="file_ttd" class="form-control form-control-sm" required accept="image/*">
                            </div>
                        </div>
                        <div class="bg-light p-3 rounded-3 border-warning border mb-4 shadow-sm">
                            <div class="form-check d-flex align-items-center">
                                <input class="form-check-input me-3" type="checkbox" name="persetujuan" id="persetujuan" required style="width: 25px; height: 25px;">
                                <label class="form-check-label small text-dark mt-1" for="persetujuan">
                                    Saya menyatakan sadar bahwa barang yang saya titipkan <b>100% ASLI (ORIGINAL)</b>. Saya bersedia dituntut secara hukum jika terbukti memalsukan barang.
                                </label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm" style="border-radius: 12px;">
                            <i class="fas fa-paper-plane me-2"></i> Ajukan Barang Saya
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm border-0" style="border-radius: 20px;">
                <div class="card-header bg-white pt-4 pb-0 border-0">
                    <h5 class="fw-bold"><i class="fas fa-history text-secondary me-2"></i> Riwayat Barang Titipan Saya</h5>
                </div>
                <div class="card-body p-4">
                    <?php
                        // Ambil riwayat titipan milik user yang sedang login
                        $titipans = \App\Models\TitipLelang::where('user_id', auth()->id())->latest()->get();
                    ?>

                    <?php $__empty_1 = true; $__currentLoopData = $titipans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="card border mb-3 shadow-sm" style="border-radius: 15px;">
                            <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="<?php echo e(asset('storage/titip_lelang/' . $t->foto_barang)); ?>" class="rounded shadow-sm" style="width: 70px; height: 70px; object-fit: cover;">
                                    <div>
                                        <h6 class="fw-bold mb-1"><?php echo e($t->nama_barang); ?></h6>
                                        <small class="text-primary fw-bold">Rp <?php echo e(number_format($t->harga_awal, 0, ',', '.')); ?></small>
                                        <div class="mt-1">
                                            <?php if($t->status == 'pending'): ?>
                                                <span class="badge bg-warning"><i class="fas fa-hourglass-half"></i> Mengecek Dokumen</span>
                                            <?php elseif($t->status == 'menunggu_barang'): ?>
                                                <span class="badge bg-info animate-pulse"><i class="fas fa-truck-loading"></i> Menunggu Paket Fisik</span>
                                            <?php elseif($t->status == 'barang_dikirim'): ?>
                                                <span class="badge bg-primary"><i class="fas fa-truck"></i> Sedang di Jalan</span>
                                            <?php elseif($t->status == 'disetujui'): ?>
                                                <span class="badge bg-success"><i class="fas fa-check-circle"></i> Live di Web</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger"><i class="fas fa-times-circle"></i> Ditolak</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-end">
                                    <?php if($t->status == 'menunggu_barang'): ?>
                                        <div class="alert alert-warning p-2 small mb-2 text-start">
                                            <b>Kirim paket ke Gudang:</b><br>
                                            <i>Jl. LelangKu No. 12, Jakarta Timur (11223)</i>
                                        </div>
                                        <button class="btn btn-sm btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalResi<?php echo e($t->id); ?>">
                                            <i class="fas fa-edit me-1"></i> Input Resi
                                        </button>
                                    <?php elseif($t->status == 'barang_dikirim'): ?>
                                        <div class="bg-light p-2 rounded border text-start">
                                            <small class="text-muted d-block">Resi Anda:</small>
                                            <strong class="text-dark"><?php echo e($t->resi_ke_admin); ?></strong>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-box-open fa-3x text-light mb-3"></i>
                            <h6 class="text-muted">Belum ada barang yang Anda titipkan.</h6>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if(isset($titipans)): ?>
    <?php $__currentLoopData = $titipans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($t->status == 'menunggu_barang'): ?>
            <div class="modal fade text-start" id="modalResi<?php echo e($t->id); ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="border-radius: 15px;">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold">Input Resi Pengiriman</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="<?php echo e(route('customer.titip.kirim_resi', $t->id)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="modal-body">
                                <p class="small text-muted mb-3">Masukkan nomor resi pengiriman Anda di bawah ini agar Admin dapat melacak paket <b><?php echo e($t->nama_barang); ?></b>.</p>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Nomor Resi & Kurir</label>
                                    <input type="text" name="resi_ke_admin" class="form-control" required placeholder="Contoh: J&T - JP1234567890">
                                </div>
                            </div>
                            <div class="modal-footer border-0 pt-0">
                                <button type="submit" class="btn btn-primary w-100 fw-bold shadow-sm">Kirim Resi Sekarang</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('formTitip')?.addEventListener('submit', function(e) {
        e.preventDefault(); 
        let form = this;
        Swal.fire({
            title: 'Apakah data sudah benar?',
            text: "Pastikan nama, harga, deskripsi, KTP, dan TTD sudah sesuai.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#1e3a8a',
            cancelButtonColor: '#dc3545',
            confirmButtonText: 'Ya, Ajukan Sekarang!',
            cancelButtonText: 'Cek Kembali'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Mengirim Pengajuan...',
                    text: 'Mohon tunggu sebentar.',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading() }
                });
                form.submit(); 
            }
        });
    });
</script>
</body>
</html>
<?php echo $__env->make('frontend.welcome', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Sistem Lelang\resources\views/frontend/titip.blade.php ENDPATH**/ ?>