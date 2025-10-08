<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Si Laris</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{ asset('Assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('Assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('Assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('Assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('Assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('Assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
  <link href="{{ asset('Assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
  <link href="{{ asset('Assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
  <link href="{{ asset('Assets/vendor/simple-datatables/style.css') }}" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{ asset('Assets/css/style.css') }}" rel="stylesheet">
  <link href="{{ asset('Assets/css/bstyle.css') }}" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin - v2.4.1
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>
<body>

  <!-- ======= Header ======= -->

  <x-sidebar/>

<main id="main" class="main">
    <div class="pagetitle">
      <h4>Detail transaksi</h4>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item">Laporan</li>
          <li class="breadcrumb-item active">Detail Transaksi</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    @include('inc.messages')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
            <!-- Card with header -->
            <div class="card">
                {{-- <div class="card-header">
                    <a href="{{ route('kelola_produk')}}">
                        <button type="button" class="btn btn-primary"><i class="ri-file-list-2-line"></i>Produk</button>
                    </a>
                </div> --}}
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

                                        {{-- <form method="get" action="{{ route('cetak_laporan')}}">
                                            <input type="hidden" value="{{ $tgl_awal}}" name="tgl_awal" />
                                            <input type="hidden" value="{{ $tgl_akhir}}" name="tgl_akhir" />
                                            <button type="submit" class="btn btn-info"> Cetak </button>
                                        </form> --}}
                                        <span>
                                            Kode Transaksi : {{ $kodeTransaksi }}
                                        </span>
                                        <br>
                                        <table class="table table-striped" border="1px">
                                            <thead>
                                              <tr>
                                                {{-- <th scope="col">No</th>
                                                <th scope="col">Nama</th>
                                                <th scope="col">Harga</th>
                                                <th scope="col">Jumlah</th>
                                                <th scope="col">Sub total (Rp)</th>
                                                <th scope="col">Pajak (Rp)</th>
                                                <th scope="col">Service Charge (Rp)</th> --}}
                                                <th scope="col">Kode produk</th>
                                                <th scope="col">Nama</th>
                                                <th scope="col">Harga Satuan</th>
                                                <th scope="col">Quantity</th>
                                                <th scope="col">Harga Total</th>
                                              </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $no => $value )
                                                <tr>
                                                    <td>{{ $value->kode_produk }}</td>
                                                    <td>{{ $value->nama_produk }}</td>
                                                    <td>{{ $value->harga_produk }}</td>
                                                    <td>{{ $value->jml_produk }}</td>
                                                    <td>Rp. {{ number_format($value->harga_sub) }},-</td>
                                                </tr>
                                                @endforeach
                                                <tr>
                                                  <td colspan="4" style="text-align:center">TOTAL</td>
                                                  <td style="text-align:center"><b> Rp. {{ number_format($totalBayar) }},-</b></td>
                                                </tr>
                                                <tr>
                                                  <td colspan="4" style="text-align:center">PAJAK</td>
                                                  <td style="text-align:center"><b> Rp. {{ number_format($pajak) }},-</b></td>
                                                </tr>
                                                <tr>
                                                  <td colspan="4" style="text-align:center">SERVICE CHARGE</td>
                                                  <td style="text-align:center"><b> Rp. {{ number_format($service_charge) }},-</b></td>
                                                </tr>
                                                <tr>
                                                  <td colspan="4" style="text-align:center">TOTAL BAYAR</td>
                                                  <td colspan="5" style="text-align:center"><b> Rp. {{ number_format($totalPembayaran) }},-</b></td>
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

    <!-- ======= Footer ======= -->
    <x-footerAdmin />
    <!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{ asset('Assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{ asset('Assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('Assets/vendor/chart.js/chart.min.js') }}"></script>
  <script src="{{ asset('Assets/vendor/echarts/echarts.min.js') }}"></script>
  <script src="{{ asset('Assets/vendor/quill/quill.min.js') }}"></script>
  <script src="{{ asset('Assets/vendor/simple-datatables/simple-datatables.js') }}"></script>
  <script src="{{ asset('Assets/vendor/tinymce/tinymce.min.js') }}"></script>
  <script src="{{ asset('Assets/vendor/php-email-form/validate.js') }}"></script>

  <!-- Template Main JS File -->
  <script src="{{ asset('Assets/js/main.js') }}"></script>

</body>

</html>
