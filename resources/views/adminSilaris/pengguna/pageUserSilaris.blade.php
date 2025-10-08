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

        <x-sidebarSilaris/>

        <main id="main" class="main">

            <div class="pagetitle">
              <h6>Daftar Pengguna Silaris</h6>
              <nav>
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/home-admin">Home</a></li>
                  <li class="breadcrumb-item active">Pengguna Si Laris</li>
                </ol>
              </nav>
            </div><!-- End Page Title -->

            <section class="section dashboard">
              <div class="row">
                    <!-- Sales Card -->
                    <div class="col-xxl-12 col-md-12">
                        <div class="card">
                            <div class="card-body">
                              {{-- <h5 class="card-title">Table Variants</h5> --}}
                              {{-- <p>idual cells.</p> --}}
                              <!-- Table Variants -->
                              <table class="table table-striped" id="tabelData">
                                <thead>
                                  <tr class="table-info">
                                    <th scope="col">No</th>
                                    <th scope="col">Kode pengguna</th>
                                    <th scope="col">Nama usaha</th>
                                    <th scope="col">Alamat</th>
                                    <th scope="col">Telp</th>
                                    <th scope="col">Income</th>
                                    <th scope="col">Pajak</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Aksi</th>
                                  </tr>
                                </thead>
                                @php
                                    $no = 0;
                                @endphp
                                <tbody>
                                    @foreach ($data as $no => $value )
                                        <tr>
                                            <th scope="row">{{ ++$no }}</th>
                                            <td>
                                                {{-- <a type="button" data-bs-toggle="tooltip" data-bs-placement="top" title="Detail" href="/bulanTransaksi-silaris/{{ $value->user_code }}"></a> --}}
                                                {{-- <a href="#" >{{ $value->user_code }}</a> --}}
                                                <b>{{ $value->user_code }}</b>
                                            </td>
                                            <td>{{ $value->namaUsaha }}</td>
                                            <td>{{ $value->alamat }}</td>
                                            <td>{{ $value->telp }}</td>
                                            <td>Rp. {{ number_format($value->income) }} ,-</td>
                                            <td>Rp. {{ number_format($value->pajak) }} ,-</td>
                                            <td>
                                                @if ($value->status_akun == 'aktif')
                                                <button type="button" class="btn btn-success">Aktif</button>
                                                @elseif ($value->status_akun == 'nonaktif')
                                                    <button type="button" class="btn btn-danger">Nonaktif</button>
                                                @else
                                                    <button type="button" class="btn btn-secondary">Unknown</button>
                                                @endif
                                            </td>
                                            <td width="20%">
                                                <a type="button" class="btn btn-outline-primary" data-bs-toggle="tooltip" data-bs-placement="top" title="Detail" href="/bulanTransaksi-silaris/{{ $value->user_code }}">Detail</a>

                                                <a type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#ExtralargeModal{{ $value->user_code }}" title="Cetak" href="">Ubah</a>

                                                <!-- Extra Large Modal-->
                                            <div class="modal fade" id="ExtralargeModal{{ $value->user_code }}" tabindex="-1">
                                                <div class="modal-dialog modal-xl">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                    <h5 class="modal-title">Detail Akun</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <section class="section">
                                                            <div class="row">
                                                              <div class="col-lg-6">
                                                                <div class="card">
                                                                  <div class="card-body">
                                                                    <h5 class="card-title">Data Pemilik</h5>
                                                                    <!-- General Form Elements -->
                                                                    <form method="post" action="{{ route('update.dataToko', [$value->user_code]) }}">
                                                                        @csrf
                                                                        <div class="form-floating mb-3">
                                                                            <input type="text" class="form-control" id="user_code" name="user_code" value="{{ $value->user_code}}" readonly>
                                                                            <label for="floatingInput">Kode pengguna</label>
                                                                        </div>
                                                                        <div class="form-floating mb-3">
                                                                            <input type="text" class="form-control" id="name" name="name" value="{{ $value->name}}">
                                                                            <label for="floatingInput">Nama</label>
                                                                        </div>
                                                                        <div class="form-floating mb-3">
                                                                            <input type="number" class="form-control" id="no_hp" name="no_hp" value="{{ $value->no_hp}}">
                                                                            <label for="floatingInput">No HP</label>
                                                                        </div>
                                                                        <div class="form-floating mb-3">
                                                                            <input type="email" class="form-control" id="email" name="email" value="{{ $value->email}}">
                                                                            <label for="floatingInput">Email</label>
                                                                        </div>
                                                                    {{-- </form> --}}
                                                                    <!-- End General Form Elements -->
                                                                  </div>
                                                                </div>
                                                              </div>
                                                              <div class="col-lg-6">
                                                                <div class="card">
                                                                  <div class="card-body">
                                                                    <h5 class="card-title">Data Usaha</h5>
                                                                    <!-- Advanced Form Elements -->
                                                                    {{-- <form> --}}
                                                                      <div class="row mb-3">
                                                                        {{-- <label class="col-sm-2 col-form-label">Floating labels</label> --}}
                                                                        <div class="col-sm-12">
                                                                          <div class="form-floating mb-3">
                                                                            <input type="text" class="form-control" id="namaUsaha" name="namaUsaha" value="{{ $value->namaUsaha }}">
                                                                            <label for="floatingInput">Nama</label>
                                                                          </div>
                                                                          <div class="form-floating mb-3">
                                                                            <input type="text" class="form-control" id="alamat" name="alamat" value="{{ $value->alamat }}">
                                                                            <label for="floatingPassword">Alamat</label>
                                                                          </div>
                                                                          <div class="form-floating mb-3">
                                                                            <input type="text" class="form-control" id="kota" name="kota" value="{{ $value->kota }}">
                                                                            <label for="floatingTextarea">Kota</label>
                                                                          </div>
                                                                          <div class="form-floating mb-3">
                                                                            <input type="number" class="form-control" id="telp" name="telp" value="{{ $value->telp }}">
                                                                            <label for="floatingTextarea">Telp</label>
                                                                          </div>
                                                                          <div class="form-floating mb-3">
                                                                            <input type="number" class="form-control" id="npwp" name="npwp" value="{{ $value->npwp }}">
                                                                            <label for="floatingTextarea">NPWP</label>
                                                                          </div>
                                                                        </div>
                                                                      </div>
                                                                    </div>
                                                                </div>

                                                              </div>
                                                            </div>
                                                          </section>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Save</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form><!-- End General Form Elements -->
                                            </div>
                                        <!-- End Extra Large Modal-->
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                              </table>
                              <!-- End Table Variants -->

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
