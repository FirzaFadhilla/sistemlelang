<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LelangKu - Platform Lelang Barang Terpercaya</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #eee;
        }
        .navbar-brand {
            font-size: 1.5rem;
            letter-spacing: -1px;
        }
        .hero-section {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            padding: 120px 0 80px 0;
            border-radius: 0 0 50px 50px;
        }
        .card {
            border: none;
            border-radius: 20px;
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
        }
        .card-img-top {
            height: 220px;
            object-fit: cover;
        }
        .badge-category {
            position: absolute;
            top: 15px;
            left: 15px;
            padding: 8px 15px;
            border-radius: 10px;
            font-weight: 600;
            background: rgba(255, 255, 255, 0.9);
            color: #1e3a8a;
            backdrop-filter: blur(5px);
        }
        .price-tag {
            font-size: 1.25rem;
            color: #1e3a8a;
        }
        .btn-primary {
            background-color: #1e3a8a;
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #1e40af;
        }
        .countdown-box {
            background: #fff5f5;
            color: #e11d48;
            padding: 8px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark" href="<?php echo e(route('backend.beranda')); ?>">
                <i class="fas fa-gavel text-primary me-2"></i>Lelang<span class="text-primary">Ku</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
    <a class="nav-link mx-2" href="<?php echo e(route('landing')); ?>">
        <i class="fas fa-home me-1"></i> Beranda
    </a>
</li>
                    <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle mx-2" href="#" id="navbarKategori" role="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fas fa-th-large me-1"></i> Kategori
    </a>
    <ul class="dropdown-menu shadow-sm border-0 animated fadeIn" aria-labelledby="navbarKategori" style="border-radius: 12px;">
        <li>
            <a class="dropdown-item py-2 fw-bold text-primary" href="<?php echo e(route('landing')); ?>">
                <i class="fas fa-list me-2"></i> Semua Kategori
            </a>
        </li>
        <li><hr class="dropdown-divider"></li>
        
        <?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li>
                <a class="dropdown-item py-2" href="<?php echo e(route('landing')); ?>?kategori=<?php echo e($k->id); ?>">
                    <i class="fas fa-chevron-right opacity-50 me-2" style="font-size: 0.8rem;"></i> <?php echo e($k->nama_kategori); ?>

                </a>
            </li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</li>
<?php if(auth()->guard()->check()): ?>
<li class="nav-item">
    <a class="nav-link mx-2" href="<?php echo e(route('titip.create')); ?>">
        <i class="fas fa-box-open me-1"></i> Titip Lelang
    </a>
</li>
<?php endif; ?>
                    <li class="nav-item">
    <a class="nav-link mx-2" href="<?php echo e(route('register')); ?>">
        <i class="fas fa-user-plus me-1"></i> Register
    </a>
</li>
                    <?php if(auth()->guard()->guest()): ?>
    
    <li class="nav-item">
        <a class="nav-link mx-2" href="<?php echo e(route('backend.login')); ?>">
            <i class="fas fa-sign-in-alt me-1"></i> Login
        </a>
    </li>
<?php else: ?>
    
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle mx-2 fw-bold" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-user-circle me-1"></i> <?php echo e(Auth::user()->nama); ?>

        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" aria-labelledby="userDropdown">
            
           
   <li>
            <?php if(Auth::user()->role == '2'): ?>
                
                <a class="dropdown-item py-2" href="<?php echo e(route('customer.titip.index')); ?>">
                    <i class="fas fa-tachometer-alt me-2 text-primary"></i> Dashboard Saya
                </a>
            <?php else: ?>
                
                <a class="dropdown-item py-2" href="<?php echo e(route('backend.beranda')); ?>">
                    <i class="fas fa-tachometer-alt me-2 text-primary"></i> Dashboard Admin
                </a>
            <?php endif; ?>
        </li>
        <li><hr class="dropdown-divider"></li>
            
            
            <li>
                <a class="dropdown-item py-2 text-danger" href="<?php echo e(route('backend.logout')); ?>" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt me-2"></i> Keluar
                </a>
                <form id="logout-form" action="<?php echo e(route('backend.logout')); ?>" method="POST" class="d-none">
                    <?php echo csrf_field(); ?>
                </form>
            </li>
        </ul>
    </li>
<?php endif; ?>
                    <?php if(Route::has('login')): ?>
                        <?php if(auth()->guard()->check()): ?>
                            <li class="nav-item">
                                <a href="<?php echo e(route('backend.beranda')); ?>" class="btn btn-outline-primary btn-sm ms-lg-3">Dashboard Admin</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a href="<?php echo e(route('backend.login')); ?>" class="nav-link mx-2 text-dark">Masuk</a>
                            </li>
                            <li class="nav-item">
                                <a href="<?php echo e(route('register')); ?>" class="btn btn-primary btn-sm ms-lg-3">Daftar Sekarang</a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section text-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="display-3 fw-bold mb-3">Dapatkan Barang Impian dengan Harga Terbaik</h1>
                    <p class="lead mb-4 opacity-75">Platform lelang online aman, transparan, dan terpercaya untuk semua jenis barang koleksi dan hobi Anda.</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="#lelang-list" class="btn btn-light btn-lg px-4 fw-bold text-primary">Mulai Bid</a>
                        <a href="#" class="btn btn-outline-light btn-lg px-4 fw-bold">Cara Kerja</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

<main class="container my-5 pt-4" id="lelang-list">
    <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
        <h2 class="fw-bold m-0">🔥 Lelang Berlangsung</h2>
        
        <form action="" method="GET" class="m-0">
            <div class="input-group shadow-sm rounded" style="background: white;">
                <input type="text" name="search" class="form-control border-0 bg-transparent" placeholder="Cari nama barang..." value="<?php echo e(request('search')); ?>" style="box-shadow: none;">
                <button class="btn border-0 border-end" type="submit" style="background: white;">
                    <i class="fas fa-search text-primary"></i>
                </button>
                <button class="btn border-0 dropdown-toggle" type="button" data-bs-toggle="dropdown" style="background: white;">
                    Filter Kategori
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                    <li><a class="dropdown-item fw-bold text-primary py-2" href="?">Semua Kategori</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><a class="dropdown-item py-2" href="?kategori=<?php echo e($k->id); ?>"><?php echo e($k->nama_kategori); ?></a></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </form>
    </div>

    <div class="row">
        <?php
            // FILTER: Ambil yang waktunya MASIH DI MASA DEPAN
            $activeItems = $items->filter(function($item) {
                return \Carbon\Carbon::parse($item->auction_end)->isFuture();
            });
        ?>

        <?php $__empty_1 = true; $__currentLoopData = $activeItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm position-relative" style="border-radius: 20px; overflow: hidden; border: none;">
                    <span class="badge bg-primary position-absolute top-0 start-0 m-3 z-3 shadow-sm px-3 py-2">
                        <i class="fas fa-tag me-1"></i> <?php echo e($item->kategori->nama_kategori ?? 'Umum'); ?>

                    </span>
                    
                    <?php if($item->image): ?>
                        <img src="<?php echo e(asset('storage/'.$item->image)); ?>" class="card-img-top" alt="<?php echo e($item->name); ?>" style="height: 250px; object-fit: cover;">
                    <?php else: ?>
                        <img src="https://images.unsplash.com/photo-1580234811497-9bd7fd0f5ee6?auto=format&fit=crop&q=80&w=400" class="card-img-top" style="height: 250px; object-fit: cover;">
                    <?php endif; ?>

                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-3"><?php echo e($item->name); ?></h5>
                        
                        <div class="d-flex justify-content-between align-items-start mb-3">
    <div>
        <div class="mb-2">
            <small class="text-muted d-block fw-bold" style="font-size: 0.8rem;">Harga Awal</small>
            <span class="text-primary fw-bold" style="font-size: 1rem;">Rp <?php echo e(number_format($item->starting_price, 0, ',', '.')); ?></span>
        </div>
        
        <div>
            <small class="text-muted d-block fw-bold" style="font-size: 0.8rem;">Bid Tertinggi</small>
            <?php
                $highestBid = $item->bids->max('bid_price');
            ?>
            
            <?php if($highestBid): ?>
                <span class="text-success fw-bold fs-5">Rp <?php echo e(number_format($highestBid, 0, ',', '.')); ?></span>
            <?php else: ?>
                <span class="text-muted fw-bold fst-italic" style="font-size: 0.9rem;">Belum ada</span>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="text-end mt-1">
        <small class="text-muted d-block fw-bold" style="font-size: 0.8rem;">Total Bid</small>
        <span class="badge bg-light text-dark fw-bold border"><?php echo e($item->bids->count()); ?> Penawaran</span>
    </div>
</div>

                        <div class="mb-4 w-100 text-center bg-light p-2 rounded-3 text-danger fw-bold">
                            <i class="fas fa-hourglass-half me-1"></i> Berakhir: <?php echo e(\Carbon\Carbon::parse($item->auction_end)->translatedFormat('d M Y')); ?>

                        </div>

                        <div class="d-grid">
                            <a href="<?php echo e(route('lelang.show', $item->id)); ?>" class="btn btn-primary py-2 fw-bold" style="border-radius: 12px;">
                                Ikut Lelang <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12 text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486747.png" width="120" class="mb-3 opacity-50" alt="Empty">
                <h5 class="text-muted">Wah, belum ada lelang yang tersedia...</h5>
                <p class="text-muted small">Cek kembali beberapa saat lagi ya!</p>
            </div>
        <?php endif; ?>
    </div>
</main>


<main class="container my-5 pt-4" id="lelang-selesai">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0 text-secondary"><i class="fas fa-flag-checkered me-2"></i> Lelang Selesai</h3>
        <hr class="flex-grow-1 ms-4 text-muted">
    </div>

    <div class="row">
        <?php
            // FILTER: Ambil yang waktunya SUDAH LEWAT (Masa Lalu)
            $completedItems = $items->filter(function($item) {
                return \Carbon\Carbon::parse($item->auction_end)->isPast();
            });
        ?>

        <?php $__empty_1 = true; $__currentLoopData = $completedItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                // Cari data penawar tertinggi
                $highestBid = $item->bids->sortByDesc('bid_price')->first();
            ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 position-relative bg-light" style="border-radius: 20px; overflow: hidden; border: 1px solid #ddd;">
                    <span class="badge bg-secondary position-absolute top-0 start-0 m-3 z-3 shadow-sm px-3 py-2">
                        <i class="fas fa-times-circle me-1"></i> Ditutup
                    </span>

                    <div style="filter: grayscale(60%); opacity: 0.8;">
                        <?php if($item->image): ?>
                            <img src="<?php echo e(asset('storage/'.$item->image)); ?>" class="card-img-top" alt="<?php echo e($item->name); ?>" style="height: 200px; object-fit: cover;">
                        <?php else: ?>
                            <img src="https://images.unsplash.com/photo-1580234811497-9bd7fd0f5ee6?auto=format&fit=crop&q=80&w=400" class="card-img-top" style="height: 200px; object-fit: cover;">
                        <?php endif; ?>
                    </div>

                    <div class="card-body p-4">
                        <h5 class="card-title fw-bold mb-3 text-secondary"><?php echo e($item->name); ?></h5>
                        
                        <div class="p-3 bg-white rounded-3 border border-secondary mb-3">
                            <small class="text-muted d-block fw-bold text-uppercase mb-1">Terjual Seharga</small>
                            <h4 class="text-success fw-bold mb-0">
                                Rp <?php echo e(number_format($highestBid->bid_price ?? $item->starting_price, 0, ',', '.')); ?>

                            </h4>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div class="small">
                                <span class="text-muted d-block">Pemenang:</span>
                                <?php if($highestBid): ?>
                                    <span class="fw-bold text-dark"><i class="fas fa-trophy text-warning me-1"></i> <?php echo e($highestBid->bidder_name); ?></span>
                                <?php else: ?>
                                    <span class="fw-bold text-muted">Tidak ada penawar</span>
                                <?php endif; ?>
                            </div>
                            
                            <a href="<?php echo e(route('lelang.show', $item->id)); ?>" class="btn btn-outline-secondary btn-sm fw-bold px-3" style="border-radius: 10px;">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12 text-center py-4">
                <p class="text-muted m-0">Belum ada riwayat lelang yang selesai.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

    <footer class="bg-white border-top py-5 mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <h4 class="fw-bold text-dark"><i class="fas fa-gavel text-primary me-2"></i>Lelang<span class="text-primary">Ku</span></h4>
                    <p class="text-muted">Platform lelang barang hobi dan koleksi nomor 1 di Indonesia.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="social-links mb-3">
                        <a href="#" class="text-muted mx-2"><i class="fab fa-instagram fa-lg"></i></a>
                        <a href="#" class="text-muted mx-2"><i class="fab fa-facebook fa-lg"></i></a>
                        <a href="#" class="text-muted mx-2"><i class="fab fa-twitter fa-lg"></i></a>
                    </div>
                    <p class="text-muted mb-0 small">&copy; 2026 LelangKu. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html><?php /**PATH C:\laragon\www\Sistem Lelang\resources\views/frontend/welcome.blade.php ENDPATH**/ ?>