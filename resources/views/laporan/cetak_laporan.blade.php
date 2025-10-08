
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pariode</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: center; }
    </style>
</head>
<body>

<h2 align="center">Laporan Transaksi Periode</h2>
<h4>Rekap Laporan Periode {{ date('d-m-Y', strtotime($tgl_awal)) }} s/d {{ date('d-m-Y', strtotime($tgl_akhir)) }}</h4>
<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Jumlah Item</th>
            <th>Total Bayar</th>
            <th>Pajak</th>
            <th>Service Charge</th>
        </tr>
    </thead>
    <tbody>
        @php
            $sum= 0;
            $jmlPajak= 0;
            $jmlCharge= 0;
        @endphp
        @foreach($data as $row)
        <tr>
            <td>{{ \Carbon\Carbon::parse($row->created_at)->translatedFormat('l, d-m-Y') }}</td>
            <td>{{ $row->jml_item }}</td>
            <td>Rp{{ number_format($row->total_bayar,0,',','.') }}</td>
            <td>Rp{{ number_format($row->pajak,0,',','.') }}</td>
            <td>Rp{{ number_format($row->service_charge,0,',','.') }}</td>
        </tr>
        @php
        $sum+= $row->total_bayar;
        $jmlPajak+= $row->pajak;
        $jmlCharge+= $row->service_charge;
        @endphp
        @endforeach
        <tr>
            <td colspan="2" style="text-align:center">TOTAL</td>
            <td style="text-align:center">Rp @currency($sum)</td>
            <td style="text-align:center">Rp @currency($jmlPajak)</td>
            <td style="text-align:center">Rp @currency($jmlCharge)</td>
        </tr>
    </tbody>
</table>

</body>
</html>
