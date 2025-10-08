<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Transaksi</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <h2 class="text-center">Nota Transaksi</h2>
    <p>No. Invoice: {{ $kodeTransaksi }}</p>
    <p>Tanggal: {{ date('d-m-Y H:i:s', strtotime($tanggalTransaksi)) }}</p>

    <table>
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Quantity</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataDetail as $no => $value)
            <tr>
                <td>{{ $value->nama_produk }}</td>
                <td>{{ $value->jml_produk }}</td>
                <td>Rp {{ number_format($value->harga_produk, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($value->harga_sub, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h4>Total: Rp {{ number_format($totalBayar, 0, ',', '.') }}</h4>
    <h4>Pajak: Rp {{ number_format($pajak, 0, ',', '.') }}</h4>
    <h4>Service Charge: Rp {{ number_format($serviceCharge, 0, ',', '.') }}</h4>
    <h3>Total Pembayaran: Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</h3>

    <p class="text-center">Terima kasih telah berbelanja!</p>
</body>
</html>
