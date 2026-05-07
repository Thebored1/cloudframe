@extends('website.layouts.main')

@section('title', 'Innovate for the Future | CloudFrame')
@section('meta_description', 'Modernize legacy applications to unlock innovation and future-ready architectures with CloudFrame.')
@section('canonical', 'https://CloudFrame.com/innovation')
@section('breadcrumbs')
    @include('website.layouts.includes.breadcrumbs', [
        'crumbs' => [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Innovation']
        ]
    ])
@endsection

@section('content')
<div class="text-[#d9d9d9]">
    <section class="relative w-full pb-6 lg:pb-36 bg-[#f5f5f5]">
        <!-- Background video -->
        <video class="absolute top-0 left-0 w-full h-full object-cover z-0 curve-down" autoplay muted loop playsinline id="bgVideo">
            <source src="{{asset('website/assets/Abstract-Technology-Tunnel-2024-06-23-22-25-44-Utc.mp4')}}" type="video/mp4" />
        </video>

        <!-- Centered Content -->
        <div class="relative pt-20 text-black">
            <div class="flex flex-col items-center">
                <h1 class="text-4xl md:text-5xl font-medium mb-3 mt-20 font-[Manrope]">Innovate for the <br>Future</h1>
            </div>
            <section class="pt-0 pb-6 px-4">
                <div class="max-w-2xl mx-auto space-y-6">
                    <div>
                        <!-- Accordion-like buttons -->
                        <button id="toggleBtn1" onclick="toggleAccordion('accordion1', 'toggle1', 'toggleBtn1')" class="w-full flex justify-between items-center border-b border-black backdrop-blur-md py-3">
                            <h2 class="text-left md:text-[24px] text-[18px] font-[Manrope]">The Pace of Change is Relentless</h2>
                            <span id="toggle1" class="text-4xl font-['Manrope']">+</span>
                        </button>
                        <div id="accordion1" class="overflow-hidden max-h-0 transition-all duration-500 ease-in-out bg-opacity-60 backdrop-blur-md px-4 border-b-black">
                            <div class="w-full text-base font-[poppins] py-4 space-y-4">
                                <p class="pt-4 font-[poppins]">
                                    Your customers demand faster delivery, personalized
                                    experiences, and seamless digital engagement—yet your
                                    organization is constrained by aging mainframe applications
                                    that weren’t built for agility or modern integration.<br /><br />
                                    Technologies like multi-factor authentication,
                                    microservices, and AI-driven automation have become business
                                    imperatives. But legacy architectures aren’t equipped to
                                    support them without costly workarounds or risky
                                    rewrites.<br /><br />
                                </p>
                            </div>
                        </div>

                        <button id="toggleBtn3" onclick="toggleAccordion('accordion3', 'toggle3', 'toggleBtn3')" class="w-full flex justify-between items-center border-b border-black backdrop-blur-md py-3">
                            <h2 class="text-left md:text-[24px] text-[18px] font-[Manrope]">Atlas sets you Free</h2>
                            <span id="toggle3" class="text-4xl font-['Manrope']">+</span>
                        </button>
                        <div id="accordion3" class="overflow-hidden max-h-0 transition-all duration-500 ease-in-out bg-opacity-60 backdrop-blur-md px-4 border-b-black">
                            <div class="w-full text-base font-[poppins] py-4 space-y-4">
                                <p class="pt-4 font-[poppins]">
                                    Retiring SMEs and an inability to replace them or capture their expertise is the greatest obstacle to modernization. Attempts to convert, rewrite or move code without complete understanding of how—and why—it works is extremely risky. Atlas dives deep into your legacy code and exposes all of its mysteries, from complex business rules to the original intent of code fragments and hidden, obscure dependencies—your legacy systems go from mysterious black box to an open book. And with the power of Agentic AI backed by CloudFrame’s battle-tested deterministic tools, it happens in minutes or hours, not months or years.<br /><br />
                                </p>
                            </div>
                        </div>

                        <button id="toggleBtn2" onclick="toggleAccordion('accordion2', 'toggle2', 'toggleBtn2')" class="w-full flex justify-between items-center border-b border-black backdrop-blur-md py-3">
                            <h2 class="text-left md:text-[24px] text-[18px] font-[Manrope]">CodeNavigator Delivers True Modernization</h2>
                            <span id="toggle2" class="text-4xl font-['Manrope']">+</span>
                        </button>
                        <div id="accordion2" class="overflow-hidden max-h-0 transition-all duration-500 ease-in-out bg-opacity-60 backdrop-blur-md px-4 border-b-black">
                            <div class="w-full text-base font-[poppins] py-4 space-y-4">
                                <p class="pt-4 font-[poppins]">
                                    By transforming legacy COBOL applications into modern,
                                    cloud-native Java, CodeNavigator unlocks the speed,
                                    flexibility, and innovation your business needs—without the
                                    cost and risk of a full rewrite. You gain the freedom to:
                                </p>
                                <ul class="list-disc list-inside text-black text-base space-y-2 font-[poppins]">
                                    <li>Launch new services faster<br /></li>
                                    <li>Integrate with modern ecosystems and tools<br /></li>
                                    <li>
                                        Respond to customer and market demands with confidence<br />
                                    </li>
                                </ul>
                                <p class="pt-4 font-[poppins]">
                                    Innovation shouldn’t be held hostage by your legacy systems.
                                    With CloudFrame, it no longer has to be.<br />
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <div class="absolute -bottom-1 left-0 w-full shape-divider z-30">
            <svg viewBox="0 0 1440 100" preserveAspectRatio="none">
                <path d="M0,0 C480,70 960,70 1440,0 L1440,100 L0,100 Z" fill="#f5f5f5" />
            </svg>
        </div>  
    </section>
    {{-- <section class="relative shape-divider -mt-3 md:-mt-5 lg:-mt-9">
        <svg viewBox="0 0 1440 50" preserveAspectRatio="none">
            <path d="M0,0 C480,50 960,50 1440,0 L1440,50 L0,50 Z" fill="#f5f5f5" />
        </svg>
    </section> --}}
    
    <!-- CTA -->
    <section class="bg-gray-100 pt-2 pb-10 text-black">
        <div class="text-center p-4 max-w-3xl mx-auto">
            {{-- <p class="text-base md:text-base leading-relaxed font-[poppins] text-left">
                Sandbox CodeNavigator either online or at your location, using either our demo code or your own
                mainframe
                artifacts.
                Take it for a free test drive, kick the tires, even keep the code you convert.
                We’re that confident you’ll choose us as your modernization partner.
                Once you understand what we can do, you’ll understand why.
            </p> --}}

            <button class="mt-14 px-10 py-2 mb-10 border border-gray-800 rounded-full  font-[poppins] hover:bg-black hover:text-white transition">
                <a href="https://calendly.com/CloudFrame-introduction-mac-boyle/30min">
                    <p class="px-10">Arrange a Demo</p>
                </a>
            </button>
        </div>
    </section>
</div>
@endsection

@section('js')
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const video = document.getElementById("bgVideo");
        // video.playbackRate = 0.5; // adjust this to control the speed
    });

    function toggleAccordion(contentId, iconId, toggleBtn) {
        let content = document.getElementById(contentId);
        let icon = document.getElementById(iconId);
        const toggle = document.getElementById(toggleBtn);

        if (content.classList.contains("max-h-0")) {
            content.classList.remove("max-h-0");
            content.classList.add("max-h-[500px]");
            icon.textContent = "-";

            // kpk---------
            content.classList.add("border-b");
            toggle.classList.remove("border-b");
        } else {
            content.classList.add("max-h-0");
            content.classList.remove("max-h-[500px]");
            icon.textContent = "+";

            // kpk-----------
            content.classList.remove("border-b");
            setTimeout(() => {
                toggle.classList.add("border-b");
            }, [500]);
        }
    }

    // function toggleAccordion(contentId, iconId) {
    //     let content = document.getElementById(contentId);
    //     let icon = document.getElementById(iconId);
    //     const video = document.getElementById("bgVideo");
    //     const ArrangeDemoWrapper =
    //         document.getElementById("ArrangeDemoWrapper");

    //     if (content.classList.contains("max-h-0")) {
    //         content.classList.remove("max-h-0");
    //         content.classList.add("max-h-[1000px]");
    //         icon.textContent = "-";
    //         video.classList.add("scale-1.1");

    //         // kpk ---
    //         video.classList.add("h-[1000px]");
    //         ArrangeDemoWrapper.classList.add("mt-48");
    //     } else {
    //         content.classList.add("max-h-0");
    //         content.classList.remove("max-h-[1000px]");
    //         icon.textContent = "+";
    //         video.classList.remove("scale-1.1");

    //         // kpk---
    //         video.classList.remove("h-[1000px]");
    //         ArrangeDemoWrapper.classList.remove("mt-48");
    //     }
    // }
</script>
@endsection
