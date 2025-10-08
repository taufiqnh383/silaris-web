<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Si Laris</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <x-linkAbove />

  <!-- =======================================================
  * Template Name: NiceAdmin - v2.4.1
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>
<body>

<main id="main" class="main">
    <div class="pagetitle">
      <center><h3>Laporan Laba Rugi
        <br>
        Periode {{ $periode }}</h3> </center>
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
                                    <!-- Top Selling -->
                                    <div class="col-12">
                                    <div class="card top-selling overflow-auto">
                                        <div class="card-body pb-0">
                                        {{-- <h5 class="card-title">Top Selling <span>| Today</span></h5> --}}
                                        <table width="100%" border="1px">
                                            {{-- <thead>
                                              <tr>
                                                <th scope="col">Penjualan</th>
                                                <th scope="col">Tanggal Transaksi</th>
                                                <th scope="col">Waktu</th>
                                                <th scope="col">Kode transaksi</th>
                                                <th scope="col">Jumlah item</th>
                                                <th scope="col">Penjualan (Rp)</th>
                                                <th scope="col">Pajak (Rp)</th>
                                              </tr>
                                            </thead> --}}
                                            {{-- <tbody>
                                                @php
                                                    $sum= 0;
                                                    $jmlPajak= 0;
                                                @endphp
                                                @foreach ($data as $no => $value )
                                                  <tr>
                                                    <td class="fw-bold">Penjuala</td>
                                                    <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>
                                                    <td>{{ date('H:i:s', strtotime($value->created_at)) }}</td>
                                                    <td>{{ $value->kode_transaksi}}</td>
                                                    <td style="text-align:center">{{ $value->jml_item}}</td>
                                                    <td style="text-align:right">@currency($value->total_bayar)</td>
                                                    <td style="text-align:right">@currency($value->pajak)</td>
                                                  </tr>
                                                  @php
                                                    $sum+= $value->total_bayar;
                                                    $jmlPajak+= $value->pajak;
                                                  @endphp
                                                @endforeach
                                                <tr>
                                                    <td colspan="5" style="text-align:center">TOTAL</td>
                                                    <td style="text-align:right">
                                                        @php
                                                            echo number_format($sum);
                                                            // @currency($sum)
                                                        @endphp
                                                    </td>
                                                    <td style="text-align:right">
                                                        @php
                                                            echo number_format($jmlPajak);
                                                            // @currency($sum)
                                                        @endphp
                                                    </td>
                                                </tr>
                                            </tbody> --}}
                                            <tr>
                                                <td colspan="5">Penjualan</td>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td>Penjualan</td>
                                                <td></td>
                                                <td></td>
                                                <td style="text-align: right">@currency($hargaPenjualan)</td>
                                            </tr>
                                            <tr>
                                                <td colspan="5">Harga Pokok Penjualan</td>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td>Persediaan awal</td>
                                                <td style="text-align: right">@currency($persediaan_awal)</td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td>Pembelian bersih</td>
                                                <td style="text-align: right">@currency($pembelian)</td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td>Barang tersedia dijual</td>
                                                <td></td>
                                                <td style="text-align: right">@currency($barang_tersedia_dijual)</td>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td>Persediaan akhir</td>
                                                <td></td>
                                                <td style="text-align: right">(@currency($persediaan_akhir))</td>
                                            </tr>
                                            <tr>
                                                <td></td>
                                                <td>HPP</td>
                                                <td></td>
                                                <td></td>
                                                <td style="text-align: right">(@currency($hpp))</td>
                                            </tr>
                                            <tr>
                                                <td colspan="4" style="text-align: center">Laba bersih</td>
                                                <td style="text-align: right">@currency($laba_bersih)</td>
                                            </tr>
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

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <x-jsBottom />

</body>
</html>
