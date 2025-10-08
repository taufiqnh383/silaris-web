@if (session('success'))
    <div class="alert alert-success">
	 {{ session('success') }}
    </div>
@endif
@if (session('error_login'))
    <div class="alert alert-danger">
	 {{ session('error_login') }}
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger">
	 {{ session('error') }}
    </div>
@endif
@if (session('errorHapusAkun'))
    <div class="alert alert-danger">
	 {{ session('errorHapusAkun') }}
    </div>
@endif
