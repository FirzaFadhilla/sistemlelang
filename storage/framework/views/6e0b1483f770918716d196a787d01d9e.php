

<?php $__env->startSection('content'); ?>

<div class="row">
    <div class="col-12">

        <a href="<?php echo e(route('backend.item.index')); ?>">
            <button type="button" class="btn btn-secondary mb-3">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
        </a>

        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-4">Detail Barang Lelang</h4>
<div class="card-body">
    <?php if($item->image): ?>
        <div class="text-center mb-4">
            <img src="<?php echo e(asset('storage/' . $item->image)); ?>" alt="<?php echo e($item->name); ?>" class="img-fluid rounded shadow-sm" style="max-height: 300px; object-fit: cover;">
        </div>
    <?php else: ?>
        <div class="alert alert-secondary text-center">Tidak ada gambar untuk barang ini.</div>
    <?php endif; ?>
    
                <div class="table-responsive">
                    <table class="table table-striped">
                        <tr>
                            <th width="200px">ID</th>
                            <td><?php echo e($item->id); ?></td>
                        </tr>
                        <tr>
                            <th>Nama Barang</th>
                            <td><?php echo e($item->name); ?></td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td><?php echo e($item->description); ?></td>
                        </tr>
                        <tr>
                            <th>Harga Awal</th>
                            <td>Rp <?php echo e(number_format($item->starting_price)); ?></td>
                        </tr>
                        <tr>
                            <th>Bid Tertinggi</th>
                            <td>
                                <?php
                                    $highest = $item->bids->max('bid_price');
                                ?>
                                Rp <?php echo e(number_format($highest ?? $item->starting_price)); ?>

                            </td>
                        </tr>
                        <tr>
                            <th>Waktu Berakhir</th>
                            <td><?php echo e($item->auction_end); ?></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <?php if(now() > $item->auction_end): ?>
                                    <span class="badge bg-danger">Selesai</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </div>

               

                <a href="<?php echo e(route('backend.item.edit', $item->id)); ?>" class="btn btn-warning mt-3">
                    <i class="fas fa-edit"></i> Edit
                </a>

            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.v_layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\peternakan baru banget_2\resources\views/backend/v_item/show.blade.php ENDPATH**/ ?>