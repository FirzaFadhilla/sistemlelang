
<?php $__env->startSection('title', 'Verifikasi Pembayaran'); ?>
<?php $__env->startSection('content'); ?>

<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Dashboard /</span> Verifikasi Pembayaran</h4>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white pt-4 pb-2">
        <h5 class="fw-bold text-dark"><i class="bx bx-check-shield text-primary me-2"></i> Verifikasi Pembayaran Lelang</h5>
    </div>
    <div class="table-responsive text-nowrap px-4 pb-4">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Barang</th>
                    <th>Pemenang & Pengiriman</th>
                    <th>Total Bayar</th>
                    <th>Bukti Transfer</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                <?php $__empty_1 = true; $__currentLoopData = $allTransactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?php echo e(asset('storage/' . $tx->item->image)); ?>" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                <span class="fw-bold text-dark"><?php echo e($tx->item->name); ?></span>
                            </div>
                        </td>
                        
                        <!-- KOLOM PEMENANG & PENGIRIMAN YANG SUDAH DIPERCANTIK -->
                        <td>
                            <?php if($tx->nama_penerima): ?>
                                <div class="d-flex flex-column gap-1">
                                    <!-- Nama Penerima -->
                                    <strong class="text-dark d-block">
                                        <i class="bx bx-user text-primary me-1"></i> <?php echo e($tx->nama_penerima); ?>

                                    </strong>
                                    
                                    <!-- No HP -->
                                    <?php if($tx->no_hp): ?>
                                    <span class="text-muted small">
                                        <i class="bx bx-phone text-success me-1"></i> <?php echo e($tx->no_hp); ?>

                                    </span>
                                    <?php endif; ?>
                                    
                                    <!-- Alamat Lengkap -->
                                    <span class="text-muted small text-wrap mt-1" style="max-width: 250px; line-height: 1.4;">
                                        <i class="bx bx-map text-danger me-1"></i> <?php echo e($tx->alamat); ?>

                                    </span>
                                    
                                    <!-- Kurir & Layanan -->
                                    <?php if($tx->nama_kurir): ?>
                                    <div class="mt-2">
                                        <span class="badge bg-label-info fw-bold shadow-sm">
                                            <i class="bx bx-package me-1"></i> <?php echo e($tx->nama_kurir); ?>

                                        </span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <span class="text-muted fst-italic small">Belum mengisi data alamat</span>
                            <?php endif; ?>
                        </td>

                        <td class="fw-bold text-primary">
                            Rp <?php echo e(number_format($tx->total_price, 0, ',', '.')); ?>

                        </td>
                        <td>
                            <?php if($tx->bukti_transfer): ?>
                                <button type="button" class="btn btn-xs btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalBukti<?php echo e($tx->id); ?>">
                                    <i class="bx bx-image-alt me-1"></i> Lihat Bukti
                                </button>

                                <div class="modal fade" id="modalBukti<?php echo e($tx->id); ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
                                            <div class="modal-header border-0 pb-0">
                                                <h5 class="modal-title fw-bold">Bukti Transfer - <?php echo e($tx->item->name); ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center p-4">
                                                <img src="<?php echo e(asset('storage/bukti_transfer/' . $tx->bukti_transfer)); ?>" class="img-fluid rounded shadow-sm" alt="Bukti Transfer" style="max-height: 450px;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <span class="badge bg-label-secondary">Belum Upload</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($tx->status == 'pending' || $tx->status == 'pending_dp'): ?>
                                <span class="badge bg-label-warning">Belum Bayar</span>
                            <?php elseif($tx->status == 'waiting_approval'): ?>
                                <span class="badge bg-label-info animate-pulse">Menunggu ACC</span>
                            <?php elseif($tx->status == 'completed'): ?>
                                <span class="badge bg-label-success">Selesai / Lunas</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($tx->status == 'waiting_approval'): ?>
                                <form action="<?php echo e(route('backend.transaction.acc', $tx->id)); ?>" method="POST" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-success btn-sm fw-bold" onclick="return confirm('Apakah Anda sudah mengecek bukti transfer dan ingin meng-ACC transaksi ini?')">
                                        <i class="bx bx-check me-1"></i> ACC Pembayaran
                                    </button>
                                </form>
                            <?php elseif($tx->status == 'completed'): ?>
                                <button type="button" class="btn btn-outline-success btn-sm" disabled>
                                    <i class="bx bx-check-double me-1"></i> Terverifikasi
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-light btn-sm" disabled>-</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada data transaksi lelang masuk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.v_layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Sistem Lelang\resources\views/backend/v_transaksi/index.blade.php ENDPATH**/ ?>