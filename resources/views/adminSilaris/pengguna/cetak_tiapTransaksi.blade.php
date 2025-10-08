<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Laporan Transaksi {{ $kodeTransaksi }}</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <x-linkAbove />

</head>
<body>

<main id="main" class="main">
    <div class="pagetitle">
      <center>
        <h3>
            No Transaksi : {{ $kodeTransaksi }}
        </h3>
        <p>
            Kode Pengguna : {{ $kodePengguna }}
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
                                                <th scope="col">No</th>
                                                <th scope="col">Kode Produk</th>
                                                <th scope="col">Nama Produk</th>
                                                <th scope="col">Harga Produk</th>
                                                <th scope="col">Quantity Produk</th>
                                                <th scope="col">Harga Sub</th>
                                              </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($dataDetail as $no => $value )
                                                <tr>
                                                    <td>{{ ++$no }}</td>
                                                    <td>{{ $value->kode_produk }}</td>
                                                    <td>{{ $value->nama_produk }}</td>
                                                    <td>Rp. {{ number_format($value->harga_produk) }},-</td>
                                                    <td>{{ $value->jml_produk }}</td>
                                                    <td>Rp. {{ number_format($value->harga_sub) }},-</td>
                                                </tr>
                                                @endforeach
                                                  <tr>
                                                    <td colspan="3" style="text-align:center"> </td>
                                                  </tr>
                                                  <tr>
                                                    <td colspan="5" style="text-align:center"><b>TOTAL INCOME</b></td>
                                                    <td style="text-align:left"><b> Rp. {{ number_format($totalIncome) }},-</b></td>
                                                  </tr>
                                                  <tr>
                                                    <td colspan="5" style="text-align:center"><b>TOTAL PAJAK</b></td>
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
