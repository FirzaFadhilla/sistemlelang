
<?php $__env->startSection('title', 'Rekap Lelang'); ?>
<?php $__env->startSection('content'); ?>
<div class="container-fluid">

    <h3 class="mb-4 fw-bold"><?php echo e($judul ?? 'Rekap Data Lelang'); ?></h3>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-body">
                    <h5 class="text-white"><i class="bx bx-box me-2"></i>Total Barang Lelang</h5>
                    <h2 class="text-white fw-bold m-0"><?php echo e($total_barang ?? 0); ?> <small class="fs-6 fw-normal">Item</small></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-success shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-body">
                    <h5 class="text-white"><i class="bx bx-transfer me-2"></i>Total Transaksi</h5>
                    <h2 class="text-white fw-bold m-0"><?php echo e($total_transaksi ?? 0); ?> <small class="fs-6 fw-normal">Selesai</small></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-white bg-info shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-body">
                    <h5 class="text-white"><i class="bx bx-package me-2"></i>Total Titip Lelang</h5>
                    <h2 class="text-white fw-bold m-0"><?php echo e($total_titipan ?? 0); ?> <small class="fs-6 fw-normal">Pengajuan</small></h2>
                </div>
            </div>
        </div>
    </div>

    <a href="<?php echo e(route('backend.rekap.pdf')); ?>" class="btn btn-danger mb-4 fw-bold shadow-sm" target="_blank">
        <i class="fas fa-file-pdf me-1"></i> Export PDF
    </a>

    <div class="card shadow-sm border-0 mb-4 rounded-4">
        <div class="card-header bg-white pt-4">
            <h5 class="fw-bold m-0"><i class="bx bx-box text-primary me-2"></i>5 Data Barang Lelang Terbaru</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga Awal</th>
                        <th>Waktu Berakhir</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $barang; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="fw-bold"><?php echo e($b->name); ?></td>
                        <td><?php echo e($b->kategori->nama_kategori ?? 'Umum'); ?></td>
                        <td class="text-primary fw-bold">Rp <?php echo e(number_format($b->starting_price, 0, ',', '.')); ?></td>
                        <td><?php echo e(\Carbon\Carbon::parse($b->auction_end)->format('d M Y, H:i')); ?></td>
                        <td>
                            <?php if(\Carbon\Carbon::parse($b->auction_end)->isFuture()): ?>
                                <span class="badge bg-label-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-label-secondary">Selesai</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center text-muted">Belum ada data barang lelang.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4 rounded-4">
        <div class="card-header bg-white pt-4">
            <h5 class="fw-bold m-0"><i class="bx bx-transfer text-success me-2"></i>5 Data Transaksi Terbaru</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Barang</th>
                        <th>Pemenang</th>
                        <th>Total Harga</th>
                        <th>Tujuan Pengiriman</th>
                        <th>Status Transaksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $transaksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="fw-bold"><?php echo e($tx->item->name ?? '-'); ?></td>
                        <td><?php echo e($tx->user->nama ?? 'Anonim'); ?></td>
                        <td class="text-success fw-bold">Rp <?php echo e(number_format($tx->total_price, 0, ',', '.')); ?></td>
                        <td><?php echo e($tx->nama_penerima ?? '-'); ?></td>
                        <td>
                            <?php if($tx->status == 'completed'): ?>
                                <span class="badge bg-label-success">Lunas</span>
                            <?php else: ?>
                                <span class="badge bg-label-warning">Proses</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center text-muted">Belum ada data transaksi.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4 rounded-4">
        <div class="card-header bg-white pt-4">
            <h5 class="fw-bold m-0"><i class="bx bx-package text-info me-2"></i>5 Pengajuan Titip Lelang Terbaru</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Pengaju</th>
                        <th>Barang Titipan</th>
                        <th>Harga Awal</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $titipan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($t->user->nama ?? 'Anonim'); ?></td>
                        <td class="fw-bold"><?php echo e($t->nama_barang); ?></td>
                        <td class="text-primary fw-bold">Rp <?php echo e(number_format($t->harga_awal, 0, ',', '.')); ?></td>
                        <td><?php echo e($t->created_at->format('d M Y')); ?></td>
                        <td>
                            <?php if($t->status == 'pending'): ?>
                                <span class="badge bg-label-warning">Menunggu</span>
                            <?php elseif($t->status == 'disetujui'): ?>
                                <span class="badge bg-label-success">Disetujui</span>
                            <?php else: ?>
                                <span class="badge bg-label-danger">Ditolak</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center text-muted">Belum ada data titip lelang.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-white bg-danger shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-body">
                <h5 class="text-white"><i class="bx bx-money-withdraw me-2"></i>Keuntungan Platform (5%)</h5>
                <?php
                    $totalFee = \App\Models\Transaction::where('status', 'completed')->sum('admin_fee');
                ?>
                <h2 class="text-white fw-bold m-0">Rp <?php echo e(number_format($totalFee, 0, ',', '.')); ?></h2>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.v_layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Sistem Lelang\resources\views/backend/v_rekap/index.blade.php ENDPATH**/ ?>