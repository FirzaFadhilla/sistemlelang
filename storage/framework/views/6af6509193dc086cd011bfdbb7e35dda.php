

<?php $__env->startSection('content'); ?>

<div class="row">
    <div class="col-12">

        <a href="<?php echo e(route('backend.item.index')); ?>">
            <button type="button" class="btn btn-secondary mb-3">
                <i class="fas fa-arrow-left"></i> Kembali
            </button>
        </a>

        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="card-title mb-4">Detail Barang Lelang</h4>
                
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
                            <td>Rp <?php echo e(number_format($item->starting_price, 0, ',', '.')); ?></td>
                        </tr>
                        <tr>
                            <th>Bid Tertinggi</th>
                            <td>
                                <?php
                                    $highest = $item->bids->max('bid_price');
                                ?>
                                <span class="badge bg-primary fs-6">
                                    Rp <?php echo e(number_format($highest ?? $item->starting_price, 0, ',', '.')); ?>

                                </span>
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
                    <i class="fas fa-edit"></i> Edit Barang
                </a>

                <hr class="my-5">

                <!-- ================= MULAI BAGIAN LIVE BID ================= -->
                <div class="row">
                    <!-- Kolom Riwayat Penawaran -->
                    <div class="col-md-7">
                        <h5 class="mb-3"><i class="fas fa-history text-primary"></i> Riwayat Penawaran</h5>
                        <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                            <table class="table table-sm table-bordered table-hover">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>Waktu</th>
                                        <th>Nama Penawar</th>
                                        <th>Nominal Bid</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    
                                    <?php $__empty_1 = true; $__currentLoopData = $item->bids()->orderBy('bid_price', 'desc')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bid): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td class="text-muted"><?php echo e($bid->created_at->diffForHumans()); ?></td>
                                        <td class="fw-bold"><?php echo e($bid->bidder_name); ?></td>
                                        <td class="text-success fw-bold">Rp <?php echo e(number_format($bid->bid_price, 0, ',', '.')); ?></td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="3" class="text-center py-3 text-muted">Belum ada penawaran masuk.</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Kolom Form Penawaran -->
                    <div class="col-md-5">
                        <h5 class="mb-3"><i class="fas fa-gavel text-primary"></i> Ajukan Penawaran</h5>
                        
                        <?php if(now() <= $item->auction_end): ?>
                            <div class="card border-primary">
                                <div class="card-body bg-light">
                                    <form id="backendBidForm">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="item_id" value="<?php echo e($item->id); ?>">
                                        
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Nominal Bid Baru</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-primary text-white">Rp</span>
                                                <input type="number" name="bid_price" class="form-control form-control-lg" placeholder="Masukkan harga..." required>
                                            </div>
                                            <small class="text-muted">Harus lebih tinggi dari: Rp <?php echo e(number_format($highest ?? $item->starting_price, 0, ',', '.')); ?></small>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary w-100 fw-bold">
                                            Bid Sekarang
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-danger text-center">
                                <i class="fas fa-times-circle"></i> Waktu lelang untuk barang ini sudah berakhir.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <!-- ================= AKHIR BAGIAN LIVE BID ================= -->

            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script>
document.getElementById('backendBidForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    let formData = new FormData(this);
    let submitBtn = this.querySelector('button[type="submit"]');
    let originalText = submitBtn.innerHTML;
    
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

    // Pastikan route ini sesuai dengan route yang Anda buat di web.php
    fetch('<?php echo e(route("bid.store")); ?>', {
        method: 'POST',
        body: formData, 
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(async response => {
        const data = await response.json();
        if (!response.ok) throw data;
        return data;
    })
    .then(data => {
        if (data.error) {
            alert(data.error);
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        } else {
            // Sukses! Reload halaman untuk memunculkan bid di tabel riwayat
            window.location.reload();
        }
    })
    .catch(err => {
        console.error("Error Detail:", err);
        alert('Terjadi kesalahan! Pastikan harga lebih tinggi dari bid saat ini.');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('backend.v_layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Sistem Lelang\resources\views/backend/v_item/show.blade.php ENDPATH**/ ?>