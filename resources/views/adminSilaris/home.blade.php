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
        <link rel="stylesheet" href="{{ asset('/Assets/css/tracking.css')}}">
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

        <style>
            /* Scrollable area */
            .scrollable-table {
                max-height: 700px;
                overflow-y: auto;
            }

            /* Tabel style */
            #tabelData {
                font-size: 18px; /* Ukuran font isi */
                font-weight: 500; /* Tebal sedang untuk isi */
            }

            /* Header tabel */
            #tabelData thead th {
                position: sticky;
                top: 0;
                background-color: #f8f9fa;
                z-index: 1;
                font-size: 20px;       /* Lebih besar untuk header */
                font-weight: 700;      /* Tebal untuk header */
                color: #212529;
            }

            /* Sel data */
            #tabelData tbody td {
                font-size: 18px;       /* Ukuran isi */
                font-weight: 600;      /* Tebal isi */
                color: #343a40;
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
              <h6>DASHBOARD SILARIS</h6>
              <nav>
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/home-admin">Home</a></li>
                  <li class="breadcrumb-item active">Dashboard</li>
                </ol>
              </nav>
            </div><!-- End Page Title -->
            <section class="section dashboard">
                <div class="row">
                  <!-- Left side columns -->
                  <div class="col-lg-12">
                    <div class="row">
                      <!-- Sales Card -->
                      <div class="col-xxl-3 col-md-6">
                        <a href="/transaksiAllhari-silaris" style="text-decoration: none; color: inherit;">
                        <div class="card info-card sales-card">
                          <div class="card-body">
                            <h5 class="card-title">Transaksi <span>| Hari ini</span></h5>
                            <div class="d-flex align-items-center">
                              <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-cart"></i>
                              </div>
                              <div class="ps-3">
                                <h6 id="transaksiHari"> </h6>
                                {{-- <span class="text-success small pt-1 fw-bold">12%</span> <span class="text-muted small pt-2 ps-1">increase</span> --}}
                              </div>
                            </div>
                          </div>
                        </div>
                        </a>
                      </div><!-- End Sales Card -->

                      <!-- Revenue Card -->
                      <div class="col-xxl-3 col-md-6">
                        <a href="/transaksiAllhari-silaris" style="text-decoration: none; color: inherit;">
                        <div class="card info-card revenue-card">
                          <div class="card-body">
                            <h5 class="card-title">Income <span>| Hari ini</span></h5>
                            <div class="d-flex align-items-center">
                              <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-currency-dollar"></i>
                              </div>
                              <div class="ps-3">
                                <h6 id="pendapatanHari"></h6>
                                <span class="text-danger small pt-1 fw-bold" id="pendapatanPajak"></span> <span class="text-muted small pt-2 ps-1">Pajak</span>
                              </div>
                            </div>
                          </div>
                        </div>
                        </a>
                      </div><!-- End Revenue Card -->

                      <!-- Customers Card -->
                      <div class="col-xxl-3 col-xl-12">
                        <a href="/transaksiAll-silaris/{{ $bulan }}/{{ $tahun }}" style="text-decoration: none; color: inherit;">
                        <div class="card info-card customers-card">
                          <div class="card-body">
                            <h5 class="card-title">Transaksi <span>| Bulan ini</span></h5>
                            <div class="d-flex align-items-center">
                              <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-journal-text"></i>
                              </div>
                              <div class="ps-3">
                                <h6 id="transaksiBulan"></h6>
                                <span class="text-danger small pt-1 fw-bold" id="pendapatanBulan"></span> <span class="text-muted small pt-2 ps-1">Pajak</span>
                              </div>
                            </div>
                          </div>
                        </div>
                        </a>
                      </div><!-- End Customers Card -->

                      <div class="col-xxl-3 col-xl-12">
                        <a href="/users-akun-admin" style="text-decoration: none; color: inherit;">
                          <div class="card info-card customers-card">
                            <div class="card-body">
                              <h5 class="card-title">Total Device</h5>
                              <div class="d-flex align-items-center">
                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                  <i class="bi bi-journal-text"></i>
                                </div>
                                <div class="ps-3">
                                  <h6 id="totalDevice"></h6>
                                  {{-- <span class="text-danger small pt-1 fw-bold" id="pendapatanTahun"></span> <span class="text-muted small pt-2 ps-1">Pajak</span> --}}
                                </div>
                              </div>
                            </div>
                          </div>
                        </a>
                      </div><!-- End Customers Card -->

                    </div>
                  </div><!-- End Left side columns -->
                </div>
              </section>
              @include('inc.messages')
            <section class="section dashboard">
              <div class="row">
                <div class="col-12 col-lg-9">
                    <div class="card">
                        <div class="card-header">
                            <center>

                                <h5 class="card-title">
                                    🗱 Aktifitas Pengguna SiLaris
                                </h5>
                            </center>
                        </div>
                        {{-- <div class="card-body" style="max-height: 455px; overflow-y: auto;">
                            <br>
                            <ul class="list-unstyled activity-wid mb-0">
                            </ul>
                        </div> --}}
                        <div class="card-body">
                            <div class="scrollable-table">
                                <table class="table table-striped" id="tabelData">
                                    <thead>
                                        <tr>
                                            <th>Pengguna</th>
                                            <th>Total Bayar</th>
                                            <th>Pajak</th>
                                            <th>Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody class="activity-wid">
                                        <!-- Data transaksi akan dimasukkan di sini -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div><!-- End Sales Card -->
                <div class="col-12 col-lg-3">
                    <div class="card">
                        <div class="card-header">
                            <center>

                                <h5 class="card-title">
                                    📊 Top 5 Pendapatan Pajak
                                </h5>
                            </center>
                        </div>
                        <div class="card-body">
                            <ul id="topPendapatanList" class="list-unstyled activity-wid mb-0">
                                <br>
                                    {{-- <li class="activity-list ">
                                        <div class="activity-icon avatar-sm">
                                            <span class=" text-success rounded-circle">
                                                <i class="bi bi-activity fs-2"></i>
                                            </span>
                                        </div>
                                    <div class="media">
                                        <div class="me-3">
                                            <h5 class="font-size-15 mb-1">Nama Warung</h5>
                                            <p class="text-muted font-size-14 mb-0">Total Pajak</p>
                                        </div>
                                    </div>
                                </li> --}}
                            </ul>
                            {{-- <canvas id="topPendapatanChart" width="400" height="180"></canvas> --}}
                        </div>
                    </div>
                </div><!-- End Sales Card -->
              </div>
            </section>


          </main>
          <!-- End #main -->
          <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

          <script>
            // Format Rupiah
             function formatRupiah(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0 // Tidak menampilkan angka desimal
            }).format(amount);
            }

            setInterval(fetchSummaryData, 30000); // Update every 20 seconds

            function fetchSummaryData() {
                fetch('/transactions/summary')
                    .then(response => response.json())
                    .then(data => {
                        // Update the view with real-time data
                        document.getElementById('transaksiHari').textContent = data.transaksiHari;
                        document.getElementById('pendapatanHari').textContent = formatRupiah(data.pendapatanHari);
                        document.getElementById('pendapatanPajak').textContent = formatRupiah(data.pendapatanPajak);
                        document.getElementById('transaksiBulan').textContent = data.transaksiBulan;
                        document.getElementById('pendapatanBulan').textContent = formatRupiah(data.pendapatanBulan);
                        document.getElementById('totalDevice').textContent = data.totalDevice;
                        // document.getElementById('transaksiTahun').textContent = data.transaksiTahun;
                        // document.getElementById('pendapatanTahun').textContent = formatRupiah(data.pendapatanTahun);
                    })
                    .catch(error => console.error('Error fetching summary data:', error));
            }
        </script>

        <script>
            setInterval(fetchLatestTransactions, 30000); // Polling setiap 20 detik
            fetchLatestTransactions(); // Load awal

            function fetchLatestTransactions() {
                fetch('/transactions/latest')
                    .then(response => response.json())
                    .then(transactions => {
                        const activityTableBody = document.querySelector('.activity-wid');
                        activityTableBody.innerHTML = '';

                        const formatter = new Intl.DateTimeFormat('id-ID', {
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit',
                            second: '2-digit'
                        });

                        transactions.forEach(transaction => {
                            const date = new Date(transaction.created_at);
                            const formattedDate = formatter.format(date);

                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>
                                    <b>
                                        <i class="bi bi-activity fs-2 text-success"></i>
                                        <a href="/users-transaction-day/${transaction.user_code}" style="text-decoration: none; color: inherit;">
                                            ${transaction.nama}
                                        </a>
                                    </b>
                                </td>
                                <td style="width: 20%;">${formatRupiah(transaction.total_bayar)}</td>
                                <td style="width: 20%;">${formatRupiah(transaction.pajak)}</td>
                                <td style="width: 30%;">${formattedDate}</td>
                            `;
                            activityTableBody.appendChild(row);
                        });
                    });
            }

            function formatRupiah(angka) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR'
                }).format(angka);
            }
        </script>


        <script>
            setInterval(topPajak, 30000);
                topPajak();

                function topPajak() {
                    fetch('/transactions/top-pendapatan')
                        .then(response => response.json())
                        .then(response => {
                            const listContainer = document.getElementById('topPendapatanList');
                            listContainer.innerHTML = '';

                            response.data.forEach((item, index) => {
                                const label = item.Usaha;
                                const amount = item.income;
                                const userCode = item.kode_usaha;

                                // Tentukan ikon dan warna berdasarkan ranking
                                let iconClass = 'bi-graph-up';
                                let iconColor = 'text-secondary';

                                if (index === 0) {
                                    iconClass = 'bi-trophy-fill';
                                    iconColor = 'text-warning';
                                } else if (index === 1) {
                                    iconClass = 'bi-award-fill';
                                    iconColor = 'text-secondary';
                                } else if (index === 2) {
                                    iconClass = 'bi-star-fill';
                                    iconColor = 'text-warning';
                                }

                                const listItem = `
                                    <li class="activity-list d-flex align-items-start mb-1 mt-3">
                                        <div class="activity-icon avatar-sm me-3">
                                            <span class="${iconColor} rounded-circle d-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                                                <i class="bi ${iconClass} fs-4"></i>
                                            </span>
                                        </div>
                                    <div class="media-body">
                                            <h3 class="mb-2">
                                                <a href="/users-transaction-day/${encodeURIComponent(userCode)}" class="text-dark text-decoration-none fw-bold" style="font-size: 1.1rem;">
                                                    ${index + 1}. ${label}
                                                </a>
                                            </h3>
                                            <p class="text-muted mb-0 fw-bold" style="font-size: 0.9rem;">
                                                Rp ${parseInt(amount).toLocaleString('id-ID')}
                                            </p>
                                        </div>
                                    </li>
                                `;
                                listContainer.insertAdjacentHTML('beforeend', listItem);
                            });
                        })
                        .catch(error => console.error('Error fetching list data:', error));
                }
        </script>

        <!-- Vendor JS Files -->
            {{-- <script src="{{ asset('Assets/vendor/apexcharts/apexcharts.min.js') }}"></script> --}}
            <script src="{{ asset('Assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
            {{-- <script src="{{ asset('Assets/vendor/chart.js/chart.min.js') }}"></script>
            <script src="{{ asset('Assets/vendor/echarts/echarts.min.js') }}"></script> --}}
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
