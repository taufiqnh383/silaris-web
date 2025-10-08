<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $nama_minggu }}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th, table td { border: 1px solid #000; padding: 8px; text-align: center; }
        h1, h3 { text-align: center; }
    </style>
</head>
<body>

    <h1>{{ $nama_minggu }}</h1>
    <h3>{{ $tgl_awal }} - {{ $tgl_akhir }}</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Jumlah Item</th>
                <th>Total Bayar (Rp)</th>
                <th>Pajak (Rp)</th>
                <th>Service Charge (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php
                 $sum= 0;
                 $jmlPajak= 0;
                 $jmlCharge= 0;
            @endphp
            @foreach ($data as $no => $value )
            <tr>
                <td class="fw-bold">{{ ++$no }}</td>
                <td>{{ \Carbon\Carbon::parse($value->tanggal)->translatedFormat('l, d-m-Y') }}</td>
                <td style="text-align:center">{{ $value->jml_item}}</td>
                <td style="text-align:center">@currency($value->total_bayar)</td>
                <td style="text-align:center">@currency($value->pajak)</td>
                <td style="text-align:center">@currency($value->service_charge)</td>
              </tr>
              @php
                $sum+= $value->total_bayar;
                $jmlPajak+= $value->pajak;
                $jmlCharge+= $value->service_charge;
              @endphp
            @endforeach
            <tr>
                <td colspan="3" style="text-align:center">TOTAL</td>
                <td style="text-align:center">@currency($sum)</td>
                <td style="text-align:center">@currency($jmlPajak)</td>
                <td style="text-align:center">@currency($jmlCharge)</td>
            </tr>
        </tbody>
    </table>

</body>
</html>
