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
      <center>
        <h3>Kartu Persediaan Bahan Baku
        {{-- <br>Tanggal {{ date('d-m-Y', strtotime($tanggal)) }}</h3> --}}
    </center>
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
                                    <!-- Top Selling -->
                                    <div class="col-12">
                                    <div class="card top-selling overflow-auto">
                                        <div class="card-body pb-0">
                                        {{-- <h5 class="card-title">Top Selling <span>| Today</span></h5> --}}
                                        <table width="100%" border="1px">
                                            <thead>
                                              <tr>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col" colspan="3" >Pembelian</th>
                                                <th scope="col" colspan="3" >Pemakaian</th>
                                                <th scope="col" colspan="3">Saldo</th>
                                                {{-- <th scope="col">Pajak (Rp)</th> --}}
                                              </tr>
                                              <tr>
                                                <th scope="col"></th>
                                                <th scope="col">Qty</th>
                                                <th scope="col">Hrg/unit</th>
                                                <th scope="col">Jumlah</th>
                                                <th scope="col">Qty</th>
                                                <th scope="col">Hrg/unit</th>
                                                <th scope="col">Jumlah</th>
                                                <th scope="col">Qty</th>
                                                <th scope="col">Hrg/unit</th>
                                                <th scope="col">Jumlah</th>
                                                {{-- <th scope="col">Pajak (Rp)</th> --}}
                                              </tr>
                                            </thead>
                                            <tbody>
                                                {{-- @php
                                                    $sum= 0;
                                                    $jmlPajak= 0;
                                                @endphp --}}
                                                @foreach ($data as $no => $value )
                                                  <tr>
                                                    <td class="fw-bold" style="text-align:center">{{ $value['tgl'] }}</td>
                                                    <td class="fw-bold" style="text-align:center"></td>
                                                    <td class="fw-bold" style="text-align:center"></td>
                                                    <td class="fw-bold" style="text-align:center"></td>
                                                    <td class="fw-bold" style="text-align:center"></td>
                                                    <td class="fw-bold" style="text-align:center"></td>
                                                    <td class="fw-bold" style="text-align:center"></td>
                                                    <td class="fw-bold" style="text-align:center">{{ $value['qty'] }}</td>
                                                    <td class="fw-bold" style="text-align:center">@currency($value['harga'])</td>
                                                    <td class="fw-bold" style="text-align:center"></td>
                                                   </tr>
                                                  @foreach ($value['transaksi'] as $val )
                                                    @if ($val['status'] == 'masuk')
                                                        <tr>
                                                            <td class="fw-bold" style="text-align:center">{{ $val['tgl'] }}</td>
                                                            <td class="fw-bold" style="text-align:center">{{ $val['jumlah'] }}</td>
                                                            <td class="fw-bold" style="text-align:center">@currency($val['harga'])</td>
                                                            <td class="fw-bold" style="text-align:center"></td>
                                                            <td class="fw-bold" style="text-align:center"></td>
                                                            <td class="fw-bold" style="text-align:center"></td>
                                                            <td class="fw-bold" style="text-align:center"></td>
                                                            <td class="fw-bold" style="text-align:center"></td>
                                                            <td class="fw-bold" style="text-align:center"></td>
                                                            <td class="fw-bold" style="text-align:center"></td>
                                                        </tr>
                                                    @else
                                                        <tr>
                                                            <td class="fw-bold" style="text-align:center">{{ $val['tgl'] }}</td>
                                                            <td class="fw-bold" style="text-align:center"></td>
                                                            <td class="fw-bold" style="text-align:center"></td>
                                                            <td class="fw-bold" style="text-align:center"></td>
                                                            <td class="fw-bold" style="text-align:center">{{ $val['jumlah'] }}</td>
                                                            <td class="fw-bold" style="text-align:center">@currency($val['harga'])</td>
                                                            <td class="fw-bold" style="text-align:center"></td>
                                                            <td class="fw-bold" style="text-align:center"></td>
                                                            <td class="fw-bold" style="text-align:center"></td>
                                                            <td class="fw-bold" style="text-align:center"></td>
                                                        </tr>
                                                    @endif
                                                  @endforeach

                                                  {{-- @php
                                                    $sum+= $value['subtotal'];
                                                  @endphp --}}
                                                @endforeach
                                                <tr>
                                                    <td colspan="3" style="text-align:center">TOTAL</td>
                                                    <td style="text-align:right">
                                                        Saldooo
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3" style="text-align:center">PAJAK</td>
                                                    <td style="text-align:right">
                                                        1 2 3 4 5
                                                    </td>
                                                </tr>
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

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <x-jsBottom />

</body>
</html>
