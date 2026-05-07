@extends('website.layouts.main')

@section('title', 'Mainframe Modernization & COBOL Transformation | CloudFrame')
@section('meta_description', 'Modernize COBOL and mainframe applications with CloudFrame’s deterministic transformation platform. Reduce risk, lower MIPS costs, and move to Java and cloud with confidence.')
@section('canonical', 'https://cloudframe.com/')
@section('schema')
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@graph": [
                {
                    "@type": "Organization",
                    "name": "CloudFrame",
                    "url": "https://cloudframe.com/",
                    "logo": "https://cloudframe.com/website/assets/CF-Logo-White-Blue%20(2).webp"
                },
                {
                    "@type": "FAQPage",
                    "mainEntity": [
                        {
                            "@type": "Question",
                            "name": "What does CloudFrame do?",
                            "acceptedAnswer": {
                                "@type": "Answer",
                                "text": "CloudFrame modernizes COBOL and mainframe applications into maintainable, performant Java and cloud-ready architectures with deterministic precision."
                            }
                        },
                        {
                            "@type": "Question",
                            "name": "Which systems does CloudFrame modernize?",
                            "acceptedAnswer": {
                                "@type": "Answer",
                                "text": "CloudFrame focuses on enterprise COBOL and mainframe portfolios, helping teams understand, document, and transform legacy applications."
                            }
                        },
                        {
                            "@type": "Question",
                            "name": "How does CloudFrame reduce modernization risk?",
                            "acceptedAnswer": {
                                "@type": "Answer",
                                "text": "CloudFrame combines deterministic models with automation to reduce uncertainty, accelerate delivery, and maintain functional equivalence during transformation."
                            }
                        }
                    ]
                },
                {
                    "@type": "BreadcrumbList",
                    "itemListElement": [
                        {
                            "@type": "ListItem",
                            "position": 1,
                            "name": "Home",
                            "item": "https://cloudframe.com/"
                        }
                    ]
                }
            ]
        }
    </script>
@endsection

@section('css')
    <style>
        body {
            box-sizing: border-box;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        .heading-font {
            font-family: 'Space Grotesk', sans-serif;
        }

        .gradient-text {
            background: linear-gradient(135deg, #00D4AA 0%, #0EA5E9 50%, #8B5CF6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .glow-border {
            position: relative;
        }

        .glow-border::before {
            content: '';
            position: absolute;
            inset: -1px;
            background: linear-gradient(135deg, #00D4AA, #0EA5E9, #8B5CF6);
            border-radius: inherit;
            z-index: -1;
            opacity: 0.5;
        }

        .flow-line {
            background: linear-gradient(90deg, #00D4AA, #0EA5E9, #8B5CF6);
            height: 2px;
        }

        .flow-step {
            position: relative;
        }

        .flow-step::after {
            content: '';
            position: absolute;
            right: -24px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-left: 8px solid #0EA5E9;
            border-top: 6px solid transparent;
            border-bottom: 6px solid transparent;
        }

        .flow-step:last-child::after {
            display: none;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes pulse-glow {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(0, 212, 170, 0.3);
            }

            50% {
                box-shadow: 0 0 40px rgba(0, 212, 170, 0.5);
            }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        .animate-float-delayed {
            animation: float 6s ease-in-out infinite;
            animation-delay: 2s;
        }

        .node-pulse {
            animation: pulse-glow 3s ease-in-out infinite;
        }

        .hero-marquee {
            position: relative;
            overflow: hidden;
            border-top: 1px solid rgba(148, 163, 184, 0.2);
            border-bottom: 1px solid rgba(148, 163, 184, 0.2);
            background: rgba(2, 6, 23, 0.65);
        }

        .hero-marquee-secondary {
            background: rgba(15, 23, 42, 0.55);
            margin-top: 8px;
            border-top: none;
            border-bottom: none;
        }

        .hero-marquee-secondary::before,
        .hero-marquee-secondary::after {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            width: 140px;
            z-index: 2;
            pointer-events: none;
        }

        .hero-marquee-secondary::before {
            left: 0;
            background: linear-gradient(to right, rgba(2, 6, 23, 1), rgba(2, 6, 23, 0));
        }

        .hero-marquee-secondary::after {
            right: 0;
            background: linear-gradient(to left, rgba(2, 6, 23, 1), rgba(2, 6, 23, 0));
        }

        .hero-marquee-track {
            --marquee-gap: 1.75rem;
            display: inline-flex;
            align-items: center;
            width: max-content;
            min-width: max-content;
            white-space: nowrap;
            animation: hero-marquee 30s linear infinite;
            gap: var(--marquee-gap);
        }

        @keyframes hero-marquee {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(calc(-50% - (var(--marquee-gap) / 2)));
            }
        }

        @keyframes marquee-blink-blue-white {
            0% {
                color: #60a5fa;
            }
            50% {
                color: #ffffff;
            }
            100% {
                color: #60a5fa;
            }
        }

        .marquee-blink-text {
            animation: marquee-blink-blue-white 1.6s ease-in-out infinite;
        }

        #vanta-hero {
            transform: translateX(22%);
        }

        @media (max-width: 767px) {
            #vanta-hero {
                transform: translateX(0);
            }
        }
    </style>
@endsection

@section('content')
    {{-- <section class="relative min-h-screen pt-32 pb-20 overflow-hidden"> --}}
    <section class="relative pt-32 pb-32 overflow-hidden text-white bg-black">
        <div id="vanta-hero" class="absolute inset-0 z-0"></div>

        <!-- Hero content -->
        <div class="site-container relative z-10">
            {{-- <span class="text-xs uppercase tracking-[0.2em] text-blue-300/80 font-medium mt-8">CloudFrame | CodeNavigator</span> --}}
            <span class="text-base tracking-[0.2em] font-medium mt-8">cloud<span class="text-primary">frame</span> | Home</span>
            {{-- <h1 class="text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight mt-8">
                Transform COBOL to Java<br />
                with <span class="bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">Deterministic Precision</span>
            </h1> --}}
            <div class="max-w-4xl">
                <h1 class="text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight mt-8 mb-4" style="text-shadow: 0 10px 30px rgba(0, 0, 0, 0.45);">
                    <span class="block sm:whitespace-nowrap">Modernize Mainframe Applications</span>
                    <span class="block sm:whitespace-nowrap">with <span class="text-primary">Confidence</span> and <span class="text-primary">Velocity</span></span>
                </h1>
                <p class="text-base md:text-xl text-slate-300 leading-relaxed" style="text-shadow: 0 6px 18px rgba(0, 0, 0, 0.45);">
                    Understand your mainframe application portfolio. Transform COBOL assets to maintainable, performant and cloud-ready Java.
                </p>
            </div>
            <div class="max-w-lg mt-12">
                <div class="grid sm:grid-cols-2 gap-8 text-center">
                    {{-- <a href="{{ route('codeNavigatorDetail') }}" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-base font-semibold">Request Demo</a>
                    <a href="{{ route('contact') }}" class="px-8 py-4 border border-blue-400/50 text-blue-200 hover:bg-blue-950/30 rounded-md text-base font-semibold">Contact Sales</a> --}}

                    <a href="{{ route('codeNavigatorDetail') }}" class="group flex justify-center items-center gap-2 px-8 py-4 bg-primary text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25">Learn More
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
    <div class="hero-marquee hero-marquee-secondary">
        <div class="site-container py-4">
            <div class="hero-marquee-track text-base md:text-lg text-slate-100">
                @for ($i = 0; $i < 8; $i++)
                    <a href="{{ route('isgAwards') }}" target="_blank" rel="noopener noreferrer" class="group inline-flex items-center gap-2 hover:text-blue-200 marquee-blink-text">
                        <span>
                            CloudFrame recognized as Rising Star in latest ISG Report
                        </span>
                        <svg class="w-4 h-4 text-primary group-hover:text-white marquee-blink-text" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 5h6m0 0v6m0-6L10 14"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 19h10a2 2 0 0 0 2-2V9"></path>
                        </svg>
                    </a>
                @endfor
            </div>
        </div>
    </div>
    @if(0==1)
    <section class="relative pt-32 pb-20 overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-20 left-10 w-72 h-72 bg-emerald-500/10 rounded-full blur-3xl"></div>
            <div class="absolute top-40 right-20 w-96 h-96 bg-cyan-500/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-20 left-1/3 w-80 h-80 bg-violet-500/10 rounded-full blur-3xl"></div><!-- Grid Pattern -->
            <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 1px 1px, white 1px, transparent 0); background-size: 40px 40px;"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-6"><!-- Main Headline -->
            {{-- <div class="text-center max-w-4xl mx-auto mb-12">
                <h1 id="hero-title" class="heading-font text-5xl md:text-6xl lg:text-7xl font-bold leading-tight gradient-text mb-4">Modernize with <span class="gradient-text">Confidence</span> and <span class="gradient-text">Velocity</span></h1>
                <p class="text-xl md:text-2xl text-slate-300 leading-relaxed">Understand your mainframe application portfolio. Transform COBOL assets to maintainable, performant and cloud-ready Java.</p>
            </div><!-- CTAs --> --}}
            <div class="text-center max-w-4xl mx-auto mb-12">
                <h1 id="hero-title" class="heading-font text-5xl md:text-6xl lg:text-7xl font-bold leading-tight text-primary mb-4">Modernize with <span class="text-primary">Confidence</span> and <span class="text-primary">Velocity</span></h1>
                <p class="text-base md:text-base text-slate-300 leading-relaxed">Understand your mainframe application portfolio. Transform COBOL assets to maintainable, performant and cloud-ready Java.</p>
            </div><!-- CTAs -->
            {{-- <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-8"> --}}
            <div class="max-w-lg mx-auto px-6">
                <div class="grid sm:grid-cols-2 gap-8 mb-8">
                    {{-- <a href="{{ route('codeNavigatorDetail') }}" class="group flex justify-center items-center gap-2 px-8 py-4 bg-gradient-to-r from-emerald-500 to-cyan-500 hover:from-emerald-400 hover:to-cyan-400 text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25">Learn More
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a> --}}
                    <a href="{{ route('codeNavigatorDetail') }}" class="group flex justify-center items-center gap-2 px-8 py-4 bg-primary text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25">Learn More
                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                        </svg>
                    </a>
                    <a href="{{ route('contact') }}" class="group flex justify-center items-center gap-2 px-8 py-4 glass-card hover:bg-slate-800/80 text-white font-semibold rounded-xl transition-all">
                        <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"></path>
                        </svg> Contact Sales
                    </a>
                </div>
            </div>
        </div>
    </section>
    @endif
    <!-- Atlas & CodeNavigator Graphic -->
    <section class="relative pt-20 pb-0">
        <div class="max-w-5xl mx-auto px-6">
            <div class="text-center mb-6">
                <h2 class="heading-font text-3xl md:text-4xl font-bold mb-4">Cloudframe Modernization Suite</h2>
                <p class="text-slate-400 max-w-2xl mx-auto">Atlas and CodeNavigator work together to accelerate your journey. From inventory to production - Discover, document, transform, and validate with one modernization suite designed for scale.</p>
            </div>
            <div class="relative">
                <!-- Main Container -->
                <div class="glass-card rounded-3xl p-8 md:p-12">
                    <div class="grid md:grid-cols-2 gap-8 mb-8">
                        <!-- Atlas -->
                        {{-- <div class="relative animate-float"> --}}
                        <div class="relative">
                            <div class="rounded-2xl bg-gradient-to-br from-emerald-500/10 to-cyan-500/10 border border-emerald-500/30 p-6">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-cyan-500 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="heading-font text-xl font-bold text-white">Atlas</h3>
                                        <p class="text-emerald-400 text-sm">Knowledge &amp; Documentation</p>
                                    </div>
                                </div>
                                <ul class="space-y-2 text-sm text-slate-300">
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-emerald-400 rounded-full"></span> Knowledge Graph Generation</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-emerald-400 rounded-full"></span> BRDs &amp; HLDs</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-emerald-400 rounded-full"></span> Semantic Search</li>
                                </ul>
                                <div class="flex justify-end mt-4">
                                    {{-- <a href="{{ route('atlas') }}" class="inline-flex justify-end gap-4 items-center px-4 py-2 bg-gradient-to-r from-emerald-500 to-cyan-500 hover:from-emerald-400 hover:to-cyan-400 text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25 text-sm">Learn More
                                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a> --}}
                                    <a href="{{ route('atlas') }}" class="inline-flex justify-end gap-4 items-center px-4 py-2 bg-primary text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25 text-sm">Learn More
                                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <!-- CodeNavigator -->
                        {{-- <div class="relative animate-float-delayed"> --}}
                        <div class="relative">
                            <div class="rounded-2xl bg-gradient-to-br from-violet-500/10 to-pink-500/10 border border-violet-500/30 p-6">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-violet-500 to-pink-500 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h3 class="heading-font text-xl font-bold text-white">CodeNavigator</h3>
                                        <p class="text-violet-400 text-sm">Deterministic Transformation</p>
                                    </div>
                                </div>
                                <ul class="space-y-2 text-sm text-slate-300">
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-violet-400 rounded-full"></span> COBOL → Java Conversion</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-violet-400 rounded-full"></span> Maintainable Code</li>
                                    <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 bg-violet-400 rounded-full"></span> No Vendor Lock-in</li>
                                </ul>
                                <div class="flex justify-end mt-4">
                                    {{-- <a href="{{ route('codeNavigatorDetail') }}" class="inline-flex justify-end gap-4 items-center px-4 py-2 bg-gradient-to-r from-violet-500 to-pink-500 hover:from-violet-400 hover:to-pink-400 text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25 text-sm">Learn More
                                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a> --}}
                                    <a href="{{ route('codeNavigatorDetail') }}" class="inline-flex justify-end gap-4 items-center px-4 py-2 bg-primary text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25 text-sm">Learn More
                                        <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Convergence Arrow -->
                    <div class="flex justify-center mb-8">
                        <div class="flex flex-col items-center">
                            <div class="w-0.5 h-8 bg-gradient-to-b from-cyan-500 to-violet-500"></div>
                            <svg class="w-6 h-6 text-violet-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M7 10l5 5 5-5z"></path>
                            </svg>
                        </div>
                    </div><!-- Shared Journey -->
                    <div class="relative">
                        <div class="rounded-2xl bg-gradient-to-r from-emerald-500/5 via-cyan-500/10 to-violet-500/5 border border-cyan-500/30 p-6 text-center">
                            {{-- <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-cyan-500/20 text-cyan-400 text-sm font-semibold mb-3">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg> Cloudframe Modernization Suite
                            </div> --}}
                            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-500/20 text-white text-sm font-semibold mb-3">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg> Cloudframe Modernization Suite
                            </div>
                            <h3 class="heading-font text-2xl font-bold text-white mb-2">Unified Modernization Journey</h3>
                            <p class="text-slate-400 max-w-lg mx-auto text-base">A guided journey for mainframe modernization from discovery to deployment.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Section 2: De-Risk Modernization -->
    <section class="relative py-20 border-t border-slate-800/50">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="relative order-2 md:order-1">
                    <div class="glass-card rounded-2xl p-8 border border-violet-500/20">
                        <div class="space-y-6">
                            <div class="flex gap-4">
                                <div class="w-12 h-12 rounded-xl bg-violet-500/20 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m7 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-base font-semibold text-white mb-1">Deterministic Models</h4>
                                    <p class="text-sm text-slate-400">Proven, repeatable transformations</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="w-12 h-12 rounded-xl bg-violet-500/20 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-base font-semibold text-white mb-1">Generative AI</h4>
                                    <p class="text-sm text-slate-400">Enhanced accuracy and speed</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="w-12 h-12 rounded-xl bg-violet-500/20 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-base font-semibold text-white mb-1">Knowledge Graphs</h4>
                                    <p class="text-sm text-slate-400">Hyper-accurate system understanding</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="order-1 md:order-2">
                    {{-- <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-card text-sm mb-6"><span class="w-2 h-2 bg-violet-400 rounded-full"></span> <span class="text-violet-400 font-semibold">01</span></div> --}}
                    <h2 class="heading-font text-2xl md:text-2xl font-bold mb-6 leading-tight">De-Risk Modernization</h2>
                    <p class="text-base text-slate-400 leading-relaxed">Combine deterministic models with generative AI to build trusted knowledge graphs and deliver highly performant and functionally equivalent Java—faster and more reliably than GenAI alone. Modernize mainframe applications through controlled, incremental releases with smaller steps, fewer surprises, and faster wins.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Section 3: Compress Time to Value -->
    <section class="relative py-20 border-t border-slate-800/50">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    {{-- <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-card text-sm mb-6"><span class="w-2 h-2 bg-cyan-400 rounded-full"></span> <span class="text-cyan-400 font-semibold">02</span></div> --}}
                    <h2 id="section3_title" class="heading-font text-2xl md:text-2xl font-bold mb-6 leading-tight">Compress Time to Value</h2>
                    <p id="section3_desc" class="text-base text-slate-400 leading-relaxed mb-8">Less waiting. More forward motion. Automate the steps that stall mainframe modernization—system understanding, documentation, and repeatable code conversion—enable teams to move faster with velocity and confidence.</p>
                    <div class="space-y-4 text-base">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-cyan-500/20 flex items-center justify-center">
                                <svg class="w-4 h-4 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div><span class="text-slate-300">Automated understanding and documentation</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-cyan-500/20 flex items-center justify-center">
                                <svg class="w-4 h-4 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div><span class="text-slate-300">Repeatable conversion patterns</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-cyan-500/20 flex items-center justify-center">
                                <svg class="w-4 h-4 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div><span class="text-slate-300">Reduced team coordination overhead</span>
                        </div>
                    </div>
                </div>
                <div class="relative">
                    <div class="glass-card rounded-2xl p-12 border border-cyan-500/20 text-center">
                        <div class="mb-8">
                            {{-- <div class="text-6xl font-bold bg-gradient-to-r from-cyan-400 to-blue-400 bg-clip-text text-transparent mb-4">
                                8-12x
                            </div> --}}
                            <div class="text-4xl font-bold bg-primary bg-clip-text text-transparent mb-4">
                                8-12x
                            </div>
                            <p class="text-base text-slate-400">Faster time to production</p>
                        </div>
                        <div class="h-px bg-gradient-to-r from-transparent via-cyan-500/50 to-transparent my-8"></div>
                        <div>
                            <p class="text-sm text-slate-400 mb-3"></p>
                            <p class="text-2xl font-bold text-white">vs. manual approaches</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Section 4: Your Coding Standards -->
    <section class="relative py-20 border-t border-slate-800/50">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="relative order-2 md:order-1">
                    <div class="glass-card rounded-2xl p-8 border border-blue-500/20">
                        <div class="space-y-6">
                            <!-- 12-Factor App -->
                            <div class="flex gap-4 items-start">
                                <div class="w-12 h-12 rounded-xl bg-blue-500/20 flex items-center justify-center flex-shrink-0">
                                    <!-- Cloud Icon -->
                                    <svg class="w-6 h-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 014-4h1a5 5 0 019.9-1.5A4.5 4.5 0 1119 15H7a4 4 0 01-4-4z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-base font-semibold text-white mb-1">12-Factor App</h4>
                                    <p class="text-sm text-slate-400">Modern cloud-native patterns and practices</p>
                                </div>
                            </div>

                            <!-- Legacy Conventions -->
                            <div class="flex gap-4 items-start">
                                <div class="w-12 h-12 rounded-xl bg-blue-500/20 flex items-center justify-center flex-shrink-0">
                                    <!-- Layers Icon -->
                                    <svg class="w-6 h-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-base font-semibold text-white mb-1">Legacy Conventions</h4>
                                    <p class="text-sm text-slate-400">Option to preserve existing naming and structure.</p>
                                </div>
                            </div>

                            <!-- Custom Governance -->
                            <div class="flex gap-4 items-start">
                                <div class="w-12 h-12 rounded-xl bg-blue-500/20 flex items-center justify-center flex-shrink-0">
                                    <!-- Shield Icon -->
                                    <svg class="w-6 h-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2l7 4v6c0 5-3.5 9.5-7 10-3.5-.5-7-5-7-10V6l7-4z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-base font-semibold text-white mb-1">Custom Governance</h4>
                                    <p class="text-sm text-slate-400">Your rules, your standards, your vision</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="glass-card rounded-2xl p-8 border border-blue-500/20">
                        <div class="space-y-6">
                            <div class="bg-blue-500/10 rounded-xl p-6">
                                <div class="font-mono text-sm text-blue-300 mb-4">
                                    12-Factor App
                                </div>
                                <p class="text-sm text-slate-400">Modern cloud-native patterns and practices</p>
                            </div>
                            <div class="bg-blue-500/10 rounded-xl p-6">
                                <div class="font-mono text-sm text-blue-300 mb-4">
                                    Legacy Conventions
                                </div>
                                <p class="text-sm text-slate-400">Option to preserve existing naming and structure.</p>
                            </div>
                            <div class="bg-blue-500/10 rounded-xl p-6">
                                <div class="font-mono text-sm text-blue-300 mb-4">
                                    Custom Governance
                                </div>
                                <p class="text-sm text-slate-400">Your rules, your standards, your vision</p>
                            </div>
                        </div>
                    </div> --}}
                </div>
                <div class="order-1 md:order-2">
                    {{-- <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-card text-sm mb-6"><span class="w-2 h-2 bg-blue-400 rounded-full"></span> <span class="text-blue-400 font-semibold">03</span></div> --}}
                    <h2 id="section4_title" class="heading-font text-2xl md:text-2xl font-bold mb-6 leading-tight">Your Standards. Your Platform.</h2>
                    <p id="section4_desc" class="text-base text-slate-400 leading-relaxed">Modernize to your standards. Target clean 12-factor patterns or preserve legacy naming and structures. Configure output design to your governance practices. Deploy anywhere—on mainframe or in the cloud.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Section 5: No Vendor Lock-In -->
    <section class="relative py-20 border-t border-slate-800/50">
        <div class="max-w-6xl mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="relative order-1 md:order-2">
                    <div class="glass-card rounded-2xl p-8 border border-pink-500/20">
                        <div class="space-y-6">
                            <div class="flex gap-4">
                                <div class="w-12 h-12 rounded-xl bg-pink-500/20 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-base font-semibold text-white mb-1">You Own the Code</h4>
                                    <p class="text-sm text-slate-400">Full ownership of generated output</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="w-12 h-12 rounded-xl bg-pink-500/20 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-base font-semibold text-white mb-1">You Control Deployment</h4>
                                    <p class="text-sm text-slate-400">Run it wherever you need</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="w-12 h-12 rounded-xl bg-pink-500/20 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4m-4-6l2 2m0 0l2-2m-2 2v12"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-base font-semibold text-white mb-1">You Maintain It</h4>
                                    <p class="text-sm text-slate-400">Extend and modify on your terms</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="order-2 md:order-1">
                    {{-- <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-card text-sm mb-6"><span class="w-2 h-2 bg-pink-400 rounded-full"></span> <span class="text-pink-400 font-semibold">04</span></div> --}}
                    <h2 id="section5_title" class="heading-font text-2xl md:text-2xl font-bold mb-6 leading-tight">No Vendor Lock-In</h2>
                    <p id="section5_desc" class="text-base text-slate-400 leading-relaxed">Own the outcome and the code. Don't replace mainframe dependence with restrictive tools. Deploy, run and extend your code on your terms, now and in the future.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Footer CTA -->
    <section class="relative py-16 border-t border-slate-800/50">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <h2 class="heading-font text-3xl md:text-4xl font-bold mb-4">Ready to modernize?</h2>
            <p class="text-slate-400 mb-8 max-w-2xl mx-auto">Start your journey from legacy mainframe to modern cloud-native applications today.</p>
            {{-- <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="https://calendly.com/jonathan-morris-cloudframe/30min" class="px-8 py-4 bg-gradient-to-r from-emerald-500 to-cyan-500 hover:from-emerald-400 hover:to-cyan-400 text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25"> Schedule Demo </a>
                <a href="{{ route('contact') }}" class="px-8 py-4 glass-card hover:bg-slate-800/80 text-white font-semibold rounded-xl transition-all"> Contact Sales </a>
            </div> --}}
            <div class="max-w-lg mx-auto px-6">
                <div class="grid sm:grid-cols-2 gap-8">
                    {{-- <a href="https://calendly.com/jonathan-morris-cloudframe/30min" class="px-8 py-4 bg-gradient-to-r from-emerald-500 to-cyan-500 hover:from-emerald-400 hover:to-cyan-400 text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25"> Schedule Demo </a> --}}
                    <a href="https://calendly.com/jonathan-morris-cloudframe/30min" class="px-8 py-4 bg-primary text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25"> Schedule Demo </a>
                    {{-- <a href="{{ route('contact') }}" class="px-8 py-4 glass-card hover:bg-slate-800/80 text-white font-semibold rounded-xl transition-all"> Contact Sales </a> --}}
                    <a href="{{ route('contact') }}" class="group flex justify-center items-center gap-2 px-8 py-4 glass-card hover:bg-slate-800/80 text-white font-semibold rounded-xl transition-all">
                        <svg class="w-5 h-5 text-primary" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"></path>
                        </svg> Contact Sales
                    </a>
                </div>
            </div>
        </div>
    </section>
    @include('website.layouts.includes.internal-links', [
        'links' => [
            ['label' => 'Atlas', 'url' => route('atlas')],
            ['label' => 'CodeNavigator', 'url' => route('codeNavigatorDetail')],
            ['label' => 'Modernization Suite', 'url' => route('product')],
            ['label' => 'About Us', 'url' => route('about')],
            ['label' => 'Partners', 'url' => route('partners')]
        ]
    ])
@endsection

@section('head-js')
    <link rel="preload" as="script" href="/js/three.min.js">
    <link rel="preload" as="script" href="/js/vanta.rings.min.js">
    <script defer src="/js/three.min.js"></script>
    <script defer src="/js/vanta.rings.min.js"></script>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.VANTA && window.VANTA.RINGS) {
                const vantaHero = window.VANTA.RINGS({
                    el: "#vanta-hero",
                    mouseControls: true,
                    touchControls: false,
                    gyroControls: false,
                    minHeight: 200.0,
                    minWidth: 200.0,
                    scale: 1.0,
                    scaleMobile: 1.0,
                    backgroundColor: 0x000000,
                    color: 0x0ea5e9
                });

                const baseOnUpdate = typeof vantaHero.onUpdate === "function"
                    ? vantaHero.onUpdate.bind(vantaHero)
                    : null;
                const speedBoost = 2.4;
                const ringSpeeds = (vantaHero.rings || []).map((ring) => {
                    const boosted = ring.speed * speedBoost;
                    ring.speed = boosted;
                    return boosted;
                });
                const decelDuration = 10000;
                let decelStart = null;
                let decelDone = false;

                const cameraOnlyUpdate = function () {
                    let delta;
                    const cam = this.camera;
                    if (Math.abs(cam.tx - cam.position.x) > 0.01) {
                        delta = cam.tx - cam.position.x;
                        cam.position.x += 0.02 * delta;
                    }
                    if (Math.abs(cam.ty - cam.position.y) > 0.01) {
                        delta = cam.ty - cam.position.y;
                        cam.position.y += 0.02 * delta;
                    }
                    cam.lookAt(new window.THREE.Vector3(0, 25, 7));
                    cam.near = Math.max(0.5 * cam.position.z - 20, 1);
                    cam.updateProjectionMatrix();
                };

                vantaHero.onUpdate = function () {
                    if (decelStart !== null && this.rings) {
                        const elapsed = performance.now() - decelStart;
                        const t = Math.min(elapsed / decelDuration, 1);
                        const factor = 1 - t;
                        this.rings.forEach((ring, idx) => {
                            ring.speed = (ringSpeeds[idx] || 0) * factor;
                        });
                    }

                    if (baseOnUpdate) {
                        baseOnUpdate();
                    }

                    if (!decelDone && decelStart !== null && performance.now() - decelStart >= decelDuration) {
                        decelDone = true;
                        this.rings && this.rings.forEach((ring) => {
                            ring.speed = 0;
                        });
                        this.onUpdate = cameraOnlyUpdate;
                    }
                };

                setTimeout(() => {
                    if (!vantaHero || !window.THREE) {
                        return;
                    }
                    decelStart = performance.now();
                }, 5000);
            }
        });
    </script>
@endsection
