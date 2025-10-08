<!-- ======= Header ======= -->
<header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="/welcome" class="logo d-flex align-items-center">
        <i class="bi bi-chevron-left"></i> &nbsp;&nbsp;&nbsp;
        <img src="{{ asset('assets/img/logo.png') }}" alt="">
        <span class="d-none d-lg-block">Si Laris</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">
        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li><!-- End Search Icon-->

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="{{ asset('Assets/img/profile-img.jpg') }}" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2">{{ Auth::user()->name }}</span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
            <img src="{{ asset('Assets/img/profile-img.jpg') }}" alt="Profile" class="rounded-circle">
              <h6>{{ Auth::user()->username }}</h6>
              <span>{{ Auth::user()->role }}</span>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            {{-- <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                <i class="bi bi-person"></i>
                <span>My Profile</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>

            <li>
              <a class="dropdown-item d-flex align-items-center" href="users-profile.html">
                <i class="bi bi-gear"></i>
                <span>Account Settings</span>
              </a>
            </li> --}}

            {{-- <li>
              <a class="dropdown-item d-flex align-items-center" href="pages-faq.html">
                <i class="bi bi-question-circle"></i>
                <span>Need Help?</span>
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li> --}}

            <li>
              <a class="dropdown-item d-flex align-items-center" href="{{ route('logout') }}">
                <i class="bi bi-box-arrow-right"></i>
                <span>Sign Out</span>
              </a>
            </li>

          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->


<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
        <a class="nav-link {{ Route::currentRouteName() === 'index' ? '' : 'collapsed' }}" href="{{ route('index') }}">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
        </a>
    </li><!-- End Dashboard Nav -->

    <li class="nav-item ">
        <a class="nav-link {{ in_array(Route::currentRouteName(), ['data_penyesuaian_persediaan', 'list_bahanBaku', 'list_peralatan']) ? '' : 'collapsed' }}" data-bs-target="#tables-navPersediaan" data-bs-toggle="collapse" href="#">
            <i class="bi bi-file-earmark-bar-graph-fill"></i><span>Kelola Persediaan</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-navPersediaan" class="nav-content collapse " data-bs-parent="#sidebar-nav">
        <li>
            <a class="nav-link {{ Route::currentRouteName() === 'data_penyesuaian_persediaan' ? 'active' : '' }}" href="{{ route('data_penyesuaian_persediaan') }}">
            <i class="bi bi-circle"></i><span>Penyesuaian Persediaan</span>
            </a>
        </li>
        <li>
            <a class="nav-link {{ Route::currentRouteName() === 'list_bahanBaku' ? 'active' : '' }}" href="{{ route('list_bahanBaku') }}">
            <i class="bi bi-circle"></i><span>Bahan Baku</span>
            </a>
        </li>
        <li>
            <a class="nav-link {{ Route::currentRouteName() === 'list_peralatan' ? 'active' : '' }}" href="{{ route('list_peralatan') }}">
            <i class="bi bi-circle"></i><span>Peralatan</span>
            </a>
        </li>
        </ul>
    </li>

    <li class="nav-item">
        <a class="nav-link {{ in_array(Route::currentRouteName(), ['list_produk', 'list_kategori']) ? '' : 'collapsed' }}" data-bs-target="#tables-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-menu-button-wide"></i><span>Kelola Produk</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
        <li>
            <a class="nav-link {{ Route::currentRouteName() === 'list_produk' ? 'active' : '' }}" href="{{ route('list_produk') }}">
            <i class="bi bi-circle"></i><span>Produk</span>
            </a>
        </li>
        <li>
            <a class="nav-link {{ Route::currentRouteName() === 'list_kategori' ? 'active' : '' }}" href="{{ route('list_kategori')}}">
            <i class="bi bi-circle"></i><span>Kategori</span>
            </a>
        </li>
        </ul>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ in_array(Route::currentRouteName(), ['form_transaksi', 'form_kalkulator']) ? '' : 'collapsed' }}" data-bs-target="#tables-nav1" data-bs-toggle="collapse" href="#">
        <i class="bi bi-journal-text"></i><span>Transaksi</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-nav1" class="nav-content collapse " data-bs-parent="#sidebar-nav">
        <li>
            <a class="nav-link {{ Route::currentRouteName() === 'form_transaksi' ? 'active' : '' }}" href="{{ route('form_transaksi') }}">
            <i class="bi bi-circle"></i><span>Menu</span>
            </a>
        </li>
        <li>
            <a class="nav-link {{ Route::currentRouteName() === 'form_kalkulator' ? 'active' : '' }}" href="{{ route('form_kalkulator')}}">
            <i class="bi bi-circle"></i><span>Kalkulator</span>
            </a>
        </li>
        </ul>
    </li>

    {{-- <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('list_produk') }}">
        <i class="bi bi-menu-button-wide"></i><span>Kelola Produk</span>
        </a>
    </li><!-- End Components Nav --> --}}

    {{-- <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('form_transaksi') }}">
        <i class="bi bi-journal-text"></i><span>Transaksi</span>
        </a>
    </li><!-- End Forms Nav --> --}}

    {{-- <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('form_transaksi') }}">
        <i class="bi bi-calculator"></i><span>Kalkulator</span>
        </a>
    </li><!-- End Forms Nav --> --}}

    <li class="nav-item">
        <a class="nav-link {{ in_array(Route::currentRouteName(), ['riwayat_transaksi']) ? '' : 'collapsed' }}" data-bs-target="#tables-nav2" data-bs-toggle="collapse" href="#">
            <i class="bi bi-layout-text-window-reverse"></i><span>Riwayat transaksi</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="tables-nav2" class="nav-content collapse " data-bs-parent="#sidebar-nav">
        <li>
            <a class="nav-link {{ Route::currentRouteName() === 'riwayat_transaksi' ? 'active' : '' }}" href="{{ route('riwayat_transaksi')}}">
            <i class="bi bi-circle"></i><span>Semua transaksi</span>
            </a>
        </li>
        </ul>
    </li><!-- End Tables Nav -->


    {{-- <li class="nav-item">
        <a class="nav-link {{ Route::currentRouteName() === 'sample_notifGobiz' ? '' : 'collapsed' }}" href="{{ route('sample_notifGobiz')}}" >
            <i class="bi bi-bar-chart"></i><span>Notifikasi gobiz</span>
        </a>
    </li><!-- End Forms Nav --> --}}

    {{-- <li class="nav-item">
        <a class="nav-link {{ Route::currentRouteName() === 'form_laporan' ? '' : 'collapsed' }}" href="{{ route('form_laporan')}}" >
            <i class="bi bi-blockquote-right"></i><span>Laporan Periode</span>
        </a>
    </li><!-- End Forms Nav --> --}}

    <li class="nav-item">
        <a class="nav-link {{ in_array(Route::currentRouteName(), ['form_laporanHarian', 'form_laporanBulanan', 'form_laporan']) ? '' : 'collapsed' }}" data-bs-target="#charts-nav" data-bs-toggle="collapse" href="#">
            <i class="bi bi-chat-square-text"></i><span>Laporan</span><i class="bi bi-chevron-down ms-auto"></i>
        </a>
        <ul id="charts-nav" class="nav-content collapse " data-bs-parent="#sidebar-nav">
            <li>
                <a class="nav-link {{ Route::currentRouteName() === 'form_laporanHarian' ? 'active' : '' }}" href="{{ route('form_laporanHarian')}}">
                    <i class="bi bi-circle"></i><span>Harian</span>
                </a>
            </li>
            <li>
                <a class="nav-link {{ Route::currentRouteName() === 'form_laporanMingguan' ? 'active' : '' }}" href="{{ route('form_laporanMingguan')}}">
                    <i class="bi bi-circle"></i><span>Mingguan</span>
                </a>
            </li>
            <li>
                <a class="nav-link {{ Route::currentRouteName() === 'form_laporanBulanan' ? 'active' : '' }}" href="{{ route('form_laporanBulanan') }}">
                <i class="bi bi-circle"></i><span>Bulan</span>
                </a>
            </li>
            <li>
                <a class="nav-link {{ Route::currentRouteName() === 'form_laporan' ? 'active' : '' }}" href="{{ route('form_laporan') }}">
                <i class="bi bi-circle"></i><span>Periode</span>
                </a>
            </li>
        </ul>
    </li><!-- End Charts Nav -->

    {{-- <li class="nav-item">
        <a class="nav-link {{ Route::currentRouteName() === 'form_laporanLabaRugi' ? '' : 'collapsed' }}" href="{{ route('form_laporanLabaRugi')}}" >
            <i class="bi bi-code-square"></i><span>Laporan laba rugi</span>
        </a>
    </li> --}}

    <li class="nav-item">
        <a class="nav-link {{ Route::currentRouteName() === 'kelolaKas' ? '' : 'collapsed' }}" href="/kas-silaris">
            <i class="bi bi-currency-exchange"></i><span>Kelola Kas</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Route::currentRouteName() === 'indexPrediksi' ? '' : 'collapsed' }}" href="/prediksi-silaris">
            <i class="bi bi-bar-chart-steps"></i><span>Prediksi Income</span>
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ Route::currentRouteName() === 'settingSilaris' ? '' : 'collapsed' }}" href="/setting-silaris">
            <i class="bi bi-gear"></i><span>Setting Service Charge</span>
        </a>
    </li>
    {{-- <li class="nav-item">
        <a class="nav-link {{ Route::currentRouteName() === 'setPrinter' ? '' : 'collapsed' }}" href="{{ route('setPrinter')}}" >
            <i class="bi bi-code-square"></i><span>Setting Printer</span>
        </a>
    </li> --}}
    <li class="nav-item">
        <a class="nav-link collapsed" href="{{ route('logout') }}">
        <i class="bi bi-lock"></i><span>Log out</span>
        </a>
    </li>

    {{-- <li class="nav-heading">Bantuan</li> --}}
    </ul>

</aside>
<!-- End Sidebar-->
