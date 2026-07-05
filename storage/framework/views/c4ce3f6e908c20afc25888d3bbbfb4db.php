<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo e($judul ?? 'Laporan Rekap Lelang'); ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
        h2 { text-align: center; margin-bottom: 5px; color: #1e3a8a; }
        h4 { margin-top: 20px; border-bottom: 2px solid #ddd; padding-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #999; padding: 8px; text-align: left; }
        th { background: #f0f0f0; color: #333; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
    </style>
</head>
<body>

<h2><?php echo e($judul ?? 'LAPORAN REKAPITULASI LELANG'); ?></h2>
<p class="text-center" style="margin-top: 0; color: #666;">Dicetak pada: <?php echo e(\Carbon\Carbon::now()->format('d F Y, H:i')); ?> WIB</p>

<h4>1. Ringkasan Data</h4>
<table>
    <tr>
        <th>Total Barang Lelang</th>
        <th>Total Transaksi Selesai</th>
        <th>Total Titip Lelang</th>
    </tr>
    <tr class="text-center">
        <td><b style="font-size: 14px;"><?php echo e($total_barang ?? 0); ?></b> Item</td>
        <td><b style="font-size: 14px;"><?php echo e($total_transaksi ?? 0); ?></b> Transaksi</td>
        <td><b style="font-size: 14px;"><?php echo e($total_titipan ?? 0); ?></b> Pengajuan</td>
    </tr>
</table>

<h4>2. Data Barang Lelang Terbaru</h4>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Harga Awal</th>
            <th>Berakhir Pada</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $barang; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td class="text-center"><?php echo e($loop->iteration); ?></td>
            <td><b><?php echo e($b->name); ?></b></td>
            <td><?php echo e($b->kategori->nama_kategori ?? 'Umum'); ?></td>
            <td>Rp <?php echo e(number_format($b->starting_price, 0, ',', '.')); ?></td>
            <td><?php echo e(\Carbon\Carbon::parse($b->auction_end)->format('d-m-Y H:i')); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>

<h4>3. Data Transaksi Pembayaran</h4>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Nama Pemenang</th>
            <th>Total Harga</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $transaksi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td class="text-center"><?php echo e($loop->iteration); ?></td>
            <td><b><?php echo e($tx->item->name ?? '-'); ?></b></td>
            <td><?php echo e($tx->user->nama ?? 'Anonim'); ?></td>
            <td>Rp <?php echo e(number_format($tx->total_price, 0, ',', '.')); ?></td>
            <td><?php echo e(strtoupper($tx->status)); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>

<h4>4. Data Pengajuan Titip Lelang</h4>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Pengaju</th>
            <th>Barang Titipan</th>
            <th>Harga Awal</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $titipan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td class="text-center"><?php echo e($loop->iteration); ?></td>
            <td><?php echo e($t->user->nama ?? 'Anonim'); ?></td>
            <td><b><?php echo e($t->nama_barang); ?></b></td>
            <td>Rp <?php echo e(number_format($t->harga_awal, 0, ',', '.')); ?></td>
            <td><?php echo e(strtoupper($t->status)); ?></td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>

</body>
</html><?php /**PATH C:\laragon\www\Sistem Lelang\resources\views/backend/v_rekap/pdf.blade.php ENDPATH**/ ?>