{{-- <link rel="preload" href="{{asset('website/assets/fonts/JetBrains_Mono/JetBrainsMono-VariableFont_wght.ttf')}}" as="font" crossorigin="" type="font/woff2"> --}}
<!-- Favicon Start -->
<link rel="icon" type="image/x-icon" href="{{ asset('website/favicon.ico') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('website/apple-touch-icon.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('website/favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('website/favicon-16x16.png') }}">
<link rel="manifest" href="{{ asset('website/site.webmanifest') }}">
<!-- Favicon End -->
{{-- @vite('resources/css/app.css', 'website/build') --}}
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    html,
    body {
        margin: 0;
        padding: 0;
        width: 100%;
        max-width: none;
        background-color: rgb(2, 6, 23);
    }

    body {
        max-width: 100% !important;
        margin: 0 !important;
    }
    /* WATH DEMO : STYLING : M O D A L=========
    =========================================== */
    /* The Modal (background) */
    .modal {
        display: none;
        /*Hidden by default*/
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        bottom: 0;
        right: 0;
        width: 100%;
        height: 100%;
        /* overflow: auto; */
        /* background-color: rgb(182, 182, 182); */
        background-color: rgba(99, 99, 99, 0.4);
        /* Black w/ opacity */
        backdrop-filter: blur(10px);
    }

    /* Modal Content */
    .modal-content {
        position: relative;
        /* background-color: #fff; */
        /* margin: 13% auto; */
        /* padding:  3rem 0; */
        width: 90%;
        max-width: 700px;
        border-radius: 16px;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    /* Close Button */
    .closeBtn {
        position: absolute;
        top: 12px;
        right: 12px;
        /* color: #aaa;
    font-size: 28px;
    font-weight: bold; */
        z-index: 2;
    }

    .closeBtn:hover,
    .closeBtn:focus {
        color: black;
        cursor: pointer;
    }

    /* CLOSE WATCH MODAL DEMO ========= */
    .custom-list-marker {
        list-style-image: url('./assets/right-arrow.png');
    }

    @layer base {
        .max-w-8xl {
            max-width: 1440px;
        }
    }

    @keyframes marquee-linear {
        0% {
            transform: translateX(0);
            -moz-transform: translateX(0);
            -webkit-transform: translateX(0);
        }

        100% {
            transform: translateX(-100%);
            -moz-transform: translateX(-100%);
            -webkit-transform: translateX(-100%);
        }
    }

    .animate-marquee-linear {
        animation: marquee-linear 12s linear infinite;
        -moz-animation: marquee-linear 12s linear infinite;
        -webkit-animation: marquee-linear 12s linear infinite;
    }

    /* .curve {
        height: 100px;
        border: solid 1px red;
        border-color: red;
    } */
    /* .curve-up {
        width: 100%;
        border-radius: 100%/8rem 100% 0 0;
    } */
    /* .curve-down {
        width: 100%;
        border-radius: 0 0 100% 100%/8rem;
    } */
    .glass-card {
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(100, 116, 139, 0.2);
    }

    .bg-primary {
        background-color: #0b62db;
        /* your logo blue */
    }

    .text-primary {
        color: #0b62db;
    }

    .border-primary {
        border-color: #0b62db;
    }

    .header-nav {
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(30, 41, 59, 0.5);
        box-shadow: none;
    }

    .site-container {
        width: 100%;
        max-width: 1280px;
        margin-left: auto;
        margin-right: auto;
        padding-left: 1.5rem;
        padding-right: 1.5rem;
    }

    @media (min-width: 1024px) {
        .site-container {
            padding-left: 3rem;
            padding-right: 3rem;
        }
    }
</style>
