<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    {{-- <link rel="preload" href="{{asset('website/assets/fonts/JetBrains_Mono/JetBrainsMono-VariableFont_wght.ttf')}}" as="font" crossorigin="" type="font/woff2"> --}}
    <!-- Favicon Start -->
    <link rel="icon" type="image/x-icon" href="{{asset('website/favicon.ico')}}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{asset('website/apple-touch-icon.png')}}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{asset('website/favicon-32x32.png')}}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('website/favicon-16x16.png')}}">
    <link rel="manifest" href="{{asset('website/site.webmanifest')}}">
    <!-- Favicon End -->
    @vite('resources/css/app.css', 'website/build')

    <link rel="stylesheet" href="{{asset('website/assets/css/CnHead.css')}}">

    <style>
        #loader-container{
            z-index: 1100;
            background-color: rgba(0, 0, 0, 0.7);
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .loader {
            width: 8px;
            height: 40px;
            display: block;
            margin: 20px auto;
            position: relative;
            background: currentColor;
            color: #0A61DC;
            box-sizing: border-box;
            animation: animloader 0.6s 0.6s linear infinite alternate;
        }

        .loader::after,
        .loader::before {
            content: '';
            width: 8px;
            height: 40px;
            background: currentColor;
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            left: 20px;
            box-sizing: border-box;
            animation: animloader 0.3s 0.45s linear infinite alternate;
        }

        .loader::before {
            left: -20px;
            animation-delay: 0s;
        }

        @keyframes animloader {
            0% {
                height: 48px
            }

            100% {
                height: 4px
            }
        }
    </style>
</head>

<body class="{{ request()->routeIs('home')? 'bg-lightBlue':'' }} max-w-[1440px] mx-auto">
    <!-- Pre-loader -->
    <div id="loader-container">
        <span class="loader"></span>
    </div>

    <div class="wrapper">
        <!-- Header ----------------------->
        <header id="cnMobileStockyHeader" class="{{ request()->routeIs('codeNavigator.app')? '':'sticky top-0 z-10' }}">
            <div class="CN_HEADER_FONT md:border md:border-border md:border-opacity-20 md:rounded-full p-3 md:p-4 lg:px-6 lg:py-5 sm:mt-0 md:mt-4 flex items-center justify-between bg-white relative md:mx-10 lg:mx-20">
                <a href="{{route('home')}}">
                    <img style="height: unset" id="logo" src="{{ asset('website/assets/images/logo-blue-black.webp') }}" alt="logo" class="w-36 md:w-52 lg:w-56">
                </a>
                <div class="hideHeader">
                    <nav class="navbar-links flex items-center justify-center dark:bg-normalBlue">
                        <a class="CN_HEADER_FONT link-item px-2 py-1.4 md:px-4 md:py-2" href="{{route('codeNavigator')}}">CodeNavigator</a>
                        <a class="CN_HEADER_FONT link-item px-2 py-1.4 md:px-4 md:py-2" href="{{route('customers')}}">Customers</a>
                        <a class="CN_HEADER_FONT link-item px-2 py-1.4 md:px-4 md:py-2" href="{{route('partners')}}">Partners</a>
                        <a class="CN_HEADER_FONT link-item px-2 py-1.4 md:px-4 md:py-2" href="{{route('resources')}}">Resources</a>
                        <a class="CN_HEADER_FONT link-item px-2 py-1.4 md:px-4 md:py-2" href="{{route('team')}}">About</a>
                        <a class="CN_HEADER_FONT link-item px-2 py-1.4 md:px-4 md:py-2" href="{{route('contact')}}">Contact Sales</a>
                    </nav>
                </div>
                {{-- <a href="{{route('codeNavigator')}}"><button class="menuSubBtn hideHeader bg-normalBlue rounded-full md:px-6 md:py-2.5 text-white font-[200] py:1.5 px-3 CN_HEADER_FONT">Code Navigator</button></a> --}}

                <!-- MOBILE VIEW MENU HEADER ===========
                 ======================================= -->
                <div id="headerToggleBtn" class="showHeader CN_HEADER_FONT"></div>
                <div id="mobileMenu" class="showHeader absolute z-50 top-[48px] left-0 right-0 bg-white CN_HEADER_FONT"></div>
            </div>
        </header>

        <!-- Content ----------------------->
        <main>
		    @if(auth()->check())
                <div class="fixed right-3 text-sm">
                    <a href="{{route('admin.dashboard')}}" class="px-3 py-1 bg-normalBlue/20 hover:bg-normalBlue/30 text-normalBlue rounded-md ring ring-normalBlue/10 block w-full">Dashboard</a>
                    <button type="button" onclick="document.getElementById('logout-form').submit();" class="px-3 py-1 bg-[#fb7185]/20 hover:bg-[#fb7185]/30 text-[#e11d48] rounded-md ring ring-[#fb7185]/10 block w-full mt-2">Sign out</button>
                    <form method="post" id="logout-form" action="{{route('logout')}}">@csrf</form>
                </div>
            @endif

			<div class="text-left px-4 mt-3">
                <a href="{{route('codeNavigator')}}" class="inline-block text-sm font-medium px-3 rounded-full bg-white text-normalBlue border border-border border-opacity-20 py-1 my-1 md:my-4">
                    <svg class="inline -mt-[3px]" xmlns="http://www.w3.org/2000/svg" height="20px" viewBox="0 -960 960 960" width="20px" fill="#5f6368"><path d="m330-444 201 201-51 51-288-288 288-288 51 51-201 201h438v72H330Z"/></svg>Back
                </a>
            </div>
        
            <div class="isolate">
                {!!$html!!}
            </div>

            <button id="scrollToTop" class="fixed z-10 bottom-5 md:bottom-10 right-2 md:right-5 p-1 bg-darkBlue rounded hidden"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#eff3f8"><path d="M440-160v-487L216-423l-56-57 320-320 320 320-56 57-224-224v487h-80Z"/></svg></button>
        </main>
        
        <!-- FOOTER =============================== -->
        <footer>
            <div class="CN_FOOTER_WRAPPER">
                <div class="CN_FOOTER_CONTENT">
                    <div class="FOOTER_IMG_INFO">
                        <img style="height: unset" class="FOOTER_LOGO" src="{{ asset('website/assets/images/logo-white.webp') }}" alt="Footer logo">
                        <div class="FOOTER_INFO_WRAPPER">
            
                            <div class="FOOTER_INFO">
                                <div class="FOOTER_COLOR_CHANGE CN_HEADER_FONT">
                                    CloudFrame, Inc. <br />
                                    100 Overlook Center, <br />
                                    2nd Floor Princeton, NJ 08540 <br />
                                </div>
                                <div class="FOOTER_COLOR_CHANGE CN_HEADER_FONT">
                                    1-833-CFRAME-3<br />
                                    1-833-237-2633<br />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <nav class="FOOTER_MENU">
                            <a class="FOOTER_COLOR_CHANGE CN_HEADER_FONT md:px-4 py-2" href="{{route('customers')}}">Customers</a>
                            <a class="FOOTER_COLOR_CHANGE CN_HEADER_FONT md:px-4 py-2" href="{{route('partners')}}">Partners</a>
                            <a class="FOOTER_COLOR_CHANGE CN_HEADER_FONT md:px-4 py-2" href="{{route('resources')}}">Blog</a>
                            <a class="FOOTER_COLOR_CHANGE CN_HEADER_FONT md:px-4 py-2" href="{{route('team')}}">About CloudFrame</a>
                            <a class="FOOTER_COLOR_CHANGE CN_HEADER_FONT md:px-4 py-2" href="{{route('team')}}">Join the Team</a>
                            <a class="FOOTER_COLOR_CHANGE CN_HEADER_FONT md:px-4 py-2" href="{{route('contact')}}">Contact Us</a>
                        </nav>
            
                        <div class="FOOTER_HIDE_INFO">
            
                            <div class="flex flex-col items-start justify-between mt-11">
                                <div class="FOOTER_COLOR_CHANGE CN_HEADER_FONT">
                                    CloudFrame, Inc. <br />
                                    100 Overlook Center, <br />
                                    2nd Floor Princeton, NJ 08540 <br />
                                </div>
                                <div class="mt-6 FOOTER_COLOR_CHANGE CN_HEADER_FONT">
                                    1-833-CFRAME-3<br />
                                    1-833-237-2633<br />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="text-footerBorderClr" />
                <div class="FOOTER_LINKS_WRAPPER">
                    <div class="mb-16 md:mb-0 FOOTER_COLOR_CHANGE CN_HEADER_FONT">
                        © {{ date('Y') }} CloudFrame. All rights reserved.
                    </div>
                    <div class="social-icons flex items-center FOOTER_COLOR_CHANGE">
                        {{-- <a class="FOOTER_LINK FOOTER_COLOR_CHANGE CN_HEADER_FONT" href="#">
                            <img src="{{ asset('website/assets/images/social-icon.svg') }}" alt="social icon" class="mr-6 md:ml-6 md:mr-0 w-[24px] h-[24px]" />
                        </a> --}}
                        <a class="FOOTER_LINK FOOTER_COLOR_CHANGE CN_HEADER_FONT" href="https://www.youtube.com/channel/UC8DihHhZ3yYCuL9L7K6kqFg" target="_blank">
                            <img src="{{ asset('website/assets/images/social-icon-1.svg') }}" alt="social icon" class="mr-6 md:ml-6 md:mr-0 w-[30px] h-[30px]" />
                        </a>
                        <a class="FOOTER_LINK FOOTER_COLOR_CHANGE CN_HEADER_FONT" href="https://www.linkedin.com/company/cloudframe" target="_blank">
                            <img src="{{ asset('website/assets/images/social-icon-2.svg') }}" alt="social icon" class="mr-6 md:ml-6 md:mr-0 w-[24px] h-[24px]" />
                        </a>
                        {{-- <a class="FOOTER_LINK FOOTER_COLOR_CHANGE CN_HEADER_FONT" href="#">
                            <img src="{{ asset('website/assets/images/social-icon-3.svg') }}" alt="social icon" class="mr-6 md:ml-6 md:mr-0 w-[24px] h-[24px]" />
                        </a> --}}
                        {{-- <a class="FOOTER_LINK FOOTER_COLOR_CHANGE CN_HEADER_FONT" href="#">
                            <img src="{{ asset('website/assets/images/social-icon-4.svg') }}" alt="social icon" class="mr-6 md:ml-6 md:mr-0 w-[24px] h-[24px]" />
                        </a> --}}
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script src="{{asset('website/assets/js/scrollToTop.js')}}"></script>

    <!-- Navbar -->
    <script>
        let headerToggle = false;
        let headerToggleBtn = document.getElementById("headerToggleBtn");

        // mobile header menu items 
        headerToggleBtn.addEventListener("click", () => {
            headerToggle = headerToggle ? false : true;
            // mobileMenu.innerHTML="HELLO MENU"
            if (headerToggle) {

                let mobileMenu = document.getElementById("mobileMenu");
                mobileMenu.innerHTML = `<div class="py-6">
                    <nav class="mob-navbar-links px-4 text-sm flex flex-col">
                        <a class="mob-link-item py-3" href="{{route('codeNavigator')}}">CodeNavigator</a>
                        <a class="mob-link-item py-3" href="{{route('customers')}}">Customers</a>
                        <a class="mob-link-item py-3" href="{{route('partners')}}">Partners</a>
                        <a class="mob-link-item py-3" href="{{route('resources')}}">Resources</a>
                        <a class="mob-link-item py-3" href="{{route('team')}}">About</a>
                        <a class="mob-link-item py-3" href="{{route('contact')}}">Contact Sales</a>

                        <!-- <a href="{{route('codeNavigator')}}"><button class="bg-normalBlue rounded-full px-4 py-2 text-white mt-3">Code Navigator</button></a> -->

                    </nav>
                </div>
                `


            } else {
                mobileMenu.innerHTML = "";
            }
            headerToggle ? headerToggleBtn.removeChild(toggleBtnX) : headerToggleBtn.removeChild(toggleBtnThree);
            headerIconController()

        })
        // close open toggle icon 
        const toggleBtnX = document.createElement('div');
        const toggleBtnThree = document.createElement('div');
        toggleBtnX.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>`;
        toggleBtnThree.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>`;

        function headerIconController() {
            headerToggle ? headerToggleBtn.appendChild(toggleBtnThree) : headerToggleBtn.appendChild(toggleBtnX);
        }
        headerIconController();
    </script>

    <!-- <script src="{{asset('website/assets/js/CnHead.js')}}"></script> -->

    <script>
        window.onload = function(){ setTimeout(function(){document.getElementById("loader-container").style.display = "none"}, 200) }
    </script>
</body>

</html>