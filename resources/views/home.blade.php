<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Start your development with Dorang landing page.">
    <meta name="author" content="Devcrud">
    <title>Si Laris</title>
    <!-- font icons -->
    <link rel="stylesheet" href="{{ asset('Assets/vendors/themify-icons/css/themify-icons.css') }}">

    <!-- Bootstrap + Dorang main styles -->
	<link rel="stylesheet" href="{{ asset('Assets/css/dorang.css') }}">

</head>
<body data-spy="scroll" data-target=".navbar" data-offset="40" id="home" class="dark-theme">

    <!-- page header -->
    <header class="header">
        <div class="overlay"></div>
        <div class="header-content">
            <p class="header-title fw-bold fs-1">
                SI LARIS
            </p>

            <p class="header-subtitle">APLIKASI SILARIS "PAD PASTI NAIK!!"</p>

            <a href="{{ route('index') }}" class="btn btn-theme-color modal-toggle">
                <i class="ti-plus text-danger"></i>
                Masuk
            </a>

        </div>
    </header><!-- end of page header -->

    <!-- core  -->
    <script src="{{ asset('Assets/vendors/jquery/jquery-3.4.1.js') }}"></script>
    <script src="{{ asset('Assets/vendors/bootstrap/bootstrap.bundle.js') }}"></script>

    <!-- bootstrap affix -->
    <script src="{{ asset('Assets/vendors/bootstrap/bootstrap.affix.js') }}"></script>

    <!-- Dorang js -->
    <script src="{{ asset('Assets/js/dorang.js') }}"></script>

</body>
</html>
