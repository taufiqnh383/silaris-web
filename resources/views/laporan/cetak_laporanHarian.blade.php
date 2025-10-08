<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Bulanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2, .header h4 {
            margin: 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 6px;
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>Laporan Transaksi Harian</h2>
    <h4>Rekap transaksi penjualan tgl. {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d-m-Y') }}</h4>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>No Transaksi</th>
            <th>Jumlah Item</th>
            <th>Total Bayar (Rp)</th>
            <th>Pajak (Rp)</th>
            <th>Service Charge (Rp)</th>
        </tr>
    </thead>
    <tbody>
        @php
        $no = 1;
        $sum= 0;
        $jmlPajak= 0;
        $jmlCharge= 0;
        @endphp
        @foreach ($data as $row)
            <tr>
                <td>{{ $no++ }}</td>
                <td>{{ \Carbon\Carbon::parse($row->created_at)->translatedFormat('l, d-m-Y H:i:s') }}</td>
                <td>{{ $row->kode_transaksi }}</td>
                <td>{{ $row->jml_item }}</td>
                <td>{{ number_format($row->total_bayar, 0, ',', '.') }}</td>
                <td>{{ number_format($row->pajak, 0, ',', '.') }}</td>
                <td>{{ number_format($row->service_charge, 0, ',', '.') }}</td>
                @php
                    $sum+= $row->total_bayar;
                    $jmlPajak+= $row->pajak;
                    $jmlCharge+= $row->service_charge;
                @endphp
                @endforeach
                <tr>
                    <td colspan="4" style="text-align:center">TOTAL</td>
                    <td style="text-align:center">Rp @currency($sum)</td>
                    <td style="text-align:center">Rp @currency($jmlPajak)</td>
                    <td style="text-align:center">Rp @currency($jmlCharge)</td>
                </tr>
    </tbody>
</table>

<div class="footer">
    Dicetak pada: {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }}
</div>

</body>
</html>
