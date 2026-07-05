
<?php $__env->startSection('title', 'Lelang Yang Diikuti'); ?>
<?php $__env->startSection('content'); ?>

<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Customer /</span> Lelang Yang Diikuti</h4>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white pt-4 pb-2">
        <h5 class="fw-bold text-dark"><i class="bx bx-gavel text-primary me-2"></i> Status Penawaran Aktif Anda</h5>
    </div>
    
    <div class="table-responsive text-nowrap px-4 pb-4">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Harga Pasar Saat Ini</th>
                    <th>Bid Tertinggi Anda</th>
                    <th>Sisa Waktu</th>
                    <th>Status Posisi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                <?php $__empty_1 = true; $__currentLoopData = $lelangDiikuti; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $myHighestBid = $item->bids()->where('bidder_name', Auth::user()->nama)->max('bid_price');
                        $liveHighestBid = $item->bids()->max('bid_price');
                        $isCurrentHighest = ($myHighestBid == $liveHighestBid);
                    ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?php echo e(asset('storage/' . $item->image)); ?>" class="rounded" style="width: 45px; height: 45px; object-fit: cover;">
                                <span class="fw-bold text-dark"><?php echo e($item->name); ?></span>
                            </div>
                        </td>
                        <td class="fw-bold text-primary">Rp <?php echo e(number_format($liveHighestBid, 0, ',', '.')); ?></td>
                        <td class="fw-bold text-dark">Rp <?php echo e(number_format($myHighestBid, 0, ',', '.')); ?></td>
                        <td><small class="text-muted"><i class="bx bx-time me-1"></i><?php echo e(\Carbon\Carbon::parse($item->auction_end)->diffForHumans(null, true)); ?> lagi</small></td>
                        <td>
                            <?php if($isCurrentHighest): ?>
                                <span class="badge bg-label-success"><i class="bx bx-trending-up me-1"></i> Tertinggi (Aman)</span>
                            <?php else: ?>
                                <span class="badge bg-label-danger"><i class="bx bx-error-circle me-1"></i> Tersalip!</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="<?php echo e(route('lelang.show', $item->id)); ?>" class="btn btn-xs btn-outline-primary fw-bold" target="_blank">
                                <i class="bx bx-link-external me-1"></i> Pantau / Bid
                            </a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Anda tidak sedang mengikuti penawaran lelang manapun.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.v_layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Sistem Lelang\resources\views/backend/v_customer/bid_index.blade.php ENDPATH**/ ?>