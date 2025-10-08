<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Si Laris | Cetak Kelola Kas Bulanan</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <x-linkAbove />
  <style>
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    th {
        background-color: #f2f2f2;
        font-weight: bold;
        text-align: center;
        padding: 8px;
        border: 1px solid #ddd;
    }

    td {
        padding: 8px;
        border: 1px solid #ddd;
        text-align: center;
    }

    tr:nth-child(even) {
        background-color: #fafafa;
    }

    tr:hover {
        background-color: #f1f1f1;
    }

    h3 {
        margin: 0;
        padding: 8px;
    }

    .table-title {
        font-size: 16px;
        margin-bottom: 15px;
        font-weight: 600;
    }

    @media print {
        body {
            font-family: "Arial", sans-serif;
        }
        .card, .section, .pagetitle {
            border: none;
            box-shadow: none;
        }
    }
</style>


</head>
<body>

<main id="main" class="main">
    <div class="pagetitle">
      <center>
        <h3>Cetak Kelola Kas Bulanan</h3>
        <h3>Bulan {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}</h3>
    </center>
    </div><!-- End Page Title -->
    @include('inc.messages')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
            <!-- Card with header -->
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <section class="section dashboard">
                            <div class="row">
                                <!-- Left side columns -->
                                <div class="col-lg-12">
                                <div class="row">
                                    <!-- Top Selling -->
                                    <div class="col-12">
                                    <div class="card top-selling overflow-auto">
                                        <div class="card-body pb-0">
                                            <div class="table-title">Kelola Kas {{ $namaUsaha }}</div>
                                                <table>
                                                    <thead>
                                                        <tr>
                                                            <th>No</th>
                                                            <th>Tanggal</th>
                                                            <th>Uang Kas Awal</th>
                                                            <th>Income</th>
                                                            <th>Pemasukan</th>
                                                            <th>Pengeluaran</th>
                                                            <th>Total</th>
                                                            <th>Uang Tunai</th>
                                                            <th>Uang Non Tunai</th>
                                                            <th>Sisa Uang (Keterangan)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($data as $no => $value)
                                                            <tr>
                                                                <td>{{ ++$no }}</td>
                                                                <td>{{ \Carbon\Carbon::parse($value->created_at)->locale('id')->translatedFormat('l, d-m-Y H:i:s') }}</td>
                                                                <td>Rp {{ number_format($value->uang_kas, 0, ',', '.') }}</td>
                                                                <td>Rp {{ number_format((float) ($value->income ?? 0), 0, ',', '.') }}</td>
                                                                <td>Rp {{ number_format((float) ($value->pemasukan ?? 0), 0, ',', '.') }}</td>
                                                                <td>Rp {{ number_format((float) ($value->pengeluaran ?? 0), 0, ',', '.') }}</td>
                                                                <td>Rp {{ number_format((float) ($value->total ?? 0), 0, ',', '.') }}</td>
                                                                <td>Rp {{ number_format((float) ($value->uang_real_tunai ?? 0), 0, ',', '.') }}</td>
                                                                <td>Rp {{ number_format((float) ($value->uang_real_non_tunai ?? 0), 0, ',', '.') }}</td>
                                                                <td><b>Rp {{ number_format((float) ($value->uang_sisa ?? 0), 0, ',', '.') }}</b><br>({{ $value->keterangan_uang_sisa }})</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                        </div>
                                    </div>
                                    </div><!-- End Top Selling -->
                                </div>
                                </div><!-- End Left side columns -->
                            </div>
                        </section>
                </div>
            </div><!-- End Card with header and footer -->
        </div>
      </div>
    </section>
</main><!-- End #main -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <x-jsBottom />

</body>
</html>
