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
      <h1>Produk</h1>
      <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/welcome">Home</a></li>
          <li class="breadcrumb-item">Produk</li>
          <li class="breadcrumb-item active">Makanan</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->
    @include('inc.messages')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">
            <!-- Card with header -->
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <section class="section dashboard">
                            <div class="row">
                                <!-- Left side columns -->
                                <div class="col-lg-12">
                                <div class="row">
                                    <div class="card-body">
                                        <div class="row">
                                          <div class="col-2">
                                            <a href="{{ route('list_makanan') }}" style="text-decoration: none">
                                                <button type="button" class="form-control btn btn-block btn-info btn-sm">Makanan</button>
                                            </a>
                                          </div>
                                          <div class="col-2">
                                            <a href="{{ route('list_minuman') }}" style="text-decoration: none">
                                                <button type="button" class="form-control btn btn-block btn-outline-info btn-sm">Minuman</button>
                                            </a>
                                          </div>
                                          <div class="col-2">
                                            <button type="button" class="form-control btn btn-block btn-outline-info btn-sm">Snack</button>
                                          </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="row">
                                            <div class="card top-selling overflow-auto">
                                              {{-- <div class="card-body pb-0"> --}}
                                                <h5 class="card-title">Daftar <span>| Makanan</span></h5>
                                                <table class="table table-borderless">
                                                  {{-- <thead> --}}
                                                    <tr>
                                                      <th scope="col">Gambar</th>
                                                      <th scope="col">Nama</th>
                                                      <th scope="col">Harga Jual</th>
                                                      <th scope="col">Harga Modal</th>
                                                      <th scope="col">Aksi</th>
                                                    </tr>
                                                  {{-- </thead> --}}
                                                  {{-- <tbody> --}}
                                                    @foreach ($data as $no => $data )
                                                    <tr>
                                                        <th scope="row"><a href="#"><img src="storage/produk/{{ $data->gambar_produk}}" alt=""></a></th>
                                                        <td><a href="#" class="text-primary fw-bold">{{ $data->nama_produk }}</a></td>
                                                        <td>@currency( $data->harga_produk )</td>
                                                        <td>@currency( $data->harga_modal )</td>
                                                        <td class="fw-bold"></td>
                                                        <td>
                                                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-placement="top" title="Ubah" data-bs-target="#ubahProduk{{ $data->id }}"><i class="bi bi-pencil"></i></button>
                                                            <button type="button" class="btn btn-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus"><i class="bi bi-trash"></i></button>
                                                        </td>
                                                    </tr>
                                                       <!-- Mulai Modal Ubah Produk-->
                                                        <div class="modal fade" id="ubahProduk{{ $data->id }}" tabindex="-1">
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
                                                                                    {{-- <select class="form-select" id="floatingSelect" aria-label="Kategori" name="kategori_produk">
                                                                                        @foreach ($dataKategori as $dataK )
                                                                                        <option value="{{ $dataK->nama_kategori }}">{{ $dataK->nama_kategori }}</option>
                                                                                        @endforeach
                                                                                    </select> --}}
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
                                                                            {{-- <div class="col-md-6 mb-2">
                                                                                <input type="file" class="form-control" name="gambar_produk"/>
                                                                                {{-- <label for="floatingPassword">Gambar Produk</label> --}}
                                                                            {{-- </div> --}}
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
                                                        </div><!-- End Modal Ubah Produk-->

                                                    @endforeach
                                                  {{-- </tbody> --}}
                                                </table>

                                                {{-- </div> --}}
                                                <a href="#" class="act-btn" data-bs-toggle="modal" data-bs-target="#tambahMakanan">
                                                +
                                                </a>

                                            </div>
                                        </div>
                                      </div><!-- End Left side columns --><!-- End Top Selling -->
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

  <!-- Mulai Modal Tambah Bahan baku-->
  <div class="modal fade" id="tambahMakanan" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <span class="modal-title">Tambah produk makanan</span>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form class="row g-3" class="form" method="POST" enctype="multipart/form-data" action="{{ route('simpan_produk') }}">
                @csrf
                <div class="col-md-12">
                  <div class="form-floating">
                    <input name="nama" type="text" class="form-control" id="floatingEmail" placeholder="Nama">
                    <input name="kategori_produk" type="hidden" value="Makanan">
                    <label for="floatingEmail">Nama produk</label>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-floating">
                    <input name="harga_jual" type="text" class="form-control" id="floatingPassword" placeholder="Harga">
                    <label for="floatingPassword">Harga jual</label>
                  </div>
                </div>
                <div class="col-md-8">
                  <div class="form-floating">
                    <input name="harga_modal" type="text" class="form-control" id="floatingPassword" placeholder="Harga">
                    <label for="floatingPassword">Harga Modal</label>
                  </div>
                </div>
                <div class="col-md-12">
                    <input type="file" class="form-control" name="gambar_produk"/>
                    {{-- <label for="floatingPassword">Gambar Produk</label> --}}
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
                {{-- <div class="col-md-4">
                    <div class="form-floating">
                      <input name="harga_jual" type="text" class="form-control" id="floatingPassword" placeholder="Diskon">
                      <label for="floatingPassword">Harga jual</label>
                    </div>
                </div> --}}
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

</body>
</html>
