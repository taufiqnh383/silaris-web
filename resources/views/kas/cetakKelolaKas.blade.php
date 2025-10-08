<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kas</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        .text-center { text-align: center; }
    </style>
</head>
<body>
    <h2 class="text-center">Kelola Kas</h2>
    <p>Tanggal Laporan Kas: {{ date('d-m-Y H:i:s', strtotime($data->created_at)) }}</p>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <td><strong>Uang Modal :</strong></td>
            <td>Rp {{ number_format($data->uang_kas, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Pendapatan / Income :</strong></td>
            <td>Rp {{ number_format((float) ($data->income ?? 0), 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Pemasukan (Di Luar Transaksi) :</strong></td>
            <td>Rp {{ number_format((float) ($data->pemasukan ?? 0), 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Pengeluaran (Di Luar Transaksi) :</strong></td>
            <td>Rp {{ number_format((float) ($data->pengeluaran ?? 0), 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Total :</strong></td>
            <td>Rp {{ number_format((float) ($data->total ?? 0), 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Uang Aktual Tunai :</strong></td>
            <td>Rp {{ number_format((float) ($data->uang_real_tunai ?? 0), 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Uang Aktual Non-Tunai :</strong></td>
            <td>Rp {{ number_format((float) ($data->uang_real_non_tunai ?? 0), 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Uang Sisa (Opsional) :</strong></td>
            <td>Rp {{ number_format((float) ($data->uang_sisa ?? 0), 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td><strong>Keterangan Uang Sisa (Opsional) :</strong></td>
            <td>{{ $data->keterangan_uang_sisa }}</td>
        </tr>
    </table>

</body>
</html>
