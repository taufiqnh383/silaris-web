<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Laporan Bulanan {{ $bulanTransaksi }} {{ $tahunTransaksi }}</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <x-linkAbove />

</head>
<body>

<main id="main" class="main">
    <div class="pagetitle">
      <center>
        <h3>
            Laporan Transaksi Bulanan {{ $bulanTransaksi }}
        </h3>
        <p>
            Kode Pengguna : {{ $kodeUser }} <br>
            Bulan Transaksi: {{ $bulanTransaksi }}, {{ $tahunTransaksi }}
        </p>
    </center>
    </div><!-- End Page Title -->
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
                                        {{-- <h5 class="card-title">Top Selling <span>| Today</span></h5> --}}
                                        <table class="table table-striped" width="100%" border="1px" >
                                            <thead>
                                              <tr>
                                                <th scope="col">Kode Transaksi</th>
                                                <th scope="col">Tanggal Transaksi</th>
                                                <th scope="col">Harga Total</th>
                                              </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($dataDetail as $no => $value )
                                                <tr>
                                                    <td>{{ $value->kode_transaksi }}</td>
                                                    <td>{{ $value->tanggal_transaksi }}</td>
                                                    <td>Rp. {{ number_format($value->total) }},-</td>
                                                </tr>
                                                @endforeach
                                                  <tr>
                                                    <td colspan="3" style="text-align:center"> </td>
                                                  </tr>
                                                  <tr>
                                                    <td colspan="2" style="text-align:center"><b>TOTAL INCOME</b></td>
                                                    <td style="text-align:left"><b> Rp. {{ number_format($totalIncome) }},-</b></td>
                                                  </tr>
                                                  <tr>
                                                    <td colspan="2" style="text-align:center"><b>TOTAL PAJAK</b></td>
                                                    <td style="text-align:left"><b> Rp. {{ number_format($pajak) }},-</b></td>
                                                  </tr>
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
