
<?php $__env->startSection('title', 'Kelola Titip Lelang'); ?>
<?php $__env->startSection('content'); ?>

<h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Dashboard /</span> Kelola Titip Lelang</h4>

<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white pt-4 pb-2">
        <h5 class="fw-bold text-dark"><i class="bx bx-package text-primary me-2"></i> Daftar Pengajuan Titip Lelang</h5>
    </div>
    
    <div class="table-responsive text-nowrap px-4 pb-4">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Pengaju</th>
                    <th>Barang & Kategori</th>
                    <th>Harga Awal</th>
                    <th class="text-center">Dokumen (Foto, KTP, TTD)</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                <?php $__empty_1 = true; $__currentLoopData = $titipan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($loop->iteration); ?></td>
                        <td>
                            <strong class="text-dark d-block"><?php echo e($t->user->nama ?? ''); ?></strong>
                            <small class="text-muted"><?php echo e($t->user->email ?? ''); ?></small>
                        </td>
                        <td>
                            <strong class="text-dark d-block"><?php echo e($t->nama_barang); ?></strong>
                            <span class="badge bg-label-info"><?php echo e($t->kategori->nama_kategori ?? 'Umum'); ?></span>
                        </td>
                        <td class="fw-bold text-primary">Rp <?php echo e(number_format($t->harga_awal, 0, ',', '.')); ?></td>
                        
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalBarang<?php echo e($t->id); ?>" title="Foto Barang">
                                    <i class="bx bx-image-alt"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#modalKtp<?php echo e($t->id); ?>" title="Foto KTP">
                                    <i class="bx bx-id-card"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#modalTtd<?php echo e($t->id); ?>" title="Tanda Tangan">
                                    <i class="bx bx-pen"></i>
                                </button>
                            </div>

                            <div class="modal fade" id="modalBarang<?php echo e($t->id); ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 shadow-lg" style="border-radius: 15px;"><div class="modal-header border-0 pb-0"><h5 class="modal-title fw-bold">Foto Barang</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body text-center p-4"><img src="<?php echo e(asset('storage/titip_lelang/' . $t->foto_barang)); ?>" class="img-fluid rounded shadow-sm" style="max-height: 400px;"></div></div></div>
                            </div>
                            
                            <div class="modal fade" id="modalKtp<?php echo e($t->id); ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 shadow-lg" style="border-radius: 15px;"><div class="modal-header border-0 pb-0"><h5 class="modal-title fw-bold">KTP Pengaju</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body text-center p-4"><img src="<?php echo e(asset('storage/titip_lelang/' . $t->file_ktp)); ?>" class="img-fluid rounded shadow-sm" style="max-height: 400px;"></div></div></div>
                            </div>

                            <div class="modal fade" id="modalTtd<?php echo e($t->id); ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 shadow-lg" style="border-radius: 15px;"><div class="modal-header border-0 pb-0"><h5 class="modal-title fw-bold">Tanda Tangan Pengaju</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body text-center p-4"><img src="<?php echo e(asset('storage/titip_lelang/' . $t->file_ttd)); ?>" class="img-fluid rounded bg-light p-3 border" style="max-height: 400px;"></div></div></div>
                            </div>
                        </td>

                        <td>
                            <?php if($t->status == 'pending'): ?>
                                <span class="badge bg-label-warning animate-pulse">1. Cek Dokumen</span>
                            <?php elseif($t->status == 'menunggu_barang'): ?>
                                <span class="badge bg-label-info">2. Menunggu Paket Fisik</span>
                            <?php elseif($t->status == 'barang_dikirim'): ?>
                                <span class="badge bg-label-primary animate-pulse">3. Paket Sedang Dikirim</span>
                                <small class="d-block mt-1 fw-bold text-dark">Resi: <?php echo e($t->resi_ke_admin); ?></small>
                            <?php elseif($t->status == 'disetujui'): ?>
                                <span class="badge bg-label-success">4. Live di Web</span>
                            <?php else: ?>
                                <span class="badge bg-label-danger">Ditolak</span>
                            <?php endif; ?>
                        </td>
                        
                        <td>
                            <?php if($t->status == 'pending'): ?>
                                <div class="d-flex gap-2">
                                    <form action="<?php echo e(route('backend.titip.approve_dokumen', $t->id)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-warning btn-sm fw-bold text-dark" onclick="return confirm('Dokumen valid? Lanjut minta customer mengirimkan barang fisiknya?')">
                                            <i class="bx bx-package"></i> Minta Kirim Barang
                                        </button>
                                    </form>
                                    <form action="<?php echo e(route('backend.titip.reject', $t->id)); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="btn btn-danger btn-sm fw-bold" onclick="return confirm('Yakin ingin menolak pengajuan ini?')">
                                            <i class="bx bx-x"></i> Tolak
                                        </button>
                                    </form>
                                </div>
                                
                            <?php elseif($t->status == 'menunggu_barang'): ?>
                                <button type="button" class="btn btn-outline-info btn-sm" disabled>
                                    <i class="bx bx-time-five me-1"></i> Menunggu Customer
                                </button>
                                
                            <?php elseif($t->status == 'barang_dikirim'): ?>
                                <form action="<?php echo e(route('backend.titip.approve_final', $t->id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="btn btn-primary btn-sm fw-bold" onclick="return confirm('Apakah paket sudah Anda terima, Anda bongkar, dan barangnya terbukti ASLI? Jika Ya, barang akan langsung Tayang di halaman utama!')">
                                        <i class="bx bx-check-shield"></i> Terima & Tayangkan Live
                                    </button>
                                </form>
                                
                            <?php elseif($t->status == 'disetujui'): ?>
                                <button type="button" class="btn btn-outline-success btn-sm" disabled>
                                    <i class="bx bx-check-double me-1"></i> Sedang Tayang
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-outline-danger btn-sm" disabled>
                                    <i class="bx bx-block me-1"></i> Ditolak
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Belum ada pengajuan titip lelang dari customer.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('backend.v_layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Sistem Lelang\resources\views/backend/v_titip/index.blade.php ENDPATH**/ ?>