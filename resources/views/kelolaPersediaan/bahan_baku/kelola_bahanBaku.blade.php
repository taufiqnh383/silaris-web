<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Si Laris</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('Assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('Assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('Assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('Assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
  <link href="{{ asset('Assets/css/bstyle.css') }}" rel="stylesheet">
  <link href="{{ asset('Assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
  <link href="{{ asset('Assets/vendor/simple-datatables/style.css') }}" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="{{ asset('Assets/css/style.css') }}" rel="stylesheet">

  <!-- =======================================================
  * Template Name: NiceAdmin - v2.4.1
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <!-- ======= Header ======= -->

  <!-- ======= Sidebar ======= -->
  <x-sidebar/>
  <!-- End Sidebar-->

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Kelola bahan baku</h1>
      <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/welcome">Home</a></li>
          <li class="breadcrumb-item active">Kelola bahan baku</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    <section class="section">
      <div class="row">
        @foreach ($data as $value )
        <div class="col-lg-6">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Persediaan sekarang</h5>
              <!-- Multi Columns Form -->
                <form class="row g-3">
                    <div class="col-md-6">
                        <label for="inputName5" class="form-label">Kode</label>
                        <input type="text" class="form-control" id="inputName5" value="{{ $value['kode'] }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="inputEmail5" class="form-label">Nama bahan baku</label>
                        <input type="text" class="form-control" id="inputEmail5" value="{{ $value['nama'] }}" readonly>
                    </div>
                    <span class="badge border-success border-1 text-success">
                        <a href="{{ route('cetak_perKode', [$value['kode']] ) }}">CETAK</a>
                    </span>
                    <label for="inputEmail5" class="form-label">Item detail : </label>
                    <table class="table table-bordered border-primary">
                        <tr>
                            <td>No</td>
                            <td>Jumlah</td>
                            <td>Harga ( RP )</td>
                        </tr>
                        @foreach ($value['detail'] as $no => $view )
                            <tr>
                                <td>{{ ++$no }}</td>
                                <td>{{ $view['jumlah'] }} {{ $view['satuan'] }}</td>
                                <td>@currency($view['harga'])</td>
                            </tr>
                        @endforeach
                    </table>
                </form><!-- End Multi Columns Form -->
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Kelola</h5>

              <!-- Floating Labels Form -->
              {{-- <form class="row g-3" method="post" action="{{ route('simpan_stok', ['kode', $value['kode'] ]) }}"> --}}
              <form class="row g-3" method="post" action="{{ route('simpan_stok') }}">
              {{-- <form class="row g-3" method="post" action=""> --}}
                @csrf

                <input name="kode" type="hidden" value="{{ $value['kode'] }}"/>
                <input name="nama" type="hidden" value="{{ $value['nama'] }}"/>
                <input name="satuan" type="hidden" value="{{ $value['satuan'] }}"/>

                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="date"  name="tgl_transaksi" class="form-control" id="floatingName" required>
                    <label for="floatingName">Tgl. transaksi</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text"  name="jumlah" class="form-control" id="floatingName" required>
                    <label for="floatingName">Jumlah item</label>
                  </div>
                </div>
                <div class="col-md-6">
                  {{-- <div class="form-floating"> --}}
                    <input type="checkbox"  name="aktivitas" id="chkPan" onclick="EnableDisableTextbox(this)">
                    <label for="floatingName">Pembelian bahan baku</label>
                    {{-- <br>
                    <label for="floatingName" style="font-size: 10px;">Pembelian bahan baku</label> --}}
                  {{-- </div> --}}
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input type="number"  name="harga"  class="form-control" id="txt" placeholder="harga" disabled>
                    <label for="floatingName">harga</label>
                  </div>
                </div>
                {{-- <div class="col-md-4">
                    <div class="form-floating mb-3">
                      <select name="aktivitas" class="form-select" id="cb" aria-label="State">
                        <option value="masuk">Masuk</option>
                        <option value="keluar">Keluar</option>
                      </select>
                      <label for="floatingSelect">Aktivitas</label>
                    </div>
                </div> --}}
                <div class="text-center">
                  <button type="submit" class="btn btn-primary">Simpan</button>
                  <button type="reset" class="btn btn-secondary">Reset</button>
                </div>
              </form><!-- End floating Labels Form -->
            </div>
          </div>
        </div>
        @endforeach

      </div>
    </section>

  </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>NiceAdmin</span></strong>. All Rights Reserved
    </div>
    <div class="credits">
      <!-- All the links in the footer should remain intact. -->
      <!-- You can delete the links only if you purchased the pro version. -->
      <!-- Licensing information: https://bootstrapmade.com/license/ -->
      <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/ -->
      Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
    </div>
  </footer><!-- End Footer -->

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
  <script type="text/javascript">
    function EnableDisableTextbox(chkPan){
    var txt = document.getElementById("txt");
    txt.disabled = chkPan.checked ? false : true;
    if(!txt.disabled){
    txt.focus();
    }
    }
    </script>


</body>

</html>
