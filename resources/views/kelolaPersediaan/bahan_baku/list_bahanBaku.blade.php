<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Si Laris</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

 <x-linkabove/>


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
          <li class="breadcrumb-item active">Bahan baku</li>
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
                                    <a href="#" class="act-btn" data-bs-toggle="modal" data-bs-target="#tambahBahanbaku">
                                        +
                                    </a>
                                    <!-- Top Selling -->
                                    <div class="col-12">
                                    <div class="card top-selling overflow-auto">
                                        <div class="card-body pb-0">
                                        <h5 class="card-title">Daftar <span>| Bahan baku</span></h5>
                                        <table class="table table-striped" id="tabelData">
                                            <thead>
                                              <tr>
                                                <th scope="col">No</th>
                                                <th scope="col">Kode</th>
                                                <th scope="col">Nama</th>
                                                <th scope="col">Jumlah</th>
                                                {{-- <th scope="col">Harga (Rp)</th> --}}
                                                <th scope="col">Satuan</th>
                                                {{-- <th scope="col">Total harga (Rp)</th> --}}
                                                <th scope="col">Aksi</th>
                                              </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $no => $value )
                                                  <tr>
                                                    <td class="fw-bold">{{ ++$no }}</td>
                                                    <td>
                                                        <a href="{{ route('kelola_bahanBaku', [$value->id])}}"> {{ $value->kode}} </a>
                                                    </td>
                                                    <td>{{ $value->nama}}</td>
                                                    <td>{{ $value->jumlah}}</td>
                                                    {{-- <td>@currency($value->harga)</td> --}}
                                                    <td>{{ $value->satuan}}</td>
                                                    {{-- <td style="text-align:right">
                                                        @php
                                                            $harga_sub = $value->jumlah * $value->harga;
                                                        @endphp
                                                        @currency($harga_sub)
                                                    </td> --}}
                                                    <td>
                                                      <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-placement="top" title="Hapus" data-bs-target="#editData{{ $value->id }}"><i class="bi bi-pencil"></i></button>
                                                      <div class="modal fade" id="editData{{ $value->id }}" tabindex="-1">
                                                        <div class="modal-dialog">
                                                          <div class="modal-content">
                                                            <div class="modal-header">
                                                              <span class="modal-title">Edit bahan baku</span>
                                                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form class="row g-3" class="form" method="POST" enctype="multipart/form-data" action="/ubah_bahanBaku/{{$value->id}}">
                                                                    @csrf
                                                                    <div class="col-md-12">
                                                                      <div class="form-floating">
                                                                        <input name="tgl_transaksi" type="date" class="form-control" id="floatingEmail" placeholder="{{ date('d-m-Y') }}">
                                                                        <label for="floatingEmail">Tanggal transaksi</label>
                                                                      </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                      <div class="form-floating">
                                                                        <input name="nama" type="text" class="form-control" id="floatingEmail" value="{{ $value->nama }}">
                                                                        <label for="floatingEmail">Nama</label>
                                                                      </div>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                      <div class="form-floating">
                                                                        <input name="jumlah" type="text" class="form-control" id="floatingPassword" value="{{ $value->jumlah }}">
                                                                        <label for="floatingPassword">Jumlah</label>
                                                                      </div>
                                                                    </div>
                                                                    <div class="col-md-8">
                                                                      <div class="form-floating">
                                                                        <input name="harga" type="text" class="form-control" id="floatingPassword" value="Rp. {{ number_format($value->harga) }} ,-">
                                                                        <label for="floatingPassword">Harga</label>
                                                                      </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <select class="form-control" name="satuan">
                                                                            <option>{{ $value->satuan }}</option>
                                                                            <option>Unit</option>
                                                                            <option>Gram</option>
                                                                            <option>Kg</option>
                                                                        </select>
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

                                                      {{-- <button type="button" class="btn btn-danger" data-bs-toggle="tooltip" data-bs-placement="top" title="Hapus"><i class="bi bi-trash"></i></button> --}}
                                                      <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-placement="top" title="Hapus" data-bs-target="#hapusData{{ $value->id }}"><i class="bi bi-trash"></i></button>
                                                      <!-- Modal -->
                                                         <div class="modal fade" id="hapusData{{ $value->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                             <div class="modal-dialog modal-danger">
                                                                 <form action="/hapus_bahanBaku/{{$value->id}}" method="POST" class="d-inline">
                                                                     @csrf
                                                                     @method('DELETE')
                                                                     <div class="modal-content">
                                                                         <div class="modal-header">
                                                                             <h5 class="modal-title" id="exampleModalLabel">Hapus Data</h5>
                                                                             <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                         </div>
                                                                         <div class="modal-body">
                                                                             <p class="text-wrap">
                                                                                 Apakah kamu yakin ingin menghapus data Bahan Baku {{ $value->nama }} ini?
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

  <!-- Mulai Modal Tambah Bahan baku-->
  <div class="modal fade" id="tambahBahanbaku" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <span class="modal-title">Tambah bahan baku</span>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <form class="row g-3" class="form" method="POST" enctype="multipart/form-data" action="{{ route('simpan_bahanBaku') }}">
                @csrf
                <div class="col-md-12">
                  <div class="form-floating">
                    <input name="tgl_transaksi" type="date" class="form-control" id="floatingEmail" placeholder="{{ date('d-m-Y') }}" required>
                    <label for="floatingEmail">Tanggal transaksi</label>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="form-floating">
                    <input name="nama" type="text" class="form-control" id="floatingEmail" placeholder="Nama">
                    <label for="floatingEmail">Nama</label>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="form-floating">
                    <input name="jumlah" type="text" class="form-control" id="floatingPassword" placeholder="Harga">
                    <label for="floatingPassword">Jumlah</label>
                  </div>
                </div>
                <div class="col-md-8">
                  <div class="form-floating">
                    <input name="harga" type="text" class="form-control" id="floatingPassword" placeholder="Harga">
                    <label for="floatingPassword">Harga</label>
                  </div>
                </div>
                <div class="col-md-12">
                    <select class="form-control" name="satuan">
                        <option>Unit</option>
                        <option>Gram</option>
                        <option>Kg</option>
                    </select>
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

  <!-- footer -->
  <x-footerAdmin />
  <!-- end footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <x-jsBottom/>
  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
        <script src="https://cdn.datatables.net/2.1.6/js/dataTables.js"></script>
        <script src="https://cdn.datatables.net/2.1.6/js/dataTables.bootstrap5.js"></script>
    <script>
        new DataTable('#tabelData');
    </script>

</body>
</html>
