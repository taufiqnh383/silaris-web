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

  <style>
    .container {
        width: 100%;
        background-color: rgb(175, 170, 170);
    }
    .button3 {
        width: 100%;
        height: 40px;
        font-size: 24px;
        background-color: white;
        border: 1px;
        border-radius: 4px;
    }
    .button1 {
        width: 100%;
        height: 70px;
        font-size: 24px;
        background-color: white;
        border: 1px;
    }
    .button2 {
        width: 100%;
        height: 140px;
        font-size: 24px;
        background-color: white;
        border: 1px;
    }
    #inputLabel {
        height: 60px;
        font-size: 40px;
        vertical-align: bottom;
        text-align: right;
        padding-right: 16px;
        background-color: #ececec;
    }
    </style>
</head>
<body>

  <!-- ======= Header ======= -->


  <x-sidebar/>

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Kalkulator</h1>
      <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/welcome">Home</a></li>
          <li class="breadcrumb-item">Transaksi</li>
          {{-- <li class="breadcrumb-item active">Tabs</li> --}}
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
                <br>
                <section class="section dashboard">
                    <div class="row">
                        <!-- tombol tambah produk untuk dimasukkan ke keranjang -->
                            <a href="" class="act-btn" data-bs-toggle="modal" data-bs-target="#modalDialogScrollable">
                                <i class="bi bi-cart4"></i>
                            </a>
                        <!-- end tombol tambah produk untuk dimasukkan ke keranjang -->

                        <div class="container">
                            @php
                                $coba ="qqq";
                            @endphp
                            <br>
                            <form name="formAngka" method="post" action="{{ route('simpan_itemKalk') }}">
                                @csrf
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-6">
                                            <input type="text" name="nama_produk" class="button3" required>
                                        </div>
                                        <div class="col-6">
                                            <input type="text"  name="isiText"  class="button3" required readonly>
                                        </div>
                                    </div>
                                </div>
                                <table cellspacing="0" width="100%">
                                    <tr>
                                    <td><input type="button" value="1" onclick="ins(1)" class="button1"></td>
                                    <td><input type="button" value="2" onclick="ins(2)" class="button1"></td>
                                    <td><input type="button" value="3" onclick="ins(3)" class="button1"></td>
                                    <td><input type="button" value="AC" onclick="hapusAll()" class="button1"></td>

                                    </tr>
                                    <tr>
                                    <td><input type="button" value="4" onclick="ins(4)" class="button1"></td>
                                    <td><input type="button" value="5" onclick="ins(5)" class="button1"></td>
                                    <td><input type="button" value="6" onclick="ins(6)" class="button1"></td>
                                    <td colspan="2"><button type="button" value="Bcksp" onclick="bcksp()" class="button1"><i class="bi bi-arrow-left"></i></button></td>
                                    </tr>
                                    <tr>
                                    <td><input type="button" value="7" onclick="ins(7)" class="button1"></td>
                                    <td><input type="button" value="8" onclick="ins(8)" class="button1"></td>
                                    <td><input type="button" value="9" onclick="ins(9)" class="button1"></td>
                                    <td rowspan="2"><button type="submit" class="button2"><i class="bi bi-cart4"></i></button></td>
                                    </tr>
                                    <tr>
                                    <td><input type="button" value="." onclick="ins('.')" class="button1"></td>
                                    <td><input type="button" value="0" onclick="ins(0)" class="button1"></td>
                                    <td><input type="button" value="=" onclick="samaDengan()" class="button1"></td>
                                    </tr>
                                </table>
                            </form>
                            <br>
                        </div>
                    </div>
                </section>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Daftar item di keranjang -->
        <div class="modal fade" id="modalDialogScrollable" tabindex="-1">
            <div class="modal-dialog modal-dialog-scrollable">
                <div class="modal-content">
                <div class="modal-header">
                    <span class="modal-title">Daftar item</span>
                    {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
                </div>
                <div class="modal-body">
                    <form method="post" action="{{ route('simpan_transaksi') }}">
                        @csrf
                        @php
                            $sum= 0;
                        @endphp
                        @foreach ($dataDT as $dataTransaksi)
                            <div class="card mb-3">
                            <div class="row g-0">
                            <div class="col-4 col-md-4 ">
                                <img src="storage/produk/{{ $dataTransaksi->gambar_produk }}" class="img-fluid rounded-start" alt="...">
                            </div>
                            <div class="col-8 col-md-8">
                                <div class="card-body">
                                <b>{{ $dataTransaksi->nama_produk}}</b>
                                <br>
                                {{ $dataTransaksi->harga_produk}} / item
                                <br>
                                @php
                                    $sum+= $dataTransaksi->harga_sub;
                                @endphp

                                <label> Jumlah : </label>
                                <input type="number" min="1" max="3" style="border-color: #F9F6F2" value="{{ $dataTransaksi->jml_produk }}"/>&nbsp;
                                <button type="button" class="btn btn-success"><i class="bi bi-pencil-square"></i></button>&nbsp;
                                <a href="">
                                    <button type="button" class="btn btn-danger"><i class="bi bi-trash"></i></button>
                                </a>
                                </div>
                            </div>
                            </div>
                            </div>
                        @endforeach
                    <!-- End Card with an image on left -->
                        <input type="hidden" name="total" value="<?php echo $sum ?>"/>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#detailBayar">Bayar</button>
                </div>
            </form>
            </div>
            </div>
        </div>
    <!-- End Daftar item di keranjang -->

    <!-- Form Bayar -->
        <div class="modal fade" id="detailBayar" tabindex="-1">
            <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h7 class="modal-title">Detail Bayar</h7>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" action="{{ route('simpan_transaksi') }}">
                    @csrf
                    <div class="modal-body">
                        @php
                            $total= 0;
                        @endphp
                        @foreach ($dataDT as $dataTransaksi)
                            @php
                                $total+= $dataTransaksi->harga_sub;
                            @endphp
                        @endforeach
                    <!-- End Card with an image on left -->

                    {{-- <form class="row g-3" > --}}
                        <div class="row">
                            <div class="col-sm-6">
                              <!-- text input -->
                              <div class="form-group">
                                <label>Total Pembelian</label>
                                <input name="" type="text" class="form-control"  value="@currency($total)" disabled>
                                <input name="total_pembelian" type="hidden" class="form-control"  value="<?php echo $total ?>">
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="form-group">
                                <label>Pajak</label>
                                @php
                                    $pajak = $total * 0.1;
                                    $total_bayar = $total + $pajak;
                                @endphp
                                <input type="text" class="form-control" value="@currency($pajak)" disabled>
                              </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                              <!-- text input -->
                              <div class="form-group">
                                <label>Total Bayar</label>
                                <input name="" type="number" class="form-control"  value="@currency($total_bayar)" onkeyup="sum()" disabled>
                                <input name="total" type="hidden" class="form-control" id="jml_bayar" value="<?php echo $total_bayar ?>" onkeyup="sum()" disabled>
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="form-group">
                                <label>Tunai</label>
                                <input type="number" id="tunai" onkeyup="sum()" class="form-control" autofocus="autofocus"/>
                              </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                              <!-- text input -->
                              <div class="form-group">
                                <label>Kembali</label>
                                <input type="number" id="kembali" onkeyup="sum()" class="form-control" autofocus="autofocus" disabled/>
                              </div>
                            </div>
                        </div>

                        {{-- <div class="col-md-4">
                            Jumlah Bayar
                        </div>
                        <div class="col-md-8">
                            <input type="number" name="total" id="jml_bayar" class="form-control" value="<?php echo $total ?>" onkeyup="sum()"/>
                        </div> --}}
                        {{-- <div class="col-md-4">
                            Tunai
                        </div>
                        <div class="col-md-8">
                            <input type="number" id="tunai" onkeyup="sum()" class="form-control" autofocus="autofocus"/>
                        </div> --}}
                        {{-- <div class="col-md-4">
                            Kembali
                        </div>
                        <div class="col-md-8">
                            <input type="number" id="kembali" onkeyup="sum()" class="form-control" autofocus="autofocus"/>
                        </div> --}}
                    {{-- </form> --}}
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Bayar</button>
                    </div>
                </form>
            </div>
            </div>
        </div>
    <!-- End Form Bayar -->

    <!-- Vertically centered Modal-->
    <div class="modal fade" id="masuk_keranjang{{ $coba }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h7 class="modal-title">Nama item{{ $coba }}</h7>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="col-md-12">
                    <input type="text" name="nama_produk" id="tunai" class="form-control"/>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
              <button type="button" class="btn btn-primary">Simpan</button>
            </div>
          </div>
        </div>
    </div>
    <!-- End Vertically centered Modal-->

  </main>
  <!-- End #main -->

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
  </footer><!-- End Footer --> --}}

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

  <!-- plus minus field -->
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

  <!-- kalkulator -->
  <script>
    var inputLabel = document.getElementById('inputLabel');

    function pushBtn(obj) {

        var pushed = obj.innerHTML;

        if (pushed == '=') {
            // Calculate
            inputLabel.innerHTML = eval(inputLabel.innerHTML);

        } else if (pushed == 'AC') {
            // All Clear
            inputLabel.innerHTML = '0';

        } else {
            if (inputLabel.innerHTML == '0') {
                inputLabel.innerHTML = pushed;
            } else {
                inputLabel.innerHTML += pushed;
            }
        }

    }
</script>

<script>
    function sum(){
        var a = document.getElementById('jml_bayar').value;
        var b = document.getElementById('tunai').value;
        var c = parseInt(b) - parseInt(a);
        if(!isNaN(c)) {
            document.getElementById('kembali').value=c;
        }
    }
</script>

<script>
    var tampil = document.formAngka.isiText;
   function ins(num) {
    tampil.value += num;
   }
   function samaDengan() {
    tampil.value = eval(tampil.value);
   }
   function bcksp() {
    tampil.value = tampil.value.substr(0,tampil.value.length-1);
   }
   function hapusAll() {
    tampil.value = "";
   }
   </script>

</body>
</html>
