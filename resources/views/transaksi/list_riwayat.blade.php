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


</head>
<body>

  <!-- ======= Header ======= -->

  <x-sidebar/>

<main id="main" class="main">
    <div class="pagetitle">
      <h1>Riwayat Transaksi</h1>
      <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/welcome">Home</a></li>
          <li class="breadcrumb-item active">Riwayat Transaksi</li>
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
                                    {{-- <a href="#" class="act-btn" data-bs-toggle="modal" data-bs-target="#tambahKategori">
                                        +
                                    </a> --}}
                                    <!-- Top Selling -->
                                    <div class="col-12">
                                    <div class="card top-selling overflow-auto">
                                        <div class="card-body pb-0">
                                        {{-- <h5 class="card-title">Top Selling <span>| Today</span></h5> --}}

                                        <table class="table table-striped" id="tabelData">
                                            <thead>
                                              <tr>
                                                <th scope="col">No</th>
                                                <th scope="col">Tanggal Transaksi</th>
                                                <th scope="col">Kode transaksi</th>
                                                <th scope="col">Jumlah item</th>
                                                <th scope="col">Total bayar</th>
                                                <th scope="col">Pajak</th>
                                                <th scope="col">Service Charge</th>
                                                <th scope="col">Aksi</th>
                                              </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($dataTransaksi as $no => $data )
                                                  <tr>
                                                    <td class="fw-bold">{{ ++$no }}</td>
                                                    <td>{{ date('d-m-Y H:i:s', strtotime($data->created_at)) }}</td>
                                                    <td>{{ $data->kode_transaksi}}</td>
                                                    <td>{{ $data->jml_item}}</td>
                                                    <td>@currency(max(0, $data->total_bayar))</td>
                                                    <td>@currency(max(0, $data->pajak))</td>
                                                    <td>@currency(max(0, $data->service_charge))</td>
                                                    <td>
                                                      <a type="button" class="btn btn-success" data-bs-toggle="tooltip" data-bs-placement="top" title="Detail" href="/detailTransaksi/{{ $data->id }}"><i class="bi bi-files"></i></a>

                                                      <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-placement="top" title="Hapus" data-bs-target="#hapus{{ $data->kode_transaksi }}"><i class="bi bi-trash"></i></button>
                                                      <!-- Modal -->
                                                        <div class="modal fade" id="hapus{{ $data->kode_transaksi }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                            <div class="modal-dialog modal-danger">
                                                                <form action="/hapus_riwayat_transaksi/{{$data->kode_transaksi}}" method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title" id="exampleModalLabel">Hapus Data Produk</h5>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <p class="text-wrap">
                                                                                Apakah kamu yakin ingin menghapus data Transaksi {{ $data->kode_transaksi }} ini?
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
