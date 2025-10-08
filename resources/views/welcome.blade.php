<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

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
        <style>
            /* Perkecil Pie Chart */
            #pieChartContainer {
                width: 400px; /* Sesuaikan ukuran */
                height: 400px;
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
        {{-- <div class="flex-center position-ref full-height">
            @if (Route::has('login'))
                <div class="top-right links">
                    @auth
                        <a href="{{ url('/home') }}">Home</a>
                    @else
                        <a href="{{ route('login') }}">Login</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}">Register</a>
                        @endif
                    @endauth
                </div>
            @endif

            <div class="content">
                <div class="title m-b-md">
                    Laravel
                </div>

                <div class="links">
                    <a href="https://laravel.com/docs">Docs</a>
                    <a href="https://laracasts.com">Laracasts</a>
                    <a href="https://laravel-news.com">News</a>
                    <a href="https://blog.laravel.com">Blog</a>
                    <a href="https://nova.laravel.com">Nova</a>
                    <a href="https://forge.laravel.com">Forge</a>
                    <a href="https://vapor.laravel.com">Vapor</a>
                    <a href="https://github.com/laravel/laravel">GitHub</a>
                </div>
            </div>
        </div> --}}
          <!-- ======= Header ======= -->

        <!-- End Header -->

        <x-sidebar/>

        <main id="main" class="main">

            <div class="pagetitle">
              <h1>Dashboard</h1>
              <nav>
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                  <li class="breadcrumb-item active">Dashboard</li>
                </ol>
              </nav>
            </div><!-- End Page Title -->

            <section class="section dashboard">
              <div class="row">

                <!-- Left side columns -->
                <div class="col-lg-12">
                  <div class="row">

                    <!-- Pendapatan Card -->
                    <div class="col-xxl-4 col-md-6">
                      <div class="card info-card sales-card">

                        {{-- <div class="filter">
                          <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                            <li class="dropdown-header text-start">
                              <h6>Filter</h6>
                            </li>

                            <li><a class="dropdown-item" href="#">Today</a></li>
                            <li><a class="dropdown-item" href="#">This Month</a></li>
                            <li><a class="dropdown-item" href="#">This Year</a></li>
                          </ul>
                        </div> --}}

                        <div class="card-body">
                          <h5 class="card-title">Transaksi <span>| Hari ini</span></h5>

                          <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                              <i class="bi bi-cart"></i>
                            </div>
                            <div class="ps-3">
                              <h6 id="transaksiHari"></h6>
                              {{-- <span class="text-success small pt-1 fw-bold">12%</span> <span class="text-muted small pt-2 ps-1">increase</span> --}}

                            </div>
                          </div>
                        </div>

                      </div>
                    </div>
                    <!-- Pendapatan Card -->

                    <!-- Revenue Card -->
                    <div class="col-xxl-4 col-md-6">
                      <div class="card info-card revenue-card">
                        <div class="card-body">
                          <h5 class="card-title">Pendapatan <span>| Hari ini</span></h5>

                          <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                              <i class="bi bi-currency-dollar"></i>
                            </div>
                            <div class="ps-3">
                              <h6 id="pendapatanHari"></h6>

                              <span class="text-danger small pt-1 fw-bold" id="pendapatanPajakHari"></span> <span class="text-muted small pt-2 ps-1">pajak</span>
                              <br>
                              <span class="text-danger small pt-1 fw-bold" id="pendapatanChargeHari"></span> <span class="text-muted small pt-2 ps-1">service charge</span>

                            </div>
                          </div>
                        </div>

                      </div>
                    </div><!-- End Revenue Card -->

                    <!-- Customers Card -->
                    <div class="col-xxl-4 col-xl-12">

                      <div class="card info-card customers-card">

                        <div class="card-body">
                          <h5 class="card-title">Transaksi <span>| Bulan ini</span></h5>
                          <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                              <i class="bi bi-journal-text"></i>
                            </div>
                            <div class="ps-3">
                              <h6 id="jml_transaksi"></h6>
                              <span class="text-danger small pt-1 fw-bold" id="jml_pendapatan"></span> <span class="text-muted small pt-2 ps-1">income</span>
                              <br>
                              <span class="text-danger small pt-1 fw-bold" id="jml_pendapatanPajak"></span> <span class="text-muted small pt-2 ps-1">pajak</span>
                              <br>
                              <span class="text-danger small pt-1 fw-bold" id="jml_pendapatanCharge"></span> <span class="text-muted small pt-2 ps-1">service charge</span>

                            </div>

                          </div>

                        </div>
                      </div>

                    </div><!-- End Customers Card -->



                  </div>
                </div>
                <!-- End Left side columns -->

                {{-- History Transaksi --}}
                <div class="col-12 col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <center>

                                <h5 class="card-title">
                                    🗱 Histori Transaksi
                                </h5>
                            </center>
                        </div>
                        {{-- <div class="card-body" style="max-height: 455px; overflow-y: auto;">
                            <br>
                            <ul class="list-unstyled activity-wid mb-0">
                            </ul>
                        </div> --}}
                        <div class="card-body">
                            <div class="scrollable-table" style="max-height: 450px; overflow-y: auto;">
                                <table class="table table-striped" id="tabelData">
                                    <thead>
                                        <tr>
                                            <th>No Transaksi</th>
                                            <th>Total Bayar</th>
                                            <th>Pajak</th>
                                            <th>Charge</th>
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
                </div>
                 {{-- End History Transaksi --}}

                {{-- Chart Menu favorit --}}
                <div class="col-12 col-lg-6">
                    <div class="card small-card">
                        <div class="card-header text-center">
                            <h6 class="card-title">📊 Menu Favorit</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <label for="categoryFilter">Kategori:</label>
                                <select id="categoryFilter" class="form-select w-auto">
                                    <option value="all">Semua</option>
                                </select>
                            </div>
                            <div class="d-flex justify-content-center">
                                <div id="pieChartContainer">
                                    <canvas id="pieChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- End Chart Menu favorit --}}

                {{-- Chart Statistic --}}
                <div class="col-12 col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <center>

                                <h5 class="card-title">
                                    📈 Statistic Pendapatan
                                </h5>
                            </center>
                        </div>
                        <div class="card-body">
                                <canvas id="lineChart" width="400" height="180"></canvas>
                        </div>
                    </div>
                </div>
                {{-- End Chart Statistic --}}

              </div>
            </section>
            <div class="col-12 col-lg-12">
                <div class="floatwa">
                <a href="{{ route('form_transaksi') }}"><div class="tombolwa">TRANSAKSI</div></a>
                <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
                </div>
            </div>
          </main>
          <!-- End #main -->

          <script>
            document.addEventListener("DOMContentLoaded", function() {
                const categoryFilter = document.getElementById("categoryFilter");

                // Fetch kategori dari database dan tambahkan ke dropdown
                fetch('/view/kategori')
                    .then(response => response.json())
                    .then(categories => {
                        categories.forEach(category => {
                            const option = document.createElement("option");
                            option.value = category;
                            option.textContent = category;
                            categoryFilter.appendChild(option);
                        });
                    })
                    .catch(error => console.error("Error fetching categories:", error));
            });
        </script>

          {{-- Menu chart --}}
          <script>
            document.addEventListener("DOMContentLoaded", function() {
                const ctx = document.getElementById("pieChart").getContext("2d");
                let pieChart;
                const categoryFilter = document.getElementById("categoryFilter");

                function fetchDataAndUpdateChart(category = 'all') {
                    fetch(`/transactions/favorit?kategori=${category}`)
                        .then(response => response.json())
                        .then(menuFavorit => {
                            const labels = menuFavorit.map(item => item.nama_produk);
                            const data = menuFavorit.map(item => item.total_pesanan);
                            const colors = ["#FF6384", "#36A2EB", "#FFCE56", "#4CAF50", "#FF9800", "#C599B6", "#41644A", "#E07A5F"];

                            if (pieChart) {
                                pieChart.data.labels = labels;
                                pieChart.data.datasets[0].data = data;
                                pieChart.update();
                            } else {
                                pieChart = new Chart(ctx, {
                                    type: "pie",
                                    data: {
                                        labels: labels,
                                        datasets: [{
                                            data: data,
                                            backgroundColor: colors
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false
                                    }
                                });
                            }
                        })
                        .catch(error => console.error("Error fetching data:", error));
                }

                fetchDataAndUpdateChart();

                categoryFilter.addEventListener("change", function() {
                    fetchDataAndUpdateChart(this.value);
                });

                setInterval(() => {
                    fetchDataAndUpdateChart(categoryFilter.value);
                }, 20000);
            });
        </script>



          {{-- Data Card --}}
        <script>
            // Format Rupiah
             function formatRupiah(amount) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0 // Tidak menampilkan angka desimal
            }).format(amount);
            }

            setInterval(fetchSummaryDataSilaris, 30000); // Update every 30 seconds

            function fetchSummaryDataSilaris() {
                fetch('/transactions/summarySilaris')
                    .then(response => response.json())
                    .then(data => {
                        // Update the view with real-time data
                        document.getElementById('transaksiHari').textContent = data.transaksiHari;
                        document.getElementById('pendapatanHari').textContent = formatRupiah(data.pendapatanHari);
                        document.getElementById('jml_transaksi').textContent = data.jml_transaksi;
                        document.getElementById('jml_pendapatan').textContent = formatRupiah(data.jml_pendapatan);
                        document.getElementById('jml_pendapatanPajak').textContent = formatRupiah(data.jml_pendapatanPajak);
                        document.getElementById('jml_pendapatanCharge').textContent = formatRupiah(data.jml_pendapatanCharge);
                        document.getElementById('pendapatanPajakHari').textContent = formatRupiah(data.pendapatanPajakHari);
                        document.getElementById('pendapatanChargeHari').textContent = formatRupiah(data.pendapatanChargeHari);
                    })
                    .catch(error => console.error('Error fetching summary data:', error));
            }
        </script>
        {{-- Aktifitas Silaris --}}
        <script>
              setInterval(fetchLatestTransactions, 30000); // Polling setiap 30 detik
                fetchLatestTransactions(); // Panggil sekali saat halaman pertama kali dimuat

                function fetchLatestTransactions() {
                    fetch('/transactions/latestSilaris')
                        .then(response => response.json())
                        .then(transactions => {
                            const activityTableBody = document.querySelector('.activity-wid');

                            // Kosongkan isi tabel sebelum menambahkan data baru
                            activityTableBody.innerHTML = '';

                            // Formatter tanggal
                            const formatter = new Intl.DateTimeFormat('id-ID', {
                                year: 'numeric',
                                month: 'long',
                                day: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit',
                                second: '2-digit'
                            });

                            // Tambahkan data baru ke tabel
                            transactions.forEach(transaction => {
                                const date = new Date(transaction.created_at);
                                const formattedDate = formatter.format(date);

                                const row = document.createElement('tr');
                                row.innerHTML = `
                                    <td>${transaction.kode_transaksi}</td>
                                    <td>${formatRupiah(transaction.total_bayar)}</td>
                                    <td>${formatRupiah(transaction.pajak)}</td>
                                    <td>${formatRupiah(transaction.service_charge)}</td>
                                    <td>${formattedDate}</td>
                                `;
                                activityTableBody.appendChild(row);
                            });
                        });
                }

                // Fungsi untuk format rupiah
                function formatRupiah(angka) {
                    return new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR'
                    }).format(angka);
                }
        </script>

        <script>
            let lineChart; // Variabel global untuk menyimpan chart instance

            setInterval(fetchStatistic, 30000); // Polling setiap 15 detik

            function fetchStatistic() {
                const apiUrl = '/transactions/statistic';

                fetch(apiUrl)
                    .then(response => response.json())
                    .then(data => {
                        updateChart(data.labels, data.data);
                    })
                    .catch(error => {
                        console.error('Error fetching data:', error);
                    });
            }

            function updateChart(labels, data) {
                var ctx = document.getElementById('lineChart').getContext('2d');

                if (!lineChart) {
                    // Jika chart belum ada, buat baru
                    lineChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Statistic Pendapatan / Bulan',
                                data: data,
                                borderColor: 'rgba(75, 192, 192, 1)',
                                borderWidth: 2,
                                fill: false
                            }]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                } else {
                    // Jika chart sudah ada, update data
                    lineChart.data.labels = labels;
                    lineChart.data.datasets[0].data = data;
                    lineChart.update();
                }
            }
        </script>

        {{-- Data Chart Line --}}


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
        </body>
</html>
