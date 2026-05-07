@extends('website.layouts.main')

@section('title', 'Atlas: Mainframe Application Understanding Platform | CloudFrame')
@section('meta_description', 'Atlas analyzes COBOL and mainframe systems to generate automated documentation, dependency insights, and modernization intelligence—giving enterprises clarity before transformation.')
@section('canonical', 'https://CloudFrame.com/atlas')
@section('schema')
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Product",
            "name": "Atlas",
            "brand": {
                "@type": "Organization",
                "name": "CloudFrame"
            },
            "url": "https://CloudFrame.com/atlas",
            "description": "Atlas analyzes COBOL and mainframe systems to generate automated documentation, dependency insights, and modernization intelligence."
        }
    </script>
@endsection

@section('breadcrumbs')
    @include('website.layouts.includes.breadcrumbs', [
        'crumbs' => [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Atlas']
        ]
    ])
@endsection

@section('css')
    <style>
        @keyframes float {

            0%,
            100% {
                transform: translateY(0) translateX(0);
            }

            50% {
                transform: translateY(-15px) translateX(10px);
            }
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        /* Custom Scrollbar for Hover Cards */
        .group-hover\:opacity-100::-webkit-scrollbar {
            width: 4px;
        }

        .group-hover\:opacity-100::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.5);
            /* Slate-900 transparent */
            border-radius: 10px;
        }

        .group-hover\:opacity-100::-webkit-scrollbar-thumb {
            background: #3b82f6;
            /* CloudFrame Blue */
            border-radius: 10px;
        }

        .group-hover\:opacity-100::-webkit-scrollbar-thumb:hover {
            background: #60a5fa;
            /* Lighter Blue on hover */
        }

        /* Firefox Support */
        .group-hover\:opacity-100 {
            scrollbar-width: thin;
            scrollbar-color: #3b82f6 rgba(15, 23, 42, 0.5);
        }
    </style>

    <style>
        :root {
            --bg-1: #061734;
            --bg-2: #0b62db;
            --text: #8cc7ff;
            --accent: #b2dcff;
            --string: #e6f3ff;
            --glow: rgba(11, 98, 219, 0.35);
            --overlay: rgba(4, 10, 24, 0.55);
        }
    </style>
    <style>
        @layer utilities {
            .custom-scrollbar::-webkit-scrollbar {
                width: 6px;
                height: 6px;
            }

            .custom-scrollbar::-webkit-scrollbar-track {
                background: #1e293b;
                /* slate-800 */
                border-radius: 9999px;
            }

            .custom-scrollbar::-webkit-scrollbar-thumb {
                background: #0ea5e9;
                /* sky-500 */
                border-radius: 9999px;
            }

            .custom-scrollbar::-webkit-scrollbar-thumb:hover {
                background: #38bdf8;
                /* sky-400 */
            }
        }

        @keyframes pulse-glow {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(56, 189, 248, 0.3);
            }

            50% {
                box-shadow: 0 0 40px rgba(56, 189, 248, 0.6);
            }
        }

        .pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite;
        }

        .interactive-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .interactive-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(56, 189, 248, 0.3);
        }
    </style>
@endsection

@section('content')
    <div>
        {{-- <section class="relative bg-slate-900 text-white py-24 lg:py-32 px-4 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-blue-900/20 via-slate-900 to-slate-900"></div><canvas class="absolute inset-0 w-full h-full pointer-events-none" width="1343" height="556"></canvas>
            <div class="relative max-w-7xl mx-auto">
                <div class="max-w-4xl">
                    <div class="text-blue-400 text-sm font-semibold tracking-wide uppercase mb-4">CloudFrame | Atlas</div>
                    <h1 class="text-5xl lg:text-6xl xl:text-7xl mb-6 tracking-tight leading-tight">Deeply Understand Your Mainframe Portfolio</h1>
                    <div class="flex flex-wrap gap-4"><a href="#demo" class="bg-blue-600 text-white px-8 py-4 rounded-md flex items-center gap-2 hover:bg-blue-700 transition-colors font-medium">Schedule a Demo<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-5 h-5">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg></a><a href="#contact" class="border-2 border-slate-600 px-8 py-4 rounded-md hover:border-slate-500 hover:bg-slate-800/50 transition-colors font-medium">Contact Sales</a></div>
                </div>
            </div>
        </section> --}}
        <section class="relative pt-32 pb-48 overflow-hidden text-white">
            <!-- Animated gradient mesh -->
            <div class="absolute inset-0" style="opacity: 0.8; z-index: 1; background-color:black;">
                <div class="absolute -top-40 -left-40 w-[500px] h-[500px] bg-gradient-to-r from-blue-500/30 to-cyan-500/30 rounded-full blur-3xl animate-pulse"></div>
                <div class="absolute top-1/2 right-0 w-[400px] h-[400px] bg-gradient-to-r from-purple-500/20 to-pink-500/20 rounded-full blur-3xl animate-spin"></div>
                <div class="absolute bottom-0 left-1/3 w-[600px] h-[600px] bg-gradient-to-r from-cyan-400/10 to-blue-400/10 rounded-full blur-3xl animate-pulse"></div>
            </div>

            <canvas class="absolute inset-0 w-full h-full pointer-events-none" width="1343" height="556" id="bg"></canvas>

            {{-- <video class="absolute top-0 left-0 w-full h-full object-cover z-0 curve-down" autoplay muted loop playsinline id="myvideo">
                <source src="{{ asset('website/assets/videos/14143391_640_360_25fps.mp4') }}" type="video/mp4" />
            </video> --}}
            {{-- <div class="absolute top-0 right-0 w-full lg:w-2/5 h-full z-0 overflow-hidden">
                <video class="w-full h-full object-cover opacity-60 lg:opacity-100" style="mask-image: linear-gradient(to left, black 40%, transparent 100%); -webkit-mask-image: linear-gradient(to left, black 40%, transparent 100%);" autoplay muted loop playsinline id="myvideo">
                    <source src="{{ asset('website/assets/videos/14143391_640_360_25fps.mp4') }}" type="video/mp4" />
                </video>
            </div> --}}

            <!-- Hero content -->
            <div class="site-container relative z-10">
                {{-- <span class="text-xs uppercase tracking-[0.2em] text-blue-300/80 font-medium mt-8">CloudFrame | CodeNavigator</span> --}}
                <span class="text-base tracking-[0.2em] font-medium mt-8">cloud<span class="text-primary">frame</span> | Atlas</span>
                {{-- <h1 class="text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight mt-8">
                    Transform COBOL to Java<br />
                    with <span class="bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">Deterministic Precision</span>
                </h1> --}}
                <h1 class="text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight mt-8">
                    Atlas Knowledge &amp; Documentation for </br> <span class="text-primary">Mainframe Modernization</span>
                </h1>
                <div class="max-w-lg mt-12">
                    <div class="grid sm:grid-cols-2 gap-8 text-center">
                        {{-- <a href="{{ route('codeNavigatorDetail') }}" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-base font-semibold">Request Demo</a>
                        <a href="{{ route('contact') }}" class="px-8 py-4 border border-blue-400/50 text-blue-200 hover:bg-blue-950/30 rounded-md text-base font-semibold">Contact Sales</a> --}}

                        <a href="https://calendly.com/jonathan-morris-CloudFrame/30min" class="group flex justify-center items-center gap-2 px-8 py-4 bg-primary text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25">Schedule a Demo
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                        <a href="{{ route('contact') }}" class="group flex justify-center items-center gap-2 px-8 py-4 glass-card hover:bg-slate-800/80 text-white font-semibold rounded-xl transition-all">
                            <svg class="w-5 h-5 text-primary" cl fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"></path>
                            </svg> Contact Sales
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- <section class="py-20 lg:py-28 px-4 bg-white" id="overview">
            <div class="max-w-7xl mx-auto">
                <h2 class="text-4xl lg:text-5xl mb-12 tracking-tight text-center">Understand Before You Modernize</h2>
                <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-start mb-20">
                    <div>
                        <p class="text-lg lg:text-xl mb-8 text-slate-600 leading-relaxed">Atlas analyzes your mainframe systems to clearly reveal how your code works, including key logic, dependencies, and business rules. Built on a proven deterministic engine, it delivers accurate, verifiable insight so you can modernize with clarity, confidence, and control.</p>
                        <ul class="space-y-4">
                            <li class="flex items-start gap-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="m9 12 2 2 4-4"></path>
                                </svg><span class="text-slate-700 text-lg">Build a comprehensive knowledge graph using deterministic models for maximum accuracy.</span></li>
                            <li class="flex items-start gap-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="m9 12 2 2 4-4"></path>
                                </svg><span class="text-slate-700 text-lg">Generate highly accurate High-Level Diagrams (HLDs) and Business Requirements Documents (BRDs).</span></li>
                            <li class="flex items-start gap-3"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="m9 12 2 2 4-4"></path>
                                </svg><span class="text-slate-700 text-lg">Integrate with your approved GenAI solution to enable secure, natural-language semantic search through Atlas's AI SME.</span></li>
                        </ul>
                    </div>
                    <div class="bg-slate-100 rounded-lg aspect-video flex items-center justify-center border border-slate-200">
                        <div class="text-center p-8">
                            <div class="w-20 h-20 mx-auto mb-4 bg-blue-600 rounded-full flex items-center justify-center"><svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"></path>
                                </svg></div>
                            <p class="text-slate-700 text-lg">2-3 Minute Overview Video</p>
                            <p class="text-sm text-slate-500 mt-2">Coming Soon</p>
                        </div>
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-8 lg:gap-10">
                    <div class="bg-slate-50 p-8 lg:p-10 rounded-lg border border-slate-200 hover:border-blue-600/50 transition-all hover:shadow-lg">
                        <div class="bg-blue-600 w-14 h-14 rounded-lg flex items-center justify-center mb-5"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-database w-7 h-7 text-white">
                                <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                                <path d="M3 5V19A9 3 0 0 0 21 19V5"></path>
                                <path d="M3 12A9 3 0 0 0 21 12"></path>
                            </svg></div>
                        <h3 class="text-2xl lg:text-3xl mb-4 tracking-tight">Understand your Mainframe Assets</h3>
                        <p class="text-slate-600 leading-relaxed text-lg">Analyze mainframe applications and data dependencies across programs, JCL, CICS, databases, and interfaces.</p>
                    </div>
                    <div class="bg-slate-50 p-8 lg:p-10 rounded-lg border border-slate-200 hover:border-blue-600/50 transition-all hover:shadow-lg">
                        <div class="bg-blue-600 w-14 h-14 rounded-lg flex items-center justify-center mb-5"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trending-up w-7 h-7 text-white">
                                <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline>
                                <polyline points="16 7 22 7 22 13"></polyline>
                            </svg></div>
                        <h3 class="text-2xl lg:text-3xl mb-4 tracking-tight">Accelerate Modernization Planning and Decision-Making</h3>
                        <p class="text-slate-600 leading-relaxed text-lg">Gain full-portfolio insight while exposing upstream and downstream impacts, highlighting risk, and quantifying modernization effort.</p>
                    </div>
                    <div class="bg-slate-50 p-8 lg:p-10 rounded-lg border border-slate-200 hover:border-blue-600/50 transition-all hover:shadow-lg">
                        <div class="bg-blue-600 w-14 h-14 rounded-lg flex items-center justify-center mb-5"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users w-7 h-7 text-white">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg></div>
                        <h3 class="text-2xl lg:text-3xl mb-4 tracking-tight">Preserve Institutional Knowledge as Experts Retire</h3>
                        <p class="text-slate-600 leading-relaxed text-lg">Protect your organization from knowledge loss as team members retire, taking decades of tribal knowledge with them. Enable new engineers with immediate, system-level clarity.</p>
                    </div>
                    <div class="bg-slate-50 p-8 lg:p-10 rounded-lg border border-slate-200 hover:border-blue-600/50 transition-all hover:shadow-lg">
                        <div class="bg-blue-600 w-14 h-14 rounded-lg flex items-center justify-center mb-5"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-zap w-7 h-7 text-white">
                                <path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"></path>
                            </svg></div>
                        <h3 class="text-2xl lg:text-3xl mb-4 tracking-tight">Reduce Time to Impact Analysis when Production Issues Arise</h3>
                        <p class="text-slate-600 leading-relaxed text-lg">Improve incident response speed with full-portfolio insight that clarifies integration paths, application linkages, and operational risk.</p>
                    </div>
                </div>
            </div>
        </section> --}}

        <section class="py-20">
            <div class="site-container">
                <h2 class="text-3xl lg:text-4xl font-bold text-center mb-12">
                    Understand Before You Modernize
                </h2>
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div class="space-y-6">
                        <p class="text-base text-slate-400 leading-relaxed">
                            Atlas analyzes your mainframe systems to clearly reveal how your code works, including key logic, dependencies, and business rules. Built on a proven deterministic engine, it delivers accurate, verifiable insight so you can modernize with clarity, confidence, and control.
                        </p>
                        <ul class="space-y-4">
                            <li class="flex items-start gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="m9 12 2 2 4-4"></path>
                                </svg>
                                <span class="text-base text-slate-400">Build a comprehensive knowledge graph using deterministic models for maximum accuracy.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="m9 12 2 2 4-4"></path>
                                </svg>
                                <span class="text-base text-slate-400">Generate highly accurate High-Level Diagrams (HLDs) and Business Requirements Documents (BRDs).</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check w-6 h-6 text-blue-600 flex-shrink-0 mt-0.5">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="m9 12 2 2 4-4"></path>
                                </svg>
                                <span class="text-base text-slate-400">Integrate with your approved GenAI solution to enable secure, natural-language semantic search through Atlas's AI SME.</span>
                            </li>
                        </ul>
                    </div>
                    {{-- <div class="relative aspect-video bg-gray-900 rounded-xl overflow-hidden shadow-2xl">
                        <video controls loop muted poster="{{ asset('website/assets/images/transforming_legacy_cobol_to_cloud-native_java_automatically_with_codenavigator_thumbnail.png') }}" class="w-full h-full object-cover">
                            <source src="{{ asset('website/assets/videos/transforming_legacy_cobol_to_cloud-native_java_automatically_with_codenavigator.mp4') }}" type="video/mp4">
                            Your browser does not support the video tag
                        </video>
                    </div> --}}
                    <aside aria-label="Atlas sample interaction" class="w-full">
                        <div class="rounded-2xl bg-slate-900/80 border border-sky-400/25 shadow-xl shadow-sky-900/60 overflow-hidden interactive-card pulse-glow">
                            <div class="px-4 py-3 border-b border-slate-800/80 flex items-center justify-between bg-slate-950/80">
                                <div class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-400"></span> <span class="w-2 h-2 rounded-full bg-amber-400/90"></span> <span class="w-2 h-2 rounded-full bg-sky-400/90"></span>
                                </div>
                                <p id="sample-label" class="text-[11px] font-medium tracking-[0.18em] uppercase text-slate-400">Atlas sample interaction</p><span class="text-[10px] text-slate-500">Mainframe.app</span>
                            </div>
                            <div class="px-4 py-4 space-y-3 bg-gradient-to-b from-slate-950 via-slate-950 to-slate-900 overflow-y-auto max-h-80 custom-scrollbar">
                                <!-- User message -->
                                <div class="flex gap-2">
                                    <div class="w-7 h-7 rounded-full bg-slate-800/90 flex items-center justify-center text-[12px] text-slate-200">
                                        U
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-[11px] font-medium text-slate-300 mb-0.5">You</p>
                                        <div class="rounded-2xl rounded-tl-sm bg-slate-900/80 border border-slate-700/70 px-3 py-2">
                                            <p class="text-[11px] leading-relaxed text-slate-200">"Which programs read or write VSAM files?"</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Atlas response -->
                                <div class="flex gap-2">
                                    <div class="w-7 h-7 rounded-full bg-gradient-to-br from-sky-400 to-emerald-400 flex items-center justify-center text-[11px] font-semibold text-slate-950">
                                        A
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-[11px] font-medium text-slate-200 mb-0.5">Atlas <span class="ml-1 text-[10px] text-emerald-400">Context-aware</span></p>
                                        <div class="rounded-2xl rounded-tr-sm bg-sky-950/60 border border-sky-500/50 px-3 py-2">
                                            <p class="text-[11px] leading-relaxed text-slate-50 mb-1.5">CFBOOKSV reads the VSAM file VSAMBOOK to produce reports. In the trading flow, TRDPB programs interact with VSAM and DB2 structures for transaction persistence and lookup, which Atlas traces at the file and field level.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- User message -->
                                <div class="flex gap-2">
                                    <div class="w-7 h-7 rounded-full bg-slate-800/90 flex items-center justify-center text-[12px] text-slate-200">
                                        U
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-[11px] font-medium text-slate-300 mb-0.5">You</p>
                                        <div class="rounded-2xl rounded-tl-sm bg-slate-900/80 border border-slate-700/70 px-3 py-2">
                                            <p class="text-[11px] leading-relaxed text-slate-200">"Explain what business function the JCL job ACCPEUR performs end-to-end, and flag anything that looks risky to change."</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Atlas response -->
                                <div class="flex gap-2">
                                    <div class="w-7 h-7 rounded-full bg-gradient-to-br from-sky-400 to-emerald-400 flex items-center justify-center text-[11px] font-semibold text-slate-950">
                                        A
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-[11px] font-medium text-slate-200 mb-0.5">Atlas <span class="ml-1 text-[10px] text-emerald-400">Context-aware</span></p>
                                        <div class="rounded-2xl rounded-tr-sm bg-sky-950/60 border border-sky-500/50 px-3 py-2">
                                            <p class="text-[11px] leading-relaxed text-slate-50 mb-1.5">ACCPEUR runs the EUR currency batch cycle by invoking TRDPROC, which drives the core trading programs (TRDPB00x) using EUR-specific runtime parameters (CARD/SYSIN). It validates and enriches orders, performs settlement updates, and produces operational outputs/reports. Risky to change: runtime parameters and step ordering (can change behavior per currency), settlement update logic (balances/positions), restart/idempotency controls, and file/table layouts referenced across multiple steps.</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- User message -->
                                <div class="flex gap-2">
                                    <div class="w-7 h-7 rounded-full bg-slate-800/90 flex items-center justify-center text-[12px] text-slate-200">
                                        U
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-[11px] font-medium text-slate-300 mb-0.5">You</p>
                                        <div class="rounded-2xl rounded-tl-sm bg-slate-900/80 border border-slate-700/70 px-3 py-2">
                                            <p class="text-[11px] leading-relaxed text-slate-200">"Explain what business function program TRDPB000 performs and flag anything risky to change."</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Atlas response -->
                                <div class="flex gap-2">
                                    <div class="w-7 h-7 rounded-full bg-gradient-to-br from-sky-400 to-emerald-400 flex items-center justify-center text-[11px] font-semibold text-slate-950">
                                        A
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-[11px] font-medium text-slate-200 mb-0.5">Atlas <span class="ml-1 text-[10px] text-emerald-400">Context-aware</span></p>
                                        <div class="rounded-2xl rounded-tr-sm bg-sky-950/60 border border-sky-500/50 px-3 py-2">
                                            <p class="text-[11px] leading-relaxed text-slate-50 mb-1.5">TRDPB000 acts as the front door for the trade pipeline: it validates incoming orders, derives routing/classification values (e.g., exchange), and prepares records for downstream settlement. Risky to change: validation rules (can alter acceptance rates), exchange derivation/routing (can redirect trades), record layout passed downstream (breaks TRDPB002 and reports), and any error-handling branches that impact rejection vs retry behavior.</p>
                                        </div>
                                    </div>
                                </div>
                                <!-- Context chips -->
                                <div class="flex flex-wrap gap-2 pt-1"><span class="inline-flex items-center rounded-full bg-slate-900/80 border border-slate-700/70 px-2 py-0.5 text-[10px] text-slate-300 gap-1"> <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Context awareness </span> <span class="inline-flex items-center rounded-full bg-slate-900/80 border border-slate-700/70 px-2 py-0.5 text-[10px] text-slate-300"> Encoded human expertise </span> <span class="inline-flex items-center rounded-full bg-slate-900/80 border border-slate-700/70 px-2 py-0.5 text-[10px] text-slate-300"> Business intent recovery </span>
                                </div>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </section>
        <section class="relative py-20">
            <div class="max-w-6xl mx-auto px-6">
                <div class="grid md:grid-cols-2 gap-12">
                    <div class="glass-card rounded-2xl p-8 border border-violet-500/20">
                        <div class="bg-primary w-12 h-12 rounded-lg flex items-center justify-center mb-5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-database w-7 h-7 text-white">
                                <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                                <path d="M3 5V19A9 3 0 0 0 21 19V5"></path>
                                <path d="M3 12A9 3 0 0 0 21 12"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl mb-3">
                            Understand your Mainframe Assets
                        </h3>
                        <p class="text-base text-slate-400 leading-relaxed">
                            Analyze mainframe applications and data dependencies across programs, JCL, CICS, databases, and interfaces.
                        </p>
                    </div>
                    <div class="glass-card rounded-2xl p-8 border border-violet-500/20">
                        <div class="bg-primary w-12 h-12 rounded-lg flex items-center justify-center mb-5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trending-up w-7 h-7 text-white">
                                <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline>
                                <polyline points="16 7 22 7 22 13"></polyline>
                            </svg>
                        </div>
                        <h3 class="text-2xl mb-3">
                            Accelerate Modernization Planning and Decision-Making
                        </h3>
                        <p class="text-base text-slate-400 leading-relaxed">
                            Gain full-portfolio insight while exposing upstream and downstream impacts, highlighting risk, and quantifying modernization effort.
                        </p>
                    </div>
                    <div class="glass-card rounded-2xl p-8 border border-violet-500/20">
                        <div class="bg-blue-600 w-12 h-12 rounded-lg flex items-center justify-center mb-5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users w-7 h-7 text-white">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl mb-3">
                            Preserve Institutional Knowledge as Experts Retire
                        </h3>
                        <p class="text-base text-slate-400 leading-relaxed">
                            Protect your organization from knowledge loss as team members retire, taking decades of tribal knowledge with them. Enable new engineers with immediate, system-level clarity.
                        </p>
                    </div>
                    <div class="glass-card rounded-2xl p-8 border border-violet-500/20">
                        <div class="bg-blue-600 w-12 h-12 rounded-lg flex items-center justify-center mb-5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-zap w-7 h-7 text-white">
                                <path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl mb-3">
                            Reduce Time to Impact Analysis when Production Issues Arise
                        </h3>
                        <p class="text-base text-slate-400 leading-relaxed">
                            Improve incident response speed with full-portfolio insight that clarifies integration paths, application linkages, and operational risk.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- <section class="py-20 lg:py-28 px-4 bg-slate-50">
            <div class="max-w-5xl mx-auto">
                <h2 class="text-4xl lg:text-5xl mb-12 text-center tracking-tight">Mainframe Systems Are More Than Code</h2>
                <p class="text-lg lg:text-xl text-slate-600 leading-relaxed text-center">They're interconnected ecosystems with layered dependencies, decades of organic evolution, and embedded business logic that defies conventional documentation. Without precise understanding, modernization stalls, transformation risk escalates, and migration budgets spiral. CloudFrame Atlas delivers deterministic clarity before transformation begins, ensuring organizations modernize with confidence, not assumptions.</p>
            </div>
        </section>

        <section class="py-20 lg:py-28 px-4 bg-white">
            <div class="max-w-6xl mx-auto">
                <div class="bg-white rounded-lg overflow-hidden border border-slate-200">
                    <div class="grid grid-cols-2">
                        <div class="bg-blue-600 text-white p-6 lg:p-8 text-center border-r border-blue-700">
                            <h3 class="text-2xl lg:text-3xl tracking-tight">Atlas</h3>
                        </div>
                        <div class="bg-slate-100 p-6 lg:p-8 text-center">
                            <h3 class="text-2xl lg:text-3xl text-slate-900 tracking-tight">Other Gen-AI Analysis Tools</h3>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 border-t border-slate-200">
                        <div class="bg-blue-50/50 p-6 lg:p-8 flex items-center gap-4 border-r border-slate-200"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-6 h-6 text-green-600 flex-shrink-0">
                                <path d="M20 6 9 17l-5-5"></path>
                            </svg><span class="text-slate-900 text-lg">Analyzes full-system context deterministically</span></div>
                        <div class="bg-white p-6 lg:p-8 flex items-center gap-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x w-6 h-6 text-slate-400 flex-shrink-0">
                                <path d="M18 6 6 18"></path>
                                <path d="m6 6 12 12"></path>
                            </svg><span class="text-slate-500 text-lg">Operate within limited context windows</span></div>
                    </div>
                    <div class="grid grid-cols-2 border-t border-slate-200">
                        <div class="bg-blue-50/50 p-6 lg:p-8 flex items-center gap-4 border-r border-slate-200"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-6 h-6 text-green-600 flex-shrink-0">
                                <path d="M20 6 9 17l-5-5"></path>
                            </svg><span class="text-slate-900 text-lg">Builds a persistent, editable knowledge graph</span></div>
                        <div class="bg-white p-6 lg:p-8 flex items-center gap-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x w-6 h-6 text-slate-400 flex-shrink-0">
                                <path d="M18 6 6 18"></path>
                                <path d="m6 6 12 12"></path>
                            </svg><span class="text-slate-500 text-lg">Cannot build durable knowledge graphs</span></div>
                    </div>
                    <div class="grid grid-cols-2 border-t border-slate-200">
                        <div class="bg-blue-50/50 p-6 lg:p-8 flex items-center gap-4 border-r border-slate-200"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-6 h-6 text-green-600 flex-shrink-0">
                                <path d="M20 6 9 17l-5-5"></path>
                            </svg><span class="text-slate-900 text-lg">Generates reproducible documentation</span></div>
                        <div class="bg-white p-6 lg:p-8 flex items-center gap-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x w-6 h-6 text-slate-400 flex-shrink-0">
                                <path d="M18 6 6 18"></path>
                                <path d="m6 6 12 12"></path>
                            </svg><span class="text-slate-500 text-lg">Produce probabilistic outputs</span></div>
                    </div>
                    <div class="grid grid-cols-2 border-t border-slate-200">
                        <div class="bg-blue-50/50 p-6 lg:p-8 flex items-center gap-4 border-r border-slate-200"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-6 h-6 text-green-600 flex-shrink-0">
                                <path d="M20 6 9 17l-5-5"></path>
                            </svg><span class="text-slate-900 text-lg">Preserves system memory over time</span></div>
                        <div class="bg-white p-6 lg:p-8 flex items-center gap-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x w-6 h-6 text-slate-400 flex-shrink-0">
                                <path d="M18 6 6 18"></path>
                                <path d="m6 6 12 12"></path>
                            </svg><span class="text-slate-500 text-lg">Lacks persistent system memory</span></div>
                    </div>
                    <div class="grid grid-cols-2 border-t border-slate-200">
                        <div class="bg-blue-50/50 p-6 lg:p-8 flex items-center gap-4 border-r border-slate-200"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-6 h-6 text-green-600 flex-shrink-0">
                                <path d="M20 6 9 17l-5-5"></path>
                            </svg><span class="text-slate-900 text-lg">Provides enterprise-grade validation and control</span></div>
                        <div class="bg-white p-6 lg:p-8 flex items-center gap-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x w-6 h-6 text-slate-400 flex-shrink-0">
                                <path d="M18 6 6 18"></path>
                                <path d="m6 6 12 12"></path>
                            </svg><span class="text-slate-500 text-lg">Require manual validation</span></div>
                    </div>
                    <div class="grid grid-cols-2 border-t border-slate-200">
                        <div class="bg-blue-50/50 p-6 lg:p-8 flex items-center gap-4 border-r border-slate-200"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-6 h-6 text-green-600 flex-shrink-0">
                                <path d="M20 6 9 17l-5-5"></path>
                            </svg><span class="text-slate-900 text-lg">Reliably model enterprise systems</span></div>
                        <div class="bg-white p-6 lg:p-8 flex items-center gap-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x w-6 h-6 text-slate-400 flex-shrink-0">
                                <path d="M18 6 6 18"></path>
                                <path d="m6 6 12 12"></path>
                            </svg><span class="text-slate-500 text-lg">Interpret small code samples</span></div>
                    </div>
                    <div class="grid grid-cols-2 border-t border-slate-200">
                        <div class="bg-blue-50/50 p-6 lg:p-8 flex items-center gap-4 border-r border-slate-200"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-6 h-6 text-green-600 flex-shrink-0">
                                <path d="M20 6 9 17l-5-5"></path>
                            </svg><span class="text-slate-900 text-lg">Structured system intelligence</span></div>
                        <div class="bg-white p-6 lg:p-8 flex items-center gap-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x w-6 h-6 text-slate-400 flex-shrink-0">
                                <path d="M18 6 6 18"></path>
                                <path d="m6 6 12 12"></path>
                            </svg><span class="text-slate-500 text-lg">Prompt-based interpretation</span></div>
                    </div>
                </div>
            </div>
        </section> --}}

        <section class="py-20 border-t border-slate-800/50">
            <div class="site-container">
                <div class="max-w-6xl mx-auto">
                    <div class="flex justify-center mb-12">
                        <img src="{{ asset('website/assets/images/atlas_logo_2.webp') }}" alt="Atlas product logo" class="h-12 lg:h-16 w-auto" />
                    </div>
                    <h2 class="text-3xl lg:text-4xl font-bold text-center mb-8">
                        Mainframe Systems Are More Than Code
                    </h2>
                    <div class="text-base text-slate-400 text-justify max-w-4xl mx-auto mb-16 leading-relaxed">
                        <p>
                            They're interconnected ecosystems with layered dependencies, decades of organic evolution, and embedded business logic that defies conventional documentation. Without precise understanding, modernization stalls, transformation risk escalates, and migration budgets spiral. CloudFrame Atlas delivers deterministic clarity before transformation begins, ensuring organizations modernize with confidence, not assumptions.
                        </p>
                    </div>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-px bg-slate-800/50 rounded-3xl border border-slate-800 shadow-2xl overflow-hidden divide-y lg:divide-y-0 lg:divide-x divide-slate-700/50">

                        <div class="bg-[#0c162d] p-8 lg:p-12 relative group">
                            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-emerald-400 to-transparent opacity-30 group-hover:translate-y-[600px] transition-transform duration-[4000ms] ease-in-out"></div>

                            <div class="flex items-center gap-4 mb-10">
                                <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center shadow-[0_0_20px_rgba(16,185,129,0.2)]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-semibold">Atlas</h3>
                                </div>
                            </div>

                            <ul class="space-y-4">
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">Analyzes full-system context deterministically</span>
                                </li>
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">Builds a persistent, editable knowledge graph</span>
                                </li>
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">Generates reproducible documentation</span>
                                </li>
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">Preserves system memory over time</span>
                                </li>
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">Provides enterprise-grade validation and control</span>
                                </li>
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">Reliably model enterprise systems</span>
                                </li>
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">Structured system intelligence</span>
                                </li>
                            </ul>
                        </div>

                        <div class="p-8 lg:p-12 relative group transition-all duration-500">
                            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-rose-400 to-transparent opacity-30 group-hover:translate-y-[600px] transition-transform duration-[4000ms] ease-in-out"></div>

                            <div class="flex items-center gap-4 mb-10">
                                <div class="w-14 h-14 rounded-2xl bg-rose-500/10 border border-rose-500/30 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-semibold">Other Gen-AI Analysis Tools</h3>
                                </div>
                            </div>

                            <ul class="space-y-4">
                                <li class="flex items-start gap-4 p-4">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-rose-500/10 border border-rose-500/30 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                    <span class="leading-relaxed">Operate within limited context windows</span>
                                </li>
                                <li class="flex items-start gap-4 p-4">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-rose-500/10 border border-rose-500/30 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                    <span class="leading-relaxed">Cannot build durable knowledge graphs</span>
                                </li>
                                <li class="flex items-start gap-4 p-4">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-rose-500/10 border border-rose-500/30 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                    <span class="leading-relaxed">Produce probabilistic outputs</span>
                                </li>
                                <li class="flex items-start gap-4 p-4">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-rose-500/10 border border-rose-500/30 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                    <span class="leading-relaxed">Lacks persistent system memory</span>
                                </li>
                                <li class="flex items-start gap-4 p-4">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-rose-500/10 border border-rose-500/30 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                    <span class="leading-relaxed">Require manual validation</span>
                                </li>
                                <li class="flex items-start gap-4 p-4">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-rose-500/10 border border-rose-500/30 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                    <span class="leading-relaxed">Interpret small code samples</span>
                                </li>
                                <li class="flex items-start gap-4 p-4">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-rose-500/10 border border-rose-500/30 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                    <span class="leading-relaxed">Prompt-based interpretation</span>
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        {{-- <section class="py-20 lg:py-28 px-4 bg-slate-50">
            <div class="max-w-7xl mx-auto">
                <h2 class="text-4xl lg:text-5xl mb-16 text-center tracking-tight">How Atlas Works</h2>
                <div class="grid md:grid-cols-5 gap-8 lg:gap-10 mb-20">
                    <div class="text-center">
                        <div class="bg-white p-8 rounded-lg border border-slate-200 mb-4 h-48 flex flex-col items-center justify-center">
                            <div class="bg-blue-600 w-16 h-16 rounded-lg flex items-center justify-center mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-database w-8 h-8 text-white">
                                    <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                                    <path d="M3 5V19A9 3 0 0 0 21 19V5"></path>
                                    <path d="M3 12A9 3 0 0 0 21 12"></path>
                                </svg></div>
                            <h3 class="text-xl text-slate-900 mb-2">Source Extraction</h3>
                        </div>
                        <p class="text-slate-600 text-sm leading-relaxed">Secure extraction within your mainframe environment</p>
                        <div class="hidden md:block absolute top-24 left-full w-full"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-6 h-6 text-blue-600 mx-auto">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg></div>
                    </div>
                    <div class="text-center">
                        <div class="bg-white p-8 rounded-lg border border-slate-200 mb-4 h-48 flex flex-col items-center justify-center">
                            <div class="bg-blue-600 w-16 h-16 rounded-lg flex items-center justify-center mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search w-8 h-8 text-white">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.3-4.3"></path>
                                </svg></div>
                            <h3 class="text-xl text-slate-900 mb-2">System Analysis</h3>
                        </div>
                        <p class="text-slate-600 text-sm leading-relaxed">Deterministic system-wide analysis</p>
                        <div class="hidden md:block absolute top-24 left-full w-full"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-6 h-6 text-blue-600 mx-auto">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg></div>
                    </div>
                    <div class="text-center">
                        <div class="bg-white p-8 rounded-lg border border-slate-200 mb-4 h-48 flex flex-col items-center justify-center">
                            <div class="bg-blue-600 w-16 h-16 rounded-lg flex items-center justify-center mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-network w-8 h-8 text-white">
                                    <rect x="16" y="16" width="6" height="6" rx="1"></rect>
                                    <rect x="2" y="16" width="6" height="6" rx="1"></rect>
                                    <rect x="9" y="2" width="6" height="6" rx="1"></rect>
                                    <path d="M5 16v-3a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3"></path>
                                    <path d="M12 12V8"></path>
                                </svg></div>
                            <h3 class="text-xl text-slate-900 mb-2">Knowledge Graph</h3>
                        </div>
                        <p class="text-slate-600 text-sm leading-relaxed">Construction of relationship mapping</p>
                        <div class="hidden md:block absolute top-24 left-full w-full"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-6 h-6 text-blue-600 mx-auto">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg></div>
                    </div>
                    <div class="text-center">
                        <div class="bg-white p-8 rounded-lg border border-slate-200 mb-4 h-48 flex flex-col items-center justify-center">
                            <div class="bg-blue-600 w-16 h-16 rounded-lg flex items-center justify-center mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text w-8 h-8 text-white">
                                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
                                    <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                                    <path d="M10 9H8"></path>
                                    <path d="M16 13H8"></path>
                                    <path d="M16 17H8"></path>
                                </svg></div>
                            <h3 class="text-xl text-slate-900 mb-2">Documentation</h3>
                        </div>
                        <p class="text-slate-600 text-sm leading-relaxed">Auto-generation of diagrams and documents</p>
                        <div class="hidden md:block absolute top-24 left-full w-full"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-6 h-6 text-blue-600 mx-auto">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg></div>
                    </div>
                    <div class="text-center">
                        <div class="bg-white p-8 rounded-lg border border-slate-200 mb-4 h-48 flex flex-col items-center justify-center">
                            <div class="bg-blue-600 w-16 h-16 rounded-lg flex items-center justify-center mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square w-8 h-8 text-white">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg></div>
                            <h3 class="text-xl text-slate-900 mb-2">Query Interface</h3>
                        </div>
                        <p class="text-slate-600 text-sm leading-relaxed">Secure natural language search</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg p-8 border border-slate-200">
                    <h3 class="text-2xl lg:text-3xl mb-8 text-center tracking-tight">Atlas Architecture</h3><img src="{{ asset('website/assets/images/atlas_architecture.webp') }}" alt="Atlas platform interface showing automated documentation and application analysis for mainframe systems" class="w-full rounded-lg">
                </div>
            </div>
        </section> --}}

        <section class="py-20 lg:py-28 px-4 text-white">
            <div class="max-w-6xl mx-auto">
                {{-- <h2 class="text-3xl lg:text-4xl font-bold text-center mb-8"> --}}
                <h2 class="text-3xl lg:text-4xl mb-16 text-center font-bold tracking-tight">
                    How <span class="text-blue-500">Atlas</span> Works
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 mb-20">
                    <div class="group flex flex-col items-center">
                        <div class="w-full bg-[#161b22] p-8 rounded-2xl border border-slate-800 mb-6 h-52 flex flex-col items-center justify-center transition-all duration-300 group-hover:border-blue-500/50 group-hover:bg-[#1c212a] group-hover:shadow-[0_0_20px_rgba(37,99,235,0.1)]">
                            <div class="bg-blue-600/10 w-16 h-16 rounded-xl flex items-center justify-center mb-4 ring-1 ring-blue-500/30 group-hover:ring-blue-500/60 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-database w-8 h-8 text-blue-500">
                                    <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                                    <path d="M3 5V19A9 3 0 0 0 21 19V5"></path>
                                    <path d="M3 12A9 3 0 0 0 21 12"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-white mb-2 text-center">Source Extraction</h3>
                        </div>
                        <p class="text-slate-400 text-sm text-center leading-relaxed px-2">Secure extraction within your mainframe environment</p>
                    </div>

                    <div class="group flex flex-col items-center">
                        <div class="w-full bg-[#161b22] p-8 rounded-2xl border border-slate-800 mb-6 h-52 flex flex-col items-center justify-center transition-all duration-300 group-hover:border-blue-500/50 group-hover:bg-[#1c212a] group-hover:shadow-[0_0_20px_rgba(37,99,235,0.1)]">
                            <div class="bg-blue-600/10 w-16 h-16 rounded-xl flex items-center justify-center mb-4 ring-1 ring-blue-500/30 group-hover:ring-blue-500/60 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search w-8 h-8 text-blue-500">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <path d="m21 21-4.3-4.3"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-white mb-2 text-center">System Analysis</h3>
                        </div>
                        <p class="text-slate-400 text-sm text-center leading-relaxed px-2">Deterministic system-wide analysis</p>
                    </div>

                    <div class="group flex flex-col items-center">
                        <div class="w-full bg-[#161b22] p-8 rounded-2xl border border-slate-800 mb-6 h-52 flex flex-col items-center justify-center transition-all duration-300 group-hover:border-blue-500/50 group-hover:bg-[#1c212a] group-hover:shadow-[0_0_20px_rgba(37,99,235,0.1)]">
                            <div class="bg-blue-600/10 w-16 h-16 rounded-xl flex items-center justify-center mb-4 ring-1 ring-blue-500/30 group-hover:ring-blue-500/60 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-network w-8 h-8 text-blue-500">
                                    <rect x="16" y="16" width="6" height="6" rx="1"></rect>
                                    <rect x="2" y="16" width="6" height="6" rx="1"></rect>
                                    <rect x="9" y="2" width="6" height="6" rx="1"></rect>
                                    <path d="M5 16v-3a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3"></path>
                                    <path d="M12 12V8"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-white mb-2 text-center">Knowledge Graph</h3>
                        </div>
                        <p class="text-slate-400 text-sm text-center leading-relaxed px-2">Construction of relationship mapping</p>
                    </div>

                    <div class="group flex flex-col items-center">
                        <div class="w-full bg-[#161b22] p-8 rounded-2xl border border-slate-800 mb-6 h-52 flex flex-col items-center justify-center transition-all duration-300 group-hover:border-blue-500/50 group-hover:bg-[#1c212a] group-hover:shadow-[0_0_20px_rgba(37,99,235,0.1)]">
                            <div class="bg-blue-600/10 w-16 h-16 rounded-xl flex items-center justify-center mb-4 ring-1 ring-blue-500/30 group-hover:ring-blue-500/60 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text w-8 h-8 text-blue-500">
                                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
                                    <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                                    <path d="M10 9H8"></path>
                                    <path d="M16 13H8"></path>
                                    <path d="M16 17H8"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-white mb-2 text-center">Documentation</h3>
                        </div>
                        <p class="text-slate-400 text-sm text-center leading-relaxed px-2">Auto-generation of diagrams and documents</p>
                    </div>

                    <div class="group flex flex-col items-center">
                        <div class="w-full bg-[#161b22] p-8 rounded-2xl border border-slate-800 mb-6 h-52 flex flex-col items-center justify-center transition-all duration-300 group-hover:border-blue-500/50 group-hover:bg-[#1c212a] group-hover:shadow-[0_0_20px_rgba(37,99,235,0.1)]">
                            <div class="bg-blue-600/10 w-16 h-16 rounded-xl flex items-center justify-center mb-4 ring-1 ring-blue-500/30 group-hover:ring-blue-500/60 transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-message-square w-8 h-8 text-blue-500">
                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-white mb-2 text-center">Query Interface</h3>
                        </div>
                        <p class="text-slate-400 text-sm text-center leading-relaxed px-2">Secure natural language search</p>
                    </div>
                </div>

                <div class="bg-primary rounded-3xl p-8 lg:p-12 border border-slate-800 shadow-2xl overflow-hidden">
                    <h3 class="text-3xl lg:text-4xl mb-10 text-center font-bold tracking-tight text-white">Atlas Architecture</h3>
                    <div class="relative">
                        <div class="absolute inset-0 bg-blue-500/5 blur-3xl rounded-full transform scale-75"></div>
                        <img src="{{ asset('website/assets/images/atlas_architecture.webp') }}" alt="Atlas platform interface showing automated documentation and application analysis for mainframe systems" class="relative w-full rounded-xl border border-slate-700/50">
                    </div>
                </div>
            </div>
        </section>

        {{-- <section class="py-20 lg:py-24 px-4 bg-blue-600 text-white">
            <div class="max-w-5xl mx-auto text-center">
                <h2 class="text-4xl lg:text-6xl mb-6 tracking-tight">Know Before You Go.</h2>
                <p class="text-xl lg:text-2xl mb-10 text-blue-100 max-w-3xl mx-auto leading-relaxed">Gain a better understanding of your complete mainframe application portfolio. Understand the impact of change, before you modernize.</p><a href="#demo" class="inline-flex items-center gap-2 bg-white text-blue-600 px-8 py-4 rounded-md hover:bg-blue-50 transition-colors font-medium text-lg">Schedule a Demo<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-5 h-5">
                        <path d="M5 12h14"></path>
                        <path d="m12 5 7 7-7 7"></path>
                    </svg></a>
            </div>
        </section> --}}
        <section class="py-8 text-white border-t border-slate-800/50">
            <div class="site-container">
                <div class="max-w-3xl mx-auto text-center space-y-8">
                    <h2 class="text-3xl lg:text-4xl font-bold">
                        Know Before You Go.
                    </h2>
                    <p class="text-base text-slate-400 leading-relaxed">
                        Gain a better understanding of your complete mainframe application portfolio. </br>
                        Understand the impact of change, before you modernize.
                    </p>
                    <div class="max-w-lg mx-auto mt-14">
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                            <a href="{{ route('contact') }}" class="px-14 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-base font-semibold">Contact Us</a>
                            {{-- <div id="openModalBtn2" class="px-8 py-4 border border-blue-400/50 hover:bg-blue-950/30 rounded-md text-base font-semibold cursor-pointer">Watch Demo</div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- <section class="py-20 lg:py-28 px-4 bg-slate-900">
            <div class="max-w-7xl mx-auto">
                <h2 class="text-4xl lg:text-5xl mb-20 text-center tracking-tight text-white">Why Choose Atlas?</h2>
                <div class="space-y-24 lg:space-y-32">
                    <div class="flex flex-col lg:flex-row gap-12 lg:gap-16 items-center">
                        <div class="flex-1">
                            <h3 class="text-2xl lg:text-3xl mb-6 tracking-tight text-white">Living Knowledge Graph</h3>
                            <p class="text-slate-300 leading-relaxed text-lg">A persistent, editable system-wide model capturing relationships between programs, data structures, jobs, interfaces, and business logic. Atlas builds a comprehensive knowledge graph that provides deep insights into your mainframe ecosystem.</p>
                        </div>
                        <div class="flex-1 w-full">
                            <div class="relative rounded-xl overflow-hidden shadow-2xl aspect-video"><img src="https://images.unsplash.com/photo-1762279389083-abf71f22d338?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxuZXR3b3JrJTIwZ3JhcGglMjB0ZWNobm9sb2d5JTIwYmx1ZXxlbnwxfHx8fDE3NzM3NjA4ODB8MA&amp;ixlib=rb-4.1.0&amp;q=80&amp;w=1080" alt="Network knowledge graph visualization" class="w-full h-full object-cover"></div>
                        </div>
                    </div>
                    <div class="flex flex-col lg:flex-row-reverse gap-12 lg:gap-16 items-center">
                        <div class="flex-1">
                            <h3 class="text-2xl lg:text-3xl mb-6 tracking-tight text-white">High-Level Diagrams (HLDs)</h3>
                            <p class="text-slate-300 leading-relaxed text-lg">Automatically generated architecture diagrams reflecting real system dependencies and execution flows. Atlas creates visual representations that make complex mainframe architectures easy to understand and document.</p>
                        </div>
                        <div class="flex-1 w-full">
                            <div class="relative rounded-xl overflow-hidden shadow-2xl aspect-video"><img src="https://images.unsplash.com/photo-1721132537184-5494c01ed87f?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxhcmNoaXRlY3R1cmUlMjBkaWFncmFtJTIwYmx1ZXByaW50fGVufDF8fHx8MTc3Mzc2MDg4MHww&amp;ixlib=rb-4.1.0&amp;q=80&amp;w=1080" alt="Architecture diagram blueprint" class="w-full h-full object-cover"></div>
                        </div>
                    </div>
                    <div class="flex flex-col lg:flex-row gap-12 lg:gap-16 items-center">
                        <div class="flex-1">
                            <h3 class="text-2xl lg:text-3xl mb-6 tracking-tight text-white">Business Requirements Documentation (BRDs)</h3>
                            <p class="text-slate-300 leading-relaxed text-lg">Structured documentation derived directly from system logic and operational behavior. Transform complex mainframe code into clear, business-readable documentation that stakeholders can understand.</p>
                        </div>
                        <div class="flex-1 w-full">
                            <div class="relative rounded-xl overflow-hidden shadow-2xl aspect-video"><img src="https://images.unsplash.com/photo-1659353684739-29d7c661450b?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxidXNpbmVzcyUyMGRvY3VtZW50cyUyMGRhdGF8ZW58MXx8fHwxNzczNzYwODgxfDA&amp;ixlib=rb-4.1.0&amp;q=80&amp;w=1080" alt="Business documentation and data" class="w-full h-full object-cover"></div>
                        </div>
                    </div>
                    <div class="flex flex-col lg:flex-row-reverse gap-12 lg:gap-16 items-center">
                        <div class="flex-1">
                            <h3 class="text-2xl lg:text-3xl mb-6 tracking-tight text-white">Dependency &amp; Impact Analysis</h3>
                            <p class="text-slate-300 leading-relaxed text-lg">Trace upstream and downstream effects of any change across applications, databases, and interfaces. Understand the full impact of modifications before making them, reducing risk and improving planning.</p>
                        </div>
                        <div class="flex-1 w-full">
                            <div class="relative rounded-xl overflow-hidden shadow-2xl aspect-video"><img src="https://images.unsplash.com/photo-1676837340430-188554bf61a6?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxkZXBlbmRlbmN5JTIwdHJlZSUyMHZpc3VhbGl6YXRpb258ZW58MXx8fHwxNzczNzYwODgxfDA&amp;ixlib=rb-4.1.0&amp;q=80&amp;w=1080" alt="Dependency tree visualization" class="w-full h-full object-cover"></div>
                        </div>
                    </div>
                    <div class="flex flex-col lg:flex-row gap-12 lg:gap-16 items-center">
                        <div class="flex-1">
                            <h3 class="text-2xl lg:text-3xl mb-6 tracking-tight text-white">AI-SME Natural Language Interface</h3>
                            <p class="text-slate-300 leading-relaxed text-lg">Query the knowledge graph in plain language using an AI assistant grounded in deterministic system context. Ask questions about your mainframe systems and get accurate, contextual answers instantly.</p>
                        </div>
                        <div class="flex-1 w-full">
                            <div class="relative rounded-xl overflow-hidden shadow-2xl aspect-video"><img src="https://images.unsplash.com/photo-1757310998437-b2e8a7bd2e97?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxBSSUyMGFzc2lzdGFudCUyMGludGVyZmFjZXxlbnwxfHx8fDE3NzM3MTQ3OTl8MA&amp;ixlib=rb-4.1.0&amp;q=80&amp;w=1080" alt="AI assistant interface" class="w-full h-full object-cover"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}

        <section class="py-20">
            <div class="site-container">
                <div class="max-w-6xl mx-auto space-y-16">
                    <h2 class="text-3xl lg:text-4xl text-center font-bold">
                        Why Choose Atlas?
                    </h2>
                    <div class="grid lg:grid-cols-2 gap-12 items-center">
                        <div class="space-y-4">
                            <h3 class="text-2xl lg:text-2xl">
                                Living Knowledge Graph
                            </h3>
                            <p class="text-base text-slate-400 leading-relaxed">
                                A persistent, editable system-wide model capturing relationships between programs, data structures, jobs, interfaces, and business logic. Atlas builds a comprehensive knowledge graph that provides deep insights into your mainframe ecosystem.
                            </p>
                        </div>
                        {{-- <div class="bg-gradient-to-br from-blue-100 to-purple-100 rounded-xl h-64 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-binary size-24 text-blue-600/40 stroke-[1.5]">
                                <rect x="14" y="14" width="4" height="6" rx="2"></rect>
                                <rect x="6" y="4" width="4" height="6" rx="2"></rect>
                                <path d="M6 20h4"></path>
                                <path d="M14 10h4"></path>
                                <path d="M6 14h2v6"></path>
                                <path d="M14 4h2v6"></path>
                            </svg>
                        </div> --}}
                        <div class="rounded-xl h-64 overflow-hidden flex items-center justify-center">
                            <img src="{{ asset('website/assets/images/Living_Knowledge_Graph.webp') }}" alt="Living knowledge graph view from Atlas">
                        </div>
                    </div>
                    <div class="grid lg:grid-cols-2 gap-12 items-center">
                        {{-- <div class="bg-gradient-to-br from-blue-100 to-blue-200 rounded-xl h-64 flex items-center justify-center lg:order-first">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-code size-24 text-blue-600/40 stroke-[1.5]">
                                <path d="M10 12.5 8 15l2 2.5"></path>
                                <path d="m14 12.5 2 2.5-2 2.5"></path>
                                <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                                <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7z"></path>
                            </svg>
                        </div> --}}
                        <div class="rounded-xl h-64 overflow-hidden flex items-center justify-center">
                            <img src="{{ asset('website/assets/images/High-Level_Diagrams_(HLDs).webp') }}" alt="Atlas high-level diagrams (HLDs) output">
                        </div>
                        <div class="space-y-4">
                            <h3 class="text-2xl lg:text-2xl">
                                High-Level Diagrams (HLDs)
                            </h3>
                            <p class="text-base text-slate-400 leading-relaxed">
                                Automatically generated architecture diagrams reflecting real system dependencies and execution flows. Atlas creates visual representations that make complex mainframe architectures easy to understand and document.
                            </p>
                        </div>
                    </div>
                    <div class="grid lg:grid-cols-2 gap-12 items-center">
                        <div class="space-y-4">
                            <h3 class="text-2xl lg:text-2xl">
                                Business Requirements Documentation (BRDs)
                            </h3>
                            <p class="text-base text-slate-400 leading-relaxed">
                                Structured documentation derived directly from system logic and operational behavior. Transform complex mainframe code into clear, business-readable documentation that stakeholders can understand.
                            </p>
                        </div>
                        {{-- <div class="bg-gradient-to-br from-blue-100 to-blue-200 rounded-xl h-64 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-gauge size-24 text-blue-600/40 stroke-[1.5]">
                                <path d="m12 14 4-4"></path>
                                <path d="M3.34 19a10 10 0 1 1 17.32 0"></path>
                            </svg>
                        </div> --}}
                        <div class="rounded-xl h-64 overflow-hidden flex items-center justify-center">
                            <img src="{{ asset('website/assets/images/Business_Requirements_Documentation_(BRDs).webp') }}" alt="Atlas business requirements documentation (BRDs) output">
                        </div>
                    </div>
                    <div class="grid lg:grid-cols-2 gap-12 items-center">
                        {{-- <div class="bg-gradient-to-br from-blue-100 to-blue-200 rounded-xl h-64 flex items-center justify-center lg:order-first">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-server size-24 text-blue-600/40 stroke-[1.5]">
                                <rect width="20" height="8" x="2" y="2" rx="2" ry="2"></rect>
                                <rect width="20" height="8" x="2" y="14" rx="2" ry="2"></rect>
                                <line x1="6" x2="6.01" y1="6" y2="6"></line>
                                <line x1="6" x2="6.01" y1="18" y2="18"></line>
                            </svg>
                        </div> --}}
                        <div class="rounded-xl h-64 overflow-hidden flex items-center justify-center">
                            <img src="{{ asset('website/assets/images/Dependency_&_Impact_Analysis.webp') }}" alt="Atlas dependency and impact analysis output">
                        </div>
                        <div class="space-y-4">
                            <h3 class="text-2xl lg:text-2xl">
                                Dependency &amp; Impact Analysis
                            </h3>
                            <p class="text-base text-slate-400 leading-relaxed">
                                Trace upstream and downstream effects of any change across applications, databases, and interfaces. Understand the full impact of modifications before making them, reducing risk and improving planning.
                            </p>
                        </div>
                    </div>
                    <div class="grid lg:grid-cols-2 gap-12 items-center">
                        <div class="space-y-4">
                            <h3 class="text-2xl lg:text-2xl">
                                AI-SME Natural Language Interface
                            </h3>
                            <p class="text-base text-slate-400 leading-relaxed">
                                Query the knowledge graph in plain language using an AI assistant grounded in deterministic system context. Ask questions about your mainframe systems and get accurate, contextual answers instantly.
                            </p>
                        </div>
                        {{-- <div class="bg-gradient-to-br from-blue-100 to-blue-200 rounded-xl h-64 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-building2 lucide-building-2 size-24 text-blue-600/40 stroke-[1.5]">
                                <path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"></path>
                                <path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"></path>
                                <path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"></path>
                                <path d="M10 6h4"></path>
                                <path d="M10 10h4"></path>
                                <path d="M10 14h4"></path>
                                <path d="M10 18h4"></path>
                            </svg>
                        </div> --}}
                        <div class="rounded-xl h-64 overflow-hidden flex items-center justify-center">
                            <img src="{{ asset('website/assets/images/AI-SME_Natural_Language_Interface.webp') }}" alt="Atlas AI-SME natural language interface">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- <section class="py-20 lg:py-28 px-4 bg-slate-50">
            <div class="max-w-5xl mx-auto">
                <div class="bg-white p-10 lg:p-16 rounded-lg border border-slate-200 shadow-sm"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-quote w-12 h-12 text-blue-600 mb-6">
                        <path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>
                        <path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>
                    </svg>
                    <blockquote class="text-2xl lg:text-3xl text-slate-900 mb-8 leading-relaxed">"Atlas gives enterprises a clear, comprehensive view of their mainframe landscape before transformation begins. It's the intelligent system analysis that makes strategic, risk-aware modernization possible."</blockquote>
                    <div class="flex items-center gap-4">
                        <div>
                            <div class="text-lg text-slate-900">Steven Dickens</div>
                            <div class="text-slate-600">CEO and Principal Analyst | HyperFRAME Research</div>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}

        <section class="py-20">
            <div class="site-container">
                <div class="max-w-4xl mx-auto">
                    <div class="glass-card rounded-2xl p-12 border border-violet-500/20">
                        {{-- <div class="bg-white rounded-2xl p-12 shadow-sm border border-gray-200"> --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-quote size-12 text-primary mb-6 opacity-20">
                            <path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>
                            <path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>
                        </svg>
                        <blockquote class="text-2xl lg:text-3xl leading-relaxed mb-8">
                            "Atlas gives enterprises a clear, comprehensive view of their mainframe landscape before transformation begins. It's the intelligent system analysis that makes strategic, risk-aware modernization possible."
                        </blockquote>
                        <div class="border-t border-gray-200 pt-6">
                            {{-- <div class="flex items-center gap-4">
                                <img src="{{asset('website/assets/team/JohnWinquistWS.webp')}}" alt="Jason Bloomberg" class="w-16 h-16 rounded-full border-2 border-primary/30 object-cover shadow-lg">

                                <p class="text-lg text-slate-400 leading-snug">
                                    <span class="font-semibold text-white block">Jason Bloomberg</span>
                                    Managing Partner and Analyst, Intellyx
                                </p>
                            </div> --}}
                            <p class="text-lg text-slate-400">
                                <span class="font-semibold">Steven Dickens</span>, CEO and Principal Analyst | HyperFRAME Research
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- <section class="py-20 lg:py-28 px-4 bg-slate-50">
            <div class="max-w-7xl mx-auto">
                <div class="bg-slate-950 p-8 lg:p-16 rounded-lg mb-20">
                    <h2 class="text-3xl lg:text-4xl mb-16 text-center tracking-tight text-white">The Modernization Journey with Atlas</h2>
                    <div class="relative max-w-6xl mx-auto">
                        <div class="hidden md:block absolute top-[80px] left-[12%] right-[12%] h-[2px] bg-slate-700"></div>
                        <div class="grid grid-cols-2 md:grid-cols-5 gap-6 lg:gap-8 relative">
                            <div class="text-center group">
                                <div class="bg-slate-900 rounded-2xl p-6 lg:p-8 border border-slate-700 mb-4 transition-all duration-300 hover:border-blue-500 hover:shadow-lg hover:shadow-blue-500/20 relative">
                                    <div class="w-16 h-16 bg-slate-800 text-blue-400 rounded-xl flex items-center justify-center mx-auto mb-6 border border-slate-700 group-hover:border-blue-500 group-hover:bg-blue-500/10 transition-all duration-300"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search w-8 h-8">
                                            <circle cx="11" cy="11" r="8"></circle>
                                            <path d="m21 21-4.3-4.3"></path>
                                        </svg></div>
                                    <h4 class="text-lg text-white whitespace-pre-line leading-tight mb-3">Discovery</h4>
                                    <p class="text-slate-500 text-sm mb-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 min-h-[40px]">Hover to learn more</p>
                                    <div class="absolute left-1/2 -translate-x-1/2 top-full mt-2 bg-slate-800 border border-slate-700 rounded-lg p-4 w-64 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-10 shadow-xl">
                                        <p class="text-slate-300 text-sm">Comprehensive analysis of mainframe systems and dependencies</p>
                                    </div>
                                </div>
                                <div class="inline-block px-4 py-1.5 rounded-full text-sm border bg-blue-500/10 border-blue-500 text-blue-400">Atlas</div>
                            </div>
                            <div class="text-center group">
                                <div class="bg-slate-900 rounded-2xl p-6 lg:p-8 border border-slate-700 mb-4 transition-all duration-300 hover:border-blue-500 hover:shadow-lg hover:shadow-blue-500/20 relative">
                                    <div class="w-16 h-16 bg-slate-800 text-blue-400 rounded-xl flex items-center justify-center mx-auto mb-6 border border-slate-700 group-hover:border-blue-500 group-hover:bg-blue-500/10 transition-all duration-300"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text w-8 h-8">
                                            <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
                                            <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                                            <path d="M10 9H8"></path>
                                            <path d="M16 13H8"></path>
                                            <path d="M16 17H8"></path>
                                        </svg></div>
                                    <h4 class="text-lg text-white whitespace-pre-line leading-tight mb-3">Planning</h4>
                                    <p class="text-slate-500 text-sm mb-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 min-h-[40px]">Hover to learn more</p>
                                    <div class="absolute left-1/2 -translate-x-1/2 top-full mt-2 bg-slate-800 border border-slate-700 rounded-lg p-4 w-64 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-10 shadow-xl">
                                        <p class="text-slate-300 text-sm">Strategic modernization roadmap based on system intelligence</p>
                                    </div>
                                </div>
                                <div class="inline-block px-4 py-1.5 rounded-full text-sm border bg-blue-500/10 border-blue-500 text-blue-400">Atlas</div>
                            </div>
                            <div class="text-center group">
                                <div class="bg-slate-900 rounded-2xl p-6 lg:p-8 border border-slate-700 mb-4 transition-all duration-300 hover:border-blue-500 hover:shadow-lg hover:shadow-blue-500/20 relative">
                                    <div class="w-16 h-16 bg-slate-800 text-blue-400 rounded-xl flex items-center justify-center mx-auto mb-6 border border-slate-700 group-hover:border-blue-500 group-hover:bg-blue-500/10 transition-all duration-300"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-code w-8 h-8">
                                            <polyline points="16 18 22 12 16 6"></polyline>
                                            <polyline points="8 6 2 12 8 18"></polyline>
                                        </svg></div>
                                    <h4 class="text-lg text-white whitespace-pre-line leading-tight mb-3">Deterministic
                                        Transformation</h4>
                                    <p class="text-slate-500 text-sm mb-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 min-h-[40px]">Hover to learn more</p>
                                    <div class="absolute left-1/2 -translate-x-1/2 top-full mt-2 bg-slate-800 border border-slate-700 rounded-lg p-4 w-64 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-10 shadow-xl">
                                        <p class="text-slate-300 text-sm">Automated conversion with functional precision</p>
                                    </div>
                                </div>
                                <div class="inline-block px-4 py-1.5 rounded-full text-sm border bg-slate-800 border-slate-600 text-slate-400">CodeNavigator</div>
                            </div>
                            <div class="text-center group">
                                <div class="bg-slate-900 rounded-2xl p-6 lg:p-8 border border-slate-700 mb-4 transition-all duration-300 hover:border-blue-500 hover:shadow-lg hover:shadow-blue-500/20 relative">
                                    <div class="w-16 h-16 bg-slate-800 text-blue-400 rounded-xl flex items-center justify-center mx-auto mb-6 border border-slate-700 group-hover:border-blue-500 group-hover:bg-blue-500/10 transition-all duration-300"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield w-8 h-8">
                                            <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                                        </svg></div>
                                    <h4 class="text-lg text-white whitespace-pre-line leading-tight mb-3">Test &amp; Validate</h4>
                                    <p class="text-slate-500 text-sm mb-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 min-h-[40px]">Hover to learn more</p>
                                    <div class="absolute left-1/2 -translate-x-1/2 top-full mt-2 bg-slate-800 border border-slate-700 rounded-lg p-4 w-64 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-10 shadow-xl">
                                        <p class="text-slate-300 text-sm">Comprehensive testing and validation of transformed code</p>
                                    </div>
                                </div>
                                <div class="inline-block px-4 py-1.5 rounded-full text-sm border bg-slate-800 border-slate-600 text-slate-400">CodeNavigator</div>
                            </div>
                            <div class="text-center group">
                                <div class="bg-slate-900 rounded-2xl p-6 lg:p-8 border border-slate-700 mb-4 transition-all duration-300 hover:border-blue-500 hover:shadow-lg hover:shadow-blue-500/20 relative">
                                    <div class="w-16 h-16 bg-slate-800 text-blue-400 rounded-xl flex items-center justify-center mx-auto mb-6 border border-slate-700 group-hover:border-blue-500 group-hover:bg-blue-500/10 transition-all duration-300"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-flame w-8 h-8">
                                            <path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"></path>
                                        </svg></div>
                                    <h4 class="text-lg text-white whitespace-pre-line leading-tight mb-3">Deploy</h4>
                                    <p class="text-slate-500 text-sm mb-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 min-h-[40px]">Hover to learn more</p>
                                    <div class="absolute left-1/2 -translate-x-1/2 top-full mt-2 bg-slate-800 border border-slate-700 rounded-lg p-4 w-64 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-10 shadow-xl">
                                        <p class="text-slate-300 text-sm">Production deployment with confidence</p>
                                    </div>
                                </div>
                                <div class="inline-block px-4 py-1.5 rounded-full text-sm border bg-slate-800 border-slate-600 text-slate-400">CodeNavigator</div>
                            </div>
                        </div>
                    </div>
                </div>
                <h2 class="text-4xl lg:text-5xl mb-8 text-center tracking-tight">CloudFrame &amp; Atlas—Better Together</h2>
                <div class="max-w-4xl mx-auto">
                    <p class="text-lg lg:text-xl text-slate-600 leading-relaxed text-center">Atlas serves as the intelligence layer that delivers deep, system-wide understanding, while CodeNavigator is the deterministic transformation engine that executes modernization with functional precision. Organizations can deploy Atlas independently to gain clarity, reduce risk, and build a validated modernization roadmap using full-system context. When combined with CodeNavigator, Atlas extends that insight into controlled, end-to-end execution—enabling a complete, deterministic modernization process grounded in accuracy, scale, and confidence.</p>
                </div>
            </div>
        </section> --}}

        <section class="py-20 border-t border-slate-800/50">
            <div class="site-container">
                <div class="max-w-6xl mx-auto">
                    <div class="text-center mb-16 space-y-3">
                        <h2 class="text-3xl lg:text-4xl font-bold tracking-tight">
                            The Modernization Journey with Atlas
                        </h2>
                        {{-- <p class="text-base text-slate-400">
                            A proven path from legacy COBOL to production-ready Java
                        </p> --}}
                    </div>

                    <div class="relative mb-24">
                        <div class="absolute top-16 left-0 right-0 h-[1px] bg-gradient-to-r from-transparent via-blue-500/40 to-transparent hidden lg:block" style="width: calc(100% - 8rem); left: 4rem"></div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-6">

                            <div class="relative flex flex-col items-center text-center group cursor-pointer">
                                {{-- <div class="absolute -top-3 -left-3 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold z-10 shadow-lg">1</div> --}}
                                <div class="w-32 h-32 bg-slate-900 border border-slate-800 rounded-2xl flex items-center justify-center mb-6 shadow-xl group-hover:border-blue-500/50 transition-all duration-300 relative z-10">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <path d="m21 21-4.3-4.3"></path>
                                        <path d="M11 8v6"></path>
                                        <path d="M8 11h6"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold mb-3">Discovery</h3>
                                <p class="text-sm text-slate-500 mb-4">Hover to learn more</p>
                                <div class="inline-flex items-center gap-1.5 bg-blue-900/20 border border-blue-800/50 px-3 py-1 rounded-full mt-auto">
                                    <div class="w-1.5 h-1.5 bg-blue-500 rounded-full"></div>
                                    <span class="text-xs font-semibold text-blue-300">Atlas</span>
                                </div>
                                <div class="absolute inset-0 bg-[#0f172a] border border-blue-500/50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 p-5 flex flex-col shadow-2xl z-20 overflow-y-auto">
                                    <h3 class="text-sm font-bold text-white mb-3 uppercase tracking-wider text-center">Discovery</h3>
                                    <p class="text-[11px] text-slate-300 leading-relaxed pr-1">
                                        Atlas scans your application assets: CICS UI maps & artifacts, COBOL programs, JCL scripts and copy books, batch jobs and metadata are processed by an agentic agent, leveraging deterministic methods to generate a hyper accurate knowledge graph.
                                    </p>
                                </div>
                            </div>

                            <div class="relative flex flex-col items-center text-center group cursor-pointer">
                                {{-- <div class="absolute -top-3 -left-3 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold z-10 shadow-lg">2</div> --}}
                                <div class="w-32 h-32 bg-slate-900 border border-slate-800 rounded-2xl flex items-center justify-center mb-6 shadow-xl group-hover:border-blue-500/50 transition-all duration-300 relative z-10">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"></path>
                                        <path d="M10 10h4"></path>
                                        <path d="M10 14h4"></path>
                                        <path d="M10 18h4"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold mb-3">Planning</h3>
                                <p class="text-sm text-slate-500 mb-4">Hover to learn more</p>
                                <div class="inline-flex items-center gap-1.5 bg-blue-900/20 border border-blue-800/50 px-3 py-1 rounded-full mt-auto">
                                    <div class="w-1.5 h-1.5 bg-blue-500 rounded-full"></div>
                                    <span class="text-xs font-semibold text-blue-300">Atlas</span>
                                </div>
                                <div class="absolute inset-0 bg-[#0f172a] border border-blue-500/50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 p-5 flex flex-col shadow-2xl z-20 overflow-y-auto">
                                    <h3 class="text-sm font-bold text-white mb-3 uppercase tracking-wider text-center">Planning</h3>
                                    <p class="text-[11px] text-slate-300 leading-relaxed pr-1">
                                        GenAI is leveraged to create detailed HLDs and BRDs from the knowledge graph, providing overviews and insights into your existing applications. The CloudFrame AI SME provides semantic search across the entire knowledge graph, answering the questions your team needs to properly plan and execute your modernization goals.
                                    </p>
                                </div>
                            </div>

                            <div class="relative flex flex-col items-center text-center group cursor-pointer">
                                {{-- <div class="absolute -top-3 -left-3 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold z-10 shadow-lg">3</div> --}}
                                <div class="w-32 h-32 bg-slate-900 border border-slate-800 rounded-2xl flex items-center justify-center mb-6 shadow-xl group-hover:border-blue-500/50 transition-all duration-300 relative z-10">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m18 16 4-4-4-4"></path>
                                        <path d="m6 8-4 4 4 4"></path>
                                        <path d="m14.5 4-5 16"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold mb-3">Deterministic Transformation</h3>
                                <p class="text-sm text-slate-500 mb-4">Hover to learn more</p>
                                <div class="inline-flex items-center gap-1.5 bg-blue-900/20 border border-blue-800/50 px-3 py-1 rounded-full mt-auto">
                                    <div class="w-1.5 h-1.5 bg-blue-500 rounded-full"></div>
                                    <span class="text-xs font-semibold text-blue-300">CodeNavigator</span>
                                </div>
                                <div class="absolute inset-0 bg-[#0f172a] border border-blue-500/50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 p-5 flex flex-col shadow-2xl z-20 overflow-y-auto">
                                    <h3 class="text-sm font-bold text-white mb-3 uppercase tracking-wider text-center">Transformation</h3>
                                    <p class="text-[11px] text-slate-300 leading-relaxed pr-1">
                                        CodeNavigator's deterministic models automatically transform COBOL to 100% functionally equivalent, numerically precise, performant, 12-factor style Java at a pace of millions of lines per day.
                                    </p>
                                </div>
                            </div>

                            <div class="relative flex flex-col items-center text-center group cursor-pointer">
                                {{-- <div class="absolute -top-3 -left-3 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold z-10 shadow-lg">4</div> --}}
                                <div class="w-32 h-32 bg-slate-900 border border-slate-800 rounded-2xl flex items-center justify-center mb-6 shadow-xl group-hover:border-blue-500/50 transition-all duration-300 relative z-10">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                                        <path d="m9 12 2 2 4-4"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold mb-3">Test & Validate</h3>
                                <p class="text-sm text-slate-500 mb-4">Hover to learn more</p>
                                <div class="inline-flex items-center gap-1.5 bg-blue-900/20 border border-blue-800/50 px-3 py-1 rounded-full mt-auto">
                                    <div class="w-1.5 h-1.5 bg-blue-500 rounded-full"></div>
                                    <span class="text-xs font-semibold text-blue-300">CodeNavigator</span>
                                </div>
                                <div class="absolute inset-0 bg-[#0f172a] border border-blue-500/50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 p-5 flex flex-col shadow-2xl z-20 overflow-y-auto">
                                    <h3 class="text-sm font-bold text-white mb-3 uppercase tracking-wider text-center">Test & Validate</h3>
                                    <p class="text-[11px] text-slate-300 leading-relaxed pr-1">
                                        Because CodeNavigator's code output is automatically functionally equivalent, testing and validation is greatly accelerated, especially compared to hallucination prone GenAI-based solutions. Discover you need a code change during testing? Not a problem, you can retransform in minutes, not weeks, maintaining your project deadlines.
                                    </p>
                                </div>
                            </div>

                            <div class="relative flex flex-col items-center text-center group cursor-pointer">
                                {{-- <div class="absolute -top-3 -left-3 w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center text-xs font-bold z-10 shadow-lg">5</div> --}}
                                <div class="w-32 h-32 bg-slate-900 border border-slate-800 rounded-2xl flex items-center justify-center mb-6 shadow-xl group-hover:border-blue-500/50 transition-all duration-300 relative z-10">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 13V2"></path>
                                        <path d="m17 8-5 5-5-5"></path>
                                        <path d="M20 17.5c0 2.48-2.09 4.5-4.68 4.5H8.72C6.17 22 4 19.88 4 17.25c0-2.41 1.83-4.39 4.17-4.69C9.11 9.69 11.79 8 15 8c3.86 0 7 3.13 7 7 0 .17-.01.33-.02.5"></path>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold mb-3">Deploy</h3>
                                <p class="text-sm text-slate-500 mb-4">Hover to learn more</p>
                                <div class="inline-flex items-center gap-1.5 bg-blue-900/20 border border-blue-800/50 px-3 py-1 rounded-full mt-auto">
                                    <div class="w-1.5 h-1.5 bg-blue-500 rounded-full"></div>
                                    <span class="text-xs font-semibold text-blue-300">CodeNavigator</span>
                                </div>
                                <div class="absolute inset-0 bg-[#0f172a] border border-blue-500/50 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 p-5 flex flex-col shadow-2xl z-20 overflow-y-auto">
                                    <h3 class="text-sm font-bold text-white mb-3 uppercase tracking-wider text-center">Deploy</h3>
                                    <p class="text-[11px] text-slate-300 leading-relaxed pr-1">
                                        With the support of CloudFrame to understand, transform, and test your transformed code, customers routinely see modernization at rates of 2,000 to 3,000 LOC deployed per developer per day, compared to industry standard 150-350 LOC deployed per developer per day.
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                    <h2 class="text-3xl lg:text-4xl font-bold text-center mb-8">
                        CloudFrame &amp; Atlas—Better Together
                    </h2>
                    <div class="text-base text-slate-400 text-justify max-w-4xl mx-auto leading-relaxed">
                        <p>
                            Atlas serves as the intelligence layer that delivers deep, system-wide understanding, while CodeNavigator is the deterministic transformation engine that executes modernization with functional precision. Organizations can deploy Atlas independently to gain clarity, reduce risk, and build a validated modernization roadmap using full-system context. When combined with CodeNavigator, Atlas extends that insight into controlled, end-to-end execution—enabling a complete, deterministic modernization process grounded in accuracy, scale, and confidence.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- <section class="py-20 lg:py-28 px-4 bg-white">
            <div class="max-w-7xl mx-auto">
                <h2 class="text-4xl lg:text-5xl mb-16 text-center tracking-tight">Resources</h2>
                <div class="grid md:grid-cols-3 gap-8"><a href="https://www.CloudFrame.com/website/assets/videos/Atlas%20Demo%20AI%20SME%201080p.mp4" target="_blank" rel="noopener noreferrer" class="bg-white rounded-lg overflow-hidden border border-slate-200 hover:border-blue-600/50 hover:shadow-lg transition-all group">
                        <div class="aspect-video bg-slate-100 flex items-center justify-center relative"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-video w-16 h-16 text-slate-300">
                                <path d="m16 13 5.223 3.482a.5.5 0 0 0 .777-.416V7.87a.5.5 0 0 0-.752-.432L16 10.5"></path>
                                <rect x="2" y="6" width="14" height="12" rx="2"></rect>
                            </svg>
                            <div class="absolute inset-0 bg-blue-600/0 group-hover:bg-blue-600/10 transition-colors flex items-center justify-center">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-lg"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-play w-8 h-8 text-blue-600 ml-1">
                                        <polygon points="6 3 20 12 6 21 6 3"></polygon>
                                    </svg></div>
                            </div>
                        </div>
                        <div class="p-6"><span class="text-xs text-blue-600 uppercase tracking-wider font-medium">Video</span>
                            <h3 class="text-xl mt-2 text-slate-900 group-hover:text-blue-600 transition-colors">Subject Matter Expert</h3>
                        </div>
                    </a><a href="https://www.CloudFrame.com/website/assets/videos/Atlas%20Demo%20BRD%201080P.mp4" target="_blank" rel="noopener noreferrer" class="bg-white rounded-lg overflow-hidden border border-slate-200 hover:border-blue-600/50 hover:shadow-lg transition-all group">
                        <div class="aspect-video bg-slate-100 flex items-center justify-center relative"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-video w-16 h-16 text-slate-300">
                                <path d="m16 13 5.223 3.482a.5.5 0 0 0 .777-.416V7.87a.5.5 0 0 0-.752-.432L16 10.5"></path>
                                <rect x="2" y="6" width="14" height="12" rx="2"></rect>
                            </svg>
                            <div class="absolute inset-0 bg-blue-600/0 group-hover:bg-blue-600/10 transition-colors flex items-center justify-center">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-lg"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-play w-8 h-8 text-blue-600 ml-1">
                                        <polygon points="6 3 20 12 6 21 6 3"></polygon>
                                    </svg></div>
                            </div>
                        </div>
                        <div class="p-6"><span class="text-xs text-blue-600 uppercase tracking-wider font-medium">Video</span>
                            <h3 class="text-xl mt-2 text-slate-900 group-hover:text-blue-600 transition-colors">Business Requirements Documentation</h3>
                        </div>
                    </a><a href="https://www.CloudFrame.com/website/assets/videos/ATLAS%20looping%20demo%201080p%201.mp4" target="_blank" rel="noopener noreferrer" class="bg-white rounded-lg overflow-hidden border border-slate-200 hover:border-blue-600/50 hover:shadow-lg transition-all group">
                        <div class="aspect-video bg-slate-100 flex items-center justify-center relative"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-video w-16 h-16 text-slate-300">
                                <path d="m16 13 5.223 3.482a.5.5 0 0 0 .777-.416V7.87a.5.5 0 0 0-.752-.432L16 10.5"></path>
                                <rect x="2" y="6" width="14" height="12" rx="2"></rect>
                            </svg>
                            <div class="absolute inset-0 bg-blue-600/0 group-hover:bg-blue-600/10 transition-colors flex items-center justify-center">
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity shadow-lg"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-play w-8 h-8 text-blue-600 ml-1">
                                        <polygon points="6 3 20 12 6 21 6 3"></polygon>
                                    </svg></div>
                            </div>
                        </div>
                        <div class="p-6"><span class="text-xs text-blue-600 uppercase tracking-wider font-medium">Video</span>
                            <h3 class="text-xl mt-2 text-slate-900 group-hover:text-blue-600 transition-colors">Uploading &amp; Analyzing Artifacts</h3>
                        </div>
                    </a></div>
            </div>
        </section> --}}

        <section class="py-20 border-t border-slate-800/50">
            <div class="site-container">
                <div class="max-w-6xl mx-auto">
                    <h2 class="text-3xl lg:text-4xl font-bold text-center mb-12">
                        Resources
                    </h2>
                    <div class="grid md:grid-cols-3 gap-6">
                        <article class="rounded-lg bg-slate-900/70 border border-slate-800/90 overflow-hidden interactive-card">
                            <div class="w-full aspect-video bg-slate-900/80 border-b border-slate-800/90 flex items-center justify-center cursor-pointer hover:bg-slate-900 transition-colors">
                                {{-- <div class="text-center space-y-3">
                                <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-br from-sky-400 to-emerald-400 flex items-center justify-center shadow-lg shadow-sky-500/30">
                                    <svg class="w-10 h-10 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-slate-200 font-semibold">AI SME Demo</p>
                                    <p class="text-xs text-slate-400">Click to play</p>
                                </div>
                            </div> --}}
                                <video controls loop muted>
                                    <source src="{{ asset('website/assets/videos/ATLAS looping demo 1080p 1.mp4') }}" type="video/mp4">
                                    Your browser does not support the video tag
                                </video>
                            </div>
                            <div class="p-5 space-y-2">
                                <h3 class="text-base font-semibold text-slate-50">Atlas Demo: Uploading &amp; Analyzing Artifacts</h3>
                                <div class="flex items-center gap-2 pt-2"><span class="inline-flex items-center rounded-full bg-slate-800/80 px-2 py-1 text-[10px] text-slate-300"> Video </span>
                                </div>
                            </div>
                        </article>

                        <article class="rounded-lg bg-slate-900/70 border border-slate-800/90 overflow-hidden interactive-card">
                            <div class="w-full aspect-video bg-slate-900/80 border-b border-slate-800/90 flex items-center justify-center cursor-pointer hover:bg-slate-900 transition-colors">
                                {{-- <div class="text-center space-y-3">
                                <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-br from-sky-400 to-emerald-400 flex items-center justify-center shadow-lg shadow-sky-500/30">
                                    <svg class="w-10 h-10 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-slate-200 font-semibold">AI SME Demo</p>
                                    <p class="text-xs text-slate-400">Click to play</p>
                                </div>
                            </div> --}}
                                <video controls loop muted>
                                    <source src="{{ asset('website/assets/videos/Atlas Demo BRD 1080P.mp4') }}" type="video/mp4">
                                    Your browser does not support the video tag
                                </video>
                            </div>
                            <div class="p-5 space-y-2">
                                <h3 class="text-base font-semibold text-slate-50">Atlas Demo: Business Requirements Documentation</h3>
                                <div class="flex items-center gap-2 pt-2"><span class="inline-flex items-center rounded-full bg-slate-800/80 px-2 py-1 text-[10px] text-slate-300"> Video </span>
                                </div>
                            </div>
                        </article>

                        <article class="rounded-lg bg-slate-900/70 border border-slate-800/90 overflow-hidden interactive-card">
                            <div class="w-full aspect-video bg-slate-900/80 border-b border-slate-800/90 flex items-center justify-center cursor-pointer hover:bg-slate-900 transition-colors">
                                {{-- <div class="text-center space-y-3">
                                <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-br from-sky-400 to-emerald-400 flex items-center justify-center shadow-lg shadow-sky-500/30">
                                    <svg class="w-10 h-10 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-slate-200 font-semibold">AI SME Demo</p>
                                    <p class="text-xs text-slate-400">Click to play</p>
                                </div>
                            </div> --}}
                                <video controls loop muted>
                                    <source src="{{ asset('website/assets/videos/Atlas Demo AI SME 1080p.mp4') }}" type="video/mp4">
                                    Your browser does not support the video tag
                                </video>
                            </div>
                            <div class="p-5 space-y-2">
                                <h3 class="text-base font-semibold text-slate-50">Atlas Demo: AI Subject Matter Expert</h3>
                                <div class="flex items-center gap-2 pt-2"><span class="inline-flex items-center rounded-full bg-slate-800/80 px-2 py-1 text-[10px] text-slate-300"> Video </span>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        {{-- <section class="relative py-20 lg:py-32 px-4 bg-slate-900 text-white overflow-hidden" id="demo">
            <div class="absolute inset-0 bg-gradient-to-br from-blue-900/30 via-slate-900 to-slate-900"></div>
            <div class="absolute inset-0 opacity-5"><img src="https://images.unsplash.com/photo-1506399558188-acca6f8cbf41?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtb2Rlcm4lMjBkYXRhJTIwY2VudGVyJTIwc2VydmVyc3xlbnwxfHx8fDE3NzM0MDU4MDV8MA&amp;ixlib=rb-4.1.0&amp;q=80&amp;w=1080&amp;utm_source=figma&amp;utm_medium=referral" alt="Data center background" class="w-full h-full object-cover"></div>
            <div class="relative max-w-5xl mx-auto text-center">
                <h2 class="text-4xl lg:text-6xl mb-6 tracking-tight">Accelerate Application Understanding with Atlas</h2>
                <p class="text-xl lg:text-2xl text-slate-300 mb-12 leading-relaxed max-w-3xl mx-auto">Ready to transform mainframe understanding through intelligent analysis? Discover how Atlas delivers the clarity and confidence you need to move your modernization plans forward.</p>
                <div class="flex flex-wrap justify-center gap-4"><a href="#demo" class="inline-flex items-center gap-2 bg-blue-600 text-white px-8 py-4 rounded-md hover:bg-blue-700 transition-colors font-medium text-lg">Schedule Demo<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-5 h-5">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg></a><a href="#contact" class="inline-flex items-center gap-2 border-2 border-slate-600 px-8 py-4 rounded-md hover:border-slate-500 hover:bg-slate-800/50 transition-colors font-medium text-lg"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail w-5 h-5">
                            <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                        </svg>Contact Sales</a></div>
            </div>
        </section> --}}

        <section class="py-20 text-white border-t border-slate-800/50">
            <div class="site-container">
                <div class="max-w-3xl mx-auto text-center space-y-8">
                    <h2 class="text-3xl lg:text-4xl font-bold">
                        Accelerate Application Understanding </br> with Atlas
                    </h2>
                    <p class="text-base text-slate-400 leading-relaxed">
                        Ready to transform mainframe understanding through intelligent analysis? Discover how Atlas delivers the clarity and confidence you need to move your modernization plans forward.
                    </p>
                    <div class="max-w-lg mx-auto mt-14">
                        <div class="grid sm:grid-cols-2 gap-8 text-center">
                            <a href="https://calendly.com/jonathan-morris-CloudFrame/30min" class="group flex justify-center items-center gap-2 px-8 py-4 bg-primary text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25">Schedule Demo
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                            <a href="{{ route('contact') }}" class="group flex justify-center items-center gap-2 px-8 py-4 glass-card hover:bg-slate-800/80 text-white font-semibold rounded-xl transition-all">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail w-5 h-5">
                                    <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                </svg> Contact Sales
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    @include('website.layouts.includes.internal-links', [
        'links' => [
            ['label' => 'CodeNavigator', 'url' => route('codeNavigatorDetail')],
            ['label' => 'Modernization Suite', 'url' => route('product')],
            ['label' => 'Partners', 'url' => route('partners')],
            ['label' => 'About Us', 'url' => route('about')],
            ['label' => 'Home', 'url' => route('home')]
        ]
    ])
@endsection

@section('js')
    <script>
        const canvas = document.getElementById('bg');
        const ctx = canvas.getContext('2d');

        const tokens = {
            keyword: [
                'IDENTIFICATION DIVISION.', 'PROGRAM-ID. PAYROLL.',
                'ENVIRONMENT DIVISION.', 'DATA DIVISION.', 'PROCEDURE DIVISION.',
                'WORKING-STORAGE SECTION.', 'FILE SECTION.', 'INPUT-OUTPUT SECTION.'
            ],
            function: [
                'READ EMPLOYEE-FILE', 'WRITE PAYROLL-RECORD',
                'DISPLAY \"TOTAL: \" TOTAL-AMT', 'ACCEPT WS-DATE FROM DATE',
                'PERFORM CALC-TAXES', 'PERFORM UNTIL EOF-SW = \"Y\"'
            ],
            string: [
                '\"EMPLOYEE NOT FOUND\"', '\"END OF FILE\"', '\"PROCESSING...\"',
                '\"AMOUNT: \" WS-AMOUNT', '\"OK\"'
            ],
            symbol: [
                '01  WS-EMPLOYEE-REC.', '05  WS-NAME PIC X(30).',
                '05  WS-AMOUNT PIC 9(7)V99.', '88  EOF-SW VALUE \"Y\".',
                'IF WS-AMOUNT > 1000', 'MOVE ZERO TO WS-TOTAL.'
            ]
        };

        const rootStyles = getComputedStyle(document.documentElement);
        const streams = [{
                type: 'keyword',
                color: rootStyles.getPropertyValue('--text').trim()
            },
            {
                type: 'function',
                color: rootStyles.getPropertyValue('--accent').trim()
            },
            {
                type: 'string',
                color: rootStyles.getPropertyValue('--string').trim()
            },
            {
                type: 'symbol',
                color: rootStyles.getPropertyValue('--text').trim()
            }
        ];

        let columns = 0;
        let drops = [];
        let streamTypes = [];
        let streamTexts = [];
        let streamSizes = [];
        let streamAlphas = [];
        let streamSpeeds = [];

        function resize() {
            const dpr = devicePixelRatio || 1;
            canvas.width = Math.floor(window.innerWidth * dpr);
            canvas.height = Math.floor(window.innerHeight * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

            const fontSize = 24;
            const columnWidth = 38;
            const paddingX = 12;
            const availableWidth = Math.max(0, window.innerWidth - paddingX * 2);
            columns = Math.max(1, Math.floor(availableWidth / columnWidth));
            drops = Array.from({
                length: columns
            }, () => (window.innerHeight * 0.5) - (Math.random() * window.innerHeight * 0.6));
            streamTypes = Array.from({
                length: columns
            }, () => streams[Math.floor(Math.random() * streams.length)]);
            streamTexts = streamTypes.map((stream) => {
                const list = tokens[stream.type];
                return list[(Math.random() * list.length) | 0];
            });
            streamSizes = Array.from({
                length: columns
            }, () => 18 + Math.random() * 12);
            streamAlphas = streamSizes.map((size) => {
                if (size < 16) return 0.45;
                if (size < 19) return 0.7;
                return 0.95;
            });
            streamSpeeds = streamSizes.map((size) => 24 + (size / 30) * 22);
            ctx.font = `${fontSize}px ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace`;
            ctx.textBaseline = 'top';
        }

        let lastTime = 0;

        function tick(time) {
            if (!lastTime) lastTime = time;
            const delta = time - lastTime;
            lastTime = time;

            ctx.fillStyle = 'rgba(6, 12, 24, 0.5)';
            ctx.fillRect(0, 0, window.innerWidth, window.innerHeight);

            ctx.shadowColor = 'rgba(11, 98, 219, 0.35)';
            ctx.shadowBlur = 6;

            const fontSize = 24;
            const columnWidth = 38;
            const paddingX = 12;
            const paddingY = 16;
            for (let i = 0; i < columns; i++) {
                const stream = streamTypes[i];
                const text = streamTexts[i];
                const x = paddingX + i * columnWidth;
                const size = streamSizes[i];
                const y = paddingY + drops[i];

                ctx.globalAlpha = streamAlphas[i];
                ctx.font = `${size}px ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace`;
                ctx.fillStyle = stream.color;
                ctx.fillText(text, x, y);

                if (y > window.innerHeight + paddingY && Math.random() > 0.985) {
                    drops[i] = -Math.random() * window.innerHeight * 0.2;
                    const list = tokens[stream.type];
                    streamTexts[i] = list[(Math.random() * list.length) | 0];
                    streamSizes[i] = 18 + Math.random() * 12;
                    streamAlphas[i] = streamSizes[i] < 16 ? 0.45 : streamSizes[i] < 19 ? 0.7 : 0.95;
                    streamSpeeds[i] = 24 + (streamSizes[i] / 30) * 22;
                }

                const dt = Math.min(delta, 33.33) / 1000;
                drops[i] += streamSpeeds[i] * dt;
            }
            ctx.globalAlpha = 1;

            requestAnimationFrame(tick);
        }

        resize();
        window.addEventListener('resize', () => {
            ctx.setTransform(1, 0, 0, 1, 0, 0);
            resize();
        });
        tick(performance.now());
    </script>
@endsection
