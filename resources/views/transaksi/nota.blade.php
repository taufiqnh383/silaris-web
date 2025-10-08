<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nota Pembelian</title>
    <style>
        body {
            font-family: monospace;
            font-size: 10px;
            width: 204px; /* 58mm */
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td, th {
            padding: 2px 0;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .line {
            border-top: 1px dashed #000;
            margin: 4px 0;
        }
    </style>

</head>
<body>
    <div class="text-center">
        <strong>{{ $toko->nama }}</strong><br><br>
        {{ $toko->alamat }}<br>
        {{ $toko->telp }}<br>
        <div class="line"></div>
    </div>

    <p>No Transaksi: {{ $transaksi->kode_transaksi }}</p>
    <p>Tanggal: {{ \Carbon\Carbon::parse($transaksi->created_at)->format('d-m-Y H:i') }}</p>

    <table>
        @foreach ($items as $item)
        <tr>
            <td>{{ $item->nama_produk }}</td>
            <td class="text-right">x{{ $item->jml_produk }}</td>
            <td class="text-right">Rp{{ number_format($item->harga_sub) }}</td>
        </tr>
        @endforeach
    </table>

    <div class="line"></div>

    <p>Total: <span class="text-right">Rp{{ number_format($transaksi->total_bayar) }}</span></p>
    <p>Pajak: <span class="text-right">Rp{{ number_format($transaksi->pajak) }}</span></p>
    <p>Service Charge: <span class="text-right">Rp{{ number_format($transaksi->service_charge) }}</span></p>
    <p><strong>Total Bayar: Rp{{ number_format($transaksi->total_bayar + $transaksi->pajak + $transaksi->service_charge) }}</strong></p>
    <p>Tunai: Rp{{ number_format($tunai) }}</p>
    <p>Kembali: Rp{{ number_format($kembali) }}</p>

    <div class="text-center">
        <div class="line"></div>
        ~Terima Kasih~<br>
    </div>
    <script type="text/javascript">
        window.onload = function() {
            // Redirect setelah PDF di-stream
            window.location.href = '{{ route('form_transaksi') }}';
        };
    </script>
</body>
</html>
