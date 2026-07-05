 

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($item->name); ?> - LelangKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
    <style>
        body { background-color: #f4f7fa; font-family: 'Plus Jakarta Sans', sans-serif; }
        .product-img { border-radius: 20px; width: 100%; object-fit: cover; max-height: 500px; }
        .bid-card { border: none; border-radius: 20px; background: white; }
        .highest-price { font-size: 2.5rem; color: #1e3a8a; font-weight: 700; }
        .bid-history { max-height: 400px; overflow-y: auto; }
        .bid-item { border-left: 4px solid #3b82f6; transition: 0.3s; }
        .bid-item.new { background-color: #e0f2fe; animation: highlight 2s; }
        @keyframes highlight { from { background: #bae6fd; } to { background: white; } }
    </style>
</head>
<body class="py-5">

<div class="container mt-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(route('landing')); ?>">Beranda</a></li>
            <li class="breadcrumb-item active"><?php echo e($item->name); ?></li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-7 mb-4">
            <img src="<?php echo e(asset('storage/'.$item->image)); ?>" class="product-img shadow-sm mb-4">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                <span class="badge bg-soft-primary text-primary mb-2 w-25"><?php echo e($item->kategori->nama_kategori ?? 'Umum'); ?></span>
                <h2 class="fw-bold"><?php echo e($item->name); ?></h2>
                <hr>
                <h5>Deskripsi Barang</h5>
                <p class="text-muted" style="line-height: 1.8;"><?php echo e($item->description); ?></p>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card bid-card shadow-lg p-4 sticky-top" style="top: 100px;">
                <div class="text-center mb-4">
                    <small class="text-muted fw-bold">HARGA TERTINGGI SAAT INI</small>
                    <div class="highest-price" id="live-highest-price">
    Rp <?php echo e(number_format($item->bids->max('bid_price') ?? $item->starting_price, 0, ',', '.')); ?>

</div>
                </div>

                <?php if(auth()->guard()->check()): ?>
                <form id="bidForm" class="mb-4">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="item_id" value="<?php echo e($item->id); ?>">
                    <input type="hidden" name="bidder_name" value="<?php echo e(Auth::user()->name); ?>">
                    
                    <div class="input-group input-group-lg mb-3">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="bid_price" id="bid_input" class="form-control" placeholder="Masukkan angka..." required>
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow">
                        <i class="fas fa-gavel me-2"></i> Ajukan Penawaran
                    </button>
                </form>
                <?php else: ?>
                <div class="alert alert-warning text-center rounded-4">
                    Silakan <a href="<?php echo e(route('backend.login')); ?>" class="fw-bold">Login</a> untuk ikut lelang.
                </div>
                <?php endif; ?>

                <h6 class="fw-bold mb-3"><i class="fas fa-history me-2"></i> Riwayat Penawaran Terakhir</h6>
                <div class="bid-history" id="bid-list">
                    <?php $__empty_1 = true; $__currentLoopData = $item->bids; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bid): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="card mb-2 bid-item p-3 shadow-sm border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong class="d-block"><?php echo e($bid->bidder_name); ?></strong>
                                <small class="text-muted"><?php echo e($bid->created_at->diffForHumans()); ?></small>
                            </div>
                            <span class="fw-bold text-primary">Rp <?php echo e(number_format($bid->bid_price, 0, ',', '.')); ?></span>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-center text-muted py-3" id="no-bid-msg">Belum ada penawaran. Jadi yang pertama!</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // 1. Pastikan Pusher sudah inisialisasi dengan benar
var pusher = new Pusher('<?php echo e(env("PUSHER_APP_KEY")); ?>', { 
    cluster: '<?php echo e(env("PUSHER_APP_CLUSTER")); ?>' 
});

var channel = pusher.subscribe('auction.<?php echo e($item->id); ?>');

// 2. Dengarkan event 'bid.new'
channel.bind('bid.new', function(data) {
    console.log('Ada bid baru masuk!', data); // Cek di console kalau ini muncul

    // Update Harga Tertinggi (Pastikan angka Rp 10.000 itu dibungkus id="live-highest-price")
    let formattedPrice = new Intl.NumberFormat('id-ID').format(data.bid.bid_price);
    let highestElement = document.getElementById('live-highest-price');
    
    if(highestElement) {
        highestElement.innerText = 'Rp ' + formattedPrice;
    }

    // Tambahkan baris baru ke Riwayat Penawaran
    let bidList = document.getElementById('bid-list');
    let noBidMsg = document.getElementById('no-bid-msg');
    
    if(noBidMsg) noBidMsg.remove(); // Hapus tulisan "Belum ada penawaran"

    let newBidHtml = `
        <div class="card mb-2 bid-item new p-3 shadow-sm border-0">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <strong class="d-block">${data.bid.bidder_name}</strong>
                    <small class="text-muted">Baru saja</small>
                </div>
                <span class="fw-bold text-primary">Rp ${formattedPrice}</span>
            </div>
        </div>
    `;
    
    if(bidList) {
        bidList.insertAdjacentHTML('afterbegin', newBidHtml);
    }
});

    // 3. Handle Submit via AJAX (Agar tidak refresh)
    document.getElementById('bidForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Ambil semua data langsung dari form (termasuk <?php echo csrf_field(); ?>)
    let formData = new FormData(this);

    fetch('<?php echo e(route("bid.store")); ?>', {
        method: 'POST',
        body: formData, // Langsung kirim formData
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json()) // Ubah respon ke JSON
    .then(data => {
        if (data.error) {
            // Jika ada pesan error dari Laravel (misal: bid kurang tinggi)
            alert(data.error);
        } else {
            // Jika sukses
            alert('Bid Berhasil Dikirim!');
            document.getElementById('bid_input').value = '';
        }
    })
    .catch(err => {
        console.error(err);
        alert('Terjadi error koneksi atau server. Cek Inspect Element > Console.');
    });
});
</script>

</body>
</html>
<?php echo $__env->make('frontend.welcome', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\peternakan baru banget_2\resources\views/frontend/detail.blade.php ENDPATH**/ ?>