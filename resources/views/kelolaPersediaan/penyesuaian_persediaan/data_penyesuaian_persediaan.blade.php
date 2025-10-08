<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Si Laris</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <x-linkAbove />


</head>
<body>

  <!-- ======= Header ======= -->

  <x-sidebar/>

<main id="main" class="main">
    <div class="pagetitle">
      <h1>Kelola persediaan</h1>
      <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/welcome">Home</a></li>
          <li class="breadcrumb-item">Persediaan</li>
          <li class="breadcrumb-item active">Penyesuaian Persediaan</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    @include('inc.messages')
    <section class="section">
      <div class="row">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <section class="section dashboard">
                            <div class="col-lg-12">
                                <div class="row">
                                    <div class="card top-selling overflow-auto">
                                        {{-- <div class="card-body pb-0"> --}}
                                        <h5 class="card-title">Daftar <span>| persediaan</span></h5>
                                        <table class="table table-striped" id="tabelData">
                                            <thead>
                                            <tr>
                                                <th scope="col">No</th>
                                                <th scope="col">Bulan</th>
                                                <th scope="col">Tahun</th>
                                                <th scope="col">Persediaan awal</th>
                                                <th scope="col">Persediaan akhir</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @foreach ($data as $no => $value )
                                            <tr>
                                                <td>{{ ++$no }}</td>
                                                <td><a href="#" class="text-primary fw-bold">{{ $value->bulan }}</a></td>
                                                <td><a href="#" class="text-primary fw-bold">{{ $value->tahun }}</a></td>
                                                <td>@currency( $value->persediaan_awal )</td>
                                                <td>@currency( $value->persediaan_akhir )</td>
                                                <td>
                                                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-placement="top" title="Ubah" data-bs-target="#ubahPersediaan{{ $value->id }}"><i class="bi bi-pencil"></i></button>

                                                    <div class="modal fade" id="ubahPersediaan{{ $value->id }}" tabindex="-1">
                                                        <div class="modal-dialog">
                                                          <div class="modal-content">
                                                            <div class="modal-header">
                                                              <span class="modal-title">Penyesuaian persediaan</span>
                                                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form class="row g-3" class="form" method="POST" enctype="multipart/form-data" action="/ubah_persediaan/{{$value->id}}">
                                                                    @csrf
                                                                    <div class="col-md-12">
                                                                      <div class="form-floating">
                                                                        <input name="periode" type="month" class="form-control" id="floatingEmail" value="{{ $value->created_at }}">
                                                                        {{-- <input name="kategori_produk" type="hidden" value="Makanan"> --}}
                                                                        <label for="floatingEmail">Periode</label>
                                                                      </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                      <div class="form-floating">
                                                                        <input name="persediaan_awal" type="text" class="form-control" id="floatingPassword" value="{{ $value->persediaan_awal }}">
                                                                        <label for="floatingPassword">Persediaan_awal</label>
                                                                      </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                      <div class="form-floating">
                                                                        <input name="persediaan_akhir" type="text" class="form-control" id="floatingPassword" value="{{ $value->persediaan_akhir }}">
                                                                        <label for="floatingPassword">Persediaan_akhir</label>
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


                                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-placement="top" title="Hapus" data-bs-target="#hapusData{{ $value->id }}"><i class="bi bi-trash"></i></button>
                                                         <!-- Modal -->
                                                            <div class="modal fade" id="hapusData{{ $value->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                                <div class="modal-dialog modal-danger">
                                                                    <form action="/hapus_persediaan/{{$value->id}}" method="POST" class="d-inline">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <h5 class="modal-title" id="exampleModalLabel">Hapus Data</h5>
                                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                <p class="text-wrap">
                                                                                    Apakah kamu yakin ingin menghapus data Persediaan {{ $value->created_at }} ini?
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
                                                <!-- Mulai Modal Ubah Produk-->
                                                {{-- <div class="modal fade" id="ubahProduk{{ $data->id }}" tabindex="-1">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header mb-2">
                                                                <span class="modal-title">Ubah produk makanan</span>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form class="row g-3" class="form mb-2" method="POST" enctype="multipart/form-data" action="{{ route('ubah_produkMakanan', [$data->id]) }}">
                                                                    @csrf
                                                                    <div class="col-md-6">
                                                                        <div class="form-floating mb-2">
                                                                            <label for="floatingSelect">State</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="form-floating mb-2">
                                                                            <input name="nama_produk" type="text" class="form-control" id="floatingEmail" value="{{ $data->nama_produk }}">
                                                                            <input name="kategori_produk" type="hidden" class="form-control" id="floatingEmail" value="Makanan">
                                                                            <label for="floatingEmail">Nama</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="form-floating mb-2">
                                                                            <input name="harga_produk" type="text" class="form-control" id="floatingPassword" value="{{ $data->harga_produk }}">
                                                                            <label for="floatingPassword">Harga Jual</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="form-floating mb-2">
                                                                            <input name="harga_modal" type="text" class="form-control" id="floatingPassword" value="{{ $data->harga_modal }}">
                                                                            <label for="floatingPassword">Harga Modal</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-8">
                                                                        <div class="form-group">
                                                                            <div class="custom-control custom-switch">
                                                                            <input type="checkbox" name="favorit" class="custom-control-input" id="customSwitch1">
                                                                            <label class="custom-control-label" for="customSwitch1">Produk favorit</label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-8">
                                                                        <div class="form-group">
                                                                            <div class="custom-control custom-switch">
                                                                            <input type="checkbox" name="diskon" class="custom-control-input" id="customSwitch1">
                                                                            <label class="custom-control-label" for="customSwitch1">Diskon</label>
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
                                                </div> --}}
                                                <!-- End Modal Ubah Produk-->

                                            @endforeach
                                            </tbody>
                                        </table>
                                        {{-- </div> --}}
                                        <a href="#" class="act-btn" data-bs-toggle="modal" data-bs-target="#tambahMakanan">
                                        +
                                        </a>
                                    </div>
                                </div><!-- End Top Selling -->
                            </div>
                        </section>
                </div>
            </div>
      </div>
    </section>
</main><!-- End #main -->

  <!-- Mulai Modal Tambah Bahan baku-->
  <div class="modal fade" id="tambahMakanan" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <span class="modal-title">Penyesuaian persediaan</span>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form class="row g-3" class="form" method="POST" enctype="multipart/form-data" action="{{ route('simpan_penyesuaian_persediaan') }}">
                @csrf
                <div class="col-md-12">
                  <div class="form-floating">
                    <input name="periode" type="month" class="form-control" id="floatingEmail" placeholder="Nama">
                    {{-- <input name="kategori_produk" type="hidden" value="Makanan"> --}}
                    <label for="floatingEmail">Periode</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input name="persediaan_awal" type="text" class="form-control" id="floatingPassword" placeholder="Persediaan awal">
                    <label for="floatingPassword">Persediaan_awal</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input name="persediaan_akhir" type="text" class="form-control" id="floatingPassword" placeholder="Persediaan akhir">
                    <label for="floatingPassword">Persediaan_akhir</label>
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
  </div><!-- End Modal Tambah Bahan baku-->

  <!-- ======= Footer ======= -->
  <x-footerAdmin />
  <!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <x-jsBottom />
  <x-jsBottom />
  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
        <script src="https://cdn.datatables.net/2.1.6/js/dataTables.js"></script>
        <script src="https://cdn.datatables.net/2.1.6/js/dataTables.bootstrap5.js"></script>
    <script>
        new DataTable('#tabelData');
    </script>
</body>
</html>
