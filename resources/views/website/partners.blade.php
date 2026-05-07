@extends('website.layouts.main')

@section('title', 'CloudFrame Partner Ecosystem | Mainframe Modernization')
@section('meta_description', 'CloudFrame partners with system integrators and technology providers to deliver enterprise mainframe modernization and COBOL transformation solutions.')
@section('canonical', 'https://CloudFrame.com/partners')
@section('schema')
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "CloudFrame Partner Ecosystem",
            "url": "https://CloudFrame.com/partners",
            "parentOrganization": {
                "@type": "Organization",
                "name": "CloudFrame",
                "url": "https://CloudFrame.com/"
            }
        }
    </script>
@endsection

@section('breadcrumbs')
    @include('website.layouts.includes.breadcrumbs', [
        'crumbs' => [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Partners']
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
        /* Partners logo scroll */
        .animate-marquee-left {
            animation: marquee-left 50s linear infinite;
        }

        .animate-marquee-right {
            animation: marquee-right 50s linear infinite;
        }

        @keyframes marquee-left {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        @keyframes marquee-right {
            0% {
                transform: translateX(-50%);
            }

            100% {
                transform: translateX(0);
            }
        }

        /* Pause on hover */
        .animate-marquee-left:hover,
        .animate-marquee-right:hover {
            animation-play-state: paused;
        }
    </style>
@endsection

@section('content')
    <div>
        <section class="relative pt-32 pb-32 overflow-hidden bg-gradient-to-br from-[#1a2332] via-[#0f1a2e] to-[#0b1525] text-white">
            <!-- Animated gradient mesh -->
            <div class="absolute inset-0 blur-lg" style="z-index: 1; background-color:rgba(2, 10, 59, 0.418);">
                <div class="absolute -top-40 -left-40 w-[500px] h-[500px] bg-gradient-to-r from-blue-500/30 to-cyan-500/30 rounded-full blur-3xl animate-pulse"></div>
                <div class="absolute top-1/2 right-0 w-[400px] h-[400px] bg-gradient-to-r from-purple-500/20 to-pink-500/20 rounded-full blur-3xl animate-spin"></div>
                <div class="absolute bottom-0 left-1/3 w-[600px] h-[600px] bg-gradient-to-r from-cyan-400/10 to-blue-400/10 rounded-full blur-3xl animate-pulse"></div>
            </div>

            <div class="absolute top-0 right-0 w-full h-full z-0 overflow-hidden">
                <video class="w-full h-full object-cover opacity-60 lg:opacity-100" style="mask-image: linear-gradient(to left, black 40%, transparent 100%); -webkit-mask-image: linear-gradient(to left, black 40%, transparent 100%);" autoplay muted loop playsinline id="myvideo">
                    <source src="{{ asset('website/assets/videos/partners_hero_bg.mp4') }}" type="video/mp4" />
                </video>
            </div>

            <!-- Hero content -->
            <div class="site-container relative z-10">
                {{-- <span class="text-xs uppercase tracking-[0.2em] text-blue-300/80 font-medium mt-8">CloudFrame | CodeNavigator</span> --}}
                <span class="text-base tracking-[0.2em] font-medium mt-8">cloud<span class="text-primary">frame</span> | Partners</span>
                {{-- <h1 class="text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight mt-8">
                Transform COBOL to Java<br />
                with <span class="bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">Deterministic Precision</span>
            </h1> --}}
                <h1 class="text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight mt-8 mb-4">
                    CloudFrame <span class="text-primary">Partners</span>
                </h1>
                <p class="text-base md:text-xl text-slate-300 leading-relaxed">CloudFrame partners with the world's leading System Integrators and Cloud Providers to deliver deterministic COBOL-to-Java transformation — with velocity, precision, and zero vendor lock-in.</p>
                <div class="max-w-lg mt-12">
                    <div class="grid sm:grid-cols-2 gap-8 text-center">
                        {{-- <a href="{{ route('codeNavigatorDetail') }}" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-base font-semibold">Request Demo</a>
                    <a href="{{ route('contact') }}" class="px-8 py-4 border border-blue-400/50 text-blue-200 hover:bg-blue-950/30 rounded-md text-base font-semibold">Contact Sales</a> --}}

                        <a href="{{ route('contact') }}" class="group flex justify-center items-center gap-2 px-8 py-4 bg-primary text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25">Become a Partner
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                        <a href="https://calendly.com/jonathan-morris-CloudFrame/30min" class="group flex justify-center items-center gap-2 px-8 py-4 glass-card hover:bg-slate-800/80 text-white font-semibold rounded-xl transition-all">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-primary lucide lucide-calendar h-5 w-5">
                                <path d="M8 2v4"></path>
                                <path d="M16 2v4"></path>
                                <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                                <path d="M3 10h18"></path>
                            </svg> Schedule a Demo
                        </a>
                    </div>
                </div>
            </div>
        </section>

        {{-- <section class="relative min-h-[600px] flex items-center overflow-hidden">
            <div class="absolute inset-0 z-0"><img src="https://images.unsplash.com/photo-1591453214154-c95db71dbd83?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx0ZWNobm9sb2d5JTIwcGFydG5lcnNoaXAlMjBidXNpbmVzcyUyMGhhbmRzaGFrZXxlbnwxfHx8fDE3NzM3Njc4NjN8MA&amp;ixlib=rb-4.1.0&amp;q=80&amp;w=1080&amp;utm_source=figma&amp;utm_medium=referral" alt="Partnership background" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-r from-slate-900/95 via-blue-950/90 to-slate-900/85"></div>
            </div>
            <div class="relative z-10 max-w-6xl mx-auto px-6 py-20">
                <div class="text-white text-lg mb-12"><span class="text-gray-300">cloud</span><span class="text-blue-500">frame</span><span class="text-gray-300"> | Partners</span></div>
                <h2 class="text-5xl md:text-7xl font-bold mb-6">
                    <div class="text-white">Accelerate Mainframe</div>
                    <div class="text-white">Modernization at</div>
                    <div class="text-blue-500">Scale</div>
                </h2>
                <p class="text-xl text-gray-300 max-w-3xl mb-10 leading-relaxed">CloudFrame partners with the world's leading System Integrators and Cloud Providers to deliver deterministic COBOL-to-Java transformation — with velocity, precision, and zero vendor lock-in.</p>
                <div class="flex flex-col sm:flex-row gap-4"><button class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive h-10 has-[&gt;svg]:px-4 bg-blue-600 hover:bg-blue-700 text-white px-8 py-6 text-lg rounded-lg">Become a Partner<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right ml-2 w-5 h-5">
                            <path d="M5 12h14"></path>
                            <path d="m12 5 7 7-7 7"></path>
                        </svg></button><button class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive hover:text-accent-foreground dark:bg-input/30 dark:border-input dark:hover:bg-input/50 h-10 has-[&gt;svg]:px-4 bg-transparent hover:bg-white/10 text-white border-2 border-white/20 hover:border-white/40 px-8 py-6 text-lg rounded-lg"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar mr-2 w-5 h-5">
                            <path d="M8 2v4"></path>
                            <path d="M16 2v4"></path>
                            <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                            <path d="M3 10h18"></path>
                        </svg>Schedule a Demo</button></div>
            </div>
        </section> --}}

        <section class="py-20">
            <div class="max-w-6xl mx-auto px-6">
                <div class="mb-16 max-w-4xl mx-auto">
                    <h2 class="text-3xl lg:text-4xl font-bold text-center mb-8">The Catalyst for Enterprise Modernization</h2>
                    <div class="text-base text-slate-400 text-center max-w-4xl mx-auto mb-16 leading-relaxed">
                        <p class="mb-2">Every modernization initiative presents unique challenges. CloudFrame's approach eliminates the guesswork, converting COBOL to functionally equivalent, maintainable, performant, cloud-ready Java—deployable to any platform.</p>
                        <p>Our partner ecosystem combines deep mainframe expertise with cloud-native architecture to deliver modernization outcomes that meet business demand and deliver immediate value, velocity and scale.</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="glass-card rounded-2xl p-8 border border-violet-500/20 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-target w-12 h-12 mx-auto mb-4 text-blue-600">
                            <circle cx="12" cy="12" r="10"></circle>
                            <circle cx="12" cy="12" r="6"></circle>
                            <circle cx="12" cy="12" r="2"></circle>
                        </svg>
                        <div class="text-4xl font-bold mb-2">100%</div>
                        <div class="text-base text-slate-400 leading-relaxed">Functional Equivalence</div>
                    </div>
                    <div class="glass-card rounded-2xl p-8 border border-violet-500/20 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trending-up w-12 h-12 mx-auto mb-4 text-blue-600">
                            <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline>
                            <polyline points="16 7 22 7 22 13"></polyline>
                        </svg>
                        <div class="text-4xl font-bold mb-2">60%</div>
                        <div class="text-base text-slate-400 leading-relaxed">Faster Time to Value</div>
                    </div>
                    <div class="glass-card rounded-2xl p-8 border border-violet-500/20 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-lock-open w-12 h-12 mx-auto mb-4 text-blue-600">
                            <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 9.9-1"></path>
                        </svg>
                        <div class="text-4xl font-bold mb-2">Zero</div>
                        <div class="text-base text-slate-400 leading-relaxed">Vendor Lock-In</div>
                    </div>
                </div>
            </div>
        </section>

        {{-- <section class="py-20 border-y border-slate-800/40 bg-[#020617] overflow-hidden">
            <div class="max-w-7xl mx-auto px-6">

                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">A Global Partner Ecosystem</h2>
                    <p class="text-slate-400 max-w-2xl mx-auto text-base">
                        CloudFrame partners with a worldwide team of Systems Integrators and technology leaders.
                    </p>
                </div>

                <div class="flex flex-col gap-10">

                    <div class="marquee-container">
                        <div class="marquee-track scroll-left">
                            <div class="logo-card"><img src="{{ asset('website/assets/epam.webp') }}" alt="CloudFrame partner ecosystem logo - EPAM"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/New Era logo.webp') }}" alt="CloudFrame partner ecosystem logo - New Era"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/microsoft logo.webp') }}" alt="CloudFrame partner ecosystem logo - Microsoft"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/partners/GFT-Technologies_Logo_rgb_1.png') }}" alt="CloudFrame partner ecosystem logo - GFT"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/EvolvingSolutions_Black.webp') }}" alt="CloudFrame partner ecosystem logo - Evolving Solutions"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/Tech_Mahindra_New_Logo.svg.webp') }}" alt="CloudFrame partner ecosystem logo - Tech Mahindra"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/TCS_NewLogo_Final_CMYK.webp') }}" alt="CloudFrame partner ecosystem logo - TCS"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/kyndril.webp') }}" alt="CloudFrame partner ecosystem logo - Kyndryl"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/epam.webp') }}" alt="CloudFrame partner ecosystem logo - EPAM"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/New Era logo.webp') }}" alt="CloudFrame partner ecosystem logo - New Era"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/microsoft logo.webp') }}" alt="CloudFrame partner ecosystem logo - Microsoft"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/partners/GFT-Technologies_Logo_rgb_1.png') }}" alt="CloudFrame partner ecosystem logo - GFT"></div>
                        </div>
                    </div>

                    <div class="marquee-container">
                        <div class="marquee-track scroll-right">
                            <div class="logo-card"><img src="{{ asset('website/assets/azure.webp') }}" alt="CloudFrame partner ecosystem logo - Azure"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/Amazon_Web_Services_Logo-kl.webp') }}" alt="CloudFrame partner ecosystem logo - AWS"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/googlecloud.webp') }}" alt="CloudFrame partner ecosystem logo - Google Cloud"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/IBM_logo.svg.webp') }}" alt="CloudFrame partner ecosystem logo - IBM"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/version_1.webp') }}" alt="CloudFrame partner ecosystem logo - Version 1"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/infosys.webp') }}" alt="CloudFrame partner ecosystem logo - Infosys"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/azure.webp') }}" alt="CloudFrame partner ecosystem logo - Azure"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/Amazon_Web_Services_Logo-kl.webp') }}" alt="CloudFrame partner ecosystem logo - AWS"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/googlecloud.webp') }}" alt="CloudFrame partner ecosystem logo - Google Cloud"></div>
                            <div class="logo-card"><img src="{{ asset('website/assets/IBM_logo.svg.webp') }}" alt="CloudFrame partner ecosystem logo - IBM"></div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <style>
            /* 1. The "Visibility" Trick: Glassmorphism */
            .logo-card {
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 1rem 2rem;
                margin: 0 15px;
                background: rgba(255, 255, 255, 0.05);
                /* Very light white tint */
                border: 1px solid rgba(255, 255, 255, 0.1);
                /* Subtle border */
                border-radius: 12px;
                min-width: 180px;
                height: 80px;
                transition: transform 0.3s ease, background 0.3s ease;
            }

            .logo-card:hover {
                background: rgba(255, 255, 255, 0.08);
                transform: translateY(-2px);
            }

            .logo-card img {
                max-height: 45px;
                /* Keeps them strictly sized */
                width: auto;
                max-width: 140px;
                object-fit: contain;
            }

            /* 2. Container & Fade Mask */
            .marquee-container {
                position: relative;
                width: 100%;
                overflow: hidden;
                /* Fades the logos into the background at the edges */
                mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
                -webkit-mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
            }

            .marquee-track {
                display: flex;
                width: max-content;
            }

            /* 3. Animations */
            .scroll-left {
                animation: slideLeft 40s linear infinite;
            }

            .scroll-right {
                animation: slideRight 40s linear infinite;
            }

            @keyframes slideLeft {
                0% {
                    transform: translateX(0);
                }

                100% {
                    transform: translateX(-50%);
                }
            }

            @keyframes slideRight {
                0% {
                    transform: translateX(-50%);
                }

                100% {
                    transform: translateX(0);
                }
            }

            /* Pause on hover */
            .marquee-container:hover .marquee-track {
                animation-play-state: paused;
            }
        </style> --}}

        <section class="py-20 border-y border-slate-800/50 overflow-hidden">
            <div class="max-w-6xl mx-auto px-6">
                <div class="text-center mb-16 max-w-4xl mx-auto">
                    <h2 class="text-3xl lg:text-4xl font-bold mb-8">A Global Partner Ecosystem</h2>
                    <p class="text-base text-slate-400 leading-relaxed">
                        CloudFrame partners with a worldwide team of Systems Integrators, Cloud service providers, and Technology leaders ready to deliver a tailored modernization journey for its customers.
                    </p>
                </div>
                <div class="flex flex-col gap-8">
                    <div class="relative flex overflow-x-hidden [mask-image:_linear-gradient(to_right,transparent_0,_black_128px,_black_calc(100%-128px),transparent_100%)]">
                        <div class="animate-marquee-right flex min-w-full shrink-0 items-center gap-6 py-4">
                            @for ($i = 0; $i < 2; $i++)
                                <div class="partner-logo-card flex h-24 w-52 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-[ghostwhite] p-6 backdrop-blur-xl transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/epam.webp') }}" alt="CloudFrame partner ecosystem logo - EPAM" class="partner-logo-img max-h-full w-auto object-contain" onerror="var card=this.closest('.partner-logo-card'); if(card){card.style.display='none';}">
                                </div>
                                <div class="partner-logo-card flex h-24 w-52 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-[ghostwhite] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/New Era logo.webp') }}" alt="CloudFrame partner ecosystem logo - New Era" class="partner-logo-img max-h-full w-auto object-contain" onerror="var card=this.closest('.partner-logo-card'); if(card){card.style.display='none';}">
                                </div>
                                <div class="partner-logo-card flex h-24 w-52 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-[ghostwhite] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/microsoft logo.webp') }}" alt="CloudFrame partner ecosystem logo - Microsoft" class="partner-logo-img max-h-full w-auto object-contain" onerror="var card=this.closest('.partner-logo-card'); if(card){card.style.display='none';}">
                                </div>
                                <div class="partner-logo-card flex h-24 w-52 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-[ghostwhite] p-4 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/partners/GFT-Technologies_Logo_rgb_1.png') }}" alt="CloudFrame partner ecosystem logo - GFT" class="partner-logo-img max-h-full w-full object-contain scale-110" onerror="var card=this.closest('.partner-logo-card'); if(card){card.style.display='none';}">
                                </div>
                                <div class="partner-logo-card flex h-24 w-52 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-[ghostwhite] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/EvolvingSolutions_Black.webp') }}" alt="CloudFrame partner ecosystem logo - Evolving Solutions" class="partner-logo-img max-h-full w-auto object-contain" onerror="var card=this.closest('.partner-logo-card'); if(card){card.style.display='none';}">
                                </div>
                                <div class="partner-logo-card flex h-24 w-52 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-[ghostwhite] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/Tech_Mahindra_New_Logo.svg.webp') }}" alt="CloudFrame partner ecosystem logo - Tech Mahindra" class="partner-logo-img max-h-full w-auto object-contain" onerror="var card=this.closest('.partner-logo-card'); if(card){card.style.display='none';}">
                                </div>
                                <div class="partner-logo-card flex h-24 w-52 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-[ghostwhite] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/TCS_NewLogo_Final_CMYK.webp') }}" alt="CloudFrame partner ecosystem logo - TCS" class="partner-logo-img max-h-full w-auto object-contain" onerror="var card=this.closest('.partner-logo-card'); if(card){card.style.display='none';}">
                                </div>
                                <div class="partner-logo-card flex h-24 w-52 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-[ghostwhite] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/kyndril.webp') }}" alt="CloudFrame partner ecosystem logo - Kyndryl" class="partner-logo-img max-h-full w-auto object-contain" onerror="var card=this.closest('.partner-logo-card'); if(card){card.style.display='none';}">
                                </div>
                                <div class="partner-logo-card flex h-24 w-52 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-[ghostwhite] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/version_1.webp') }}" alt="CloudFrame partner ecosystem logo - Version 1" class="partner-logo-img max-h-full w-auto object-contain" onerror="var card=this.closest('.partner-logo-card'); if(card){card.style.display='none';}">
                                </div>
                                <div class="partner-logo-card flex h-24 w-52 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-[ghostwhite] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/infosys.webp') }}" alt="CloudFrame partner ecosystem logo - Infosys" class="partner-logo-img max-h-full w-auto object-contain" onerror="var card=this.closest('.partner-logo-card'); if(card){card.style.display='none';}">
                                </div>
                        {{-- </div>
                    </div>

                    <div class="relative flex overflow-x-hidden [mask-image:_linear-gradient(to_right,transparent_0,_black_128px,_black_calc(100%-128px),transparent_100%)]">
                        <div class="animate-marquee-left flex min-w-full shrink-0 items-center gap-6 py-4"> --}}
                                <div class="partner-logo-card flex h-24 w-52 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-[ghostwhite] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/azure.webp') }}" alt="CloudFrame partner ecosystem logo - Azure" class="partner-logo-img max-h-20 w-auto object-contain" onerror="var card=this.closest('.partner-logo-card'); if(card){card.style.display='none';}">
                                </div>
                                <div class="partner-logo-card flex h-24 w-52 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-[ghostwhite] p-2 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/Amazon_Web_Services_Logo-kl.webp') }}" alt="CloudFrame partner ecosystem logo - AWS" class="partner-logo-img max-h-20 w-auto object-contain" onerror="var card=this.closest('.partner-logo-card'); if(card){card.style.display='none';}">
                                </div>
                                <div class="partner-logo-card flex h-24 w-52 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-[ghostwhite] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/googlecloud.webp') }}" alt="CloudFrame partner ecosystem logo - Google Cloud" class="partner-logo-img max-h-20 w-auto object-contain" onerror="var card=this.closest('.partner-logo-card'); if(card){card.style.display='none';}">
                                </div>
                                <div class="partner-logo-card flex h-24 w-52 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-[ghostwhite] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/IBM_logo.svg.webp') }}" alt="CloudFrame partner ecosystem logo - IBM" class="partner-logo-img max-h-full w-auto object-contain" onerror="var card=this.closest('.partner-logo-card'); if(card){card.style.display='none';}">
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if(0==1)
            <section class="py-20 border-y border-slate-800/50 overflow-hidden">
                <div class="max-w-6xl mx-auto px-6">
                    <div class="text-center mb-16 max-w-4xl mx-auto">
                        <h2 class="text-3xl lg:text-4xl font-bold mb-8">A Global Partner Ecosystem</h2>
                        <p class="text-base text-slate-400 leading-relaxed">
                            CloudFrame partners with a worldwide team of Systems Integrators, Cloud service providers, and Technology leaders ready to deliver a tailored modernization journey for its customers.
                        </p>
                    </div>
                    <div class="flex flex-col gap-8">
                        <div class="relative flex overflow-x-hidden [mask-image:_linear-gradient(to_right,transparent_0,_black_128px,_black_calc(100%-128px),transparent_100%)]">
                            <div class="animate-marquee-left flex min-w-full shrink-0 items-center gap-6 py-4">
                                <div class="flex h-32 w-64 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-xl transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/epam.webp') }}" alt="CloudFrame partner ecosystem logo - EPAM" class="max-h-full w-auto object-contain">
                                </div>
                                <div class="flex h-32 w-64 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/New Era logo.webp') }}" alt="CloudFrame partner ecosystem logo - New Era" class="max-h-full w-auto object-contain">
                                </div>
                                <div class="flex h-32 w-64 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/microsoft logo.webp') }}" alt="CloudFrame partner ecosystem logo - Microsoft" class="max-h-full w-auto object-contain">
                                </div>
                                <div class="flex h-32 w-64 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/partners/GFT-Technologies_Logo_rgb_1.png') }}" alt="CloudFrame partner ecosystem logo - GFT" class="max-h-full w-auto object-contain">
                                </div>
                                <div class="flex h-32 w-64 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/EvolvingSolutions_Black.webp') }}" alt="CloudFrame partner ecosystem logo - Evolving Solutions" class="max-h-full w-auto object-contain">
                                </div>
                                <div class="flex h-32 w-64 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/Tech_Mahindra_New_Logo.svg.webp') }}" alt="CloudFrame partner ecosystem logo - Tech Mahindra" class="max-h-full w-auto object-contain">
                                </div>
                                <div class="flex h-32 w-64 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/epam.webp') }}" alt="CloudFrame partner ecosystem logo - EPAM" class="max-h-full w-auto object-contain">
                                </div>
                                <div class="flex h-32 w-64 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/New Era logo.webp') }}" alt="CloudFrame partner ecosystem logo - New Era" class="max-h-full w-auto object-contain">
                                </div>
                                <div class="flex h-32 w-64 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/microsoft logo.webp') }}" alt="CloudFrame partner ecosystem logo - Microsoft" class="max-h-full w-auto object-contain">
                                </div>
                                <div class="flex h-32 w-64 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/partners/GFT-Technologies_Logo_rgb_1.png') }}" alt="CloudFrame partner ecosystem logo - GFT" class="max-h-full w-auto object-contain">
                                </div>
                            </div>
                        {{-- </div>

                        <div class="relative flex overflow-x-hidden [mask-image:_linear-gradient(to_right,transparent_0,_black_128px,_black_calc(100%-128px),transparent_100%)]"> --}}
                            <div class="animate-marquee-right flex min-w-full shrink-0 items-center gap-6 py-4">
                                <div class="flex h-32 w-64 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/azure.webp') }}" alt="CloudFrame partner ecosystem logo - Azure" class="max-h-full w-auto object-contain">
                                </div>
                                <div class="flex h-32 w-64 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/Amazon_Web_Services_Logo-kl.webp') }}" alt="CloudFrame partner ecosystem logo - AWS" class="max-h-full w-auto object-contain">
                                </div>
                                <div class="flex h-32 w-64 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/googlecloud.webp') }}" alt="CloudFrame partner ecosystem logo - Google Cloud" class="max-h-full w-auto object-contain">
                                </div>
                                <div class="flex h-32 w-64 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/IBM_logo.svg.webp') }}" alt="CloudFrame partner ecosystem logo - IBM" class="max-h-full w-auto object-contain">
                                </div>
                                <div class="flex h-32 w-64 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/azure.webp') }}" alt="CloudFrame partner ecosystem logo - Azure" class="max-h-full w-auto object-contain">
                                </div>
                                <div class="flex h-32 w-64 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/Amazon_Web_Services_Logo-kl.webp') }}" alt="CloudFrame partner ecosystem logo - AWS" class="max-h-full w-auto object-contain">
                                </div>
                                <div class="flex h-32 w-64 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/googlecloud.webp') }}" alt="CloudFrame partner ecosystem logo - Google Cloud" class="max-h-full w-auto object-contain">
                                </div>
                                <div class="flex h-32 w-64 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/[0.03] p-6 backdrop-blur-sm transition-transform hover:scale-105">
                                    <img src="{{ asset('website/assets/IBM_logo.svg.webp') }}" alt="CloudFrame partner ecosystem logo - IBM" class="max-h-full w-auto object-contain">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- <section class="py-20 border-y border-slate-800/50">
            <div class="max-w-6xl mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-3xl lg:text-4xl font-bold mb-8">Partnership Advantages</h2>
                    <p class="text-base text-slate-400 leading-relaxed">Built for Scale. Designed for Impact.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <div class="p-6 rounded-lg border border-gray-200 hover:border-blue-400 hover:shadow-xl transition-all duration-300">
                        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-dollar-sign w-6 h-6 text-blue-600">
                                <line x1="12" x2="12" y1="2" y2="22"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg></div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Revenue Acceleration</h3>
                        <p class="text-gray-600 leading-relaxed">Unlock new revenue streams by offering deterministic mainframe modernization to your enterprise clients. CloudFrame's proven technology reduces project risk and accelerates deal closure.</p>
                    </div>
                    <div class="p-6 rounded-lg border border-gray-200 hover:border-blue-400 hover:shadow-xl transition-all duration-300">
                        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users w-6 h-6 text-blue-600">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg></div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Joint Go-to-Market</h3>
                        <p class="text-gray-600 leading-relaxed">Co-branded campaigns, joint customer events, and shared pipeline development. Our alliance team works alongside yours to identify and win high-value modernization engagements.</p>
                    </div>
                    <div class="p-6 rounded-lg border border-gray-200 hover:border-blue-400 hover:shadow-xl transition-all duration-300">
                        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-graduation-cap w-6 h-6 text-blue-600">
                                <path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"></path>
                                <path d="M22 10v6"></path>
                                <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
                            </svg></div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Technical Enablement</h3>
                        <p class="text-gray-600 leading-relaxed">Deep-dive training on Atlas and CodeNavigator. Your teams gain certified expertise in COBOL-to-Java transformation, knowledge graph generation, and cloud-native deployment patterns.</p>
                    </div>
                    <div class="p-6 rounded-lg border border-gray-200 hover:border-blue-400 hover:shadow-xl transition-all duration-300">
                        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-rocket w-6 h-6 text-blue-600">
                                <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"></path>
                                <path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"></path>
                                <path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"></path>
                                <path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"></path>
                            </svg></div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Accelerated Delivery</h3>
                        <p class="text-gray-600 leading-relaxed">Cut transformation timelines with CloudFrame's deterministic engine that handles the heavy lifting — your teams focus on architecture, integration, and client success.</p>
                    </div>
                    <div class="p-6 rounded-lg border border-gray-200 hover:border-blue-400 hover:shadow-xl transition-all duration-300">
                        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chart-column w-6 h-6 text-blue-600">
                                <path d="M3 3v16a2 2 0 0 0 2 2h16"></path>
                                <path d="M18 17V9"></path>
                                <path d="M13 17V5"></path>
                                <path d="M8 17v-3"></path>
                            </svg></div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Measurable Impact</h3>
                        <p class="text-gray-600 leading-relaxed">Every migration is backed by functional equivalence and numerical precision. Demonstrate quantifiable results: MIPS reduction, cost savings, and performance benchmarks your clients can trust.</p>
                    </div>
                    <div class="p-6 rounded-lg border border-gray-200 hover:border-blue-400 hover:shadow-xl transition-all duration-300">
                        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bot w-6 h-6 text-blue-600">
                                <path d="M12 8V4H8"></path>
                                <rect width="16" height="12" x="4" y="8" rx="2"></rect>
                                <path d="M2 14h2"></path>
                                <path d="M20 14h2"></path>
                                <path d="M15 13v2"></path>
                                <path d="M9 13v2"></path>
                            </svg></div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Agentic AI Integration</h3>
                        <p class="text-gray-600 leading-relaxed">Leverage CloudFrame's transformation platform combining deterministic and generative models across the entire modernization journey — from discovery to optimization.</p>
                    </div>
                </div>
            </div>
        </section> --}}

        <section class="py-24 border-y border-slate-800/50 transition-colors duration-500">
            <div class="max-w-6xl mx-auto px-6">
                <div class="text-center mb-20">
                    <h2 class="text-3xl lg:text-4xl font-bold mb-6">Partnership Advantages</h2>
                    <p class="text-base text-slate-400 leading-relaxed">Built for Scale. Designed for Impact.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                    <div class="group p-8 rounded-2xl border border-slate-800 bg-white/[0.02] hover:bg-white/[0.05] hover:border-blue-500/50 hover:shadow-[0_0_30px_-10px_rgba(59,130,246,0.3)] transition-all duration-300">
                        <div class="w-12 h-12 rounded-lg bg-blue-500/10 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-dollar-sign text-blue-400">
                                <line x1="12" x2="12" y1="2" y2="22"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl mb-3">Revenue Acceleration</h3>
                        <p class="text-slate-400 text-sm">Unlock new revenue streams by offering deterministic mainframe modernization to your enterprise clients. CloudFrame's proven technology reduces project risk and accelerates deal closure.</p>
                    </div>

                    <div class="group p-8 rounded-2xl border border-slate-800 bg-white/[0.02] hover:bg-white/[0.05] hover:border-blue-500/50 hover:shadow-[0_0_30px_-10px_rgba(59,130,246,0.3)] transition-all duration-300">
                        <div class="w-12 h-12 rounded-lg bg-blue-500/10 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users text-blue-400">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl mb-3">Joint Go-to-Market</h3>
                        <p class="text-slate-400 text-sm">Co-branded campaigns, joint customer events, and shared pipeline development. Our alliance team works alongside yours to identify and win high-value modernization engagements.</p>
                    </div>

                    <div class="group p-8 rounded-2xl border border-slate-800 bg-white/[0.02] hover:bg-white/[0.05] hover:border-blue-500/50 hover:shadow-[0_0_30px_-10px_rgba(59,130,246,0.3)] transition-all duration-300">
                        <div class="w-12 h-12 rounded-lg bg-blue-500/10 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-graduation-cap text-blue-400">
                                <path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"></path>
                                <path d="M22 10v6"></path>
                                <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl mb-3">Technical Enablement</h3>
                        <p class="text-slate-400 text-sm">Deep-dive training on Atlas and CodeNavigator. Your teams gain certified expertise in COBOL-to-Java transformation, knowledge graph generation, and cloud-native deployment patterns.</p>
                    </div>

                    <div class="group p-8 rounded-2xl border border-slate-800 bg-white/[0.02] hover:bg-white/[0.05] hover:border-blue-500/50 hover:shadow-[0_0_30px_-10px_rgba(59,130,246,0.3)] transition-all duration-300">
                        <div class="w-12 h-12 rounded-lg bg-blue-500/10 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-rocket text-blue-400">
                                <path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"></path>
                                <path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"></path>
                                <path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"></path>
                                <path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl mb-3">Accelerated Delivery</h3>
                        <p class="text-slate-400 text-sm">Cut transformation timelines with CloudFrame's deterministic engine that handles the heavy lifting — your teams focus on architecture, integration, and client success.</p>
                    </div>

                    <div class="group p-8 rounded-2xl border border-slate-800 bg-white/[0.02] hover:bg-white/[0.05] hover:border-blue-500/50 hover:shadow-[0_0_30px_-10px_rgba(59,130,246,0.3)] transition-all duration-300">
                        <div class="w-12 h-12 rounded-lg bg-blue-500/10 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chart-column text-blue-400">
                                <path d="M3 3v16a2 2 0 0 0 2 2h16"></path>
                                <path d="M18 17V9"></path>
                                <path d="M13 17V5"></path>
                                <path d="M8 17v-3"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl mb-3">Measurable Impact</h3>
                        <p class="text-slate-400 text-sm">Every migration is backed by functional equivalence and numerical precision. Demonstrate quantifiable results: MIPS reduction, cost savings, and performance benchmarks your clients can trust.</p>
                    </div>

                    <div class="group p-8 rounded-2xl border border-slate-800 bg-white/[0.02] hover:bg-white/[0.05] hover:border-blue-500/50 hover:shadow-[0_0_30px_-10px_rgba(59,130,246,0.3)] transition-all duration-300">
                        <div class="w-12 h-12 rounded-lg bg-blue-500/10 flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bot text-blue-400">
                                <path d="M12 8V4H8"></path>
                                <rect width="16" height="12" x="4" y="8" rx="2"></rect>
                                <path d="M2 14h2"></path>
                                <path d="M20 14h2"></path>
                                <path d="M15 13v2"></path>
                                <path d="M9 13v2"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl mb-3">Agentic AI Integration</h3>
                        <p class="text-slate-400 text-sm">Leverage CloudFrame's transformation platform combining deterministic and generative models across the entire modernization journey — from discovery to optimization.</p>
                    </div>

                </div>
            </div>
        </section>

        {{-- <section class="py-20">
            <div class="max-w-6xl mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-3xl lg:text-4xl font-bold text-center mb-12">Partnership Programs</h2>
                    <p class="text-base text-slate-400">Choose the partnership level that matches your goals</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="relative rounded-xl p-8 bg-white border border-gray-200">
                        <div class="text-center mb-6">
                            <h3 class="text-2xl font-bold mb-2 text-gray-900">Partner</h3>
                            <p class="text-lg text-gray-600">Get Started</p>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-5 h-5 mr-2 mt-0.5 flex-shrink-0 text-blue-600">
                                    <path d="M5 12h14"></path>
                                    <path d="m12 5 7 7-7 7"></path>
                                </svg><span class="text-gray-700">Access to CloudFrame platform</span></li>
                            <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-5 h-5 mr-2 mt-0.5 flex-shrink-0 text-blue-600">
                                    <path d="M5 12h14"></path>
                                    <path d="m12 5 7 7-7 7"></path>
                                </svg><span class="text-gray-700">Basic training resources</span></li>
                            <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-5 h-5 mr-2 mt-0.5 flex-shrink-0 text-blue-600">
                                    <path d="M5 12h14"></path>
                                    <path d="m12 5 7 7-7 7"></path>
                                </svg><span class="text-gray-700">Partner portal access</span></li>
                            <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-5 h-5 mr-2 mt-0.5 flex-shrink-0 text-blue-600">
                                    <path d="M5 12h14"></path>
                                    <path d="m12 5 7 7-7 7"></path>
                                </svg><span class="text-gray-700">Marketing materials</span></li>
                        </ul><button class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive h-10 rounded-md px-6 has-[&gt;svg]:px-4 w-full bg-blue-600 text-white hover:bg-blue-700">Get Started</button>
                    </div>
                    <div class="relative rounded-xl p-8 bg-blue-600 text-white shadow-2xl scale-105">
                        <div class="text-center mb-6">
                            <h3 class="text-2xl font-bold mb-2 text-white">Advanced</h3>
                            <p class="text-lg text-blue-100">Scale Operations</p>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-5 h-5 mr-2 mt-0.5 flex-shrink-0 text-blue-200">
                                    <path d="M5 12h14"></path>
                                    <path d="m12 5 7 7-7 7"></path>
                                </svg><span class="text-blue-50">Everything in Partner, plus:</span></li>
                            <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-5 h-5 mr-2 mt-0.5 flex-shrink-0 text-blue-200">
                                    <path d="M5 12h14"></path>
                                    <path d="m12 5 7 7-7 7"></path>
                                </svg><span class="text-blue-50">Advanced technical training</span></li>
                            <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-5 h-5 mr-2 mt-0.5 flex-shrink-0 text-blue-200">
                                    <path d="M5 12h14"></path>
                                    <path d="m12 5 7 7-7 7"></path>
                                </svg><span class="text-blue-50">Co-marketing opportunities</span></li>
                            <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-5 h-5 mr-2 mt-0.5 flex-shrink-0 text-blue-200">
                                    <path d="M5 12h14"></path>
                                    <path d="m12 5 7 7-7 7"></path>
                                </svg><span class="text-blue-50">Dedicated partner support</span></li>
                        </ul><button class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive h-10 rounded-md px-6 has-[&gt;svg]:px-4 w-full bg-white text-blue-600 hover:bg-gray-100">Learn More</button>
                    </div>
                    <div class="relative rounded-xl p-8 bg-white border border-gray-200">
                        <div class="text-center mb-6">
                            <h3 class="text-2xl font-bold mb-2 text-gray-900">Premier</h3>
                            <p class="text-lg text-gray-600">Strategic Alliance</p>
                        </div>
                        <ul class="space-y-3 mb-8">
                            <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-5 h-5 mr-2 mt-0.5 flex-shrink-0 text-blue-600">
                                    <path d="M5 12h14"></path>
                                    <path d="m12 5 7 7-7 7"></path>
                                </svg><span class="text-gray-700">Everything in Advanced, plus:</span></li>
                            <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-5 h-5 mr-2 mt-0.5 flex-shrink-0 text-blue-600">
                                    <path d="M5 12h14"></path>
                                    <path d="m12 5 7 7-7 7"></path>
                                </svg><span class="text-gray-700">Strategic planning sessions</span></li>
                            <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-5 h-5 mr-2 mt-0.5 flex-shrink-0 text-blue-600">
                                    <path d="M5 12h14"></path>
                                    <path d="m12 5 7 7-7 7"></path>
                                </svg><span class="text-gray-700">Priority product roadmap access</span></li>
                            <li class="flex items-start"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right w-5 h-5 mr-2 mt-0.5 flex-shrink-0 text-blue-600">
                                    <path d="M5 12h14"></path>
                                    <path d="m12 5 7 7-7 7"></path>
                                </svg><span class="text-gray-700">Executive sponsorship</span></li>
                        </ul><button class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive h-10 rounded-md px-6 has-[&gt;svg]:px-4 w-full bg-blue-600 text-white hover:bg-blue-700">Learn More</button>
                    </div>
                </div>
            </div>
        </section> --}}

        <section class="py-24 bg-[#020617]">
            <div class="max-w-6xl mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-3xl lg:text-4xl font-bold mb-6">Partnership Programs</h2>
                    <p class="text-base text-slate-400">Choose the partnership level that matches your goals</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">

                    <div class="relative rounded-2xl p-8 bg-white/[0.02] border border-slate-800 hover:border-slate-700 transition-all duration-300">
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold mb-2 text-white">Partner</h3>
                            <p class="text-blue-400 font-medium text-sm tracking-wide uppercase">Get Started</p>
                        </div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex items-start group">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-5 h-5 mr-3 text-blue-500 shrink-0">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span class="text-slate-300 text-sm leading-tight">Access to CloudFrame platform</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-5 h-5 mr-3 text-blue-500 shrink-0">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span class="text-slate-300 text-sm leading-tight">Basic training resources</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-5 h-5 mr-3 text-blue-500 shrink-0">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span class="text-slate-300 text-sm leading-tight">Partner portal access</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-5 h-5 mr-3 text-blue-500 shrink-0">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span class="text-slate-300 text-sm leading-tight">Marketing materials</span>
                            </li>
                        </ul>
                        <a href="{{ route('contact') }}" class="w-full block text-center py-3 px-6 rounded-lg bg-slate-800 text-white font-semibold hover:bg-slate-700 transition-colors border border-slate-700">
                            Get Started
                        </a>
                    </div>

                    <div class="relative rounded-2xl p-10 bg-gradient-to-b from-blue-600 to-blue-800 shadow-[0_20px_50px_rgba(59,130,246,0.2)] md:scale-110 z-10 border border-blue-400/30">
                        {{-- <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-white text-blue-700 px-4 py-1 rounded-full text-xs font-bold uppercase tracking-widest shadow-lg">
                            Most Popular
                        </div> --}}
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold mb-2 text-white">Advanced</h3>
                            <p class="text-blue-100 font-medium text-sm tracking-wide uppercase">Scale Operations</p>
                        </div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-5 h-5 mr-3 shrink-0">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span class="text-white text-sm font-medium leading-tight">Everything in Partner, plus:</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-5 h-5 mr-3 shrink-0">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span class="text-white text-sm font-medium leading-tight">Advanced technical training</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-5 h-5 mr-3 shrink-0">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span class="text-white text-sm font-medium leading-tight">Co-marketing opportunities</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-5 h-5 mr-3 shrink-0">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span class="text-white text-sm font-medium leading-tight">Dedicated partner support</span>
                            </li>
                        </ul>
                        <a href="{{ route('contact') }}" class="w-full block text-center py-4 px-6 rounded-lg bg-white text-blue-700 font-bold hover:bg-blue-50 transition-all shadow-xl">
                            Learn More
                        </a>
                    </div>

                    <div class="relative rounded-2xl p-8 bg-white/[0.02] border border-slate-800 hover:border-slate-700 transition-all duration-300">
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold mb-2 text-white">Premier</h3>
                            <p class="text-blue-400 font-medium text-sm tracking-wide uppercase">Strategic Alliance</p>
                        </div>
                        <ul class="space-y-4 mb-8">
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-5 h-5 mr-3 text-blue-500 shrink-0">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span class="text-slate-300 text-sm leading-tight">Everything in Advanced, plus:</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-5 h-5 mr-3 text-blue-500 shrink-0">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span class="text-slate-300 text-sm leading-tight">Strategic planning sessions</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-5 h-5 mr-3 text-blue-500 shrink-0">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span class="text-slate-300 text-sm leading-tight">Priority product roadmap access</span>
                            </li>
                            <li class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check w-5 h-5 mr-3 text-blue-500 shrink-0">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span class="text-slate-300 text-sm leading-tight">Executive sponsorship</span>
                            </li>
                        </ul>
                        <a href="{{ route('contact') }}" class="w-full block text-center py-3 px-6 rounded-lg bg-blue-600 text-white font-semibold hover:bg-blue-700 transition-colors">
                            Learn More
                        </a>
                    </div>

                </div>
            </div>
        </section>

        <section class="py-20 text-white border-t border-slate-800/50">
            <div class="site-container">
                <div class="max-w-3xl mx-auto text-center space-y-8">
                    <h2 class="text-3xl lg:text-4xl font-bold">
                        Ready to Transform Legacy into Velocity
                    </h2>
                    <p class="text-base text-slate-400 leading-relaxed">
                        Join the partner ecosystem that's redefining mainframe modernization. Contact our partnership team to explore collaboration opportunities.
                    </p>
                    <div class="max-w-lg mx-auto mt-14">
                        <div class="grid sm:grid-cols-2 gap-8 text-center">
                            <a href="{{ route('contact') }}" class="group flex justify-center items-center gap-2 px-8 py-4 bg-primary text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25">Contact Us
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                            <a href="https://calendly.com/jonathan-morris-CloudFrame/30min" class="group flex justify-center items-center gap-2 px-8 py-4 glass-card hover:bg-slate-800/80 text-white font-semibold rounded-xl transition-all">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-primary lucide lucide-calendar h-5 w-5">
                                    <path d="M8 2v4"></path>
                                    <path d="M16 2v4"></path>
                                    <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                                    <path d="M3 10h18"></path>
                                </svg> Schedule Demo
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- <section class="py-20 bg-gradient-to-r from-blue-900 via-blue-800 to-blue-900">
            <div class="max-w-4xl mx-auto px-6 text-center">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">Ready to Transform Legacy into Velocity</h2>
                <p class="text-xl text-blue-100 mb-8 leading-relaxed">Join the partner ecosystem that's redefining mainframe modernization. Contact our partnership team to explore collaboration opportunities.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center"><button class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive h-10 rounded-md has-[&gt;svg]:px-4 bg-white text-blue-900 hover:bg-gray-100 px-8 py-6 text-lg">Contact Us</button><button class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive border hover:text-accent-foreground dark:bg-input/30 dark:border-input dark:hover:bg-input/50 h-10 rounded-md has-[&gt;svg]:px-4 bg-blue-800/50 hover:bg-blue-700/50 text-white border-white/30 px-8 py-6 text-lg">Schedule Demo</button></div>
            </div>
        </section> --}}

        @include('website.layouts.includes.internal-links', [
            'links' => [
                ['label' => 'CodeNavigator', 'url' => route('codeNavigatorDetail')],
                ['label' => 'Atlas', 'url' => route('atlas')],
                ['label' => 'About Us', 'url' => route('about')],
                ]
                ])
                <!-- ['label' => 'Team', 'url' => route('team')] -->
    </div>
@endsection
