@extends('website.layouts.main')

@section('title', 'CloudFrame | ISG Research')
@section('meta_description', 'CloudFrame ISG Research landing page.')
@section('canonical', 'https://cloudframe.com/isgawards')
@section('hide_header', true)
@section('hide_footer', true)

@section('css')
    <style>
        .isg-section-outline {
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 28px;
            background: rgba(2, 6, 23, 0.4);
            box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.6), 0 30px 60px -50px rgba(2, 6, 23, 0.8);
        }
    </style>
@endsection

@section('content')
    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 md:pt-52 md:pb-32 overflow-hidden text-white">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('website/assets/computer-4795762_1280.webp') }}" alt="Mainframe Modernization"
                class="w-full h-full object-cover object-center" />
        </div>

        <!-- #020617 Overlay -->
        <div class="absolute inset-0 z-[1] bg-[#020617]/80"></div>

        <!-- Hero Content -->
        <div class="site-container relative z-10">
            <div class="max-w-6xl text-left">
                <p class="text-xs uppercase tracking-[0.3em] text-slate-300">Cloud<span class="text-primary">Frame</span> | ISG Research</p>
                <h1 class="heading-font text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight mt-4 mb-8">
                    <span class="block md:whitespace-nowrap">Cloud<span class="text-primary">Frame</span>: An Emerging Force</span>
                    <span class="block md:whitespace-nowrap">in Mainframe Modernization</span>
                </h1>
                <p class="text-base md:text-lg lg:text-xl text-slate-200 leading-loose max-w-3xl mb-10">
                    Recognized as a Rising Star within ISG's Provider Lens® Report for Mainframe<br
                        class="hidden md:block" /> Modernization 2026. CloudFrame delivers leading transformation and
                    application<br class="hidden md:block" /> intelligence solutions enabling enterprises to modernize with
                    speed and certainty.
                </p>
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-start gap-4">
                    <a href="#"
                        class="group flex justify-center items-center gap-2 px-8 py-4 bg-primary text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25">
                        Download Report
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                    <a href="#"
                        class="group flex justify-center items-center gap-2 px-8 py-4 glass-card hover:bg-slate-800/80 text-white font-semibold rounded-xl transition-all">
                        <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"></path>
                        </svg>
                        Watch Video
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Analyst Perspective Section -->
    <section class="pt-10 pb-16 md:pt-16 md:pb-24 bg-slate-950 text-slate-100">
        <div class="site-container max-w-7xl mx-auto">
            <!-- Text Section -->
            <div class="max-w-5xl mx-auto text-center mb-16">
                <h2 class="heading-font text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-6">Analyst Perspective
                </h2>
                <p class="text-base md:text-lg lg:text-xl text-slate-300 leading-relaxed max-w-4xl mx-auto">
                    Watch this video from Pedro L. Bicudo Maschio at Information Services Group highlighting CloudFrame's
                    Rising Star recognition in the latest ISG Provider Lens® report - showcasing its growing market impact
                    and innovation.
                </p>
            </div>

            <!-- Centered Video -->
            <div class="flex justify-center">

                <!-- Left: Video Placeholder -->
                <div class="relative w-full max-w-3xl group">
                    <div
                        class="relative w-full aspect-[4/3] md:aspect-[1.4] lg:aspect-video rounded-2xl bg-white border border-slate-200/80 flex items-center justify-center shadow-[0_25px_70px_-35px_rgba(0,0,0,0.6)] overflow-hidden group cursor-pointer transition-transform duration-500 hover:-translate-y-2">
                        
                        <div
                            class="flex flex-col items-center justify-center z-10 transition-transform duration-300 group-hover:scale-105">
                            <div
                                class="w-16 h-16 bg-[#2d62ff] rounded-full flex items-center justify-center mb-4 shadow-lg shadow-[#2d62ff]/30">
                                <!-- Play Icon -->
                                <svg class="w-8 h-8 text-white ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M8 5v14l11-7z" />
                                </svg>
                            </div>
                            <span class="text-slate-900 font-[500] text-[14px] md:text-[15px] tracking-wide">Watch Analyst Video</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Detailed Report Section -->
    <section class="pt-16 pb-10 md:pt-20 md:pb-12 bg-slate-900/60">
        <div class="site-container max-w-7xl mx-auto">
            <div class="p-6 md:p-10">
            <div class="grid md:grid-cols-2 gap-12 lg:gap-20 items-start">

                <!-- Left: ISG Provider Lens Rising Star Graphic -->
                <div class="w-full self-start max-w-md lg:max-w-lg">
                    <div class="flex justify-center md:justify-start w-full">
                        <img src="{{ asset('website/assets/d1b95180216122cf507ddb8da057af11.webp') }}"
                            alt="ISG Provider Lens Rising Star"
                            class="w-full h-auto object-contain" />
                    </div>
                    <div class="mt-10 text-left">
                        <p class="text-slate-300 text-sm md:text-base leading-relaxed mb-8">
                            CloudFrame is recognized by ISG within its latest, comprehensive research report as an emerging
                            force in mainframe modernization. Download the full report to discover how CloudFrame's innovative
                            approach is transforming enterprise modernization strategies.
                        </p>

                        <div class="mb-8">
                            <h3 class="font-bold text-slate-100 text-base mb-4">CloudFrame Capabilities Highlighted in this Report</h3>
                            <ul class="space-y-4">
                                <li class="flex items-center text-slate-300 text-sm md:text-base">
                                    <svg class="w-5 h-5 text-[#2d62ff] mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Execution across the full modernization lifecycle
                                </li>
                                <li class="flex items-center text-slate-300 text-sm md:text-base">
                                    <svg class="w-5 h-5 text-[#2d62ff] mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Production-oriented deterministic modernization
                                </li>
                                <li class="flex items-center text-slate-300 text-sm md:text-base">
                                    <svg class="w-5 h-5 text-[#2d62ff] mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Flexible delivery model for enterprise adoption
                                </li>
                            </ul>
                            <div class="flex flex-col sm:flex-row flex-wrap gap-4 mt-8">
                                <a href="#"
                                    class="inline-flex items-center gap-3 px-8 py-3.5 bg-[#2d62ff] hover:bg-blue-700 text-white text-[15px] font-bold tracking-wide rounded-full transition-all shadow-lg hover:shadow-blue-600/25 no-underline whitespace-nowrap">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                    </svg>
                                    Download Report
                                </a>
                                <a href="#"
                                    class="inline-flex items-center gap-3 px-8 py-3.5 bg-slate-900/80 border border-slate-700 hover:bg-slate-800 text-slate-100 text-[15px] font-bold tracking-wide rounded-full transition-all shadow-sm no-underline whitespace-nowrap">
                                    Read Press Release
                                    <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Content -->
                <div class="text-left self-start">
                    <h2
                        class="heading-font text-3xl md:text-4xl lg:text-5xl font-bold text-white leading-[1.15] mb-6 tracking-tight">
                        Featured in ISG's Provider<br class="hidden xl:block" />
                        Lens® Report for<br class="hidden xl:block" />
                        Mainframe Modernization
                    </h2>
                    <img src="{{ asset('website/assets/Image.jpeg') }}" alt="ISG report visual"
                        class="w-full max-w-lg h-auto object-contain rounded-xl border border-slate-700/60 cursor-zoom-in"
                        onclick="openISGModal('{{ asset('website/assets/Image.jpeg') }}')" />
                    <p class="pt-4 text-base md:text-lg text-slate-300">Click image to enlarge</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ISG Analyst Recognition Section -->
    <section class="pt-10 pb-8 md:pt-16 md:pb-12 bg-slate-950">
        <div class="site-container max-w-6xl mx-auto">
            <div class="text-center mb-10 md:mb-14">
                <h2 class="heading-font text-4xl md:text-5xl lg:text-[54px] font-bold text-white mb-4 tracking-tight">ISG Analyst
                    Recognition</h2>
                <p class="text-slate-300 text-base md:text-lg">Industry expert perspective on CloudFrame's modernization
                    capabilities</p>
            </div>

            <div
                class="bg-slate-900/70 rounded-2xl px-6 py-10 md:px-14 md:py-14 relative mx-auto max-w-[1000px]">
                <div class="flex flex-col items-center text-center">
                    <!-- Quote Icon -->
                    <div
                        class="w-14 h-14 md:w-24 md:h-24 bg-slate-800 rounded-full flex items-center justify-center mb-6 md:mb-8">
                        <svg class="w-6 h-6 md:w-10 md:h-10 text-[#2d62ff]" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path
                                d="M10 11h-4a1 1 0 0 1 -1 -1v-3a1 1 0 0 1 1 -1h3a1 1 0 0 1 1 1v6c0 2.667 -1.333 4.333 -4 5">
                            </path>
                            <path
                                d="M19 11h-4a1 1 0 0 1 -1 -1v-3a1 1 0 0 1 1 -1h3a1 1 0 0 1 1 1v6c0 2.667 -1.333 4.333 -4 5">
                            </path>
                        </svg>
                    </div>

                    <!-- Quote Text -->
                    <p
                        class="text-slate-200 text-[19px] md:text-[23px] leading-[1.8] mb-8 md:mb-10 w-full max-w-[850px] font-medium tracking-tight">
                        "CloudFrame offers deterministic COBOL modernization with automated assessment, documentation, and
                        controlled transformation into functional-equivalent Java. Its focus on verification and phased
                        delivery enables predictable, low-risk transformations."
                    </p>

                    <!-- Author Details -->
                    <div class="flex flex-col items-center">
                        <span class="font-bold text-white text-lg md:text-[19px] mb-1">Pedro Luís Bicudo Maschio</span>
                        <span class="text-[#2d62ff] text-[15px] md:text-[17px] mb-1.5">Distinguished Analyst and
                            Author</span>
                        <span class="text-slate-400 text-[13px] md:text-[14px]">ISG</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="h-px w-full bg-slate-800/60 mt-16"></div>
    </section>

    <!-- Modernize CTA Section -->
    <section class="pt-16 pb-20 md:pt-[5.6rem] md:pb-28 bg-[#020617] text-white">
        <div class="site-container max-w-4xl mx-auto">
            <div class="px-6 pb-6 pt-5 md:px-10 md:pb-10 md:pt-8 text-center">
            <h2 class="heading-font text-3xl md:text-4xl lg:text-5xl font-bold mb-6 tracking-tight">
                Ready to Modernize with Confidence?
            </h2>
            <p
                class="text-slate-100/90 text-base md:text-[19px] leading-relaxed mb-10 max-w-3xl mx-auto font-light tracking-wide">
                Discover how CloudFrame's deterministic transformation approach can<br class="hidden md:block" /> accelerate
                your mainframe modernization journey with speed and certainty.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 sm:gap-5 mb-10">
                <a href="{{ url('/') }}"
                    class="inline-flex justify-center items-center gap-2 px-8 py-3.5 bg-[#0b62db] hover:bg-blue-600 text-white text-[15px] md:text-base font-medium rounded-full transition-all w-full sm:w-auto hover:shadow-lg shadow-lg shadow-blue-600/20">
                    <span class="underline underline-offset-4 decoration-white/40">Learn More</span>
                    <svg class="w-4 h-4 ml-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
                <a href="{{ url('/contact') }}"
                    class="inline-flex justify-center items-center gap-2 px-8 py-3.5 bg-transparent border border-slate-600 hover:bg-slate-900 text-slate-100 text-[15px] md:text-base font-medium rounded-full transition-all w-full sm:w-auto hover:shadow-lg">
                    Contact Us
                    <svg class="w-4 h-4 ml-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
            </div>

            </div>
        </div>
    </section>

    <!-- Full Screen Image Modal -->
    <div id="isgModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center bg-[#020617]/90 backdrop-blur-sm cursor-pointer transition-opacity"
        onclick="closeISGModal()">
        <div class="relative w-full max-w-4xl px-4 flex flex-col items-end">
            <span class="text-[0.65rem] md:text-xs text-white mb-2 tracking-widest mr-1 sm:mr-0">Press ESC or click anywhere
                to close &times;</span>
            <img id="isgModalImage" src="{{ asset('website/assets/d1b95180216122cf507ddb8da057af11.webp') }}"
                class="w-full h-auto shadow-2xl cursor-default border border-slate-700/50"
                onclick="event.stopPropagation()" />
        </div>
    </div>
@endsection

@section('js')
    <!-- Local Confetti Library -->
    <script src="/website/assets/canvas-confetti.min.js"></script>
    <script>
        // Trigger celebratory confetti on startup
        document.addEventListener('DOMContentLoaded', function() {
            var duration = 2.5 * 1000;
            var end = Date.now() + duration;

            (function frame() {
                confetti({
                    particleCount: 5,
                    angle: 60,
                    spread: 60,
                    origin: { x: 0, y: 0.65 },
                    colors: ['#2d62ff', '#ffffff', '#e3e8f0', '#0b1731']
                });
                confetti({
                    particleCount: 5,
                    angle: 120,
                    spread: 60,
                    origin: { x: 1, y: 0.65 },
                    colors: ['#2d62ff', '#ffffff', '#e3e8f0', '#0b1731']
                });

                if (Date.now() < end) {
                    requestAnimationFrame(frame);
                }
            }());
        });

        function openISGModal(imageSrc) {
            const modal = document.getElementById('isgModal');
            const modalImage = document.getElementById('isgModalImage');
            if (imageSrc && modalImage) {
                modalImage.src = imageSrc;
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeISGModal() {
            const modal = document.getElementById('isgModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === "Escape") {
                closeISGModal();
            }
        });
    </script>
@endsection
