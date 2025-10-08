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

</head>

<body>

  <!-- ======= Header ======= -->

  <x-sidebar/>

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Form Layouts</h1>
      <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/welcome">Home</a></li>
          <li class="breadcrumb-item active">Tambah Produk</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    <section class="section">
      <div class="row">
        <div class="col-lg-12">

          <div class="card">
            <div class="card-body">
              <h5 class="card-title">Tambah produk</h5>

              <form class="row g-3" class="form-control" method="POST">
                @csrf
                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <select class="form-select" id="floatingSelect" aria-label="Kategori">
                            <option selected> Makanan </option>
                            <option> Minuman </option>
                            <option> Oleh - oleh </option>
                        </select>
                        <label for="floatingSelect">State</label>
                    </div>
                </div>

                <div class="col-md-6">
                  <div class="form-floating">
                    <input name="nama" type="text" class="form-control" id="floatingEmail" placeholder="Nama">
                    <label for="floatingEmail">Nama</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input name="harga" type="text" class="form-control" id="floatingPassword" placeholder="Harga">
                    <label for="floatingPassword">Harga</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input name="file" type="file" class="form-control" id="floatingPassword">
                    {{-- <label for="floatingPassword">Gambar Produk</label> --}}
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input name="diskon" type="text" class="form-control" id="floatingPassword" placeholder="Diskon">
                    <label for="floatingPassword">Diskon</label>
                  </div>
                </div>
                {{-- <div class="col-md-6">
                  <div class="form-floating">
                    <input type="text" class="form-control" id="floatingPassword" placeholder="Varian">
                    <label for="floatingPassword">Varian</label>
                  </div>
                </div> --}}
                <div class="text-center">
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                  </div>
              </form>

            </div>
          </div>

        </div>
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

</body>

</html>
