
<?php $__env->startSection('title', 'Titip Lelang Saya'); ?>
<?php $__env->startSection('content'); ?>

<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Customer /</span> Titip Lelang Saya</h4>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white pt-4 pb-2 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold text-dark m-0"><i class="bx bx-package text-primary me-2"></i> Riwayat Pengajuan Barang</h5>
        <a href="<?php echo e(route('titip.create')); ?>" class="btn btn-primary btn-sm fw-bold"><i class="bx bx-plus me-1"></i> Tambah Titipan Baru</a>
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
                <?php $__empty_1 = true; $__currentLoopData = $titipan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td><strong class="text-dark"><?php echo e($t->nama_barang); ?></strong></td>
                        <td><span class="badge bg-label-secondary"><?php echo e($t->kategori->nama_kategori ?? 'Umum'); ?></span></td>
                        <td class="fw-bold text-primary">Rp <?php echo e(number_format($t->harga_awal, 0, ',', '.')); ?></td>
                        <td>
                            <img src="<?php echo e(asset('storage/titip_lelang/' . $t->foto_barang)); ?>" class="rounded shadow-sm" style="width: 50px; height: 50px; object-fit: cover;">
                        </td>
                        <td>
                            <?php if($t->status == 'pending'): ?>
                                <span class="badge bg-label-warning"><i class="bx bx-time-five me-1"></i> Menunggu Konfirmasi</span>
                            <?php elseif($t->status == 'disetujui'): ?>
                                <span class="badge bg-label-success"><i class="bx bx-check-circle me-1"></i> Disetujui & Tayang</span>
                            <?php else: ?>
                                <span class="badge bg-label-danger"><i class="bx bx-x-circle me-1"></i> Ditolak</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Anda belum pernah menitipkan barang untuk dilelang.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.v_layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Sistem Lelang\resources\views/backend/v_customer/titip_index.blade.php ENDPATH**/ ?>