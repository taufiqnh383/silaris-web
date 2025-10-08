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
                  <li class="breadcrumb-item"><a href="/home-admin">Home</a></li>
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
                                     Kelola Pemasukan dan Pengeluaran Kas
                                  </h4>
                                  <div>
                                    <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#modalPemasukan">Kelola Pemasukan</button>
                                    <button class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#modalPengeluaran">Kelola Pengeluaran</button>

                                    <!-- Modal Pemasukan -->
                                    <div class="modal fade" id="modalPemasukan" tabindex="-1" aria-labelledby="modalPemasukanLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modalPemasukanLabel">Tambah Pemasukan</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('simpanPemasukanKas') }}" method="POST">
                                                        @csrf
                                                        <div class="mb-3">
                                                            <label class="form-label">Jumlah</label>
                                                            <input type="hidden" name="kas_id" value="{{ $kas_id }}">
                                                            <input type="number" class="form-control" name="jumlah" id="jumlah">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Keterangan</label>
                                                            <textarea class="form-control" rows="3" name="keterangan" id="keterangan"></textarea>
                                                        </div>

                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                        <button type="submit" class="btn btn-success">Simpan</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Modal Pengeluaran -->
                                    <div class="modal fade" id="modalPengeluaran" tabindex="-1" aria-labelledby="modalPengeluaranLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modalPengeluaranLabel">Tambah Pengeluaran</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('simpanPengeluaranKas') }}" method="POST">
                                                        @csrf
                                                        <div class="mb-3">
                                                            <label class="form-label">Jumlah</label>
                                                            <input type="hidden" name="kas_id" value="{{ $kas_id }}">
                                                            <input type="number" class="form-control" name="jumlah" id="jumlah">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Keterangan</label>
                                                            <textarea class="form-control" rows="3" name="keterangan" id="keterangan"></textarea>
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
                                </div>
                              </div>
                              <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5>Pemasukan</h5>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Tanggal</th>
                                                    <th>Keterangan</th>
                                                    <th>Jumlah</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($pemasukan as $data)
                                                <tr>
                                                    <td>{{ $data->created_at ? $data->created_at->locale('id')->translatedFormat('l, d-m-Y H:i:s') : '-' }}</td>
                                                    <td>{{ $data->keterangan }}</td>
                                                    <td>+ Rp {{ number_format($data->jumlah, 0, ',', '.') }}</td>
                                                    <td>
                                                        <a type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModalPemasukan{{ $data->id }}" >
                                                            <i class="bi bi-trash"></i>
                                                            </a>
                                                            <!-- Modal -->
                                                            <div class="modal fade" id="deleteModalPemasukan{{ $data->id }}" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus Pemasukan</h5>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            Apakah Anda yakin ingin menghapus data {{ $data->keterangan }} ini?
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                            <form id="deleteForm" method="POST" action="/hapusPemasukanKas/{{$data->id}}">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Pengeluaran</h5>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Tanggal</th>
                                                    <th>Keterangan</th>
                                                    <th>Jumlah</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($pengeluaran as $data)
                                                    <tr>
                                                        <td>{{ $data->created_at ? $data->created_at->locale('id')->translatedFormat('l, d-m-Y H:i:s') : '-' }}</td>
                                                        <td>{{ $data->keterangan }}</td>
                                                        <td>- Rp {{ number_format($data->jumlah, 0, ',', '.') }}</td>
                                                        <td>
                                                            <a type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModalPengeluaran{{ $data->id }}">
                                                            <i class="bi bi-trash"></i>
                                                            </a>
                                                            <!-- Modal -->
                                                            <div class="modal fade" id="deleteModalPengeluaran{{ $data->id }}" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                                                                <div class="modal-dialog">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus Pengeluaran</h5>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            Apakah Anda yakin ingin menghapus data {{ $data->keterangan }} ini?
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                            <form id="deleteForm" method="POST" action="/hapusPengeluaranKas/{{$data->id}}">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                          </div>
                      </div>
                </div>
            </section>
            <section class="section dashboard">
              <div class="row">
                    <!-- Sales Card -->
                    <div class="col-xxl-12 col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>
                                    Kelola Kas Silaris
                                </h4>
                            </div>
                            <div class="card-body">
                                <form class="row g-3 form" method="POST" enctype="multipart/form-data" action="{{ route('simpanKelolaKas') }}">

                                    @csrf
                                    <div class="row mb-3">
                                        <div class="col-sm-6">
                                            <div class="form-floating mb-3">
                                                @isset($kas)
                                                    <input type="text" class="form-control" value="{{ $kas->uang_kas }}" readonly>
                                                @endisset
                                                <label for="floatingInput">Uang Kas</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-floating mb-3">
                                                <input type="hidden" name="id" value="{{ $kas->id ?? '' }}">
                                                <input type="text" class="form-control" id="income" name="income" value="{{ $income }}"  readonly>
                                                <label for="floatingInput">Income</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="pemasukan" name="pemasukan" value="{{ $getPemasukan }}"  readonly>
                                                <label for="floatingInput">Pemasukan (+)</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="pengeluaran" name="pengeluaran" value="{{ $getPengeluaran }}"  readonly>
                                                <label for="floatingInput">Pengeluaran (-)</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-floating mb-3">
                                                <input type="text" class="form-control" id="totalSaldo" name="total" readonly>
                                                <label for="floatingInput">Total Uang</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-floating mb-3">
                                                <input type="number" class="form-control" id="uang_real_tunai" name="uang_real_tunai" value="0" readonly>
                                                <label for="floatingInput" class="text-danger"><b>Uang Real Tunai</b></label>
                                            </div>
                                        </div>
                                        {{-- <div class="col-sm-12">
                                            <div class="form-floating mb-3">
                                                <input type="number" class="form-control" id="uang_real_non_tunai" name="uang_real_non_tunai" value="0" readonly>
                                                <label for="floatingInput" class="text-danger"><b>Uang Real Non Tunai</b></label>
                                            </div>
                                        </div> --}}
                                        <div class="col-sm-12">
                                            <div class="form-floating mb-3">
                                                @isset($kas)
                                                <input type="number" class="form-control" id="uang_sisa" name="uang_sisa" value="{{ $kas->uang_sisa }}">
                                                @endisset
                                                <label for="floatingInput">Uang Kelebihan (Opsional)</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-floating mb-3">
                                                @isset($kas)
                                                <input type="text" class="form-control" id="keterangan_uang_sisa" name="keterangan_uang_sisa" value="{{ $kas->keterangan_uang_sisa }}" >
                                                @endisset
                                                <label for="floatingInput">Keterangan Sisa (Opsional)</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <button type="submit" class="btn btn-primary">Tutup Kasir</button>
                                        </div>
                                    </div>
                                </form>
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
                document.addEventListener("DOMContentLoaded", function () {
                    // function formatRupiah(angka) {
                    //     return new Intl.NumberFormat("id-ID", {
                    //         style: "currency",
                    //         currency: "IDR",
                    //         minimumFractionDigits: 0,
                    //     }).format(angka);
                    // }

                    function getNumber(value) {
                        return parseInt(value.replace(/[^\d]/g, ""), 10) || 0;
                    }

                    function hitungTotalSaldo() {
                        let uangModal = getNumber(document.querySelector(".form-control[readonly]").value || "0");
                        let income = getNumber(document.getElementById("income").value || "0");
                        let pemasukan = getNumber(document.getElementById("pemasukan").value || "0");
                        let pengeluaran = getNumber(document.getElementById("pengeluaran").value || "0");

                        let totalSaldo = (uangModal + income + pemasukan) - pengeluaran;
                        document.getElementById("totalSaldo").value = totalSaldo;
                        document.getElementById("uang_real_tunai").value = totalSaldo;

                        hitungSelisih(totalSaldo);
                    }

                    // function hitungSelisih(totalSaldo) {
                    //     let uangRealTunai = parseInt(document.getElementById("uang_real_tunai").value) || 0;
                    //     let uangRealNonTunai = parseInt(document.getElementById("uang_real_non_tunai").value) || 0;

                    //     // let selisih =(uangRealTunai + uangRealNonTunai) - totalSaldo;
                    //     // document.getElementById("selisih").value = selisih;
                    // }

                    // // Hitung ulang saat input uang real tunai/non tunai berubah
                    // document.getElementById("uang_real_tunai").addEventListener("input", function () {
                    //     hitungSelisih(getNumber(document.getElementById("totalSaldo").value));
                    // });

                    // document.getElementById("uang_real_non_tunai").addEventListener("input", function () {
                    //     hitungSelisih(getNumber(document.getElementById("totalSaldo").value));
                    // });

                    // Panggil saat pertama kali halaman dimuat
                    hitungTotalSaldo();
                });
            </script>

        </body>
</html>
