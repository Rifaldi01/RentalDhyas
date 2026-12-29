<head>
	<!-- Required meta tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#0e2a43">
	<!--favicon-->
	<link rel="icon" href="{{ asset('logo/logo-dhyas.png') }}" type="image/png">
	<!--plugins-->
	<link href="{{URL::to('assets/plugins/vectormap/jquery-jvectormap-2.0.2.css')}}" rel="stylesheet"/>
	<link href="{{URL::to('assets/plugins/simplebar/css/simplebar.css')}}" rel="stylesheet" />
	<link href="{{URL::to('assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css')}}" rel="stylesheet" />
	<link href="{{URL::to('assets/plugins/metismenu/css/metisMenu.min.css')}}" rel="stylesheet"/>
	<link href="{{URL::to('assets/plugins/datatable/css/dataTables.bootstrap5.min.css')}}" rel="stylesheet" />
	<link href="{{URL::to('assets/plugins/fancy-file-uploader/fancy_fileupload.css')}}" rel="stylesheet" />
    <link href="{{URL::to('assets/plugins/Drag-And-Drop/dist/imageuploadify.min.css')}}" rel="stylesheet" />
	<!-- loader-->
	<link href="{{URL::to('assets/css/pace.min.css')}}" rel="stylesheet"/>
	<script src="{{URL::to('assets/js/pace.min.js')}}"></script>
	<!-- Bootstrap CSS -->
	<link href="{{URL::to('assets/css/bootstrap.min.css')}}" rel="stylesheet">
	<link href="{{URL::to('assets/css/bootstrap-extended.css')}}" rel="stylesheet">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
	<link href="{{URL::to('assets/css/app.css')}}" rel="stylesheet">
	<link href="{{URL::to('assets/css/icons.css')}}" rel="stylesheet">
	<!-- Theme Style CSS -->
	<link rel="stylesheet" href="{{URL::to('assets/css/dark-theme.css')}}"/>
	<link rel="stylesheet" href="{{URL::to('assets/css/semi-dark.css')}}"/>
	<link rel="stylesheet" href="{{URL::to('assets/css/header-colors.css')}}"/>
    <link rel="stylesheet" href="{{URL::to('assets/css/select2.min.css')}}" />
    <link rel="stylesheet" href="{{URL::to('assets/css/select2-bootstrap-5-theme.min.css')}}" />
    <!-- Dhyas signature theme: loaded last to brand the existing application UI. -->
    <link rel="stylesheet" href="{{ asset('assets/css/dhyas-theme.css') }}?v=2" />
	<title>@yield('title', 'Dhyas') | Rental &amp; Asset Operations</title>
    @stack('head')
</head>
