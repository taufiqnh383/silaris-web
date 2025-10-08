<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>ADMIN | SILARIS</title>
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

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css?family=Nunito:200,600" rel="stylesheet">

        <!-- Styles -->
        <style>
            html, body {
                background-color: #fff;
                color: #636b6f;
                font-family: 'Nunito', sans-serif;
                font-weight: 200;
                height: 100vh;
                margin: 0;
            }

            .full-height {
                height: 100vh;
            }

            .flex-center {
                align-items: center;
                display: flex;
                justify-content: center;
            }

            .position-ref {
                position: relative;
            }

            .top-right {
                position: absolute;
                right: 10px;
                top: 18px;
            }

            .content {
                text-align: center;
            }

            .title {
                font-size: 84px;
            }

            .links > a {
                color: #636b6f;
                padding: 0 25px;
                font-size: 13px;
                font-weight: 600;
                letter-spacing: .1rem;
                text-decoration: none;
                text-transform: uppercase;
            }

            .m-b-md {
                margin-bottom: 30px;
            }
        </style>

        <!-- Style transaksi melayang -->
        <style>
          .floatwa {
          position:fixed;
          bottom:0px;
          right: 0px;
          background-color:#ffffff;
          width:100%;
          z-index:1000;
          padding:2px;
          margin:auto;
          text-align:center;
          float:none;
          box-shadow: 0px -2px 10px #c0c0c0;
          }
          .tombolwa {
          border: 1px green solid;
          background-color: green;
          width:90%;
          padding:4px;
          text-align:center;
          margin:0;
          border-radius: 5px;
          margin:auto;
          text-align:center;
          float:none;
          }
          .floatwa a{
          color:white;
          }
          </style>
    </head>
    <body>
          <!-- ======= Header ======= -->

        <!-- End Header -->

        <x-sidebar/>

        <main id="main" class="main">

            <div class="pagetitle">
              <h6>Kas Silaris</h6>
              <nav>
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/welcome">Home</a></li>
                  <li class="breadcrumb-item active">Kas Si Laris</li>
                </ol>
              </nav>
            </div><!-- End Page Title -->
            @include('inc.messages')
            <section class="section dashboard">
              <div class="row">
                    <!-- Sales Card -->
                    <div class="col-xxl-12 col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>
                                    Kelola Kas Silaris
                                </h4>
                                <a class="btn btn-primary" href="#" data-bs-toggle="modal" data-bs-target="#modalBukaKasir">
                                    Buka Kasir
                                </a>
                                <a class="btn btn-success float-end" href="#" data-bs-toggle="modal" data-bs-target="#modalCetakPdf">
                                    Cetak PDF
                                </a>
                                <div class="modal fade" id="modalBukaKasir" tabindex="-1" aria-labelledby="modalKasirLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalKasirLabel">Buka Kasir</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                {{-- <h6 id="waktuSekarang"></h6> --}}
                                                <p>Apakah Anda ingin membuka kasir?</p>
                                                <form id="formKas" method="POST" action="{{ route('simpanKas') }}">
                                                    @csrf
                                                <div class="col-sm-12">
                                                    <div class="form-floating mb-3">
                                                        <input type="number" class="form-control" id="uang_kas" name="uang_kas" required>
                                                        <label for="floatingInput">Uang Kas Awal</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Konfirmasi</button>
                                            </div>
                                        </form>
                                        </div>
                                    </div>
                                </div>

                                {{-- Modal Cetak PDF --}}
                                <div class="modal fade" id="modalCetakPdf" tabindex="-1" aria-labelledby="modalCetakPdf" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalCetakPdf">Cetak PDF</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                {{-- <h6 id="waktuSekarang"></h6> --}}
                                                <p>Pilih Bulan</p>
                                                <form id="formKas" method="POST" action="{{ route('cetakKasBulanan') }}">
                                                    @csrf
                                                <div class="col-sm-12">
                                                    <div class="form-floating mb-3">
                                                        <input type="month" class="form-control" id="bulan" name="bulan" required>
                                                        <label for="floatingInput">Bulan</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-success">Cetak</button>
                                            </div>
                                        </form>
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <div class="card-body">
                                <table class="table table-striped" id="tabelData">
                                    <thead>
                                      <tr>
                                        <th scope="col">No</th>
                                        <th scope="col" class="col-2">Tanggal</th>
                                        <th scope="col">Uang Awal</th>
                                        <th scope="col">Income</th>
                                        <th scope="col">Pemasukan</th>
                                        <th scope="col">Pengeluaran</th>
                                        <th scope="col">Total</th>
                                        <th scope="col">Aktual Tunai</th>
                                        <th scope="col">Aktual Non Tunai</th>
                                        <th scope="col">Uang Sisa</th>
                                        <th scope="col">Keterangan</th>
                                        <th scope="col">Aksi</th>
                                      </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($kas as $no => $data )
                                        <tr>
                                            <td class="fw-bold">{{ ++$no }}</td>
                                            <td>{{ \Carbon\Carbon::parse($data->created_at)->locale('id')->translatedFormat('l, d-m-Y H:i:s') }}</td>
                                            <td>Rp {{ number_format($data->uang_kas, 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format((float) ($data->income ?? 0), 0, ',', '.') }} </td>
                                            <td>Rp {{ number_format((float) ($data->pemasukan ?? 0), 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format((float) ($data->pengeluaran ?? 0), 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format((float) ($data->total ?? 0), 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format((float) ($data->uang_real_tunai ?? 0), 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format((float) ($data->uang_real_non_tunai ?? 0), 0, ',', '.') }}</td>
                                            <td>Rp {{ number_format((float) ($data->uang_sisa ?? 0), 0, ',', '.') }}</td>
                                            <td>{{$data->keterangan_uang_sisa}}</td>
                                            <td>
                                                <a type="button" class="btn btn-outline-warning" data-bs-toggle="tooltip" data-bs-placement="top" title="Detail" href="/pageKas/{{ $data->id }}"><i class="bi bi-files"></i></a>
                                                <a type="button" class="btn btn-outline-success" data-bs-toggle="tooltip" data-bs-placement="top" title="Cetak" href="/cetakKas/{{ $data->id }}"><i class="bi bi-printer"></i></a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                          </div>
                    </div><!-- End Sales Card -->
              </div>
            </section>
          </main>
          <!-- End #main -->
          <x-footerAdmin/>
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

            {{-- Datatables --}}
            <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
            <script src="https://cdn.datatables.net/2.1.6/js/dataTables.js"></script>
            <script src="https://cdn.datatables.net/2.1.6/js/dataTables.bootstrap5.js"></script>
            <script>
                new DataTable('#tabelData');
            </script>



        </body>
</html>
