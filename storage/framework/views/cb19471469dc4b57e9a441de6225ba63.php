

<?php $__env->startSection('content'); ?>

<div class="col-12">

    <a href="<?php echo e(route('backend.item.create')); ?>">
        <button class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Tambah Barang
        </button>
    </a>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Data Barang Lelang</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Gambar</th> <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Harga Awal</th>
                            <th>Bid Tertinggi</th>
                            <th>Waktu Berakhir</th>
                            <th>Status</th>
                            <th width="220px">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            
                            <td>
                                <?php if($item->image): ?>
                                    <img src="<?php echo e(asset('storage/' . $item->image)); ?>" alt="Gambar" class="img-thumbnail" style="width: 70px; height: 70px; object-fit: cover;">
                                <?php else: ?>
                                    <span class="badge bg-secondary">No Image</span>
                                <?php endif; ?>
                            </td>

                            <td><?php echo e($item->name); ?></td>
                            
                            <td>
    <span class="badge bg-info">
        <?php echo e($item->kategori->nama_kategori ?? 'Tanpa Kategori'); ?>

    </span>
</td>

                            <td>Rp <?php echo e(number_format($item->starting_price, 0, ',', '.')); ?></td>

                            <td>
                                <?php
                                    $highest = $item->bids->max('bid_price');
                                ?>
                                Rp <?php echo e(number_format($highest ?? $item->starting_price, 0, ',', '.')); ?>

                            </td>

                            <td><?php echo e(\Carbon\Carbon::parse($item->auction_end)->format('d/m/Y H:i')); ?></td>

                            <td>
                                <?php if(now() > $item->auction_end): ?>
                                    <span class="badge bg-danger">Selesai</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a href="<?php echo e(route('backend.item.show', $item->id)); ?>" class="btn btn-info btn-sm text-white">Detail</a>
                                <a href="<?php echo e(route('backend.item.edit', $item->id)); ?>" class="btn btn-warning btn-sm text-white">Edit</a>

                                <form action="<?php echo e(route('backend.item.destroy', $item->id)); ?>" method="POST" style="display:inline-block">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.v_layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\peternakan baru banget_2\resources\views/backend/v_item/index.blade.php ENDPATH**/ ?>