

<?php $__env->startSection('content'); ?>
<div class="col-12">
    <a href="<?php echo e(route('backend.kategori.create')); ?>" class="btn btn-primary mb-3">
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
                        <?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kategori): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($loop->iteration); ?></td>
                            <td><?php echo e($kategori->nama_kategori); ?></td>
                            <td>
                                <form action="<?php echo e(route('backend.kategori.destroy', $kategori->id)); ?>" method="POST">
                                    <a href="<?php echo e(route('backend.kategori.edit', $kategori->id)); ?>" class="btn btn-warning btn-sm text-white">Edit</a>
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus kategori ini?')">Hapus</button>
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
<?php echo $__env->make('backend.v_layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\peternakan baru banget_2\resources\views/backend/v_kategori/index.blade.php ENDPATH**/ ?>