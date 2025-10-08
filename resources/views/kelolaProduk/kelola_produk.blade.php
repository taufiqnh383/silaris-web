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
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.snow.css" rel="stylesheet">
  <link href="assets/vendor/quill/quill.bubble.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/vendor/simple-datatables/style.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/bstyle.css" rel="stylesheet">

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
      <h1>Kelola Produk</h1>
      <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/welcome">Home</a></li>
          <li class="breadcrumb-item active">Kelola Produk</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->


    <section class="section">
      <div class="row">
        <div class="col-lg-12">

               <!-- Card with header and footer -->
                <div class="card">
                    <div class="card-header">
                        <a href="{{ route('list_kategori')}}">
                            <button type="button" class="btn btn-primary"><i class="ri-menu-line"></i>Kategori</button>
                        </a>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">
                            <section class="section dashboard">
                                <div class="row">
                                  <!-- Left side columns -->
                                  <div class="col-lg-12">
                                    <div class="row">
                                        <!-- tombol tambah produk -->
                                        {{-- <a href="{{ route('tambah_produk')}}" class="act-btn" data-bs-toggle="modal" data-bs-target="#ExtralargeModal">
                                            +
                                        </a> --}}
                                        <a href="#" class="act-btn" data-bs-toggle="modal" data-bs-target="#tambahProduk">
                                            +
                                        </a>
                                      <!-- Top Selling -->
                                      <div class="col-12">
                                        <div class="card top-selling overflow-auto">

                                          <div class="card-body pb-0">
                                            {{-- <h5 class="card-title">Top Selling <span>| Today</span></h5> --}}

                                            <table class="table table-borderless">
                                              <thead>
                                                <tr>
                                                  <th scope="col">Gambar</th>
                                                  <th scope="col">Nama</th>
                                                  <th scope="col">Harga</th>
                                                  <th scope="col">Terjual</th>
                                                  <th scope="col">Revenue</th>
                                                </tr>
                                              </thead>
                                              <tbody>
                                                <tr>
                                                  <th scope="row"><a href="#"><img src="assets/img/g1.jpeg" alt=""></a></th>
                                                  <td><a href="#" class="text-primary fw-bold">Nasi Goreng</a></td>
                                                  <td>$64</td>
                                                  <td class="fw-bold">124</td>
                                                  <td>$5,828</td>
                                                </tr>
                                                <tr>
                                                  <th scope="row"><a href="#"><img src="assets/img/g2.jpg" alt=""></a></th>
                                                  <td><a href="#" class="text-primary fw-bold">Kepiting Pedas Manis</a></td>
                                                  <td>$46</td>
                                                  <td class="fw-bold">98</td>
                                                  <td>$4,508</td>
                                                </tr>
                                                <tr>
                                                  <th scope="row"><a href="#"><img src="assets/img/g3.jpg" alt=""></a></th>
                                                  <td><a href="#" class="text-primary fw-bold">Sate Madura</a></td>
                                                  <td>$59</td>
                                                  <td class="fw-bold">74</td>
                                                  <td>$4,366</td>
                                                </tr>
                                                <tr>
                                                  <th scope="row"><a href="#"><img src="assets/img/g4.jpg" alt=""></a></th>
                                                  <td><a href="#" class="text-primary fw-bold">Soto Ayam</a></td>
                                                  <td>$32</td>
                                                  <td class="fw-bold">63</td>
                                                  <td>$2,016</td>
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
                    {{-- <div class="card-footer">
                    Footer
                    </div> --}}
                </div><!-- End Card with header and footer -->
        </div>

      </div>
    </section>

  </main><!-- End #main -->

  <!-- Mulai Modal Tambah Produk-->
  <div class="modal fade" id="tambahProduk" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <span class="modal-title">Tambah produk</span>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form class="row g-3" class="form-control" method="POST" action="{{ route('simpan_produk') }}">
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
              </form>
        </div>
      </div>
    </div>
  </div><!-- End Modal Tambah Produk-->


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
  <script src="assets/vendor/apexcharts/apexcharts.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/chart.js/chart.min.js"></script>
  <script src="assets/vendor/echarts/echarts.min.js"></script>
  <script src="assets/vendor/quill/quill.min.js"></script>
  <script src="assets/vendor/simple-datatables/simple-datatables.js"></script>
  <script src="assets/vendor/tinymce/tinymce.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>

  <!-- Template Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>
