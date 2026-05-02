
        <!-- BACK-TO-TOP -->
        <a href="#top" id="back-to-top"><i class="fa fa-angle-up"></i></a>

        <!-- JQUERY JS -->
        <script src="{{asset('admin_build/build/assets/plugins/jquery/jquery.min.js')}}"></script>

        <!-- BOOTSTRAP JS -->
        <script src="{{asset('admin_build/build/assets/plugins/bootstrap/js/popper.min.js')}}"></script>
        <script src="{{asset('admin_build/build/assets/plugins/bootstrap/js/bootstrap.min.js')}}"></script>

        <!-- SIDE-MENU JS -->
        <script src="{{asset('admin_build/build/assets/plugins/sidemenu/sidemenu.js')}}"></script>

        <!-- STICKY js -->
        @vite('resources/assets/js/sticky.js', 'admin_build/build')

        <!-- SIDEBAR JS -->
        <script src="{{asset('admin_build/build/assets/plugins/sidebar/sidebar.js')}}"></script>

        <!-- Perfect SCROLLBAR JS-->
        <script src="{{asset('admin_build/build/assets/plugins/p-scroll/perfect-scrollbar.js')}}"></script>
        <script src="{{asset('admin_build/build/assets/plugins/p-scroll/pscroll.js')}}"></script>
        <script src="{{asset('admin_build/build/assets/plugins/p-scroll/pscroll-1.js')}}"></script>

        @yield('scripts')

        <!-- SWITCHER JS -->
        @vite('resources/assets/switcher/js/switcher.js', 'admin_build/build')
        