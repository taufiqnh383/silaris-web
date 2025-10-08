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


  <x-sidebar/>

<main id="main" class="main">
    <div class="pagetitle">
      <h4>Rekap Laporan {{ $nama_minggu }}</h4>
      <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/welcome">Home</a></li>
          <li class="breadcrumb-item">Laporan</li>
          <li class="breadcrumb-item active">Transaksi</li>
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

                                        <div style="display: flex; gap: 10px;">
                                            <form method="get" action="{{ route('cetak_laporanMinggu')}}">
                                                @csrf <!-- Jangan lupa ini untuk keamanan! -->
                                                <input type="hidden" value="{{ $tgl_awal}}" name="tgl_awal" />
                                                <input type="hidden" value="{{ $tgl_akhir}}" name="tgl_akhir" />
                                                <button type="submit" class="btn btn-info">Cetak</button>
                                            </form>

                                            <form method="post" action="{{ route('lihat_laporanMingguanDetail')}}">
                                                @csrf <!-- Jangan lupa ini untuk keamanan! -->
                                                <input type="hidden" value="{{ $tgl_awal}}" name="tgl_awal" />
                                                <input type="hidden" value="{{ $tgl_akhir}}" name="tgl_akhir" />
                                                <button type="submit" class="btn btn-success">Detail</button>
                                            </form>
                                        </div>
                                        <br>
                                        <table class="table table-striped" border="1px">
                                            <thead>
                                              <tr>
                                                <th scope="col">No</th>
                                                <th scope="col">Tanggal Transaksi</th>
                                                {{-- <th scope="col">Kode transaksi</th> --}}
                                                <th scope="col">Jumlah item</th>
                                                <th scope="col">Penjualan (Rp)</th>
                                                <th scope="col">Pajak (Rp)</th>
                                                <th scope="col">Service Charge (Rp)</th>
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
                                                    {{-- <td><a href="{{ route('detail_transaksi', [$value->kode_transaksi]) }}">{{ $value->kode_transaksi}}</a></td> --}}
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
