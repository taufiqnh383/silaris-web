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

</head>
<body>

  <!-- ======= Header ======= -->
  <x-sidebarSilaris/>
  <!-- ======= Header ======= -->

<main id="main" class="main">
    <div class="pagetitle">
      <h1>Detail Transaksi {{ $kodeTransaksi }}</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/home-admin">Home</a></li>
          <li class="breadcrumb-item active">Detail Transaksi {{ $kodeTransaksi }}</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    @include('inc.messages')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
            <!-- Card with header -->
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title">
                        No Transaksi : {{ $kodeTransaksi }}
                    </h3>
                    <p>
                        Kode Pengguna : {{ $kodePengguna }}
                    </p>
                        <section class="section dashboard">
                            <div class="row">
                                <!-- Left side columns -->
                                <div class="card top-selling overflow-auto">

                                        <br>

                                      <table class="table table-striped" >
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
                                              <td>Rp. {{ is_numeric($value->harga_produk) ? number_format($value->harga_produk) : $value->harga_produk }},-</td>
                                              <td>{{ $value->jml_produk }}</td>
                                              <td>Rp. {{ number_format($value->harga_sub) }},-</td>
                                          </tr>
                                          @endforeach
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

  {{-- Data table assets --}}
  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  <script src="https://cdn.datatables.net/2.1.6/js/dataTables.js"></script>
  <script src="https://cdn.datatables.net/2.1.6/js/dataTables.bootstrap5.js"></script>
    <script>
    new DataTable('#tabelData');
    </script>
</body>

</html>
