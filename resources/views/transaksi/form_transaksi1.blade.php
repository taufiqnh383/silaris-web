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

  <!-- template plus minus field -->
  <link href="assets/css/v-minusplusfield.css" rel="stylesheet">
  <script src="assets/js/v-minusplusfield.js"  type="text/javascript"></script>
  <script src="assets/js/vue.js"></script>

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/bstyle.css" rel="stylesheet">


</head>
<body>
  <!-- ======= Header ======= -->


  <x-sidebar/>

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Transaksi</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/welcome">Home</a></li>
          <li class="breadcrumb-item">Transaksi</li>
          <li class="breadcrumb-item active">Transaksi</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <!-- tombol tambah produk -->
    <a href="" class="act-btn" data-bs-toggle="modal" data-bs-target="#modalDialogScrollable">
        <i class="bi bi-cart4"></i>
    </a>

    <section class="section">
        <div class="row align-items-top">
            <div class="col-4 col-lg-2">
                <!-- Card with an image on top -->
                <div class="card" data-bs-toggle="modal" data-bs-target="#verticalycentered">
                  <img src="assets/img/g1.jpeg" class="card-img-top" alt="..." >
                  <div class="card-body">
                    <center>
                    {{-- <h5 class="card-title">image on top</h5> --}}
                    <p class="card-text">Rp. 15.000
                        <br>
                        image on top
                    </p>
                    </center>
                  </div>
                </div>
                <!-- End Card with an image on top -->
              </div>
              <div class="col-4 col-lg-2">
                <!-- Card with an image on top -->
                <div class="card">
                  <img src="assets/img/g2.jpg" class="card-img-top" alt="...">
                  <div class="card-body">
                    <center>
                    {{-- <h5 class="card-title">image on top</h5> --}}
                    <p class="card-text">Rp. 15.000
                        <br>
                        image on top
                    </p>
                    </center>
                  </div>
                </div><!-- End Card with an image on top -->
              </div>
        </div>
    </section>

    <div class="modal fade" id="verticalycentered" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              Masukkan keranjang
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Card with an image on left -->
                <div class="card mb-3">
                    <div class="row g-0">
                    <div class="col-4 col-md-4 ">
                        <img src="assets/img/g1.jpeg" class="img-fluid rounded-start" alt="...">
                    </div>
                    <div class="col-8 col-md-8">
                        <div class="card-body">
                        <h5 class="card-title">Card with an image on left</h5>
                        <label> Jumlah Pesan :   </label>
                        <button id="minus">-</button>
                        <span id="numberPlace">0</span>
                        <button id="plus">+</button>
                        </div>
                    </div>
                    </div>
                </div>
                <!-- End Card with an image on left -->

            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
              <button type="button" class="btn btn-primary">Simpan</button>
            </div>
          </div>
        </div>
    </div><!-- End Vertically centered Modal-->

    <div class="modal fade" id="modalDialogScrollable" tabindex="-1">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Item pembelian</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Card with an image on left -->
        <div class="card mb-3">
            <div class="row g-0">
            <div class="col-4 col-md-4 ">
                <img src="assets/img/g1.jpeg" class="img-fluid rounded-start" alt="...">
            </div>
            <div class="col-8 col-md-8">
                <div class="card-body">
                <h5 class="card-title">Card with an image on left</h5>
                <label> Jumlah :   </label>
                <input type="number" min="1" max="3" style="border-color: #F9F6F2" value="1"/>
                </div>
            </div>
            </div>
        </div>
        <!-- End Card with an image on left -->
        <!-- Card with an image on left -->
        <div class="card mb-3">
            <div class="row g-0">
            <div class="col-4 col-md-4 ">
                <img src="assets/img/g2.jpg" class="img-fluid rounded-start" alt="...">
            </div>
            <div class="col-8 col-md-8">
                <div class="card-body">
                <h5 class="card-title">Card with an image on left</h5>
                <label> Jumlah :   </label>
                <input type="number" min="1" max="3" style="border-color: #F9F6F2" value="1"/>
                </div>
            </div>
            </div>
        </div>
        <!-- End Card with an image on left -->
        <!-- Card with an image on left -->
        <div class="card mb-3">
            <div class="row g-0">
            <div class="col-4 col-md-4 ">
                <img src="assets/img/g3.jpg" class="img-fluid rounded-start" alt="...">
            </div>
            <div class="col-8 col-md-8">
                <div class="card-body">
                <h5 class="card-title">Card with an image on left</h5>
                <label> Jumlah :   </label>
                <input type="number" min="1" max="3" style="border-color: #F9F6F2" value="1"/>
                </div>
            </div>
            </div>
        </div>
        <!-- End Card with an image on left -->
        <!-- Card with an image on left -->
        <div class="card mb-3">
            <div class="row g-0">
            <div class="col-4 col-md-4 ">
                <img src="assets/img/g4.jpg" class="img-fluid rounded-start" alt="...">
            </div>
            <div class="col-8 col-md-8">
                <div class="card-body">
                <h5 class="card-title">Card with an image on left</h5>
                <label> Jumlah :   </label>
                <input type="number" min="1" max="3" style="border-color: #F9F6F2" value="1"/>
                </div>
            </div>
            </div>
        </div>
        <!-- End Card with an image on left -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
            </div>
        </div>
    </div><!-- End Modal Dialog Scrollable-->


    </main><!-- End #main -->

  <!-- ======= Footer ======= -->
  {{-- <footer id="footer" class="footer">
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
  </footer> --}}
  <!-- End Footer -->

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

  <script>
    window.onload=function(){
        var minusBtn = document.getElementById("minus"),
            plusBtn = document.getElementById("plus"),
            numberPlace = document.getElementById("numberPlace"),
            submitBtn = document.getElementById("submit"),
            number = 0, /// number value
            min = 0, /// min number
            max = 30; /// max number

        minusBtn.onclick = function(){
            if (number>min){
               number = number-1; /// Minus 1 of the number
               numberPlace.innerText = number ; /// Display the value in place of the number

            }
            if(number == min) {
                numberPlace.style.color= "red";
                setTimeout(function(){numberPlace.style.color= "black"},500)
            }
            else {
              numberPlace.style.color="black";
               }

        }
        plusBtn.onclick = function(){
            if(number<max){
               number = number+1;
               numberPlace.innerText = number ; /// Display the value in place of the number
            }
            if(number == max){
                   numberPlace.style.color= "red";
                   setTimeout(function(){numberPlace.style.color= "black"},500)
            }

            else {
                   numberPlace.style.color= "black";

            }


        }
        submitBtn.onclick = function(){
     alert("you choice : " + number);
       }

    }
    </script>

</body>

</html>
