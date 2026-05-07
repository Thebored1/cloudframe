@extends('website.layouts.main')

{{-- @section('headercolor', 'text-black-600') --}}
@section('content')
    <!-- Main Content -->
<div class="bg-gray-100">
    <section class="bg-black pt-20 lg:pt-40 pb-20 text-white">
        <h2 class="text-center text-3xl lg:text-5xl font-[Manrope] font-semibold ">CloudFrame Partners</h2>
        <p class="mt-8 font-[Poppins] px-6 lg:px-40 xl:px-52">
            Every modernization initiative presents its own set of challenges and requirements. That is why CloudFrame collaborates closely with System Integrators and Cloud Partners to deliver successful, end-to-end modernization outcomes.
        </p>
    </section>
    <section class="px-6 lg:px-14">
        {{-- <h2 class="text-center text-3xl lg:text-5xl font-[Manrope] font-semibold ">CloudFrame Partners</h2>
        <p class="mt-8 font-[Poppins] px-6 lg:px-40 xl:px-52">
            Every modernization initiative presents its own set of challenges and requirements. That is why CloudFrame collaborates closely with System Integrators and Cloud Partners to deliver successful, end-to-end modernization outcomes.
        </p> --}}
        <h2 class="text-center text-4xl font-[Manrope] font-semibold mt-16">SI Partners:</h2>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-20 items-top md:items-center justify-items-center px-0 lg:px-10 mt-20 ">
            <img src="{{asset('website/assets/epam.webp')}}" alt="EPAM" class="w-56" />
            <img src="{{asset('website/assets/New Era logo.webp')}}" alt="New Era" class="w-56" />
            <img src="{{asset('website/assets/microsoft logo.webp')}}" alt="Microsoft" class="w-56" />
            <img src="{{asset('website/assets/GFT LOGO.webp')}}" alt="GFT" class="w-56" />
            <img src="{{asset('website/assets/EvolvingSolutions_Black.webp')}}" alt="Evolving Solutions" class="w-56" />
            <img src="{{asset('website/assets/Tech_Mahindra_New_Logo.svg.webp')}}" alt="Tech mahindra" class="w-56" />
            <!--  ==========
                Date: 13 Aug, 2025
                Ref: Vibha
                Changes: Add new logos
            -->
            <img src="{{asset('website/assets/TCS_NewLogo_Final_CMYK.webp')}}" alt="TCS" class="w-56" />
            <img src="{{asset('website/assets/kyndril.webp')}}" alt="kyndril" class="w-56" />
            <!--  ==========
                Date: 26 Sep, 2025
                Ref: Vibha
                Changes: Add new logos
            -->
            <img src="{{asset('website/assets/version_1.webp')}}" alt="version 1" class="w-56" />
            <!--  ==========
                Date: 08 oct, 2025
                Ref: Vibha
                Changes: Add new logos
            -->
            <img src="{{asset('website/assets/infosys.webp')}}" alt="infosys" class="w-56" />
    
            {{-- <img src="{{asset('website/assets/microsoft logo.webp')}}" alt="Microsoft" class="w-56" />
            <img src="{{asset('website/assets/epam.webp')}}" alt="EPAM" class="w-56" />
            <img src="{{asset('website/assets/GFT LOGO.webp')}}" alt="GFT" class="w-56" />
            <img src="{{asset('website/assets/azure.webp')}}" alt="Azure" class="w-40" />
            <img src="{{asset('website/assets/googlecloud.webp')}}" alt="Google Cloud" class="w-56" />
            <img src="{{asset('website/assets/Amazon_Web_Services_Logo-kl.webp')}}" alt="AWS" class="w-56" />
            <img src="{{asset('website/assets/Deloitte.webp')}}" alt="Delloit" class="w-56" />
            <img src="{{asset('website/assets/wipro.webp')}}" alt="Wipro" class="w-56" />
            <img src="{{asset('website/assets/Accenture-logo-no-background.webp')}}" alt="Accenture" class="w-56" />
            <img src="{{asset('website/assets/Tech_Mahindra_New_Logo.svg.webp')}}" alt="Tech mahindra" class="w-56" />
            <img src="{{asset('website/assets/cognizant.webp')}}" alt="Cognizant" class="w-56" /> --}}
    
            <!-- <img src="{{asset('website/assets/microsoft logo.webp')}}" alt="Microsoft" class="h-12 md:h-16 " />
            <img src="{{asset('website/assets/epam.webp')}}" alt="EPAM" class="md:w-[150px] w-32" />
            <img src="{{asset('website/assets/GFT LOGO.webp')}}" alt="GFT" class="h-10 md:h-12" />
            <img src="{{asset('website/assets/azure.webp')}}" alt="Azure" class="md:w-[150px]  w-32" />
            <img src="{{asset('website/assets/googlecloud.webp')}}" alt="Google Cloud" class=" md:w-[250px]  w-40" />
            <img src="{{asset('website/assets/Amazon_Web_Services_Logo-kl.webp')}}" alt="AWS" class="md:w-[200px] w-36" />
            <img src="{{asset('website/assets/Deloitte.webp')}}" alt="delloit" class="md:w-[200px]  w-36" />
            <img src="{{asset('website/assets/wipro.webp')}}" alt="wipro" class="md:w-[200px] w-36 mt-4" />
            <img src="{{asset('website/assets/Accenture-logo-no-background.webp')}}" alt="accenture" class="md:w-[250px]  w-44" />
            <img src="{{asset('website/assets/Tech_Mahindra_New_Logo.svg.webp')}}" alt="tech mahindra" class="md:w-[200px] w-36 mt-5" />
            <img src="{{asset('website/assets/cognizant.webp')}}" alt="cognizant" class="h-16 md:h-14 mt-10" /> -->
        </div>
    
        <h2 class="text-center text-4xl font-[Manrope] font-semibold mt-20">Cloud Partners:</h2>
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-20 items-top md:items-center justify-items-center px-0 lg:px-28">
            <img src="{{asset('website/assets/azure.webp')}}" alt="Azure" class="w-40" />
            <img src="{{asset('website/assets/Amazon_Web_Services_Logo-kl.webp')}}" alt="AWS" class="w-56" />
            <img src="{{asset('website/assets/googlecloud.webp')}}" alt="Google Cloud" class="w-56" />
            <img src="{{asset('website/assets/IBM_logo.svg.webp')}}" alt="IBM" class="w-56" />
        </div>
    </section>

    <!-- CTA -->
    <section class="relative shape-divider mt-20">
        <svg viewBox="0 0 1440 50" preserveAspectRatio="none">
            <path d="M0,0 C480,50 960,50 1440,0 L1440,50 L0,50 Z" fill="black" />
        </svg>
    </section>
    <section class="!bg-[#000] -mt-0.5 pb-14 pt-10 text-white px-6">
        <div class="text-center max-w-3xl mx-auto">
            <p class="text-base md:text-base leading-relaxed font-[poppins] text-center">
                Contact the Partnership Team at
                <a href="mailto:partners@CloudFrame.com?">partners@CloudFrame.com</a>
            </p>
    
            <button class="mt-4 px-10 py-2 border border-white rounded-full  font-[poppins] hover:bg-white hover:text-black transition">
                <a href="mailto:partners@CloudFrame.com?">
                    <p class="px-10">Contact Partnership Team</p>
                </a>
            </button>
        </div>
    </section>
</div>
@endsection
