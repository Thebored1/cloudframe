@extends('website.layouts.main')

@section('title', 'Mainframe Modernization & COBOL Transformation Services  | CloudFrame')
@section('meta_description', 'CloudFrame Professional Services guide enterprises through mainframe modernization—from COBOL analysis to Java transformation and cloud deployment with reduced risk.')
@section('canonical', 'https://CloudFrame.com/pro-services')
@section('schema')
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Service",
            "name": "CloudFrame Professional Services",
            "provider": {
                "@type": "Organization",
                "name": "CloudFrame"
            },
            "url": "https://CloudFrame.com/pro-services",
            "description": "CloudFrame Professional Services guide enterprises through mainframe modernization—from COBOL analysis to Java transformation and cloud deployment with reduced risk."
        }
    </script>
@endsection

@section('breadcrumbs')
    @include('website.layouts.includes.breadcrumbs', [
        'crumbs' => [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Services']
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
@endsection

@section('content')
    <div>
        <section class="relative pt-32 pb-32 overflow-hidden bg-gradient-to-br from-[#1a2332] via-[#0f1a2e] to-[#0b1525] text-white">
            <!-- Animated gradient mesh -->
            <div class="absolute inset-0">
                <div class="absolute -top-40 -left-40 w-[500px] h-[500px] bg-gradient-to-r from-blue-500/30 to-cyan-500/30 rounded-full blur-3xl animate-pulse"></div>
                <div class="absolute top-1/2 right-0 w-[400px] h-[400px] bg-gradient-to-r from-purple-500/20 to-pink-500/20 rounded-full blur-3xl animate-spin"></div>
                <div class="absolute bottom-0 left-1/3 w-[600px] h-[600px] bg-gradient-to-r from-cyan-400/10 to-blue-400/10 rounded-full blur-3xl animate-pulse"></div>
            </div>

            <div class="absolute top-0 right-0 w-full h-full z-0 overflow-hidden">
                <video class="w-full h-full object-cover opacity-60 lg:opacity-100" style="mask-image: linear-gradient(to left, black 40%, transparent 100%); -webkit-mask-image: linear-gradient(to left, black 40%, transparent 100%);" autoplay muted loop playsinline id="myvideo">
                    <source src="{{ asset('website/assets/videos/proservices_hero_background2.mp4') }}" type="video/mp4" />
                </video>
            </div>

            <!-- Hero content -->
            <div class="site-container relative z-10">
                {{-- <span class="text-xs uppercase tracking-[0.2em] text-blue-300/80 font-medium mt-8">CloudFrame | CodeNavigator</span> --}}
                <span class="text-base tracking-[0.2em] font-medium mt-8">cloud<span class="text-primary">frame</span> | Professional Services</span>
                {{-- <h1 class="text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight mt-8">
                Transform COBOL to Java<br />
                with <span class="bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">Deterministic Precision</span>
            </h1> --}}
                <h1 class="text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight mt-8 mb-4">
                    Mainframe Modernization <span class="text-primary">Pro Services</span>
                </h1>
                <p class="text-base md:text-xl text-slate-300 leading-relaxed">CloudFrame Professional Services delivers seasoned expertise, helping you transform mainframe applications and manage risk with AI-enabled orchestration, validation, and governance.</p>
                <div class="max-w-lg mt-12">
                    <div class="grid sm:grid-cols-2 gap-8 text-center">
                        {{-- <a href="{{ route('codeNavigatorDetail') }}" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-base font-semibold">Request Demo</a>
                    <a href="{{ route('contact') }}" class="px-8 py-4 border border-blue-400/50 text-blue-200 hover:bg-blue-950/30 rounded-md text-base font-semibold">Contact Sales</a> --}}

                        <a href="{{ route('contact') }}" class="group flex justify-center items-center gap-2 px-8 py-4 bg-primary text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25">Get Started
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
                            </svg> Schedule Meeting
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <section class="py-20">
            <div class="site-container">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div class="relative aspect-video bg-gray-900 rounded-xl overflow-hidden shadow-2xl">
                        <img src="{{ asset('website/assets/images/mohammad-rahmani-W-LQbAUhE64-unsplash.webp') }}" alt="CloudFrame Professional Services guiding enterprise mainframe modernization and COBOL transformation" class="w-full h-full object-cover">
                    </div>
                    <div class="space-y-6">
                        <h2 class="text-3xl lg:text-4xl font-semibold">
                            We Specialize in Mainframe Modernization
                        </h2>
                        <p class="text-base text-slate-400 leading-relaxed">
                            CloudFrame Professional Services exists for one purpose: enabling successful mainframe modernization. With an exclusive focus on legacy transformation, every engagement is led by specialists whose expertise, processes, and execution model are purpose-built for complex, business-critical programs. CloudFrame brings unmatched insight with the industry's leading deterministic transformation technology, CodeNavigator, enabling modernization that is precise, predictable, and aligned to measurable business outcomes. Our global services team works seamlessly with your organization and its systems integrator partners to deliver mission-critical modernization initiatives with the scale, discipline, and accountability that enterprise leaders demand. CloudFrame offers a comprehensive set of mainframe modernization services from assessment and planning through code transformation, testing and optimization—all tailorable to meet your modernization strategy.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <section class="py-20">
            <div class="site-container">
                <div class="max-w-5xl mx-auto">
                    <div class="glass-card rounded-2xl p-12 border border-violet-500/20">
                        {{-- <div class="bg-white rounded-2xl p-12 shadow-sm border border-gray-200"> --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-quote size-12 text-primary mb-6 opacity-20">
                            <path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>
                            <path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>
                        </svg>
                        <blockquote class="text-2xl lg:text-2xl leading-relaxed mb-8">
                            "In my 35+ years of mainframe modernization, I've learned that the defining paradigm shift is moving from vertically scaled systems to horizontally scalable architectures—without disrupting the business even for a moment. That transition is complex and unforgiving, and it demands disciplined planning, proven strategy, and clear executive communication. At CloudFrame, this is our specialization. We bring the experience to lead successful transformation efforts—and the candor and confidence to advise when a strategy needs to be recalibrated to achieve measurable, real-world impact."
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
                                <span class="font-semibold">— Hans Otharsson</span>, COO
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="py-20">
            <div class="max-w-7xl mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-3xl lg:text-4xl font-bold text-center mb-8">The CloudFrame Delivery Model</h2>
                    <div class="text-base text-slate-400 text-justify max-w-4xl mx-auto mb-16 leading-relaxed">
                        <p>
                            CloudFrame Modernization Services delivers enterprise transformation through a disciplined, scalable, and partnership-driven methodology proven in complex Fortune 500 environments. We apply an incremental approach—starting with targeted programs to validate strategy and demonstrate measurable impact, then expand into a high-throughput modernization factory model that increases volume and velocity with controlled risk. Our services are designed to scale alongside client capabilities, building internal modernization expertise while maintaining governance and precision. By tightly aligning application SMEs, infrastructure teams, leadership, and CloudFrame specialists, we drive sustainable architectural change, measurable cost savings, and modernization outcomes delivered with confidence.
                        </p>
                    </div>
                </div>
                <div class="hidden lg:flex items-start justify-between">
                    <div class="flex items-start flex-1">
                        <div class="flex flex-col items-center flex-1">
                            <div class="flex items-center justify-center w-14 h-14 bg-blue-600 rounded-full mb-4 flex-shrink-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check h-7 w-7 text-white">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="m9 12 2 2 4-4"></path>
                                </svg></div>
                            <h3 class="mb-2 text-center">Assessment</h3>
                            <p class="text-slate-400 text-sm text-center">Analyze portfolio and define transformation strategy</p>
                        </div>
                        <div class="flex items-center pt-6 px-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right h-6 w-6 text-blue-400">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg></div>
                    </div>
                    <div class="flex items-start flex-1">
                        <div class="flex flex-col items-center flex-1">
                            <div class="flex items-center justify-center w-14 h-14 bg-blue-600 rounded-full mb-4 flex-shrink-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check h-7 w-7 text-white">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="m9 12 2 2 4-4"></path>
                                </svg></div>
                            <h3 class="mb-2 text-center">Planning</h3>
                            <p class="text-slate-400 text-sm text-center">Establish roadmap and governance framework</p>
                        </div>
                        <div class="flex items-center pt-6 px-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right h-6 w-6 text-blue-400">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg></div>
                    </div>
                    <div class="flex items-start flex-1">
                        <div class="flex flex-col items-center flex-1">
                            <div class="flex items-center justify-center w-14 h-14 bg-blue-600 rounded-full mb-4 flex-shrink-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check h-7 w-7 text-white">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="m9 12 2 2 4-4"></path>
                                </svg></div>
                            <h3 class="mb-2 text-center">Transformation</h3>
                            <p class="text-slate-400 text-sm text-center">Execute deterministic code transformation</p>
                        </div>
                        <div class="flex items-center pt-6 px-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right h-6 w-6 text-blue-400">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg></div>
                    </div>
                    <div class="flex items-start flex-1">
                        <div class="flex flex-col items-center flex-1">
                            <div class="flex items-center justify-center w-14 h-14 bg-blue-600 rounded-full mb-4 flex-shrink-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check h-7 w-7 text-white">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="m9 12 2 2 4-4"></path>
                                </svg></div>
                            <h3 class="mb-2 text-center">Validation</h3>
                            <p class="text-slate-400 text-sm text-center">Verify functional equivalence and performance</p>
                        </div>
                        <div class="flex items-center pt-6 px-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right h-6 w-6 text-blue-400">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg></div>
                    </div>
                    <div class="flex items-start flex-1">
                        <div class="flex flex-col items-center flex-1">
                            <div class="flex items-center justify-center w-14 h-14 bg-blue-600 rounded-full mb-4 flex-shrink-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check h-7 w-7 text-white">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="m9 12 2 2 4-4"></path>
                                </svg></div>
                            <h3 class="mb-2 text-center">Deployment</h3>
                            <p class="text-slate-400 text-sm text-center">Migrate to modern cloud-native environment</p>
                        </div>
                        <div class="flex items-center pt-6 px-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right h-6 w-6 text-blue-400">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg></div>
                    </div>
                    <div class="flex items-start flex-1">
                        <div class="flex flex-col items-center flex-1">
                            <div class="flex items-center justify-center w-14 h-14 bg-blue-600 rounded-full mb-4 flex-shrink-0"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check h-7 w-7 text-white">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="m9 12 2 2 4-4"></path>
                                </svg></div>
                            <h3 class="mb-2 text-center">Optimization</h3>
                            <p class="text-slate-400 text-sm text-center">Enhance performance and enable sustainability</p>
                        </div>
                    </div>
                </div>
                <div class="lg:hidden space-y-6">
                    <div>
                        <div class="flex items-start gap-4 p-6 border border-gray-200 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check h-6 w-6 text-blue-600 flex-shrink-0 mt-1">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                            <div class="flex-1">
                                <h3 class="mb-2">Assessment</h3>
                                <p class="text-slate-400">Analyze portfolio and define transformation strategy</p>
                            </div>
                        </div>
                        <div class="flex justify-center py-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right h-6 w-6 text-blue-400 rotate-90">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg></div>
                    </div>
                    <div>
                        <div class="flex items-start gap-4 p-6 border border-gray-200 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check h-6 w-6 text-blue-600 flex-shrink-0 mt-1">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                            <div class="flex-1">
                                <h3 class="mb-2">Planning</h3>
                                <p class="text-slate-400">Establish roadmap and governance framework</p>
                            </div>
                        </div>
                        <div class="flex justify-center py-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right h-6 w-6 text-blue-400 rotate-90">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg></div>
                    </div>
                    <div>
                        <div class="flex items-start gap-4 p-6 border border-gray-200 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check h-6 w-6 text-blue-600 flex-shrink-0 mt-1">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                            <div class="flex-1">
                                <h3 class="mb-2">Transformation</h3>
                                <p class="text-slate-400">Execute deterministic code transformation</p>
                            </div>
                        </div>
                        <div class="flex justify-center py-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right h-6 w-6 text-blue-400 rotate-90">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg></div>
                    </div>
                    <div>
                        <div class="flex items-start gap-4 p-6 border border-gray-200 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check h-6 w-6 text-blue-600 flex-shrink-0 mt-1">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                            <div class="flex-1">
                                <h3 class="mb-2">Validation</h3>
                                <p class="text-slate-400">Verify functional equivalence and performance</p>
                            </div>
                        </div>
                        <div class="flex justify-center py-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right h-6 w-6 text-blue-400 rotate-90">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg></div>
                    </div>
                    <div>
                        <div class="flex items-start gap-4 p-6 border border-gray-200 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check h-6 w-6 text-blue-600 flex-shrink-0 mt-1">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                            <div class="flex-1">
                                <h3 class="mb-2">Deployment</h3>
                                <p class="text-slate-400">Migrate to modern cloud-native environment</p>
                            </div>
                        </div>
                        <div class="flex justify-center py-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right h-6 w-6 text-blue-400 rotate-90">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg></div>
                    </div>
                    <div>
                        <div class="flex items-start gap-4 p-6 border border-gray-200 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check h-6 w-6 text-blue-600 flex-shrink-0 mt-1">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="m9 12 2 2 4-4"></path>
                            </svg>
                            <div class="flex-1">
                                <h3 class="mb-2">Optimization</h3>
                                <p class="text-slate-400">Enhance performance and enable sustainability</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 border-t border-slate-800/50">
            <div class="site-container">
                <div class="max-w-6xl mx-auto">
                    <h2 class="text-3xl lg:text-4xl font-bold text-center mb-12">
                        Why CloudFrame Professional Services?
                    </h2>
                    <div class="grid md:grid-cols-3 gap-6">
                        <div class="glass-card rounded-2xl p-8 border border-violet-500/20 group">
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-lg mb-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trending-up h-6 w-6 text-blue-600">
                                    <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline>
                                    <polyline points="16 7 22 7 22 13"></polyline>
                                </svg>
                            </div>
                            {{-- <h3 class="text-xl mb-2">Incremental Modernization</h3> --}}
                            <h3 class="text-xl mb-2">Crawl. Walk. Run.</h3>
                            <p class="text-slate-400 text-sm mb-4">
                                In partnership with CloudFrame Professional Services, you advance transformation through a structured crawl-walk-run approach tailored to your technical and operational landscape. Early wins reduce risk, validate direction, and generate momentum, enabling confident expansion at each stage. As modernization progresses, internal teams build capability while delivery scales in a controlled, repeatable way—supporting sustainable, long-term change without disrupting business operations.
                            </p>
                        </div>
                        <div class="glass-card rounded-2xl p-8 border border-violet-500/20 group">
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-lg mb-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-factory h-6 w-6 text-blue-600">
                                    <path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"></path>
                                    <path d="M17 18h1"></path>
                                    <path d="M12 18h1"></path>
                                    <path d="M7 18h1"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl mb-2">Scalable Factory Model</h3>
                            <p class="text-slate-400 text-sm mb-4">
                                Leverage deep domain expertise within CloudFrame Professional Services alongside a structured factory model to grow capacity, expand breadth of SME coverage, and accelerate delivery across your application portfolio. This approach enables parallel execution, consistent quality, and controlled expansion—supporting enterprise-wide transformation with confidence.
                            </p>
                        </div>
                        <div class="glass-card rounded-2xl p-8 border border-violet-500/20 group">
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-lg mb-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-building2 lucide-building-2 h-6 w-6 text-blue-600">
                                    <path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"></path>
                                    <path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"></path>
                                    <path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"></path>
                                    <path d="M10 6h4"></path>
                                    <path d="M10 10h4"></path>
                                    <path d="M10 14h4"></path>
                                    <path d="M10 18h4"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl mb-2">Enterprise Scale Portfolio</h3>
                            <p class="text-slate-400 text-sm mb-4">
                                With CloudFrame Professional Services, you succeed by operating through a structured factory model that aligns modernization specialists, application SMEs, infrastructure teams, and executive leadership around shared objectives. This coordinated, production-oriented approach enables consistent execution, repeatable governance, and controlled quality at scale—allowing you to expand transformation volume without sacrificing accuracy, transparency, or business continuity.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 border-t border-slate-800/50">
            <div class="site-container">
                <div class="max-w-6xl mx-auto">
                    <h2 class="text-3xl lg:text-4xl font-bold text-center mb-8 text-white">
                        CloudFrame Services Offerings
                    </h2>
                    <div class="text-base text-slate-400 text-justify max-w-4xl mx-auto mb-16 leading-relaxed">
                        <p>
                            CloudFrame offers defined delivery structures aligned to your organization's capacity, governance model, and risk posture. Each delivery model establishes clear ownership and execution of responsibility while maintaining the same standard of precision, validation, and control.
                        </p>
                    </div>
                    <div class="grid gap-8">
                        <div class="group relative bg-slate-900/40 border border-slate-800 rounded-2xl p-8 hover:border-blue-500/50 transition-all duration-300 shadow-xl">
                            <div class="flex flex-col lg:flex-row gap-8">
                                <div class="flex-shrink-0">
                                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl mb-4 shadow-lg shadow-blue-500/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"></path>
                                        </svg>
                                    </div>
                                    <div class="block text-center px-3 py-1 bg-blue-500/10 border border-blue-500/20 text-blue-400 rounded-md text-xs font-bold uppercase tracking-wider">Execute</div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-blue-400 transition-colors">CloudFrame-Led Modernization</h3>
                                    <p class="text-slate-400 mb-4 italic">End to End. We Lead and Deliver.</p>
                                    <p class="text-sm font-semibold text-slate-300 mb-4 bg-slate-800/50 inline-block px-3 py-1 rounded">Ideal for organizations prioritizing speed, clear accountability, and measurable results.</p>
                                    <p class="text-slate-400 leading-relaxed">CloudFrame assumes full responsibility for strategy, assessment, transformation, validation, deployment, and steady-state readiness. We lead execution with structured governance, automation, and measurable controls to ensure full transparency and precision at every stage of the delivery cycle. This services model delivers modernization with velocity, defined accountability, and deterministic outcomes.</p>
                                </div>
                            </div>
                        </div>
                        <div class="group relative bg-slate-900/40 border border-slate-800 rounded-2xl p-8 hover:border-blue-500/50 transition-all duration-300 shadow-xl">
                            <div class="flex flex-col lg:flex-row gap-8">
                                <div class="flex-shrink-0">
                                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl mb-4 shadow-lg shadow-blue-500/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                            <circle cx="9" cy="7" r="4"></circle>
                                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                        </svg>
                                    </div>
                                    <div class="block text-center px-3 py-1 bg-blue-500/10 border border-blue-500/20 text-blue-400 rounded-md text-xs font-bold uppercase tracking-wider">Enable</div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-blue-400 transition-colors">Client-Led Modernization, Powered by CloudFrame</h3>
                                    <p class="text-slate-400 mb-4 italic">You Lead. We Enable Your Team.</p>
                                    <p class="text-sm font-semibold text-slate-300 mb-4 bg-slate-800/50 inline-block px-3 py-1 rounded">Ideal for organizations building internal modernization capability.</p>
                                    <p class="text-slate-400 leading-relaxed">CloudFrame works directly with your subject matter experts, pairing your application and operational knowledge with our modernization platform and structured delivery methodology. We provide architecture guidance, transformation tooling, quality controls, and program guardrails while your team retains execution ownership and decision authority. This model accelerates progress while strengthening internal capability and preserving long-term control.</p>
                                </div>
                            </div>
                        </div>
                        <div class="group relative bg-slate-900/40 border border-slate-800 rounded-2xl p-8 hover:border-blue-500/50 transition-all duration-300 shadow-xl">
                            <div class="flex flex-col lg:flex-row gap-8">
                                <div class="flex-shrink-0">
                                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl mb-4 shadow-lg shadow-blue-500/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m11 17 2 2a1 1 0 1 0 3-3"></path>
                                            <path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"></path>
                                            <path d="m21 3 1 11h-2"></path>
                                            <path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"></path>
                                            <path d="M3 4h8"></path>
                                        </svg>
                                    </div>
                                    <div class="block text-center px-3 py-1 bg-blue-500/10 border border-blue-500/20 text-blue-400 rounded-md text-xs font-bold uppercase tracking-wider">Empower</div>
                                </div>
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-blue-400 transition-colors">SI-Led Delivery, Strengthened by CloudFrame</h3>
                                    <p class="text-slate-400 mb-4 italic">We Enable your Systems Integrator.</p>
                                    <p class="text-sm font-semibold text-slate-300 mb-4 bg-slate-800/50 inline-block px-3 py-1 rounded">Ideal for enterprises standardizing on a strategic Systems Integrator.</p>
                                    <p class="text-slate-400 leading-relaxed">Your chosen Systems Integrator leads the modernization program while CloudFrame enables execution with platform tooling, architectural guardrails, and precision validation controls. We reinforce functional equivalence, numeric accuracy, and transformation discipline across the entire delivery lifecycle. This structure reduces risk and ensures consistent, predictable outcomes at scale.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-16">
                        <a href="{{ route('contact') }}" class="group inline-flex justify-center items-center gap-2 px-8 py-4 bg-primary text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25">Learn More
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 border-t border-slate-800/50">
            <div class="site-container">
                <div class="max-w-6xl mx-auto">
                    <h2 class="text-3xl lg:text-4xl font-bold text-center mb-12">
                        CloudFrame Modernization Offerings
                    </h2>
                    <div class="grid md:grid-cols-3 gap-6">
                        <div class="glass-card rounded-2xl p-8 border border-violet-500/20 group">
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin h-6 w-6 text-white">
                                    <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                            </div>
                            <h3 class="text-xl mb-2">Modernization Strategy &amp; Road-mapping</h3>
                            <p class="text-slate-400 text-sm mb-4">
                                Define the right transformation path through a clear assessment of your applications, dependencies, and business priorities. Align the modernization strategy to your goals, risk tolerance, and expected outcomes. Using an enterprise-proven, structured methodology with built-in checkpoints, each phase is executed with precision and control to reduce risk and protect business continuity.
                            </p>
                        </div>
                        <div class="glass-card rounded-2xl p-8 border border-violet-500/20 group">
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-code h-6 w-6 text-white">
                                    <polyline points="16 18 22 12 16 6"></polyline>
                                    <polyline points="8 6 2 12 8 18"></polyline>
                                </svg></div>
                            <h3 class="text-xl mb-2">Accelerated Code Transformation Services</h3>
                            <p class="text-slate-400 text-sm mb-4">
                                Leverage CodeNavigator's deterministic engine to transform code quickly and accurately while preserving functional equivalence. This approach reduces manual effort, shortens timelines, and lowers modernization costs. The result is faster, more predictable transformation with velocity and confidence.
                            </p>
                        </div>
                        <div class="glass-card rounded-2xl p-8 border border-violet-500/20 group">
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text h-6 w-6 text-white">
                                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
                                    <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                                    <path d="M10 9H8"></path>
                                    <path d="M16 13H8"></path>
                                    <path d="M16 17H8"></path>
                                </svg></div>
                            <h3 class="text-xl mb-2">Application Documentation &amp; Optimization</h3>
                            <p class="text-slate-400 text-sm mb-4">
                                Unlock deep insight into your COBOL environment through automated documentation that clarifies structure, dependencies, and business logic. Surface technical debt, usage trends, and optimization opportunities to support smarter modernization decisions with reduced risk.
                            </p>
                        </div>

                        <div class="glass-card rounded-2xl p-8 border border-violet-500/20 group">
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package h-6 w-6 text-white">
                                <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"></path>
                                <path d="M12 22V12"></path>
                                <polyline points="3.29 7 12 12 20.71 7"></polyline>
                                <path d="m7.5 4.27 9 5.15"></path>
                            </svg></div>
                            <h3 class="text-xl mb-2">End-to-End Modernization Delivery</h3>
                            <p class="text-slate-400 text-sm mb-4">
                                CloudFrame manages the complete modernization lifecycle—from extracting mainframe source to delivering production-ready cloud-native applications. With structured governance and proactive risk management, we address both expected challenges and hidden complexities to ensure predictable outcomes.
                            </p>
                        </div>
                        <div class="glass-card rounded-2xl p-8 border border-violet-500/20 group">
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-factory h-6 w-6 text-white">
                                <path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"></path>
                                <path d="M17 18h1"></path>
                                <path d="M12 18h1"></path>
                                <path d="M7 18h1"></path>
                            </svg></div>
                            <h3 class="text-xl mb-2">Factory Model Enablement (Multi-Project)</h3>
                            <p class="text-slate-400 text-sm mb-4">
                                Deploy a factory-based delivery model designed to scale modernization across portfolios. With standardized processes and embedded oversight, you achieve higher volume transformation without sacrificing precision or control.
                            </p>
                        </div>
                        <div class="glass-card rounded-2xl p-8 border border-violet-500/20 group">
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-graduation-cap h-6 w-6 text-white">
                                <path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"></path>
                                <path d="M22 10v6"></path>
                                <path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"></path>
                            </svg></div>
                            <h3 class="text-xl mb-2">Knowledge Transfer &amp; Sustainment Readiness</h3>
                            <p class="text-slate-400 text-sm mb-4">
                                We prepare your organization to fully own and operate the modernized environment—whether deployed on-premise, in a hybrid model, or in the cloud. Through hands-on guidance and structured knowledge transfer, your team is equipped to confidently manage and evolve the system from day one.
                            </p>
                        </div>
                    </div>

                    <div class="text-center mt-16">
                        <a href="{{ route('contact') }}" class="group inline-flex justify-center items-center gap-2 px-8 py-4 bg-primary text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25">Learn More
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 border-t border-slate-800/50 text-white">
            <div class="max-w-6xl mx-auto px-6">
                <div class="text-center mb-16">
                    <h2 class="text-3xl lg:text-4xl font-bold text-center mb-12">Measured Modernization Outcomes</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-white/10 rounded-lg mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trending-up h-8 w-8 text-primary">
                                <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline>
                                <polyline points="16 7 22 7 22 13"></polyline>
                            </svg>
                        </div>
                        <div class="text-3xl lg:text-4xl font-bold mb-4 text-white">70%</div>
                        <div class="text-blue-100 text-base leading-relaxed">Faster Time to Transformation</div>
                    </div>
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-white/10 rounded-lg mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield h-8 w-8 text-primary">
                                <path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"></path>
                            </svg>
                        </div>
                        <div class="text-3xl lg:text-4xl font-bold mb-4 text-white">50%</div>
                        <div class="text-blue-100 text-base leading-relaxed">Lower Transformation Risk up to 50%</div>
                    </div>
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-white/10 rounded-lg mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-zap h-8 w-8 text-primary">
                                <path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"></path>
                            </svg>
                        </div>
                        <div class="text-3xl lg:text-4xl font-bold mb-4 text-white">12×</div>
                        <div class="text-blue-100 text-base leading-relaxed">Up to 12x Higher Modernization Velocity</div>
                    </div>
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-white/10 rounded-lg mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-code-xml h-8 w-8 text-primary">
                                <path d="m18 16 4-4-4-4"></path>
                                <path d="m6 8-4 4 4 4"></path>
                                <path d="m14.5 4-5 16"></path>
                            </svg>
                        </div>
                        <div class="text-3xl lg:text-4xl font-bold mb-4 text-white">100M+</div>
                        <div class="text-blue-100 text-base leading-relaxed">Lines of COBOL Successfully Transformed</div>
                    </div>
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-white/10 rounded-lg mb-6"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-gauge h-8 w-8 text-primary">
                                <path d="m12 14 4-4"></path>
                                <path d="M3.34 19a10 10 0 1 1 17.32 0"></path>
                            </svg></div>
                        <div class="text-3xl lg:text-4xl font-bold mb-4 text-white">100K+</div>
                        <div class="text-blue-100 text-base leading-relaxed">MIPS Retired from Legacy Infrastructure</div>
                    </div>
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-white/10 rounded-lg mb-6"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-building h-8 w-8 text-primary">
                                <rect width="16" height="20" x="4" y="2" rx="2" ry="2"></rect>
                                <path d="M9 22v-4h6v4"></path>
                                <path d="M8 6h.01"></path>
                                <path d="M16 6h.01"></path>
                                <path d="M12 6h.01"></path>
                                <path d="M12 10h.01"></path>
                                <path d="M12 14h.01"></path>
                                <path d="M16 10h.01"></path>
                                <path d="M16 14h.01"></path>
                                <path d="M8 10h.01"></path>
                                <path d="M8 14h.01"></path>
                            </svg></div>
                        <div class="text-3xl lg:text-4xl font-bold mb-4 text-white">20+</div>
                        <div class="text-blue-100 text-base leading-relaxed">Proven Deployments at Fortune 500 Enterprises</div>
                    </div>
                </div>
            </div>
        </section>

        @if(0==1)
            <section class="py-20">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="text-center mb-16">
                        <h2 class="text-3xl lg:text-4xl font-bold text-center mb-12">Partner Success Stories</h2>
                    </div>
                    <div class="grid md:grid-cols-3 gap-8">
                        <div class="bg-gradient-to-br from-slate-50 to-gray-100 p-8 rounded-lg border border-gray-200"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-quote h-8 w-8 text-blue-600 mb-4 opacity-50">
                                <path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>
                                <path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>
                            </svg>
                            <blockquote class="text-gray-700 mb-6 italic leading-relaxed">"CloudFrame brought deep modernization expertise and a proven methodology that transformed our complex legacy systems with precision and minimal business disruption. Their factory model enabled us to scale transformation across our entire portfolio."</blockquote>
                            <footer>
                                <div class="font-medium text-gray-900">Leading Systems Integrator Partner</div>
                                <div class="text-sm text-gray-600">Global Modernization Practice</div>
                            </footer>
                        </div>
                        <div class="bg-gradient-to-br from-slate-50 to-gray-100 p-8 rounded-lg border border-gray-200"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-quote h-8 w-8 text-blue-600 mb-4 opacity-50">
                                <path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>
                                <path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>
                            </svg>
                            <blockquote class="text-gray-700 mb-6 italic leading-relaxed">"The CloudFrame team demonstrated exceptional technical depth and program governance throughout our engagement. Their deterministic transformation approach gave us the confidence needed for mission-critical applications."</blockquote>
                            <footer>
                                <div class="font-medium text-gray-900">Fortune 100 Financial Services</div>
                                <div class="text-sm text-gray-600">Enterprise Architecture</div>
                            </footer>
                        </div>
                        <div class="bg-gradient-to-br from-slate-50 to-gray-100 p-8 rounded-lg border border-gray-200"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-quote h-8 w-8 text-blue-600 mb-4 opacity-50">
                                <path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>
                                <path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"></path>
                            </svg>
                            <blockquote class="text-gray-700 mb-6 italic leading-relaxed">"Working with CloudFrame Professional Services, we achieved modernization outcomes that exceeded our expectations—both in velocity and quality. Their collaborative approach strengthened our internal capabilities while delivering measurable results."</blockquote>
                            <footer>
                                <div class="font-medium text-gray-900">Global Technology Partner</div>
                                <div class="text-sm text-gray-600">Modernization Services Division</div>
                            </footer>
                        </div>
                    </div>
                </div>
            </section>
            
            <section class="py-20">
                <div class="max-w-7xl mx-auto px-6">
                    <div class="text-center mb-16">
                        <h2 class="text-3xl lg:text-4xl font-bold text-center mb-12">Resources</h2>
                    </div>
                    <div class="grid md:grid-cols-3 gap-8">
                        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition-shadow border border-gray-200">
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-lg mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text h-6 w-6 text-blue-600">
                                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
                                    <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                                    <path d="M10 9H8"></path>
                                    <path d="M16 13H8"></path>
                                    <path d="M16 17H8"></path>
                                </svg></div>
                            <div class="text-xs text-blue-600 font-medium mb-2 uppercase tracking-wider">White Paper</div>
                            <h3 class="mb-3">The CloudFrame Services Advantage</h3>
                            <p class="text-gray-600 text-sm mb-6 leading-relaxed">Discover how CloudFrame Professional Services delivers measurable modernization outcomes through proven methodology, deep expertise, and enterprise-scale execution.</p><button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive border bg-background text-foreground hover:bg-accent hover:text-accent-foreground dark:bg-input/30 dark:border-input dark:hover:bg-input/50 h-9 px-4 py-2 has-[&gt;svg]:px-3 w-full"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-download h-4 w-4 mr-2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" x2="12" y1="15" y2="3"></line>
                                </svg>Download</button>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition-shadow border border-gray-200">
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-lg mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text h-6 w-6 text-blue-600">
                                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
                                    <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                                    <path d="M10 9H8"></path>
                                    <path d="M16 13H8"></path>
                                    <path d="M16 17H8"></path>
                                </svg></div>
                            <div class="text-xs text-blue-600 font-medium mb-2 uppercase tracking-wider">Guide</div>
                            <h3 class="mb-3">Best Practices Guide</h3>
                            <p class="text-gray-600 text-sm mb-6 leading-relaxed">Learn proven strategies for successful mainframe modernization from planning through deployment and beyond.</p><button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive border bg-background text-foreground hover:bg-accent hover:text-accent-foreground dark:bg-input/30 dark:border-input dark:hover:bg-input/50 h-9 px-4 py-2 has-[&gt;svg]:px-3 w-full"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-download h-4 w-4 mr-2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" x2="12" y1="15" y2="3"></line>
                                </svg>Download</button>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition-shadow border border-gray-200">
                            <div class="inline-flex items-center justify-center w-12 h-12 bg-blue-100 rounded-lg mb-4"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text h-6 w-6 text-blue-600">
                                    <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path>
                                    <path d="M14 2v4a2 2 0 0 0 2 2h4"></path>
                                    <path d="M10 9H8"></path>
                                    <path d="M16 13H8"></path>
                                    <path d="M16 17H8"></path>
                                </svg></div>
                            <div class="text-xs text-blue-600 font-medium mb-2 uppercase tracking-wider">Blog</div>
                            <h3 class="mb-3">Mainframe Modernization Insights Blog</h3>
                            <p class="text-gray-600 text-sm mb-6 leading-relaxed">Explore expert perspectives on enterprise modernization with governance, validation, and quality controls built in.</p><button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive border bg-background text-foreground hover:bg-accent hover:text-accent-foreground dark:bg-input/30 dark:border-input dark:hover:bg-input/50 h-9 px-4 py-2 has-[&gt;svg]:px-3 w-full"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-download h-4 w-4 mr-2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" x2="12" y1="15" y2="3"></line>
                                </svg>Download</button>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <section class="py-20 text-white border-t border-slate-800/50">
            <div class="site-container">
                <div class="max-w-3xl mx-auto text-center space-y-8">
                    <h2 class="text-3xl lg:text-4xl font-bold">
                        Start Your Modernization Journey with CloudFrame
                    </h2>
                    <p class="text-base text-slate-400 leading-relaxed">
                        Transform your mainframe applications with confidence. Partner with the specialists who deliver enterprise-scale modernization with precision, velocity, and proven results.
                    </p>
                    <div class="max-w-lg mx-auto mt-14">
                        <div class="grid sm:grid-cols-2 gap-8 text-center">
                            <a href="{{ route('contact') }}" class="group flex justify-center items-center gap-2 px-8 py-4 bg-primary text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25">Get Started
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
                                </svg> Schedule Meeting
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    @include('website.layouts.includes.internal-links', [
        'links' => [
            ['label' => 'Partners', 'url' => route('partners')],
            ['label' => 'CodeNavigator', 'url' => route('codeNavigatorDetail')],
            ['label' => 'Atlas', 'url' => route('atlas')],
            ['label' => 'About Us', 'url' => route('about')],
            ['label' => 'Team', 'url' => route('team')]
        ]
    ])
@endsection
@section('js')
@endsection
