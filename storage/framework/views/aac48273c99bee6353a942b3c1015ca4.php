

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
                    <div class="mb-3">
                        <span class="badge bg-danger fs-6 py-2 px-3 shadow-sm" id="countdown-timer">
                            <i class="fas fa-spinner fa-spin me-1"></i> Menghitung waktu...
                        </span>
                    </div>

                    <small class="text-muted fw-bold">HARGA TERTINGGI SAAT INI</small>
                    <div class="highest-price" id="live-highest-price">
                        Rp <?php echo e(number_format($item->bids->max('bid_price') ?? $item->starting_price, 0, ',', '.')); ?>

                    </div>
                </div>

                <?php if(now() <= $item->auction_end): ?>
                    <?php if(auth()->guard()->check()): ?>
                        <?php
                            $hasDeposit = \App\Models\Deposit::where('user_id', auth()->id())
                                                             ->where('item_id', $item->id)
                                                             ->exists();
                            $depositAmount = $item->starting_price * 0.10;
                        ?>

                        <?php if(session('success')): ?>
                            <div class="alert alert-success text-center fw-bold rounded-4 mb-4">
                                <i class="fas fa-check-circle me-1"></i> <?php echo e(session('success')); ?>

                            </div>
                        <?php endif; ?>

                        <?php if($hasDeposit): ?>
                            <form id="bidForm" class="mb-4">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="item_id" value="<?php echo e($item->id); ?>">
                                <input type="hidden" name="bidder_name" value="<?php echo e(Auth::user()->nama); ?>">
                                
                                <div class="input-group input-group-lg mb-3">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="bid_price" id="bid_input" class="form-control" placeholder="Masukkan angka..." required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow">
                                    <i class="fas fa-gavel me-2"></i> Ajukan Penawaran
                                </button>
                            </form>
                        <?php else: ?>
                            <div class="card border-warning mb-4 shadow-sm" style="border-radius: 20px;">
                                <div class="card-body text-center bg-light" style="border-radius: 20px;">
                                    <i class="fas fa-lock text-warning mb-2" style="font-size: 2.5rem;"></i>
                                    <h5 class="fw-bold">Form Terkunci</h5>
                                    <p class="text-muted small mb-3">Sistem mewajibkan pembayaran uang jaminan (10% Harga Awal) sebelum menawar untuk mencegah <i>hit and run</i>.</p>
                                    
                                    <h3 class="fw-bold text-primary mb-3">Rp <?php echo e(number_format($depositAmount, 0, ',', '.')); ?></h3>
                                    
                                    <button type="button" class="btn btn-warning btn-lg w-100 fw-bold shadow-sm text-dark" data-bs-toggle="modal" data-bs-target="#modalPayment">
                                        <i class="fas fa-wallet me-2"></i> Bayar Jaminan Sekarang
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-warning text-center rounded-4 mb-4">
                            Silakan <a href="<?php echo e(route('backend.login')); ?>" class="fw-bold">Login</a> untuk ikut lelang.
                        </div>
                    <?php endif; ?>

                <?php else: ?>
                    <?php
                        $highestBid = $item->bids()->orderBy('bid_price', 'desc')->first();
                        $isWinner = false;
                        if (Auth::check() && $highestBid && Auth::user()->nama == $highestBid->bidder_name) {
                            $isWinner = true;
                        }
                    ?>

                    <?php if($isWinner): ?>
                        <?php
                            // Buat transaksi dengan status 'pending' (belum lunas)
                            $transaction = \App\Models\Transaction::firstOrCreate(
                             ['item_id' => $item->id],
                            [
                            'user_id' => auth()->id(),
                            'total_price' => $highestBid->bid_price,
                            'admin_fee' => $highestBid->bid_price * 0.05, 
                            'status' => 'pending' 
                            ]
                            );
                        ?>

                        <?php if($transaction->status == 'pending' || $transaction->status == 'pending_dp'): ?>
                            <div class="card border-warning bg-light mb-4 shadow-sm" style="border-radius: 20px;">
                                <div class="card-body text-center p-4">
                                    <span class="fs-1">🎉</span>
                                    <h4 class="fw-bold text-success mt-2">Selamat! Anda Pemenang Lelang</h4>
                                    <p class="text-muted small">Silakan lunasi pembayaran 100% dan lengkapi data pengiriman Anda agar barang bisa segera diproses admin.</p>
                                    
                                    <div class="bg-white p-3 rounded-3 border mb-3">
                                        <small class="text-muted d-block text-uppercase fw-bold">Total Pelunasan</small>
                                        <h3 class="fw-bold text-primary mb-0">Rp <?php echo e(number_format($transaction->total_price, 0, ',', '.')); ?></h3>
                                    </div>

                                    <button type="button" class="btn btn-warning btn-lg w-100 fw-bold shadow-sm text-dark" data-bs-toggle="modal" data-bs-target="#modalPelunasan">
                                        <i class="fas fa-file-invoice-dollar me-2"></i> Lunasi & Kirim Bukti
                                    </button>
                                </div>
                            </div>

                        <?php elseif($transaction->status == 'waiting_approval'): ?>
                            <div class="card border-info bg-light mb-4 shadow-sm" style="border-radius: 20px;">
                                <div class="card-body text-center p-4">
                                    <i class="fas fa-clock text-info mb-2" style="font-size: 2.5rem;"></i>
                                    <h5 class="fw-bold text-info">Menunggu Konfirmasi Admin</h5>
                                    <p class="text-muted small mb-0">Bukti transfer dan data pengiriman Anda sedang diperiksa oleh Admin. Mohon tunggu, status akan berubah setelah di-ACC.</p>
                                </div>
                            </div>

                        <?php elseif($transaction->status == 'completed'): ?>
                            <div class="alert alert-success text-center rounded-4 p-4 shadow-sm mb-4">
                                <i class="fas fa-check-double mb-2" style="font-size: 2rem;"></i>
                                <h5 class="fw-bold m-0">Transaksi Selesai & Lunas!</h5>
                                <small class="d-block mt-1">Pembayaran sudah di-ACC dan barang sedang dalam proses pengiriman ke alamat Anda.</small>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-danger text-center rounded-4 py-3 mb-4">
                            <i class="fas fa-times-circle me-1"></i> Waktu lelang sudah berakhir.
                            <?php if($highestBid): ?>
                                <small class="d-block mt-1 text-muted">Pemenang: <b><?php echo e($highestBid->bidder_name); ?></b> (Rp <?php echo e(number_format($highestBid->bid_price, 0, ',', '.')); ?>)</small>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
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

<div class="modal fade" id="modalPayment" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg" style="border-radius: 20px; border: none;">
            <div class="modal-header border-0 pb-0 text-center position-relative">
                <h5 class="modal-title fw-bold w-100" id="modalPaymentLabel">Pembayaran Jaminan</h5>
                <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo e(route('deposit.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="item_id" value="<?php echo e($item->id); ?>">
                <?php $depositAmount = $item->starting_price * 0.10; ?>
                
                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <small class="text-muted fw-bold">TOTAL PEMBAYARAN (10%)</small>
                        <h2 class="fw-bold text-primary mb-0">Rp <?php echo e(number_format($depositAmount, 0, ',', '.')); ?></h2>
                    </div>
                    <p class="fw-bold mb-2 small text-muted">PILIH METODE PEMBAYARAN</p>
                    <label class="card border mb-2 w-100 p-3 shadow-sm" style="border-radius: 15px; cursor: pointer;">
                        <div class="d-flex align-items-center">
                            <input class="form-check-input me-3" type="radio" name="payment_method" value="qris" required checked>
                            <div class="flex-grow-1 fw-bold"><i class="fas fa-qrcode text-primary me-2"></i>QRIS (Otomatis)</div>
                        </div>
                    </label>
                    <label class="card border mb-4 w-100 p-3 shadow-sm" style="border-radius: 15px; cursor: pointer;">
                        <div class="d-flex align-items-center">
                            <input class="form-check-input me-3" type="radio" name="payment_method" value="brimo" required>
                            <div class="flex-grow-1 fw-bold"><i class="fas fa-university text-info me-2"></i>BRI Virtual Account</div>
                        </div>
                    </label>
                </div>
                <div class="modal-footer border-0 pt-0 pb-4 px-4">
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-3 shadow" style="border-radius: 15px; font-size: 1.1rem;">
                        Konfirmasi & Bayar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalPelunasan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content shadow-lg" style="border-radius: 20px; border: none;">
            <div class="modal-header border-0 pb-0 text-center position-relative">
                <h5 class="modal-title fw-bold w-100">Pelunasan & Pengiriman</h5>
                <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal"></button>
            </div>
            
            <?php if(isset($transaction)): ?>
            <form action="<?php echo e(route('transaction.complete')); ?>" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="transaction_id" value="<?php echo e($transaction->id); ?>">
                <input type="hidden" id="harga_barang" value="<?php echo e($transaction->total_price); ?>">
                <input type="hidden" name="nama_kurir" id="nama_kurir_input">
                
                <div class="modal-body p-4 text-start">
                    <div class="text-center mb-4 bg-light p-3 rounded-4 border">
                        <small class="text-muted fw-bold">TOTAL YANG HARUS DIBAYAR</small>
                        <h2 class="fw-bold text-primary mb-1" id="tampil_total_bayar">Rp <?php echo e(number_format($transaction->total_price, 0, ',', '.')); ?></h2>
                        <small class="text-muted" id="detail_biaya">(Harga Barang: Rp <?php echo e(number_format($transaction->total_price, 0, ',', '.')); ?> + Ongkir: Rp 0)</small>
                        <p class="small text-muted mt-2 mb-0">Silakan transfer ke <b>BCA 1234567890 a.n LelangKu</b></p>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Penerima</label>
                            <input type="text" name="nama_penerima" class="form-control" required placeholder="Nama penerima paket">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">No WhatsApp / HP</label>
                            <input type="number" name="no_hp" class="form-control" required placeholder="0812...">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Provinsi</label>
                            <select id="provinsi" class="form-select" required>
                                <option value="" selected disabled>-- Pilih Provinsi --</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kota/Kabupaten</label>
                            <select id="kota" name="kota_tujuan" class="form-select" required disabled>
                                <option value="" selected disabled>-- Pilih Kota --</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Alamat Lengkap Pengiriman</label>
                        <textarea name="alamat" class="form-control" rows="2" required placeholder="Jalan, RT/RW, Desa, Kecamatan, Kota, Kode Pos..."></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Pilih Kurir</label>
                            <select id="kurir" class="form-select" required disabled>
                                <option value="" selected disabled>-- Pilih Kurir --</option>
                                <option value="jne">JNE</option>
                                <option value="pos">POS Indonesia</option>
                                <option value="tiki">TIKI</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Layanan (Ongkir)</label>
                            <select id="layanan_ongkir" name="ongkir" class="form-select" required disabled>
                                <option value="" selected disabled>-- Pilih Layanan --</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3 mt-2">
                        <label class="form-label fw-bold">Upload Bukti Transfer</label>
                        <input type="file" name="bukti_transfer" class="form-control" required accept="image/*">
                        <small class="text-muted">Format: JPG, PNG. Maksimal 2MB. Transfer sesuai total tagihan di atas.</small>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 pb-4 px-4">
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-3 shadow" style="border-radius: 15px; font-size: 1.1rem;">
                        <i class="fas fa-paper-plane me-2"></i> Kirim Bukti Pembayaran
                    </button>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById('bidForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    let formData = new FormData(this);
    let submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = 'Memproses...';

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
            submitBtn.innerHTML = '<i class="fas fa-gavel me-2"></i> Ajukan Penawaran';
        } else {
            window.location.reload();
        }
    })
    .catch(err => {
        alert('Terjadi kesalahan server! Cek file storage/logs/laravel.log');
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-gavel me-2"></i> Ajukan Penawaran';
    });
});

var countDownDate = new Date("<?php echo e(\Carbon\Carbon::parse($item->auction_end)->toIso8601String()); ?>").getTime();

var x = setInterval(function() {
    var now = new Date().getTime();
    var distance = countDownDate - now;

    var days = Math.floor(distance / (1000 * 60 * 60 * 24));
    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    var seconds = Math.floor((distance % (1000 * 60)) / 1000);

    var timerElement = document.getElementById("countdown-timer");

    if (distance < 0) {
        clearInterval(x);
        if(timerElement) {
            timerElement.classList.replace('bg-danger', 'bg-secondary');
            timerElement.innerHTML = "<i class='fas fa-times-circle me-1'></i> LELANG BERAKHIR";
            
            if(!sessionStorage.getItem('reloaded_after_auction_<?php echo e($item->id); ?>')) {
                sessionStorage.setItem('reloaded_after_auction_<?php echo e($item->id); ?>', 'true');
                window.location.reload();
            }
        }
    } else {
        if(timerElement) {
            var textDays = days > 0 ? days + "h " : "";
            timerElement.innerHTML = "<i class='fas fa-clock me-1'></i> Sisa Waktu: " + textDays + hours + "j " + minutes + "m " + seconds + "d";
        }
    }
}, 1000);
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let provinsi = document.getElementById('provinsi');
    let kota = document.getElementById('kota');
    let kurir = document.getElementById('kurir');
    let layanan = document.getElementById('layanan_ongkir');
    let hargaBarang = parseInt(document.getElementById('harga_barang')?.value || 0);

    // 1. DATA DUMMY PROVINSI
    const dummyProvinces = [
        { id: "1", name: "DKI Jakarta" },
        { id: "2", name: "Jawa Barat" },
        { id: "3", name: "Jawa Tengah" },
        { id: "4", name: "Jawa Timur" },
        { id: "5", name: "Banten" }
    ];

    // 2. DATA DUMMY KOTA
    const dummyCities = {
        "1": [{ id: "11", name: "Kota Jakarta Pusat" }, { id: "12", name: "Kota Jakarta Selatan" }],
        "2": [{ id: "21", name: "Kota Bandung" }, { id: "22", name: "Kab. Bogor" }, { id: "23", name: "Kota Bekasi" }],
        "3": [{ id: "31", name: "Kota Semarang" }, { id: "32", name: "Kota Surakarta (Solo)" }],
        "4": [{ id: "41", name: "Kota Surabaya" }, { id: "42", name: "Kota Malang" }],
        "5": [{ id: "51", name: "Kota Tangerang" }, { id: "52", name: "Kota Serang" }]
    };

    // 3. DATA DUMMY TARIF ONGKIR
    const dummyOngkir = {
        "jne": [
            { service: "REG", cost: 15000, etd: "2-3 hari" },
            { service: "YES", cost: 25000, etd: "1 hari" }
        ],
        "pos": [
            { service: "Pos Kilat Khusus", cost: 12000, etd: "2-4 hari" },
            { service: "Pos Express", cost: 22000, etd: "1-2 hari" }
        ],
        "tiki": [
            { service: "ECO", cost: 10000, etd: "4-5 hari" },
            { service: "REG", cost: 14000, etd: "2-3 hari" }
        ]
    };

    // A. Masukkan Provinsi
    if(provinsi) {
        dummyProvinces.forEach(prov => {
            provinsi.innerHTML += `<option value="${prov.id}">${prov.name}</option>`;
        });
    }

    // B. Efek Pilih Provinsi -> Tampil Kota
    provinsi?.addEventListener('change', function() {
        kota.disabled = true;
        kurir.disabled = true;
        layanan.disabled = true;
        
        kota.innerHTML = '<option value="" selected disabled>Mencari kota...</option>';
        
        setTimeout(() => {
            kota.innerHTML = '<option value="" selected disabled>-- Pilih Kota --</option>';
            let cities = dummyCities[this.value] || [];
            cities.forEach(city => {
                kota.innerHTML += `<option value="${city.id}">${city.name}</option>`;
            });
            kota.disabled = false;
        }, 600); 
    });

    // C. Buka Kunci Kurir
    kota?.addEventListener('change', function() {
        kurir.disabled = false;
        kurir.value = "";
        layanan.disabled = true;
        layanan.innerHTML = '<option value="" selected disabled>-- Pilih Layanan --</option>';
    });

    // D. Efek Pilih Kurir -> Tampil Harga
    kurir?.addEventListener('change', function() {
        layanan.disabled = true;
        layanan.innerHTML = '<option value="" selected disabled>Menghitung Ongkir...</option>';
        
        let selectedCourier = this.value;

        setTimeout(() => {
            layanan.innerHTML = '<option value="" selected disabled>-- Pilih Layanan --</option>';
            let services = dummyOngkir[selectedCourier] || [];
            
            services.forEach(ongkir => {
                layanan.innerHTML += `<option value="${ongkir.cost}" data-kurir="${selectedCourier.toUpperCase()} - ${ongkir.service}">
                    ${ongkir.service} : Rp ${ongkir.cost.toLocaleString('id-ID')} (Estimasi ${ongkir.etd})
                </option>`;
            });
            layanan.disabled = false;
        }, 800); 
    });

    // E. UPDATE TOTAL HARGA LIVE
    layanan?.addEventListener('change', function() {
        let biayaOngkir = parseInt(this.value);
        let totalAkhir = hargaBarang + biayaOngkir;
        
        let namaLayanan = this.options[this.selectedIndex].getAttribute('data-kurir');
        if(document.getElementById('nama_kurir_input')){
            document.getElementById('nama_kurir_input').value = namaLayanan;
        }

        document.getElementById('tampil_total_bayar').innerText = 'Memproses...';
        
        setTimeout(() => {
            document.getElementById('tampil_total_bayar').innerText = 'Rp ' + totalAkhir.toLocaleString('id-ID');
            document.getElementById('detail_biaya').innerText = `(Harga Barang: Rp ${hargaBarang.toLocaleString('id-ID')} + Ongkir: Rp ${biayaOngkir.toLocaleString('id-ID')})`;
        }, 300);
    });
});
</script>

</body>
</html>
<?php echo $__env->make('frontend.welcome', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\Sistem Lelang\resources\views/frontend/detail.blade.php ENDPATH**/ ?>