<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $judul ?? 'Laporan Rekap Lelang' }}</title>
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

<h2>{{ $judul ?? 'LAPORAN REKAPITULASI LELANG' }}</h2>
<p class="text-center" style="margin-top: 0; color: #666;">Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y, H:i') }} WIB</p>

<h4>1. Ringkasan Data</h4>
<table>
    <tr>
        <th>Total Barang Lelang</th>
        <th>Total Transaksi Selesai</th>
        <th>Total Titip Lelang</th>
        <th>Total Pendapatan Komisi (Fee 5%)</th> </tr>
    <tr class="text-center">
        <td>{{ $total_barang ?? 0 }} Item</td>
        <td>{{ $total_transaksi ?? 0 }} Transaksi</td>
        <td>{{ $total_titipan ?? 0 }} Pengajuan</td>
        @php
            $totalFee = \App\Models\Transaction::where('status', 'completed')->sum('admin_fee');
        @endphp
        <td><b>Rp {{ number_format($totalFee, 0, ',', '.') }}</b></td> </tr>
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
        @foreach($barang as $b)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td><b>{{ $b->name }}</b></td>
            <td>{{ $b->kategori->nama_kategori ?? 'Umum' }}</td>
            <td>Rp {{ number_format($b->starting_price, 0, ',', '.') }}</td>
            <td>{{ \Carbon\Carbon::parse($b->auction_end)->format('d-m-Y H:i') }}</td>
        </tr>
        @endforeach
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
        @foreach($transaksi as $tx)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td><b>{{ $tx->item->name ?? '-' }}</b></td>
            <td>{{ $tx->user->nama ?? 'Anonim' }}</td>
            <td>Rp {{ number_format($tx->total_price, 0, ',', '.') }}</td>
            <td>{{ strtoupper($tx->status) }}</td>
        </tr>
        @endforeach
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
        @foreach($titipan as $t)
        <tr>
            <td class="text-center">{{ $loop->iteration }}</td>
            <td>{{ $t->user->nama ?? 'Anonim' }}</td>
            <td><b>{{ $t->nama_barang }}</b></td>
            <td>Rp {{ number_format($t->harga_awal, 0, ',', '.') }}</td>
            <td>{{ strtoupper($t->status) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>