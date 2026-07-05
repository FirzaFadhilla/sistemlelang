

<?php $__env->startSection('title', $judul ?? 'Detail Pengguna'); ?>

<?php $__env->startSection('content'); ?>
<!-- contentAwal -->

<div class="row">
    <div class="col-lg-6 col-md-8 mx-auto">
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><?php echo e($judul ?? 'Detail User'); ?></h4>
                <a href="<?php echo e(route('backend.user.index')); ?>" class="btn btn-sm btn-light">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
            
            <div class="card-body">
                
                <div class="text-center mb-4">
                    
                    <?php if($show->foto): ?>
                        <img src="<?php echo e(asset('storage/img-user/' . $show->foto)); ?>" 
                             alt="<?php echo e($show->nama); ?>" 
                             class="rounded-circle border border-3 border-secondary" 
                             style="width: 150px; height: 150px; object-fit: cover;">
                    <?php else: ?>
                        <img src="<?php echo e(asset('assets/images/users/default.png')); ?>" 
                             alt="<?php echo e($show->foto); ?>"
                             class="rounded-circle border border-3 border-secondary" 
                             style="width: 150px; height: 150px; object-fit: cover;">
                    <?php endif; ?>
                    <h5 class="mt-3 mb-1"><?php echo e($show->nama); ?></h5>
                    <p class="text-muted"><?php echo e($show->email); ?></p>
                </div>

                <div class="border-top pt-3">
                    <table class="table table-borderless table-sm">
                        <tr>
                            <td style="width: 30%;"><strong>Role</strong></td>
                            <td>:</td>
                            <td>
                                <?php if($show->role == 1): ?>
                                <span class="badge bg-success text-white">Super Admin</span>
                                <?php elseif($show->role == 0): ?>
                                <span class="badge bg-primary text-white">Admin</span>
                                <?php else: ?>
                                <span class="badge bg-info text-white">User Biasa</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Status Akun</strong></td>
                            <td>:</td>
                            <td>
                                <?php if($show->status == 1): ?>
                                <span class="badge bg-success text-white">Aktif</span>
                                <?php elseif($show->status == 0): ?>
                                <span class="badge bg-danger text-white">NonAktif</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Nomor HP</strong></td>
                            <td>:</td>
                            <td><?php echo e($show->hp ?? '-'); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Bergabung Sejak</strong></td>
                            <td>:</td>
                            <td><?php echo e($show->created_at->format('d M Y')); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Terakhir Diperbarui</strong></td>
                            <td>:</td>
                            <td><?php echo e($show->updated_at->diffForHumans()); ?></td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="card-footer text-center">
                <a href="<?php echo e(route('backend.user.edit', $show->id_akun)); ?>" class="btn btn-warning text-white">
                    <i class="far fa-edit"></i> Edit Data
                </a>
            </div>
        </div>
    </div>
</div>

<!-- contentAkhir -->
<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.v_layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\peternakan baru banget_2\resources\views/backend/v_user/show.blade.php ENDPATH**/ ?>