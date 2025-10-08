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



  <x-sidebar/>

  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Produk</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/welcome">Home</a></li>
          <li class="breadcrumb-item active">Produk</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    @include('inc.messages')
    <section class="section">
      <div class="row">
        <div class="col-lg-12">

               <!-- Card with header and footer -->
                <div class="card">
                    {{-- <div class="card-header">
                        <a href="{{ route('list_kategori')}}">
                            <button type="button" class="btn btn-primary"><i class="ri-menu-line"></i>Kategori</button>
                        </a>
                    </div> --}}
                    <div class="card-body">
                        <h5 class="card-title">
                            <section class="section dashboard">
                                <div class="row">
                                    <div class="card-body d-flex justify-content-end align-items-center">
                                        <h5 class="card-title me-2 mb-0">Filter Produk</h5>
                                        <select id="filterKategori" class="form-select w-auto">
                                            <option value="">Semua Kategori</option>
                                            @foreach ($dataKategori as $kategori)
                                            <option value="{{ $kategori->nama_kategori }}">{{ $kategori->nama_kategori }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                  <div class="col-lg-12">
                                    <div class="row">
                                        <div class="card top-selling overflow-auto">

                                          {{-- <div class="card-body pb-0"> --}}
                                            {{-- <h5 class="card-title">Top Selling <span>| Today</span></h5> --}}

                                            <table class="table table-striped" id="tabelData">
                                              <thead>
                                                <tr>
                                                  <th scope="col">Gambar</th>
                                                  <th scope="col">Nama</th>
                                                  <th scope="col">Harga Jual</th>
                                                  <th scope="col">Harga Modal</th>
                                                  <th scope="col">Kategori</th>
                                                  <th scope="col">Aksi</th>
                                                </tr>
                                              </thead>
                                              <tbody>
                                                @foreach ($dataProduk as $no => $data )
                                                <tr>
                                                    <th scope="row"><a href="#"><img src="storage/produk/{{ $data->gambar_produk}}" alt=""></a></th>
                                                    <td><a href="#" class="text-primary fw-bold">{{ $data->nama_produk }}</a></td>
                                                    <td>{{ number_format((float)$data->harga_produk, 2, '.', ',') }}</td>
                                                    <td>{{ number_format((float)$data->harga_modal, 2, '.', ',') }}</td>
                                                    <td>{{ $data->kategori_produk }}</td>
                                                    <td>
                                                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-placement="top" title="Ubah" data-bs-target="#ubahProduk{{ $data->id }}"><i class="bi bi-pencil"></i></button>

                                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-placement="top" title="Hapus" data-bs-target="#hapusProduk{{ $data->id }}"><i class="bi bi-trash"></i></button>
                                                        <!-- Modal -->
                                                    <div class="modal fade" id="hapusProduk{{ $data->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog modal-danger">
                                                            <form action="/hapus_produk/{{$data->id}}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title" id="exampleModalLabel">Hapus Data Produk</h5>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <p class="text-wrap">
                                                                            Apakah kamu yakin ingin menghapus data Produk {{ $data->nama_produk }} ini?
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
                                                    <div class="modal fade" id="ubahProduk{{ $data->id }}" tabindex="-1">
                                                        <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <span class="modal-title">Ubah produk</span>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <br>
                                                            <div class="modal-body">
                                                                <form class="row g-3" class="form" method="POST" enctype="multipart/form-data" action="{{ route('ubah_produk', [$data->id]) }}">
                                                                    @csrf
                                                                    <div class="col-md-12">
                                                                        <div class="form-floating mb-2">
                                                                            <select class="form-select" id="floatingSelect" aria-label="Kategori" name="kategori_produk">
                                                                                <!-- Opsi default dari database -->
                                                                                <option value="{{ $data->kategori_produk }}" selected>{{ $data->kategori_produk }}</option>

                                                                                 @foreach ($dataKategori as $dataK)
                                                                                    @if ($dataK->nama_kategori != $data->kategori_produk) <!-- Tampilkan hanya jika tidak sama dengan kategori database -->
                                                                                        <option value="{{ $dataK->nama_kategori }}">{{ $dataK->nama_kategori }}</option>
                                                                                    @endif
                                                                                @endforeach
                                                                            </select>
                                                                            <label for="floatingSelect">State</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="form-floating mb-2">
                                                                            <input name="nama_produk" type="text" class="form-control" id="floatingEmail" value="{{ $data->nama_produk }}">
                                                                            <label for="floatingEmail">Nama</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="form-floating mb-2">
                                                                            <input name="harga_produk" type="number" class="form-control" id="floatingPassword" value="{{ $data->harga_produk }}">
                                                                            <label for="floatingPassword">Harga Jual</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="form-floating mb-2">
                                                                            <input name="harga_modal" type="number" class="form-control" id="floatingPassword" value="{{ $data->harga_modal }}">
                                                                            <label for="floatingPassword">Harga Modal</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6 mb-2">
                                                                        <label for="floatingPassword">Gambar Produk</label>
                                                                        <input type="file" class="form-control" name="gambar_produk"/>
                                                                    </div>

                                                                    <div class="col-md-8">
                                                                        <div class="form-group">
                                                                            <div class="custom-control custom-switch">
                                                                              <input type="checkbox" name="favorit" class="custom-control-input" id="customSwitch1_{{ $data->id }}">
                                                                              <label class="custom-control-label" for="customSwitch1_{{ $data->id }}">Produk favorit</label>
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
                                              </tbody>
                                            </table>

                                            {{-- </div> --}}
                                            <a href="#" class="act-btn" data-bs-toggle="modal" data-bs-target="#tambahProduk">
                                            +
                                            </a>

                                        </div>
                                      {{-- </div><!-- End Top Selling --> --}}

                                    </div>
                                  </div><!-- End Left side columns -->
                                </div>
                            </section>

                    </div>
                    {{-- <div class="card-footer">
                    Footer
                    </div> --}}
                </div><!-- End Card with header and footer -->
        </div>

      </div>
    </section>

  </main><!-- End #main -->

  <!-- Mulai Modal Tambah Produk-->
  <div class="modal fade" id="tambahProduk" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <span class="modal-title">Tambah produk</span>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form class="row g-3" class="form" method="POST" enctype="multipart/form-data" action="{{ route('simpan_produk') }}">
                @csrf
                <div class="col-md-6">
                    <div class="form-floating mb-3">
                        <select class="form-select" id="floatingSelect" aria-label="Kategori" name="kategori_produk">
                            @foreach ($dataKategori as $data )
                            <option value="{{ $data->nama_kategori }}">{{ $data->nama_kategori }}</option>
                            @endforeach
                            {{-- <option selected> Makanan </option>
                            <option> Minuman </option>
                            <option> Oleh - oleh </option> --}}
                        </select>
                        <label for="floatingSelect">State</label>
                    </div>
                </div>

                <div class="col-md-6">
                  <div class="form-floating">
                    <input name="nama" type="text" class="form-control" id="floatingEmail" placeholder="Nama">
                    <label for="floatingEmail">Nama</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input name="harga" type="text" class="form-control" id="floatingPassword" placeholder="Harga">
                    <label for="floatingPassword">Harga Jual</label>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-floating">
                    <input name="harga_modal" type="text" class="form-control" id="floatingPassword" placeholder="Harga modal">
                    <label for="floatingPassword">Harga Modal</label>
                  </div>
                </div>
                <div class="col-md-12">
                    <input type="file" class="form-control" name="gambar_produk" required/>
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
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
              </form>
        </div>
      </div>
    </div>
  </div><!-- End Modal Tambah Produk-->

  <!-- ======= Footer ======= -->
  <x-footerAdmin />
  <!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <x-jsBottom />
  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
        <script src="https://cdn.datatables.net/2.1.6/js/dataTables.js"></script>
        <script src="https://cdn.datatables.net/2.1.6/js/dataTables.bootstrap5.js"></script>
    <script>
        new DataTable('#tabelData');
    </script>
    <script>
       $(document).ready(function() {
            var table = $('#tabelData').DataTable();
            $('#filterKategori').on('change', function() {
                var selected = $(this).val();
                if (selected) {
                    table.column(4).search('^' + selected + '$', true, false).draw(); // Sesuaikan dengan indeks kolom kategori
                } else {
                    table.column(4).search(selected).draw(); // Kosongkan filter jika pilih "Semua Kategori"
                }
            });
        });
      </script>

</body>
</html>
