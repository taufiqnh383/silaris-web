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

  <!-- =======================================================
  * Template Name: NiceAdmin - v2.4.1
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <main>
    <div class="container">

      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-6 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <div class="d-flex justify-content-center py-4">
                <a href="index.html" class="logo d-flex align-items-center w-auto">
                  <img src="{{ asset('Assets/img/logo.png') }}" alt="">
                  <span class="d-none d-lg-block">Si Laris</span>
                </a>
              </div><!-- End Logo -->

              <div class="card mb-6">
                <div class="card-body">
                  <div class="pt- pb-4">
                    {{-- <h5 class="card-title text-center pb-0 fs-4">Permohonan Penghapusan Akun</h5> --}}
                    <p class="text-center big">
                        <br>
                        Permohonan penghapusan akun
                    </p>
                  </div>
                  @include('inc.messages')
                  <form class="row g-3 needs-validation" novalidate method="post" action="{{ route('simpan_permohonan_hapusAkun') }}">
                    @csrf
                    <div class="col-12">
                        <div class="form-floating mb-3">
                            <input type="text" name="nama_pemilik" class="form-control" id="floatingInput" required>
                            <label for="floatingInput">Nama pemilik</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating mb-3">
                            <input type="text" name="nama_usaha" class="form-control" id="floatingInput" required>
                            <label for="floatingInput">Nama usaha</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating mb-3">
                            <input type="email" name="email" class="form-control" id="floatingInput" required>
                            <label for="floatingInput">Email</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating mb-3">
                            <input type="text" name="telp" class="form-control" id="floatingInput" required>
                            <label for="floatingInput">No WA / telp </label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating mb-3">
                            <textarea class="form-control" name="alasan" placeholder="Leave a comment here" id="floatingTextarea" style="height: 100px;" required></textarea>
                            <label for="floatingTextarea">Alasan</label>
                        </div>
                    </div>
                    <div class="col-12">
                      <button class="btn btn-primary w-100" type="submit">Ajukan permohonan</button>
                    </div>
                    {{-- <div class="col-12">
                      <p class="small mb-0">Don't have account? <a href="pages-register.html">Create an account</a></p>
                    </div> --}}
                  </form>
                </div>
              </div>

            </div>
          </div>
        </div>

      </section>

    </div>
  </main><!-- End #main -->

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
