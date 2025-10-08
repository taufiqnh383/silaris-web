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

        <x-sidebar/>

        <main id="main" class="main">

            <div class="pagetitle">
              <h1>Prediction</h1>
              <nav>
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                  <li class="breadcrumb-item active">Prediksi Income</li>
                </ol>
              </nav>
            </div><!-- End Page Title -->

            @include('inc.messages')
            <section class="section dashboard">
              <div class="row">
                {{-- Chart Statistic --}}
                <div class="col-12 col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <center>

                                <h5 class="card-title">
                                    📈 Prediksi Pendapatan
                                </h5>
                            </center>
                            <a class="btn btn-primary" href="#" data-bs-toggle="modal" data-bs-target="#modalPrediksi">
                                Prediction
                            </a>
                            <div class="modal fade" id="modalPrediksi" tabindex="-1" aria-labelledby="modalKasirLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="modalKasirLabel">Lakukan Prediksi</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Masukan Parameter Jumlah Bulan sebelumnya yang ingin di prediksi?</p>
                                            <form id="prediksi" method="POST" action="{{ route('prediksiIncome') }}">
                                                @csrf
                                                <div class="col-sm-12">
                                                    <label class="form-label">Jumlah Bulan Sebelumnya</label>

                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="jumlahBulan" id="bulan6" value="6" required>
                                                        <label class="form-check-label" for="bulan6">6 Bulan</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="jumlahBulan" id="bulan12" value="12">
                                                        <label class="form-check-label" for="bulan12">12 Bulan</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="jumlahBulan" id="bulan24" value="24">
                                                        <label class="form-check-label" for="bulan24">24 Bulan</label>
                                                    </div>
                                                </div>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Konfirmasi</button>
                                        </div>
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                                <canvas id="lineChart" width="400" height="150"></canvas>
                        </div>
                    </div>
                </div>
                {{-- End Chart Statistic --}}

              </div>
            </section>
          </main>
          <!-- End #main -->


        <script>
            let lineChart; // Variabel global untuk menyimpan chart instance

            setInterval(fetchStatistic, 15000); // Polling setiap 15 detik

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
                                borderColor: 'rgb(124, 255, 0)',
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
