

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="card-title mb-4">Edit Barang Lelang</h4>

            
            <form action="<?php echo e(route('backend.item.update', $item->id)); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div class="mb-3">
                    <label class="form-label">Gambar Barang (Biarkan kosong jika tidak ingin mengubah)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    <?php if($item->image): ?>
                        <div class="mt-2">
                            <img src="<?php echo e(asset('storage/' . $item->image)); ?>" alt="Gambar" width="100" class="img-thumbnail">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="name" class="form-control" value="<?php echo e($item->name); ?>" required>
                </div>

                
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($k->id); ?>" <?php echo e($item->kategori_id == $k->id ? 'selected' : ''); ?>>
                                <?php echo e($k->nama_kategori); ?>

                            </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga Awal (Rp)</label>
                    <input type="number" name="starting_price" class="form-control" value="<?php echo e($item->starting_price); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Waktu Berakhir Lelang</label>
                    <input type="datetime-local" name="auction_end" class="form-control" 
                           value="<?php echo e(date('Y-m-d\TH:i', strtotime($item->auction_end))); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Barang</label>
                    <textarea name="description" class="form-control" rows="5" required><?php echo e($item->description); ?></textarea>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Data
                    </button>
                    <a href="<?php echo e(route('backend.item.index')); ?>" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.v_layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\peternakan baru banget_2\resources\views/backend/v_item/edit.blade.php ENDPATH**/ ?>