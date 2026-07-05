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
            <a class="navbar-brand fw-bold text-dark" href="#">
                <i class="fas fa-gavel text-primary me-2"></i>Lelang<span class="text-primary">Ku</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link mx-2" href="#">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mx-2" href="#">Kategori</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mx-2" href="<?php echo e(route('backend.beranda')); ?>">Dashboard</a>
                    </li>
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
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h2 class="fw-bold m-0">🔥 Lelang Berlangsung</h2>
            <div class="dropdown">
                <button class="btn btn-white shadow-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    Filter Kategori
                </button>
                <ul class="dropdown-menu">
                    <?php $__currentLoopData = $kategoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><a class="dropdown-item" href="#"><?php echo e($k->nama_kategori); ?></a></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>

        <div class="row">
            <?php $__empty_1 = true; $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 shadow-sm position-relative">
                        <span class="badge-category">
                            <i class="fas fa-tag me-1"></i> <?php echo e($item->kategori->nama_kategori ?? 'Umum'); ?>

                        </span>
                        
                        <?php if($item->image): ?>
                            <img src="<?php echo e(asset('storage/'.$item->image)); ?>" class="card-img-top" alt="<?php echo e($item->name); ?>">
                        <?php else: ?>
                            <img src="https://images.unsplash.com/photo-1580234811497-9bd7fd0f5ee6?auto=format&fit=crop&q=80&w=400" class="card-img-top">
                        <?php endif; ?>

                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold mb-3"><?php echo e($item->name); ?></h5>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <small class="text-muted d-block">Harga Awal</small>
                                    <span class="price-tag fw-bold">Rp <?php echo e(number_format($item->starting_price, 0, ',', '.')); ?></span>
                                </div>
                                <div class="text-end">
                                    <small class="text-muted d-block">Total Bid</small>
                                    <span class="badge bg-light text-dark fw-bold border"><?php echo e($item->bids->count()); ?> Penawaran</span>
                                </div>
                            </div>

                            <div class="countdown-box mb-4 w-100 text-center">
                                <i class="fas fa-hourglass-half me-2"></i>Berakhir: <?php echo e(\Carbon\Carbon::parse($item->auction_end)->translatedFormat('d M Y, H:i')); ?>

                            </div>

                            <div class="d-grid">
                                <a href="<?php echo e(route('lelang.show', $item->id)); ?>" class="btn btn-primary py-2">
    Ikut Lelang <i class="fas fa-arrow-right ms-2"></i>
</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12 text-center py-5">
                    <img src="https://illustrations.popsy.co/white/surreal-search.svg" style="width: 200px" class="mb-4">
                    <h4 class="text-muted">Wah, belum ada lelang yang tersedia...</h4>
                    <p class="text-muted">Cek kembali beberapa saat lagi ya!</p>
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
</html><?php /**PATH C:\laragon\www\peternakan baru banget_2\resources\views/frontend/welcome.blade.php ENDPATH**/ ?>