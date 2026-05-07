@extends('website.layouts.main')

@section('title', 'Modernization Risk Reduction | CloudFrame')
@section('meta_description', 'Reduce modernization risk with CloudFrame’s deterministic transformation approach for COBOL and mainframe applications.')
@section('canonical', 'https://CloudFrame.com/continuity')
@section('breadcrumbs')
    @include('website.layouts.includes.breadcrumbs', [
        'crumbs' => [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Risk Reduction']
        ]
    ])
@endsection

@section('content')
<div class="text-[#d9d9d9]">
    <section class="relative w-full pb-6 lg:pb-36 bg-[#f5f5f5]">
        <!-- Background video -->
        <video class="absolute top-0 left-0 w-full h-full object-cover z-0 curve-down" autoplay muted loop playsinline id="bgVideo">
            <source src="{{asset('website/assets/Abstract-Red-Background-2023-11-27-05-13-45-Utc (1).mp4')}}" type="video/mp4" />
        </video>

        <!-- Centered Content -->
        <div class="relative pt-20">
            <div class="flex flex-col items-center">
                <h1 class="text-4xl md:text-5xl font-medium mb-3 mt-20 font-[Manrope]">Modernization Risk <br>Reduction</h1>
            </div>
            <section class="pt-0 pb-6 px-4">
                <div class="max-w-2xl mx-auto space-y-6">
                    <!--  ==========
                        Date: 14 Jun, 2025
                        Ref: Michael
                        Changes: change text in accordion
                        Og: {{-- <div>
                                <!-- Accordion-like buttons -->
                                <button id="toggleBtn1" onclick="toggleAccordion('accordion1', 'toggle1', 'toggleBtn1')" class="w-full flex justify-between items-center border-b border-white backdrop-blur-md py-3">
                                    <h2 class="text-left md:text-[24px] text-[18px] font-[Manrope]">Schrödinger's Mainframe</h2>
                                    <span id="toggle1" class="text-4xl font-['Manrope']">+</span>
                                </button>
                                <div id="accordion1" class="overflow-hidden max-h-0 transition-all duration-500 ease-in-out bg-opacity-60 backdrop-blur-md px-4">
                                    <div class="w-full text-base font-[poppins] py-4 space-y-4">
                                        <p class="pt-4 font-[poppins]">For decades, your mainframe applications have
                                            been the
                                            backbone of your
                                            business. Built and optimized by highly specialized developers, these
                                            systems have
                                            evolved over time—leveraging the raw performance of the platform and relying
                                            on
                                            niche
                                            languages, utilities, and third-party tools to meet ever-changing business
                                            demands.<br><br>
                                            But now those experts are retiring. And the new generation of mainframe
                                            professionals
                                            are rare, expensive and often lack the depth of experience—or
                                            company-specific
                                            knowledge—required to maintain these mission-critical systems.<br><br>
                                            Many organizations are left with applications they’re afraid not just to
                                            tinker
                                            with,
                                            but to even look at. What if opening the mysterious black box reveals a mess
                                            of
                                            problems? Does it really work, or is it fundamentally broken?<br>
                                        </p>
                                    </div>
                                </div>

                                <button id="toggleBtn2" onclick="toggleAccordion('accordion2', 'toggle2', 'toggleBtn2')" class="w-full flex justify-between items-center border-b border-white backdrop-blur-md py-3">
                                    <h2 class="text-left md:text-[24px] text-[18px] font-[Manrope]">Understand Before You Modernize</h2>
                                    <span id="toggle2" class="text-4xl font-['Manrope']">+</span>
                                </button>
                                <div id="accordion2" class="overflow-hidden max-h-0 transition-all duration-500 ease-in-out bg-opacity-60 backdrop-blur-md px-4">
                                    <div class="w-full text-base font-[poppins] py-4 space-y-4">
                                        <p class="pt-4 font-[poppins]">CloudFrame’s CodeNavigator reduces modernization
                                            risk by delivering a
                                            comprehensive application analysis—essentially reverse engineering your
                                            COBOL
                                            systems:<br></p>
                                        <ul class="list-disc list-inside text-gray text-base space-y-2 font-[poppins]">
                                            <li> Full technical and business logic documentation<br></li>
                                            <li>Dependency and impact analysis<br></li>
                                            <li>AI Subject Matter Expert (SME) support to guide understanding<br></li>
                                            <li>Prioritization recommendations based on effort, complexity, and
                                                ROI<br><br></li>
                                        </ul>
                                        <p class="pt-4 font-[poppins]">
                                            This ensures you have complete visibility into your applications—before any
                                            code is
                                            transformed—allowing you to confidently identify risks and plan effectively.
                                            No more
                                            Schrodinger’s Mainframe.
                                        </p>
                                    </div>
                                </div>

                                <button id="toggleBtn3" onclick="toggleAccordion('accordion3', 'toggle3', 'toggleBtn3')" class="w-full flex justify-between items-center border-b border-white backdrop-blur-md py-3">
                                    <h2 class="text-left md:text-[24px] text-[18px] font-[Manrope]">Maintainable Java, No Lock-In, No Mainframe Expertise Required</h2>
                                    <span id="toggle3" class="text-4xl font-['Manrope']">+</span>
                                </button>
                                <div id="accordion3" class="overflow-hidden max-h-0 transition-all duration-500 ease-in-out bg-opacity-60 backdrop-blur-md px-4">
                                    <div class="w-full text-base font-[poppins] py-4 space-y-4">
                                        <p class="font-[poppins]">Once applications are prioritized, CodeNavigator
                                            transforms your COBOL, DB2, and
                                            VSAM programs into clean, human-readable Java—ready to be maintained by
                                            modern Java
                                            teams. There’s no proprietary framework, no vendor lock-in, and no black-box
                                            logic.<br><br></p>
                                        <strong>You own the resulting code.<br><br></strong>
                                        <p>You choose the deployment model—cloud, on-premise, or even back on the Z
                                            platform.<br><br>
                                            With CodeNavigator, you reduce risk, retain control, and eliminate the
                                            dependency on
                                            increasingly scarce mainframe talent.
                                        </p>
                                    </div>
                                </div>
                            </div> --}}
                    -->
                    <div>
                        <!-- Accordion-like buttons -->
                        <button id="toggleBtn1" onclick="toggleAccordion('accordion1', 'toggle1', 'toggleBtn1')" class="w-full flex justify-between items-center border-b border-white backdrop-blur-md py-3">
                            <h2 class="text-left md:text-[24px] text-[18px] font-[Manrope]">Schrödinger's Mainframe</h2>
                            <span id="toggle1" class="text-4xl font-['Manrope']">+</span>
                        </button>
                        <div id="accordion1" class="overflow-hidden max-h-0 transition-all duration-500 ease-in-out bg-opacity-60 backdrop-blur-md px-4">
                            <div class="w-full text-base font-[poppins] py-4 space-y-4">
                                <p class="pt-4 font-[poppins]">
                                    For decades, your mainframe applications have been the backbone of your business. Built and optimized by highly specialized developers, these systems have evolved over time—leveraging the raw performance of the platform and relying on niche languages, utilities, and third-party tools to meet ever-changing business demands.
                                    <br><br>
                                    But now those experts are retiring. And the new generation of mainframe professionals are rare, expensive and often lack the depth of experience—or company-specific knowledge—required to maintain these mission-critical systems.
                                    <br><br>
                                    Many organizations are left with applications they're afraid not just to tinker with, but to even look at. What if opening the mysterious black box reveals a mess of problems? Does it really work, or is it fundamentally broken?
                                </p>
                            </div>
                        </div>

                        <button id="toggleBtn2" onclick="toggleAccordion('accordion2', 'toggle2', 'toggleBtn2')" class="w-full flex justify-between items-center border-b border-white backdrop-blur-md py-3">
                            <h2 class="text-left md:text-[24px] text-[18px] font-[Manrope]">Understand Before You Modernize</h2>
                            <span id="toggle2" class="text-4xl font-['Manrope']">+</span>
                        </button>
                        <div id="accordion2" class="overflow-hidden max-h-0 transition-all duration-500 ease-in-out bg-opacity-60 backdrop-blur-md px-4">
                            <div class="w-full text-base font-[poppins] py-4 space-y-4">
                                <p class="pt-4 font-[poppins]">
                                    CloudFrame's Atlas reduces modernization risk by delivering a comprehensive application analysis—essentially reverse engineering your COBOL systems:
                                    <br>
                                </p>
                                <ul class="list-disc list-inside text-gray text-base space-y-2 font-[poppins]">
                                    <li>Full technical and business logic documentation<br></li>
                                    <li>Dependency and impact analysis<br></li>
                                    <li>AI Subject Matter Expert (SME) support to guide understanding<br></li>
                                    <li>Prioritization recommendations based on effort, complexity, and ROI<br><br></li>
                                </ul>
                                <p class="pt-4 font-[poppins]">
                                    This ensures you have complete visibility into your applications—before any code is transformed—allowing you to confidently identify risks and plan effectively. No more Schrodinger's Mainframe.
                                </p>
                            </div>
                        </div>

                        <button id="toggleBtn3" onclick="toggleAccordion('accordion3', 'toggle3', 'toggleBtn3')" class="w-full flex justify-between items-center border-b border-white backdrop-blur-md py-3">
                            <h2 class="text-left md:text-[24px] text-[18px] font-[Manrope]">Maintainable Java, No Lock-In, No Mainframe Expertise Required</h2>
                            <span id="toggle3" class="text-4xl font-['Manrope']">+</span>
                        </button>
                        <div id="accordion3" class="overflow-hidden max-h-0 transition-all duration-500 ease-in-out bg-opacity-60 backdrop-blur-md px-4">
                            <div class="w-full text-base font-[poppins] py-4 space-y-4">
                                <p class="font-[poppins]">
                                    Once applications are prioritized, CodeNavigator transforms your COBOL, DB2, and VSAM programs into clean, human-readable Java—ready to be maintained by modern Java teams. There's no proprietary framework, no vendor lock-in, and no black-box logic.
                                    <br><br>
                                </p>
                                <strong>You own the resulting code.<br><br></strong>
                                <p>
                                    You choose the deployment model—cloud, on-premise, or even back on the Z platform.
                                    <br><br>
                                    With CodeNavigator, you reduce risk, retain control, and eliminate the dependency on increasingly scarce mainframe talent.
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
            <p class="text-base md:text-base leading-relaxed font-[poppins] text-left">
                Sandbox CodeNavigator either online or at your location, using either our demo code or your own mainframe artifacts. Take it for a free test drive, kick the tires, even keep the code you convert. We're that confident you'll choose us as your modernization partner. Once you understand what we can do, you'll understand why.
            </p>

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
    document.addEventListener('DOMContentLoaded', function() {
        const video = document.getElementById('bgVideo');
        video.playbackRate = 0.5; // adjust this to control the speed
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
</script>
@endsection
