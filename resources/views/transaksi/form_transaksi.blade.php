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
      <h1>Transaksi</h1>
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
              {{-- <h5 class="card-title">Bordered Tabs Justified</h5> --}}

              <!-- Bordered Tabs Justified -->
              <ul class="nav nav-tabs nav-tabs-bordered d-flex" id="borderedTabJustified" role="tablist">
                <li class="nav-item flex-fill" role="presentation">
                  <button class="nav-link w-100 active" id="home-tab" data-bs-toggle="tab" data-bs-target="#bordered-justified-home" type="button" role="tab" aria-controls="home" aria-selected="true">Produk</button>
                </li>
              </ul>
              <div class="tab-content pt-2" id="borderedTabJustifiedContent">
                <div class="tab-pane fade show active" id="bordered-justified-home" role="tabpanel" aria-labelledby="home-tab">
                    <section class="section dashboard">
                        <div class="row">

                            <!-- tombol tambah produk untuk dimasukkan ke keranjang -->
                                <a href="" class="act-btn" data-bs-toggle="modal" data-bs-target="#modalDialogScrollable">
                                    <i class="bi bi-cart4"></i>
                                </a>
                            <!-- end tombol tambah produk untuk dimasukkan ke keranjang -->

                            <section class="section">
                                <div class="row align-items-top mb-3">
                                    <div class="col-6">
                                        <!-- Input pencarian produk -->
                                        <input type="text" id="searchProduk" class="form-control form-control-sm" placeholder="Cari produk...">
                                    </div>
                                    <div class="col-6 d-flex justify-content-end">
                                        <!-- Dropdown filter kategori lebih kecil & di kanan -->
                                        <select id="filterKategori" class="form-select form-select-sm w-auto">
                                            <option value="all">Semua Kategori</option>
                                            @foreach ($dataKategori as $kat)
                                                <option value="{{ $kat->nama_kategori }}">{{ $kat->nama_kategori }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>


                                <div class="row align-items-top mt-3" id="produkList">
                                    @foreach ($dataProduk as $data)
                                    <div class="col-5 col-lg-2 data-item" data-kategori="{{ $data->kategori_produk }}">
                                        <!-- Card Produk -->
                                        <div class="card" data-bs-toggle="modal" data-bs-target="#verticalycentered{{$data->id}}">
                                            <center>
                                                <img src="storage/produk/{{ $data->gambar_produk }}" class="card-img-top" alt="..." style="width: 100px; height:100px;">
                                            </center>
                                            <div class="card-body">
                                                <center>
                                                    <p class="card-text">{{ $data->harga_produk }}<br>
                                                        <span class="nama-produk">{{ $data->nama_produk }}</span>
                                                    </p>
                                                </center>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Tambah ke Keranjang -->
                                    <div class="modal fade" id="verticalycentered{{$data->id}}" tabindex="-1">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    Masukkan keranjang
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form method="post" action="{{ route('simpan_detailTransaksi') }}">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <div class="card mb-3">
                                                            <div class="row g-0">
                                                                <div class="col-4 col-md-4">
                                                                    <img src="storage/produk/{{ $data->gambar_produk }}" class="img-fluid rounded-start" alt="...">
                                                                </div>
                                                                <div class="col-8 col-md-8">
                                                                    <div class="card-body">
                                                                        <input type="hidden" name="nama_produk" value="{{ $data->nama_produk }}" />
                                                                        <input type="hidden" name="kode_produk" value="{{ $data->kode_produk }}" />
                                                                        <input type="hidden" name="harga_produk" value="{{ $data->harga_produk }}" />
                                                                        <input type="hidden" name="gambar_produk" value="{{ $data->gambar_produk }}" />
                                                                        <b>{{ $data->nama_produk }}</b><br>
                                                                        Jumlah:
                                                                        <input type="number" min="1" style="border-color: #F9F6F2" name="jml_produk" value="1" />
                                                                    </div>
                                                                </div>
                                                            </div>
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
                                    @endforeach
                                </div>
                            </section>
                        </div>
                    </section>

                </div>

              </div><!-- End Bordered Tabs Justified -->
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
                                <input type="number" min="1"style="border-color: #F9F6F2" value="{{ $dataTransaksi->jml_produk }}" readonly/>&nbsp;

                                <!-- Input hidden untuk hapus -->
                                <input type="hidden" name="hapus_item[]" value="{{ $dataTransaksi->id }}">
                                <button type="submit" name="action" value="hapus_{{ $dataTransaksi->id }}" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus item ini?')">
                                    <i class="bi bi-trash"></i>
                                </button>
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
                            <div class="col-sm-12">
                              <!-- text input -->
                              <div class="form-group">
                                <label>Total Pembelian</label>
                                <input name="" type="text" class="form-control" value="Rp. @currency($total)" disabled>
                                <input name="total_pembelian" type="hidden" class="form-control" value="<?php echo $total ?>">
                              </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                  <label>Pajak</label>
                                  @php
                                      $pajakk = $total * $pajak;
                                      $charge = $total * $servicecharge;
                                      $total_bayar = $total + $pajakk + $charge;
                                  @endphp
                                  <input type="text" class="form-control" value="Rp. @currency($pajakk)" disabled>
                                  <input name="pajak" type="hidden" class="form-control" value="<?php echo $pajakk ?>">
                                </div>
                              </div>
                              <div class="col-sm-6">
                                  <div class="form-group">
                                    <label>Service Charger</label>
                                    <input type="text" class="form-control" value="Rp. @currency($charge)" disabled>
                                    <input name="charge" type="hidden" class="form-control" value="<?php echo $charge ?>">
                                  </div>
                              </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                              <!-- text input -->
                              <div class="form-group">
                                <label>Total Bayar</label>
                                <input name="" type="number" class="form-control" value="@currency($total_bayar)" onkeyup="sum()" disabled>
                                <input name="total" type="hidden" class="form-control" id="jml_bayar" value="<?php echo $total_bayar ?>" onkeyup="sum()" disabled>
                              </div>
                            </div>
                            <div class="col-sm-6">
                              <div class="form-group">
                                <label>Tunai</label>
                                <input name="tunai" type="number" id="tunai" onkeyup="sum()" class="form-control" autofocus="autofocus"/>
                              </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                              <!-- text input -->
                              <div class="form-group">
                                <label>Kembali</label>
                                <input name="kembali" type="number" id="kembali" onkeyup="sum()" class="form-control" readonly />

                              </div>
                            </div>
                        </div>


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

  </main>
  <!-- End #main -->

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

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const searchInput = document.getElementById("searchProduk");
        const kategoriFilter = document.getElementById("filterKategori");
        const produkList = document.querySelectorAll(".data-item");

        function filterProduk() {
            let searchText = searchInput.value.toLowerCase();
            let selectedKategori = kategoriFilter.value;

            produkList.forEach(item => {
                let namaProduk = item.querySelector(".nama-produk").textContent.toLowerCase();
                let kategoriProduk = item.getAttribute("data-kategori");

                let matchKategori = (selectedKategori === "all" || kategoriProduk === selectedKategori);
                let matchNama = namaProduk.includes(searchText);

                if (matchKategori && matchNama) {
                    item.style.display = "block";
                } else {
                    item.style.display = "none";
                }
            });
        }

        searchInput.addEventListener("keyup", filterProduk);
        kategoriFilter.addEventListener("change", filterProduk);
    });
</script>

</body>
</html>
