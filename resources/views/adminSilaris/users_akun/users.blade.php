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
              <h6>Daftar Akun Silaris</h6>
              <nav>
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/home-admin">Home</a></li>
                  <li class="breadcrumb-item active">Akun Si Laris</li>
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
                                <h4>Daftar Akun Silaris

                                    {{-- <button class="btn btn-primary float-end">Tambah Akun</button> --}}
                                </h4>

                                {{-- <!-- Mulai Modal Tambah Users-->
                                <div class="modal fade" id="tambahUsers" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                        <span class="modal-title">Tambah Users</span>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="post" action="">
                                                @csrf
                                                <div class="mb-3">
                                                    <label for="name" class="form-label">Nama</label>
                                                    <input type="text" class="form-control" id="name" name="name" placeholder="Nama">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="no_hp" class="form-label">No Hp</label>
                                                    <input type="number" class="form-control" id="no_hp" name="no_hp" placeholder="No Hp">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="email" class="form-label">Nama</label>
                                                    <input type="email" class="form-control" id="email" name="email" placeholder="Email">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="username" class="form-label">Username</label>
                                                    <input type="text" class="form-control" id="username" name="username" placeholder="Username">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="password" class="form-label">Password</label>
                                                    <input type="password" class="form-control" id="password" name="password" placeholder="********">
                                                    <small class="text-danger">*Isikan jika ingin mengubah password</small>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                </div>
                                            </form>
                                        </div>

                                    </div>
                                    </div>
                                </div>
                                <!-- End Modal Tambah Users--> --}}
                            </div>
                            <div class="card-body">
                              {{-- <h5 class="card-title">Table Variants</h5> --}}
                              {{-- <p>idual cells.</p> --}}
                              <!-- Table Variants -->
                              <table class="table table-striped" id="tabelData">
                                <thead>
                                  <tr class="table-info">
                                    <th scope="col">No</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Nama Usaha</th>
                                    <th scope="col">Alamat Usaha</th>
                                    <th scope="col">No Hp</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Username</th>
                                    <th scope="col">Role</th>
                                    <th scope="col">Status Akun</th>
                                    <th scope="col">Aksi</th>
                                  </tr>
                                </thead>
                                @php
                                    $no = 0;
                                @endphp
                                <tbody>
                                    @foreach ($dataUsers as $no => $value )
                                        <tr>
                                            <th scope="row">{{ ++$no }}</th>
                                            <td>{{ $value->name }}</td>
                                            <td>{{ $value->nama_usaha }}</td>
                                            <td>{{ $value->alamat_usaha }}</td>
                                            <td>{{ $value->no_hp }}</td>
                                            <td>{{ $value->email }}</td>
                                            <td>{{ $value->username }}</td>
                                            <td>{{ $value->role }}</td>
                                            <td>
                                                {{-- <button type="button" class="btn btn-outline-success">aktif</button>
                                                <button type="button" class="btn btn-outline-danger">nonaktif</button> --}}
                                                <form action="{{ route('update.status') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="id" value="{{ $value->id }}">
                                                    <div class="form-check">
                                                        <input
                                                            class="form-check-input"
                                                            type="checkbox"
                                                            id="flexCheckDefault{{ $value->id }}"
                                                            name="status_akun"
                                                            value="aktif"
                                                            {{ $value->status_akun == 'aktif' ? 'checked' : '' }}
                                                            onchange="this.form.submit()">
                                                        <label class="form-check-label" for="flexCheckDefault{{ $value->id }}">
                                                            {{ Str::upper($value->status_akun) }}
                                                        </label>
                                                    </div>
                                                </form>

                                            </td>
                                            <td width="10%">
                                                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-placement="top" title="Ubah" data-bs-target="#ubah{{ $value->id }}"><i class="bi bi-pencil"></i></button>
                                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-placement="top" title="Hapus" data-bs-target="#hapusData{{ $value->id }}"><i class="bi bi-trash"></i></button>

                                                <!-- Modal -->
                                                <!-- Mulai Modal Ubah Users-->
                                                <div class="modal fade" id="ubah{{ $value->id }}" tabindex="-1">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                        <span class="modal-title">Ubah Users</span>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <form method="post" action="{{ route('update.akun', [$value->id]) }}">
                                                                @csrf
                                                                <div class="mb-3">
                                                                    <label for="name" class="form-label">Nama</label>
                                                                    <input type="text" class="form-control" id="name" name="name" value="{{ $value->name }}">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="no_hp" class="form-label">No Hp</label>
                                                                    <input type="number" class="form-control" id="no_hp" name="no_hp" value="{{ $value->no_hp }}">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="no_hp" class="form-label">NIK</label>
                                                                    <input type="number" class="form-control" id="nik" name="nik" value="{{ $value->nik }}">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="username" class="form-label">Alamat Pemilik</label>
                                                                    <input type="text" class="form-control" id="alamat_pemilik" name="alamat_pemilik" value="{{ $value->alamat_pemilik }}">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="email" class="form-label">Nama</label>
                                                                    <input type="email" class="form-control" id="email" name="email" value="{{ $value->email }}">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="username" class="form-label">Username</label>
                                                                    <input type="text" class="form-control" id="username" name="username" value="{{ $value->username }}">
                                                                </div>

                                                                <div class="mb-3">
                                                                    <label for="password" class="form-label">Password</label>
                                                                    <input type="password" class="form-control" id="password" name="password" placeholder="********">
                                                                    <small class="text-danger">*Isikan jika ingin mengubah password</small>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="username" class="form-label">Nama Usaha</label>
                                                                    <input type="text" class="form-control" id="nama_usaha" name="nama_usaha" value="{{ $value->nama_usaha }}">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="username" class="form-label">Alamat Usaha</label>
                                                                    <input type="text" class="form-control" id="alamat_usaha" name="alamat_usaha" value="{{ $value->alamat_usaha }}">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="username" class="form-label">Telp</label>
                                                                    <input type="text" class="form-control" id="telp" name="telp" value="{{ $value->telp }}">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="username" class="form-label">Kota</label>
                                                                    <input type="text" class="form-control" id="kota" name="kota" value="{{ $value->kota }}">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="username" class="form-label">Email</label>
                                                                    <input type="text" class="form-control" id="email" name="email" value="{{ $value->email }}">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label for="username" class="form-label">NPWP</label>
                                                                    <input type="text" class="form-control" id="npwp" name="npwp" value="{{ $value->npwp }}">
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                                </div>
                                                            </form>
                                                        </div>

                                                    </div>
                                                    </div>
                                                </div><!-- End Modal ubah Users-->

                                                <div class="modal fade" id="hapusData{{ $value->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-danger">
                                                        <form action="/hapus_users/{{$value->user_code}}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title" id="exampleModalLabel">Hapus Data Users</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <p class="text-wrap">
                                                                        Apakah kamu yakin ingin menghapus data Users {{ $value->name }} ini?
                                                                    </p>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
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
