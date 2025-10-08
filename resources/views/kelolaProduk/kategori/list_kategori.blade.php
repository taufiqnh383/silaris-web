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
</head>
<body>

  <!-- ======= Header ======= -->

  <x-sidebar/>

<main id="main" class="main">
    <div class="pagetitle">
      <h1>Kategori</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/welcome">Home</a></li>
          <li class="breadcrumb-item active">Kategori</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    @include('inc.messages')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
            <!-- Card with header -->
            <div class="card">
                {{-- <div class="card-header">
                    <a href="{{ route('kelola_produk')}}">
                        <button type="button" class="btn btn-primary"><i class="ri-file-list-2-line"></i>Produk</button>
                    </a>
                </div> --}}
                <div class="card-body">
                    <h5 class="card-title">
                        <section class="section dashboard">
                            <div class="row">
                                <!-- Left side columns -->
                                <div class="col-lg-12">
                                <div class="row">
                                    <a href="#" class="act-btn" data-bs-toggle="modal" data-bs-target="#tambahKategori">
                                        +
                                    </a>
                                    <!-- Top Selling -->
                                    <div class="col-12">
                                    <div class="card top-selling overflow-auto">

                                        <div class="card-body pb-0">
                                        {{-- <h5 class="card-title">Top Selling <span>| Today</span></h5> --}}

                                        <table class="table table-striped" id="tabelData">
                                            <thead>
                                            <tr>
                                                <th scope="col">No</th>
                                                <th scope="col">Nama</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($dataKategori as $no => $data )
                                                    <tr>
                                                        <td class="fw-bold">{{ ++$no }}</td>
                                                        <td>{{ $data->nama_kategori}}</td>
                                                        <td>
                                                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-placement="top" title="Ubah" data-bs-target="#ubahKategori{{ $data->id }}"><i class="bi bi-pencil"></i></button>

                                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-placement="top" title="Hapus" data-bs-target="#hapusData{{ $data->id }}"><i class="bi bi-trash"></i></button>
                                                         <!-- Modal -->
                                                            <div class="modal fade" id="hapusData{{ $data->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                                <div class="modal-dialog modal-danger">
                                                                    <form action="/hapus_kategori/{{$data->id}}" method="POST" class="d-inline">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title" id="exampleModalLabel">Hapus Data Kategori</h5>
                                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                <p class="text-wrap">
                                                                                    Apakah kamu yakin ingin menghapus data Kategori {{ $data->nama_kategori }} ini?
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

                                                     <!-- Mulai Modal Ubah Kategori-->
                                                        <div class="modal fade" id="ubahKategori{{ $data->id }}" tabindex="-1">
                                                            <div class="modal-dialog modal-dialog-centered">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                <span class="modal-title">Kategori</span>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <form method="post" action="{{ route('ubah_kategori') }}">
                                                                        @csrf
                                                                        <input class="form-control" name="id" type="hidden" value="{{ $data->id}}"/>
                                                                        <input class="form-control" name="nama_kategori" type="text" value="{{ $data->nama_kategori}}"/>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                                                        </div>
                                                                    </form>
                                                                </div>

                                                            </div>
                                                            </div>
                                                        </div><!-- End Modal Tambah Kategori-->
                                                @endforeach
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
            </div><!-- End Card with header and footer -->
        </div>
      </div>
    </section>
</main><!-- End #main -->

  <!-- Mulai Modal Tambah Kategori-->
  <div class="modal fade" id="tambahKategori" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <span class="modal-title">Kategori</span>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form method="post" action="{{ route('simpan_kategori') }}">
                @csrf
                <input class="form-control" name="nama_kategori" type="text" />
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                  </div>
            </form>
        </div>

      </div>
    </div>
  </div><!-- End Modal Tambah Kategori-->


  <!-- ======= Footer ======= -->
  <x-footerAdmin />
  <!-- End Footer -->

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
  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  <script src="https://cdn.datatables.net/2.1.6/js/dataTables.js"></script>
  <script src="https://cdn.datatables.net/2.1.6/js/dataTables.bootstrap5.js"></script>
    <script>
    new DataTable('#tabelData');
    </script>
</body>

</html>
