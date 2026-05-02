<!DOCTYPE html>
<html lang="en" dir="ltr">
	<head>

		<!-- META DATA -->
		<meta charset="UTF-8">
		<meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="description" content="Volgh – Laravel Bootstrap 5 Responsive Application Admin panel Theme Ui Kit & Premium Dashboard Design Modern Flat Laravel Template">
		<meta name="author" content="Spruko Technologies Private Limited">
		<meta name="keywords" content="admin template, admin dashboard, admin panel template, laravel template, bootstrap dashboard, admin dashboard bootstrap, bootstrap admin template, laravel admin panel, laravel dashboard, admin dashboard laravel, template dashboard, dashboard, theme ui, admin dashboard template, bootstrap 5 admin template, laravel bootstrap">

		<!-- TITLE -->
		<title>{{ config('app.name') }}</title>

		<!-- Favicon -->
		<link rel="icon" href="{{asset('admin_build/build/logo/favicon.png')}}" type="image/x-icon">

        <!-- BOOTSTRAP CSS -->
	    <link id="style" href="{{asset('admin_build/build/assets/plugins/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet" >
       
        <!-- APP CSS & APP SCSS -->
        @vite(['resources/css/app.css' , 'resources/sass/app.scss'], 'admin_build/build')

        <!-- CUSTOM CSS -->
	    <link href="{{asset('admin_build/custom.css')}}" rel="stylesheet" >

        @yield('styles')
        
	</head>

	<body class="app ltr sidebar-mini light-mode">

		<!-- GLOBAL-LOADER -->
		<div id="global-loader">
			<img src="{{asset('admin_build/build/assets/images/svgs/loader.svg')}}" class="loader-img" alt="Loader">
		</div>
		<!-- GLOBAL-LOADER -->

		<!-- PAGE -->
		<div class="page">

            <div class="page-main">
        
                <!-- App-Header -->
                @include('admin.layouts.components.app-header')
                <!-- End App-Header -->

                <!--App-Sidebar-->
                @include('admin.layouts.components.app-sidebar')
                <!-- End App-Sidebar-->

                <!--app-content open-->
				<div class="app-content main-content">
					<div class="side-app">
						<div class="main-container">
                        
                            @yield('content')

                        </div>
                    </div>
                    <!-- Container closed -->
                </div>            
                <!-- main-content closed -->

            </div>

            <!-- Sidebar-right -->
            @include('admin.layouts.components.sidebar-right')
            <!-- End Sidebar-right -->

            <!-- Country-selector modal -->
            @include('admin.layouts.components.modal')
            <!-- End Country-selector modal -->
     
            <!-- Footer opened -->
			@include('admin.layouts.components.footer')
            <!-- End Footer -->
       
            @yield('modals')

		</div>
        <!-- END PAGE-->

        <!-- SCRIPTS -->
        @include('admin.layouts.components.scripts')
        
        <!-- APP JS-->
		@vite('resources/js/app.js', 'admin_build/build')
        <!-- END SCRIPTS -->

	</body>
</html>
