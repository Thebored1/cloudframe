@extends('website.layouts.main')

@section('title', 'COBOL to Java Modernization Platform | CodeNavigator')
@section('meta_description', 'CodeNavigator transforms COBOL applications into modern Java architectures with deterministic precision—reducing mainframe costs and accelerating cloud modernization.')
@section('canonical', 'https://CloudFrame.com/CodeNavigator')
@section('schema')
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Product",
            "name": "CodeNavigator",
            "brand": {
                "@type": "Organization",
                "name": "CloudFrame"
            },
            "url": "https://CloudFrame.com/CodeNavigator",
            "description": "CodeNavigator transforms COBOL applications into modern Java architectures with deterministic precision."
        }
    </script>
@endsection

@section('breadcrumbs')
    @include('website.layouts.includes.breadcrumbs', [
        'crumbs' => [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'CodeNavigator']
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
        <section class="relative pt-32 pb-48 overflow-hidden bg-gradient-to-br from-[#1a2332] via-[#0f1a2e] to-[#0b1525] text-white">
            <!-- Animated gradient mesh -->
            <div class="absolute inset-0">
                <div class="absolute -top-40 -left-40 w-[500px] h-[500px] bg-gradient-to-r from-blue-500/30 to-cyan-500/30 rounded-full blur-3xl animate-pulse"></div>
                <div class="absolute top-1/2 right-0 w-[400px] h-[400px] bg-gradient-to-r from-purple-500/20 to-pink-500/20 rounded-full blur-3xl animate-spin"></div>
                <div class="absolute bottom-0 left-1/3 w-[600px] h-[600px] bg-gradient-to-r from-cyan-400/10 to-blue-400/10 rounded-full blur-3xl animate-pulse"></div>
            </div>

            {{-- <video class="absolute top-0 left-0 w-full h-full object-cover z-0 curve-down" autoplay muted loop playsinline id="myvideo">
                <source src="{{ asset('website/assets/videos/14143391_640_360_25fps.mp4') }}" type="video/mp4" />
            </video> --}}
            <div class="absolute top-0 right-0 w-full lg:w-2/5 h-full z-0 overflow-hidden">
                <video class="w-full h-full object-cover opacity-60 lg:opacity-100" style="mask-image: linear-gradient(to left, black 40%, transparent 100%); -webkit-mask-image: linear-gradient(to left, black 40%, transparent 100%);" autoplay muted loop playsinline id="myvideo">
                    <source src="{{ asset('website/assets/videos/14143391_640_360_25fps.mp4') }}" type="video/mp4" />
                </video>
            </div>

            <!-- Hero content -->
            <div class="site-container relative z-10">
                {{-- <span class="text-xs uppercase tracking-[0.2em] text-blue-300/80 font-medium mt-8">CloudFrame | CodeNavigator</span> --}}
                <span class="text-base tracking-[0.2em] font-medium mt-8">cloud<span class="text-primary">frame</span> | CodeNavigator</span>
                {{-- <h1 class="text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight mt-8">
                    Transform COBOL to Java<br />
                    with <span class="bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">Deterministic Precision</span>
                </h1> --}}
                <h1 class="text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight mt-8">
                    Deterministic COBOL to Java<br />
                    <span class="text-primary">Modernization</span>
                </h1>
                <div class="max-w-lg mt-12">
                    <div class="grid sm:grid-cols-2 gap-8 text-center">
                        {{-- <a href="{{ route('codeNavigatorDetail') }}" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-base font-semibold">Request Demo</a>
                        <a href="{{ route('contact') }}" class="px-8 py-4 border border-blue-400/50 text-blue-200 hover:bg-blue-950/30 rounded-md text-base font-semibold">Contact Sales</a> --}}

                        <a href="#mission_critical_section" class="group flex justify-center items-center gap-2 px-8 py-4 bg-primary text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25">Learn More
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

        @if (0 == 1)
            <section class="relative h-screen flex items-center overflow-hidden bg-gradient-to-br from-[#1a2332] via-[#0f1a2e] to-[#0b1525] text-white">
                <!-- Animated gradient mesh -->
                <div class="absolute inset-0">
                    <div class="absolute -top-40 -left-40 w-[500px] h-[500px] bg-gradient-to-r from-blue-500/30 to-cyan-500/30 rounded-full blur-3xl animate-pulse"></div>
                    <div class="absolute top-1/2 right-0 w-[400px] h-[400px] bg-gradient-to-r from-purple-500/20 to-pink-500/20 rounded-full blur-3xl animate-spin"></div>
                    <div class="absolute bottom-0 left-1/3 w-[600px] h-[600px] bg-gradient-to-r from-cyan-400/10 to-blue-400/10 rounded-full blur-3xl animate-pulse"></div>
                </div>

                <!-- Subtle grid overlay -->
                <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff08_1px,transparent_1px),linear-gradient(to_bottom,#ffffff08_1px,transparent_1px)] bg-[size:4rem_4rem] opacity-20"></div>

                <!-- Floating tech visuals (clustered on right side) -->
                <div class="absolute inset-0 pointer-events-none">
                    <!-- Code symbols -->
                    <span class="absolute top-24 right-16 text-blue-400 text-4xl font-mono animate-float">{ }</span>
                    <span class="absolute top-1/3 right-32 text-cyan-400 text-3xl font-mono animate-float">&lt;/&gt;</span>
                    <span class="absolute top-1/2 right-20 text-green-400 text-xl font-mono animate-float">101010</span>
                    <span class="absolute bottom-1/3 right-24 text-purple-400 text-2xl font-mono animate-float">public</span>
                    <span class="absolute bottom-20 right-40 text-pink-400 text-2xl font-mono animate-float">class</span>
                    <span class="absolute top-2/3 right-10 text-yellow-400 text-xl font-mono animate-float">void()</span>
                    <span class="absolute bottom-10 right-1/2 text-red-400 text-xl font-mono animate-float">System.out</span>
                    <span class="absolute top-20 right-1/3 text-indigo-400 text-xl font-mono animate-float">static</span>
                    <span class="absolute top-10 right-28 text-teal-400 text-xl font-mono animate-float">main()</span>

                    <!-- Geometric shapes -->
                    <div class="absolute top-10 right-1/4 w-24 h-24 bg-gradient-to-r from-blue-500/30 to-cyan-500/30 rounded-full blur-2xl animate-ping"></div>
                    <div class="absolute top-1/4 right-1/4 w-16 h-16 border border-blue-400/50 rotate-12 animate-float"></div>
                    <div class="absolute top-2/4 right-1/3 w-20 h-20 border border-cyan-400/50 rounded-full animate-spin"></div>
                    <div class="absolute bottom-10 right-1/3 w-32 h-32 bg-gradient-to-r from-purple-500/20 to-pink-500/20 rounded-full blur-3xl animate-pulse"></div>
                    <div class="absolute top-1/4 right-1/2 w-12 h-12 border border-green-400/50 animate-float"></div>
                    <div class="absolute bottom-1/2 right-1/4 w-16 h-16 bg-gradient-to-r from-yellow-400/20 to-orange-400/20 rounded-full blur-xl animate-ping"></div>
                    <div class="absolute top-1/3 right-1/3 w-10 h-10 border border-red-400/50 animate-float"></div>
                    <div class="absolute top-2/3 right-1/2 w-14 h-14 border border-purple-400/50 rounded-lg animate-spin"></div>
                    <div class="absolute bottom-1/6 right-1/6 w-20 h-20 bg-gradient-to-r from-cyan-400/20 to-blue-400/20 rounded-full blur-2xl animate-pulse"></div>
                </div>

                <!-- Hero content -->
                <div class="site-container relative z-10">
                    <span class="text-xs uppercase tracking-[0.2em] text-blue-300/80 font-medium">CloudFrame | CodeNavigator</span>
                    {{-- <h1 class="text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight mt-8">
                        Transform COBOL to Java<br />
                        with <span class="bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">Deterministic Precision</span>
                    </h1> --}}
                    <h1 class="text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight mt-8">
                        Deterministic COBOL to Java<br />
                        <span class="text-primary">Modernization</span>
                    </h1>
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
        @endif

        {{-- <section class="relative min-h-[720px] max-h-[820px] h-screen flex items-center overflow-hidden bg-gradient-to-br from-[#2C2C34] via-[#1a2332] to-[#0f1a2e] text-white">
            <div class="site-container">
                <div class="grid lg:grid-cols-[60%_40%] gap-12 items-center">
                    <div class="space-y-6 z-10" style="opacity: 1; transform: none">
                        <div class="inline-block" style="opacity: 1">
                            <span class="text-xs uppercase tracking-[0.2em] text-blue-300/80 font-medium">CloudFrame | CodeNavigator</span>
                        </div>
                        <h1 class="text-5xl lg:text-6xl xl:text-7xl leading-tight" style="opacity: 1; transform: none">
                            Deterministic<br />COBOL to Java<br />
                            <span class="bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">Modernization</span>
                        </h1>
                        <div class="flex flex-wrap gap-4" style="opacity: 1; transform: none">
                            <button data-slot="button" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive h-10 rounded-md has-[&gt;svg]:px-4 bg-blue-600 hover:bg-blue-700 text-white px-8 py-6 text-base group">
                                Request Demo<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right size-5 ml-2 group-hover:translate-x-1 transition-transform">
                                    <path d="M5 12h14"></path>
                                    <path d="m12 5 7 7-7 7"></path>
                                </svg></button><button data-slot="button" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive hover:text-accent-foreground dark:bg-input/30 dark:border-input dark:hover:bg-input/50 h-10 rounded-md has-[&gt;svg]:px-4 border-2 border-blue-400/50 text-blue-200 hover:bg-blue-950/30 hover:border-blue-400 px-8 py-6 text-base group bg-transparent">
                                Contact Sales<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right size-5 ml-2 group-hover:translate-x-1 transition-transform">
                                    <path d="M5 12h14"></path>
                                    <path d="m12 5 7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="relative hidden lg:block" style="opacity: 1; transform: none">
                        <div class="absolute top-0 left-0 z-20 text-sm font-medium text-blue-300/70 bg-black/20 px-3 py-1 rounded backdrop-blur-sm">
                            CodeNavigator
                        </div>
                        <div class="relative rounded-xl overflow-hidden shadow-2xl border border-blue-500/20" style="transform: translateY(-0.238552px)">
                            <img src="https://images.unsplash.com/photo-1641567535859-c58187ac4954?crop=entropy&amp;cs=tinysrgb&amp;fit=max&amp;fm=jpg&amp;ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtb2Rlcm4lMjBjb2RlJTIwaW50ZXJmYWNlJTIwZGFzaGJvYXJkfGVufDF8fHx8MTc3MTU0MDE5NHww&amp;ixlib=rb-4.1.0&amp;q=80&amp;w=1080&amp;utm_source=figma&amp;utm_medium=referral" alt="CodeNavigator interface showing automated COBOL to Java transformation for mainframe modernization" class="w-full h-auto rounded-xl" />
                            <div class="absolute inset-0 bg-gradient-to-t from-blue-900/40 via-transparent to-transparent"></div>
                            <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-blue-400 to-transparent"></div>
                        </div>
                        <div class="absolute bottom-4 right-4 z-20">
                            <div class="bg-black/40 backdrop-blur-md px-4 py-2 rounded-lg border border-blue-400/30">
                                <span class="text-sm font-semibold text-blue-300">CodeNavigator</span>
                            </div>
                        </div>
                        <div class="absolute -top-10 -right-10 size-40 bg-blue-500/10 rounded-full blur-3xl" style="transform: rotate(75.96deg)"></div>
                        <div class="absolute -bottom-10 -left-10 size-40 bg-cyan-500/10 rounded-full blur-3xl" style="transform: rotate(258.72deg)"></div>
                    </div>
                </div>
            </div>
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px),linear-gradient(to_bottom,#ffffff05_1px,transparent_1px)] bg-[size:4rem_4rem] [mask-image:radial-gradient(ellipse_80%_50%_at_50%_50%,#000_70%,transparent_110%)]"></div>
        </section> --}}

        <section class="py-20">
            <div class="site-container">
                <div class="grid lg:grid-cols-2 gap-12 items-center">
                    <div class="space-y-6">
                        <h2 class="text-3xl lg:text-4xl font-semibold">
                            Modernize with Confidence and Velocity
                        </h2>
                        <p class="text-base text-slate-400 leading-relaxed">
                            Accelerate mainframe application modernization with precision
                            and performance at enterprise scale. CodeNavigator's
                            deterministic engine delivers high-velocity outcomes without
                            GenAI hallucinations, enabling functionally equivalent and
                            numerical precise transformation for complex COBOL portfolios.
                            Proven across Fortune 500 organizations, CodeNavigator helps IT
                            leaders reduce modernization risk, accelerate reliable results
                            and enable deployment flexibility on any platform--on prem,
                            hybrid or cloud.
                        </p>
                    </div>
                    <div class="relative aspect-video bg-gray-900 rounded-xl overflow-hidden shadow-2xl">
                        {{-- <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-gray-800 to-gray-900">
                            <div class="text-center space-y-4">
                                <div class="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center mx-auto hover:bg-blue-700 transition-colors cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-play size-8 text-white ml-1">
                                        <polygon points="6 3 20 12 6 21 6 3"></polygon>
                                    </svg>
                                </div>
                                <p class="text-white text-sm">Transforming Legacy COBOL to Cloud-Native Java automatically with CodeNavigator</p>
                            </div>
                        </div> --}}
                        <video controls loop muted poster="{{ asset('website/assets/images/transforming_legacy_cobol_to_cloud-native_java_automatically_with_codenavigator_thumbnail.png') }}" class="w-full h-full object-cover">
                            <source src="{{ asset('website/assets/videos/transforming_legacy_cobol_to_cloud-native_java_automatically_with_codenavigator.mp4') }}" type="video/mp4">
                            Your browser does not support the video tag
                        </video>
                    </div>
                </div>
            </div>
        </section>

        <section class="relative py-20">
            <div class="max-w-6xl mx-auto px-6">
                <div class="grid md:grid-cols-2 gap-12">
                    <div class="glass-card rounded-2xl p-8 border border-violet-500/20">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-dollar-sign size-6 text-primary">
                                <line x1="12" x2="12" y1="2" y2="22"></line>
                                <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl mb-3">
                            Reduce MIPS. Accelerate ROI.
                        </h3>
                        <p class="text-base text-slate-400 leading-relaxed">
                            Reduce mainframe reliance and realize ROI faster by efficiently
                            moving legacy COBOL to cloud-ready Java, deployable to lower
                            cost platforms.
                        </p>
                    </div>
                    <div class="glass-card rounded-2xl p-8 border border-violet-500/20">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-zap size-6 text-primary">
                                <path d="M4 14a1 1 0 0 1-.78-1.63l9.9-10.2a.5.5 0 0 1 .86.46l-1.92 6.02A1 1 0 0 0 13 10h7a1 1 0 0 1 .78 1.63l-9.9 10.2a.5.5 0 0 1-.86-.46l1.92-6.02A1 1 0 0 0 11 14z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl mb-3">
                            Modernize with Confidence and Velocity
                        </h3>
                        <p class="text-base text-slate-400 leading-relaxed">
                            Deterministic transformation at enterprise scale. Millions of
                            lines converted daily with guaranteed functional equivalence and
                            numeric precision.
                        </p>
                    </div>
                    <div class="glass-card rounded-2xl p-8 border border-violet-500/20">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-code-xml size-6 text-primary">
                                <path d="m18 16 4-4-4-4"></path>
                                <path d="m6 8-4 4 4 4"></path>
                                <path d="m14.5 4-5 16"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl mb-3">
                            Move to Modern, Maintainable Java
                        </h3>
                        <p class="text-base text-slate-400 leading-relaxed">
                            Produce production-ready, 12-factor Java designed for
                            scalability, resilience, and long-term maintainability.
                        </p>
                    </div>
                    <div class="glass-card rounded-2xl p-8 border border-violet-500/20">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-globe size-6 text-primary">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"></path>
                                <path d="M2 12h20"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl mb-3">
                            Deploy Anywhere. No Lock-In.
                        </h3>
                        <p class="text-base text-slate-400 leading-relaxed">
                            Full code ownership with freedom to run anywhere.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        {{-- <section class="bg-[#2C2C34] py-20 text-white">
            <div class="site-container">
                <div class="max-w-6xl mx-auto space-y-12">
                    <div class="grid md:grid-cols-3 gap-6">
                        <div class="bg-gradient-to-br from-blue-900/50 to-blue-950/50 border border-blue-700/30 rounded-xl p-8 hover:border-blue-600/50 transition-all hover:shadow-lg hover:shadow-blue-900/20" style="opacity: 1; transform: none">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-10 h-10 bg-blue-500/20 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-heart size-5 text-blue-300">
                                        <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path>
                                    </svg>
                                </div>
                                <span class="text-sm uppercase tracking-wider text-blue-300/80">Healthcare</span>
                            </div>
                            <div class="text-5xl lg:text-6xl font-bold mb-4 bg-gradient-to-r from-blue-400 to-cyan-400 bg-clip-text text-transparent">
                                $3M
                            </div>
                            <p class="text-lg text-gray-200">
                                Annual Savings Realized within 8 months
                            </p>
                        </div>
                        <div class="bg-gradient-to-br from-purple-900/50 to-purple-950/50 border border-purple-700/30 rounded-xl p-8 hover:border-purple-600/50 transition-all hover:shadow-lg hover:shadow-purple-900/20" style="opacity: 1; transform: none">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-10 h-10 bg-purple-500/20 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-landmark size-5 text-purple-300">
                                        <line x1="3" x2="21" y1="22" y2="22"></line>
                                        <line x1="6" x2="6" y1="18" y2="11"></line>
                                        <line x1="10" x2="10" y1="18" y2="11"></line>
                                        <line x1="14" x2="14" y1="18" y2="11"></line>
                                        <line x1="18" x2="18" y1="18" y2="11"></line>
                                        <polygon points="12 2 20 7 4 7"></polygon>
                                    </svg>
                                </div>
                                <span class="text-sm uppercase tracking-wider text-purple-300/80">Financial Services</span>
                            </div>
                            <div class="text-5xl lg:text-6xl font-bold mb-4 bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">
                                10M
                            </div>
                            <p class="text-lg text-gray-200">
                                10M LOC Modernized and Cloud-Deployed in 10 Months
                            </p>
                        </div>
                        <div class="bg-gradient-to-br from-green-900/50 to-green-950/50 border border-green-700/30 rounded-xl p-8 hover:border-green-600/50 transition-all hover:shadow-lg hover:shadow-green-900/20" style="opacity: 1; transform: none">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-10 h-10 bg-green-500/20 rounded-lg flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-landmark size-5 text-green-300">
                                        <line x1="3" x2="21" y1="22" y2="22"></line>
                                        <line x1="6" x2="6" y1="18" y2="11"></line>
                                        <line x1="10" x2="10" y1="18" y2="11"></line>
                                        <line x1="14" x2="14" y1="18" y2="11"></line>
                                        <line x1="18" x2="18" y1="18" y2="11"></line>
                                        <polygon points="12 2 20 7 4 7"></polygon>
                                    </svg>
                                </div>
                                <span class="text-sm uppercase tracking-wider text-green-300/80">Financial Services</span>
                            </div>
                            <div class="text-5xl lg:text-6xl font-bold mb-4 bg-gradient-to-r from-green-400 to-emerald-400 bg-clip-text text-transparent">
                                $4M
                            </div>
                            <p class="text-lg text-gray-200">
                                Annual savings with zero business disruptions.
                            </p>
                        </div>
                    </div>
                    <div class="text-center pt-8">
                        <button data-slot="button" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive h-10 rounded-md has-[&gt;svg]:px-4 bg-blue-600 hover:bg-blue-700 text-white px-8 py-6 text-base group">
                            Reduce Mainframe Costs with CloudFrame<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right size-5 ml-2 group-hover:translate-x-1 transition-transform">
                                <path d="M5 12h14"></path>
                                <path d="m12 5 7 7-7 7"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section> --}}

        {{-- <section class="py-24 bg-[#0a1120] text-white overflow-hidden relative">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-[120px]"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-emerald-600/10 rounded-full blur-[120px]"></div>

            <div class="container mx-auto px-6 relative z-10">
                <div class="max-w-6xl mx-auto">

                    <div class="text-center mb-20">
                        <div class="inline-block p-[1px] rounded-full bg-gradient-to-r from-transparent via-blue-500/50 to-transparent mb-8">
                            <div class="px-6 py-2 rounded-full bg-[#0a1120] backdrop-blur-xl">
                                <img src="{{ asset('website/assets/images/full_logo_blue_white.webp') }}" alt="CodeNavigator COBOL modernization platform by CloudFrame" class="h-8 w-auto opacity-90" />
                            </div>
                        </div>
                        <h2 class="text-4xl lg:text-5xl font-black tracking-tight mb-8 bg-clip-text text-transparent bg-gradient-to-b from-white via-slate-200 to-slate-500">
                            Mission-Critical Systems Cannot Be "Almost Right."
                        </h2>
                        <div class="text-slate-400 text-lg max-w-4xl mx-auto leading-relaxed">
                            <p>
                                In enterprise IT, 99.9% accuracy still means defects, delays, and risk. Business leaders require legacy code transformation that is reliable, precise, and production-grade.
                                <span class="text-emerald-400 font-semibold">CodeNavigator + Atlas</span> combines deterministic models with Agentic AI to deliver functional equivalence and numeric precision—delivering measurable value without the risks of a GenAI-only approach.
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-px bg-slate-800/50 rounded-3xl border border-slate-800 shadow-2xl overflow-hidden">

                        <div class="bg-[#0c162d] p-8 lg:p-12 relative group">
                            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-emerald-400 to-transparent opacity-30 group-hover:translate-y-[600px] transition-transform duration-[4000ms] ease-in-out"></div>

                            <div class="flex items-center gap-4 mb-10">
                                <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center shadow-[0_0_20px_rgba(16,185,129,0.2)]">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-emerald-400 tracking-[0.2em] uppercase">Deterministic Standard</span>
                                    <h3 class="text-2xl font-bold text-white uppercase italic">Atlas & CodeNavigator</h3>
                                </div>
                            </div>

                            <ul class="space-y-4">
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">No hallucinations. Predictable outputs.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">Unlimited context. Scales to millions of LOC.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">Deep mainframe semantic and transactional fidelity.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">Comprehensive data lineage and code page analysis.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">Built on large-scale COBOL modernization experience.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">No token dependency or token cost exposure.</span>
                                </li>
                            </ul>
                        </div>

                        <div class="bg-[#0a1120] p-8 lg:p-12 relative group grayscale hover:grayscale-0 transition-all duration-500">
                            <div class="flex items-center gap-4 mb-10">
                                <div class="w-14 h-14 rounded-2xl bg-rose-500/10 border border-rose-500/30 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="text-xs font-bold text-rose-500 tracking-[0.2em] uppercase">Market Risk</span>
                                    <h3 class="text-2xl font-bold text-slate-400 uppercase italic">GenAI-Only Approaches</h3>
                                </div>
                            </div>

                            <ul class="space-y-4 opacity-60">
                                <li class="flex items-start gap-4 p-4">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-rose-500/10 border border-rose-500/30 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                    <span class="text-slate-400 leading-relaxed">Susceptible to hallucinations, increasing validation effort and testing cycles.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-rose-500/10 border border-rose-500/30 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                    <span class="text-slate-400 leading-relaxed">Limited context window, constraining large-scale transformations.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-rose-500/10 border border-rose-500/30 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                    <span class="text-slate-400 leading-relaxed">Incomplete understanding of mainframe semantics and transactional behavior.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-rose-500/10 border border-rose-500/30 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                    <span class="text-slate-400 leading-relaxed">Weak handling of data lineage and code page complexities.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-rose-500/10 border border-rose-500/30 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                    <span class="text-slate-400 leading-relaxed">Limited COBOL-specific training data availability.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-rose-500/10 border border-rose-500/30 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                    <span class="text-slate-400 leading-relaxed">High token consumption and cost volatility.</span>
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </section> --}}

        <section class="py-20 border-t border-slate-800/50" id="mission_critical_section">
            <div class="site-container">
                <div class="max-w-6xl mx-auto">
                    <div class="flex justify-center mb-12">
                        <img src="{{ asset('website/assets/images/full_logo_blue_white.webp') }}" alt="CodeNavigator COBOL modernization platform by CloudFrame" class="h-12 lg:h-16 w-auto" />
                    </div>
                    <h2 class="text-3xl lg:text-4xl font-bold text-center mb-8">
                        Mission-Critical Systems Cannot Be "Almost Right."
                    </h2>
                    <div class="text-base text-slate-400 text-justify max-w-4xl mx-auto mb-16 leading-relaxed">
                        <p>
                            Mission-critical systems do not tolerate "almost right." In
                            enterprise IT, 99.9% accuracy still means defects, delays, and
                            risk. Business leaders require legacy code transformation that
                            is reliable, precise, and production-grade. CodeNavigator +
                            Atlas combines deterministic models with Agentic AI to deliver
                            functional equivalence, numeric precision, and predictable
                            modernization outcomes. The result: higher confidence, greater
                            velocity, and measurable value without the risks of a GenAI-only
                            approach.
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
                                    <h3 class="text-2xl font-semibold">Deterministic + Atlas &amp; CodeNavigator</h3>
                                </div>
                            </div>

                            <ul class="space-y-4">
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">No hallucinations. Predictable outputs.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">Unlimited context. Scales to millions of LOC.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">Deep mainframe semantic and transactional fidelity.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">Comprehensive data lineage and code page analysis.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">Built on large-scale COBOL modernization experience.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4 rounded-xl hover:bg-emerald-500/5 border border-transparent hover:border-emerald-500/20 transition-all group/item">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-emerald-500/20 border border-emerald-500/40 flex items-center justify-center flex-shrink-0 group-hover/item:bg-emerald-500 group-hover/item:text-[#0a1120] transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12"></polyline>
                                        </svg>
                                    </div>
                                    <span class="text-slate-200 font-medium leading-relaxed">No token dependency or token cost exposure.</span>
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
                                    <h3 class="text-2xl font-semibold">GenAI-Only Approaches</h3>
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
                                    <span class="leading-relaxed">Susceptible to hallucinations, increasing validation effort and testing cycles.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-rose-500/10 border border-rose-500/30 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                    <span class="leading-relaxed">Limited context window, constraining large-scale transformations.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-rose-500/10 border border-rose-500/30 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                    <span class="leading-relaxed">Incomplete understanding of mainframe semantics and transactional behavior.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-rose-500/10 border border-rose-500/30 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                    <span class="leading-relaxed">Weak handling of data lineage and code page complexities.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-rose-500/10 border border-rose-500/30 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                    <span class="leading-relaxed">Limited COBOL-specific training data availability.</span>
                                </li>
                                <li class="flex items-start gap-4 p-4">
                                    <div class="mt-1 w-6 h-6 rounded-md bg-rose-500/10 border border-rose-500/30 flex items-center justify-center flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-rose-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="18" y1="6" x2="6" y2="18"></line>
                                            <line x1="6" y1="6" x2="18" y2="18"></line>
                                        </svg>
                                    </div>
                                    <span class="leading-relaxed">High token consumption and cost volatility.</span>
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        {{-- <section class="py-24 border-t border-slate-800/50 bg-[#0a1120] text-white">
            <div class="site-container">
                <div class="max-w-6xl mx-auto">

                    <div class="flex justify-center mb-12">
                        <img src="{{ asset('website/assets/images/full_logo_blue_white.webp') }}" alt="CodeNavigator COBOL modernization platform by CloudFrame" class="h-12 lg:h-16 w-auto" />
                    </div>

                    <h2 class="text-3xl lg:text-5xl font-bold text-center mb-10 tracking-tight">
                        Mission-Critical Systems Cannot Be <span class="text-blue-500">"Almost Right."</span>
                    </h2>

                    <div class="text-lg text-slate-400 text-center max-w-4xl mx-auto mb-20 leading-relaxed">
                        <p>
                            Mission-critical systems do not tolerate "almost right." In enterprise IT, 99.9% accuracy still means defects, delays, and risk. Business leaders require legacy code transformation that is reliable, precise, and production-grade.
                            <span class="text-slate-200">CodeNavigator + Atlas</span> combines deterministic models with Agentic AI to deliver functional equivalence, numeric precision, and predictable outcomes—without the risks of a GenAI-only approach.
                        </p>
                    </div>

                    <div class="relative max-w-5xl mx-auto">
                        <div class="absolute -inset-1 bg-gradient-to-r from-blue-500/20 to-emerald-500/20 blur-2xl opacity-20"></div>

                        <div class="relative overflow-hidden rounded-3xl border border-slate-800 bg-slate-900/50 backdrop-blur-md">
                            <div class="grid grid-cols-1 md:grid-cols-2">

                                <div class="bg-gradient-to-br from-emerald-600/20 to-emerald-900/40 border-b border-r border-slate-800 p-8">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-emerald-500/20 rounded-xl flex items-center justify-center border border-emerald-500/50">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M20 6L9 17l-5-5" />
                                            </svg>
                                        </div>
                                        <h3 class="text-xl font-bold text-emerald-50">Deterministic + Atlas & CodeNavigator</h3>
                                    </div>
                                </div>

                                <div class="bg-gradient-to-br from-rose-600/20 to-rose-900/40 border-b border-slate-800 p-8">
                                    <div class="flex items-center gap-4">
                                        <div class="w-12 h-12 bg-rose-500/20 rounded-xl flex items-center justify-center border border-rose-500/50">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-rose-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M18 6L6 18M6 6l12 12" />
                                            </svg>
                                        </div>
                                        <h3 class="text-xl font-bold text-rose-50">GenAI-Only Approaches</h3>
                                    </div>
                                </div>

                                <div class="p-8 border-b border-r border-slate-800 group hover:bg-emerald-500/5 transition-colors">
                                    <div class="flex gap-4">
                                        <div class="mt-1 w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.8)]"></div>
                                        <p class="text-slate-200 font-medium">No hallucinations. Predictable outputs.</p>
                                    </div>
                                </div>
                                <div class="p-8 border-b border-slate-800 group hover:bg-rose-500/5 transition-colors">
                                    <div class="flex gap-4">
                                        <div class="mt-1 w-2 h-2 rounded-full bg-rose-500"></div>
                                        <p class="text-slate-400">Susceptible to hallucinations, increasing validation effort and testing cycles.</p>
                                    </div>
                                </div>

                                <div class="p-8 border-b border-r border-slate-800 group hover:bg-emerald-500/5 transition-colors">
                                    <div class="flex gap-4">
                                        <div class="mt-1 w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.8)]"></div>
                                        <p class="text-slate-200 font-medium">Unlimited context. Scales to millions of LOC.</p>
                                    </div>
                                </div>
                                <div class="p-8 border-b border-slate-800 group hover:bg-rose-500/5 transition-colors">
                                    <div class="flex gap-4">
                                        <div class="mt-1 w-2 h-2 rounded-full bg-rose-500"></div>
                                        <p class="text-slate-400">Limited context window, constraining large-scale transformations.</p>
                                    </div>
                                </div>

                                <div class="p-8 border-b border-r border-slate-800 group hover:bg-emerald-500/5 transition-colors">
                                    <div class="flex gap-4">
                                        <div class="mt-1 w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.8)]"></div>
                                        <p class="text-slate-200 font-medium">Deep mainframe semantic and transactional fidelity.</p>
                                    </div>
                                </div>
                                <div class="p-8 border-b border-slate-800 group hover:bg-rose-500/5 transition-colors">
                                    <div class="flex gap-4">
                                        <div class="mt-1 w-2 h-2 rounded-full bg-rose-500"></div>
                                        <p class="text-slate-400">Incomplete understanding of mainframe semantics and transactional behavior.</p>
                                    </div>
                                </div>

                                <div class="p-8 border-b border-r border-slate-800 group hover:bg-emerald-500/5 transition-colors">
                                    <div class="flex gap-4">
                                        <div class="mt-1 w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.8)]"></div>
                                        <p class="text-slate-200 font-medium">Comprehensive data lineage and code page analysis.</p>
                                    </div>
                                </div>
                                <div class="p-8 border-b border-slate-800 group hover:bg-rose-500/5 transition-colors">
                                    <div class="flex gap-4">
                                        <div class="mt-1 w-2 h-2 rounded-full bg-rose-500"></div>
                                        <p class="text-slate-400">Weak handling of data lineage and code page complexities.</p>
                                    </div>
                                </div>

                                <div class="p-8 border-b border-r border-slate-800 group hover:bg-emerald-500/5 transition-colors">
                                    <div class="flex gap-4">
                                        <div class="mt-1 w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.8)]"></div>
                                        <p class="text-slate-200 font-medium">Built on large-scale COBOL modernization experience.</p>
                                    </div>
                                </div>
                                <div class="p-8 border-b border-slate-800 group hover:bg-rose-500/5 transition-colors">
                                    <div class="flex gap-4">
                                        <div class="mt-1 w-2 h-2 rounded-full bg-rose-500"></div>
                                        <p class="text-slate-400">Limited COBOL-specific training data availability.</p>
                                    </div>
                                </div>

                                <div class="p-8 border-r border-slate-800 group hover:bg-emerald-500/5 transition-colors">
                                    <div class="flex gap-4">
                                        <div class="mt-1 w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_10px_rgba(16,185,129,0.8)]"></div>
                                        <p class="text-slate-200 font-medium">No token dependency or token cost exposure.</p>
                                    </div>
                                </div>
                                <div class="p-8 group hover:bg-rose-500/5 transition-colors">
                                    <div class="flex gap-4">
                                        <div class="mt-1 w-2 h-2 rounded-full bg-rose-500"></div>
                                        <p class="text-slate-400">High token consumption and cost volatility.</p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}

        {{-- <section class="py-20 border-t border-slate-800/50">
            <div class="site-container">
                <div class="max-w-4xl mx-auto text-center space-y-6">
                    <h2 class="text-3xl lg:text-4xl font-bold">
                        Built for Measurable Modernization
                    </h2>
                    <p class="text-base text-slate-400 leading-relaxed">
                        CloudFrame built CodeNavigator on deterministic models because
                        enterprise modernization is a business-critical initiative.
                        Organizations require measurable cost reduction, MIPS savings, and
                        accelerated time to value without operational risk. Deterministic
                        transformation ensures precision; Atlas augments this foundation
                        with deep system intelligence. Together, they deliver controlled,
                        scalable modernization aligned to measurable business value.
                    </p>
                </div>
            </div>
        </section> --}}

        <section class="py-8 text-white border-t border-slate-800/50">
            <div class="site-container">
                <div class="max-w-3xl mx-auto text-center space-y-8">
                    <h2 class="text-3xl lg:text-4xl font-bold">
                        Ready to Modernize?
                    </h2>
                    <p class="text-base text-slate-400 leading-relaxed">
                        Leverage deterministic precision to reduce MIPS,
                        cut operational risk, and accelerate your time-to-value with CodeNavigator.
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

        <section class="py-20">
            <div class="site-container">
                <div class="max-w-6xl mx-auto space-y-16">
                    <h2 class="text-3xl lg:text-4xl text-center font-bold">
                        Why Choose CodeNavigator
                    </h2>
                    <div class="grid lg:grid-cols-2 gap-12 items-center">
                        <div class="space-y-4">
                            <h3 class="text-2xl lg:text-2xl">
                                Functional Equivalence and Numeric Precision
                            </h3>
                            <p class="text-base text-slate-400 leading-relaxed">
                                CodeNavigator delivers functional equivalence through
                                deterministic, large-context COBOL analysis enriched by JCL
                                and compiler listings. The result is Java that faithfully
                                preserves mainframe behavior, rounding, and numeric precision
                                without hallucination risk.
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
                            <img src="{{ asset('website/assets/images/functional_equivalence_and_numeric_precision.webp') }}" alt="">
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
                            <img src="{{ asset('website/assets/images/highly_maintainable_java_output.webp') }}" alt="">
                        </div>
                        <div class="space-y-4">
                            <h3 class="text-2xl lg:text-2xl">
                                Highly Maintainable Java Output
                            </h3>
                            <p class="text-base text-slate-400 leading-relaxed">
                                CodeNavigator generates the highest-quality code output by
                                producing 12 app factor Java and applying configurable
                                transformation rules to align results with your organization's
                                coding standards and practices.
                            </p>
                        </div>
                    </div>
                    <div class="grid lg:grid-cols-2 gap-12 items-center">
                        <div class="space-y-4">
                            <h3 class="text-2xl lg:text-2xl">
                                High Velocity Transformation
                            </h3>
                            <p class="text-base text-slate-400 leading-relaxed">
                                CodeNavigator uses large-context analysis to enable enterprise
                                scale, transforming millions of lines of COBOL code daily with
                                100% functional equivalence. This approach enables developers
                                to test and deploy 2,000–3,000 lines of code per
                                day—dramatically exceeding the 250–350 LOC industry standard.
                            </p>
                        </div>
                        {{-- <div class="bg-gradient-to-br from-blue-100 to-blue-200 rounded-xl h-64 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-gauge size-24 text-blue-600/40 stroke-[1.5]">
                                <path d="m12 14 4-4"></path>
                                <path d="M3.34 19a10 10 0 1 1 17.32 0"></path>
                            </svg>
                        </div> --}}
                        <div class="rounded-xl h-64 overflow-hidden flex items-center justify-center">
                            <img src="{{ asset('website/assets/images/high_velocity_transformation.webp') }}" alt="">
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
                            <img src="{{ asset('website/assets/images/flexible_enterprise_deployment.webp') }}" alt="">
                        </div>
                        <div class="space-y-4">
                            <h3 class="text-2xl lg:text-2xl">
                                Flexible Enterprise Deployment
                            </h3>
                            <p class="text-base text-slate-400 leading-relaxed">
                                CodeNavigator enables flexible, platform-independent
                                modernization by supporting application deployment across
                                hyperscalers, on-premises, or mainframe environments without
                                lock-in.
                            </p>
                        </div>
                    </div>
                    <div class="grid lg:grid-cols-2 gap-12 items-center">
                        <div class="space-y-4">
                            <h3 class="text-2xl lg:text-2xl">
                                Portfolio-Scale Modernization Support
                            </h3>
                            <p class="text-base text-slate-400 leading-relaxed">
                                CodeNavigator's deterministic ML platform incorporates
                                customer-specific paradigms, concepts, &amp; patterns through
                                one-time configuration, enabling rapid, assured
                                transformations powered by enterprise-proven patterns refined
                                across Fortune 500 modernization programs.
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
                            <img src="{{ asset('website/assets/images/portfolio_scale_modernization_support.webp') }}" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </section>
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
                            "With CloudFrame, engineers can lower the risk of complex
                            mainframe modernization, accelerate timelines, and reduce costs
                            — while yielding production-ready Java."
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
                                <span class="font-semibold">Jason Bloomberg</span>, Managing
                                Partner, and Analyst, Intellyx
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- <section class="py-20 border-t border-slate-800/50">
            <div class="site-container">
                <div class="max-w-6xl mx-auto">
                    <div class="text-center mb-16 space-y-3">
                        <h2 class="text-3xl lg:text-4xl font-bold">
                            The Modernization Journey with CodeNavigator
                        </h2>
                        <p class="text-base text-slate-400">
                            A proven path from legacy COBOL to production-ready Java
                        </p>
                    </div>
                    <div class="relative">
                        <div class="absolute top-16 left-0 right-0 h-1 bg-gradient-to-r from-blue-200 via-purple-200 to-green-200 hidden lg:block" style="width: calc(100% - 8rem); left: 4rem"></div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-6">
                            <div class="relative flex flex-col items-center text-center group cursor-pointer" style="opacity: 1; transform: none">
                                <div class="absolute -top-3 -left-3 w-8 h-8 bg-primary text-white rounded-full flex items-center justify-center text-sm font-bold z-10">
                                    1
                                </div>
                                <div class="w-32 h-32 bg-primary rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-105 transition-transform relative z-10">
                                    <div class="text-5xl">🔍</div>
                                </div>
                                <h3 class="text-xl font-semibold mb-3">
                                    Discovery
                                </h3>
                                <p class="text-sm text-slate-400 leading-relaxed mb-4">
                                    Hover to learn more
                                </p>
                                <div class="inline-flex items-center gap-1.5 bg-gradient-to-r from-purple-100 to-purple-200 border border-purple-300 px-3 py-1 rounded-full mt-auto">
                                    <div class="w-1.5 h-1.5 bg-purple-600 rounded-full"></div>
                                    <span class="text-xs font-semibold text-purple-900">Atlas</span>
                                </div>
                                <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-blue-700 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 p-4 flex flex-col justify-center items-center shadow-2xl z-20 overflow-y-auto">
                                    <h3 class="text-base font-bold text-white mb-2">
                                        Discovery
                                    </h3>
                                    <p class="text-xs text-white/90 leading-relaxed">
                                        Atlas scans your application assets: CICS UI maps &amp;
                                        artifacts, COBOL programs, JCL scripts and copy books,
                                        batch jobs and metadata are processed by an agentic agent,
                                        leveraging deterministic methods to generate a hyper
                                        accurate knowledge graph.
                                    </p>
                                </div>
                            </div>
                            <div class="relative flex flex-col items-center text-center group cursor-pointer" style="opacity: 1; transform: none">
                                <div class="absolute -top-3 -left-3 w-8 h-8 bg-primary text-white rounded-full flex items-center justify-center text-sm font-bold z-10">
                                    2
                                </div>
                                <div class="w-32 h-32 bg-primary rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-105 transition-transform relative z-10">
                                    <div class="text-5xl">🧠</div>
                                </div>
                                <h3 class="text-xl font-semibold mb-3">
                                    Planning
                                </h3>
                                <p class="text-sm text-slate-400 leading-relaxed mb-4">
                                    Hover to learn more
                                </p>
                                <div class="inline-flex items-center gap-1.5 bg-gradient-to-r from-purple-100 to-purple-200 border border-purple-300 px-3 py-1 rounded-full mt-auto">
                                    <div class="w-1.5 h-1.5 bg-purple-600 rounded-full"></div>
                                    <span class="text-xs font-semibold text-purple-900">Atlas</span>
                                </div>
                                <div class="absolute inset-0 bg-gradient-to-br from-purple-600 to-purple-700 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 p-4 flex flex-col justify-center items-center shadow-2xl z-20 overflow-y-auto">
                                    <h3 class="text-base font-bold text-white mb-2">
                                        Planning
                                    </h3>
                                    <p class="text-xs text-white/90 leading-relaxed">
                                        GenAI is leveraged to create detailed HLDs and BRDs from
                                        the knowledge graph, providing overviews and insights into
                                        your existing applications. The CloudFrame AI SME provides
                                        semantic search across the entire knowledge graph,
                                        answering the questions your team needs to properly plan
                                        and execute your modernization goals.
                                    </p>
                                </div>
                            </div>
                            <div class="relative flex flex-col items-center text-center group cursor-pointer" style="opacity: 1; transform: none">
                                <div class="absolute -top-3 -left-3 w-8 h-8 bg-primary text-white rounded-full flex items-center justify-center text-sm font-bold z-10">
                                    3
                                </div>
                                <div class="w-32 h-32 bg-primary rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-105 transition-transform relative z-10">
                                    <div class="text-5xl">⚙️</div>
                                </div>
                                <h3 class="text-xl font-semibold mb-3">
                                    Deterministic Transformation
                                </h3>
                                <p class="text-sm text-slate-400 leading-relaxed mb-4">
                                    Hover to learn more
                                </p>
                                <div class="inline-flex items-center gap-1.5 bg-gradient-to-r from-blue-100 to-cyan-200 border border-blue-300 px-3 py-1 rounded-full mt-auto">
                                    <div class="w-1.5 h-1.5 bg-blue-600 rounded-full"></div>
                                    <span class="text-xs font-semibold text-blue-900">CodeNavigator</span>
                                </div>
                                <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 to-indigo-700 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 p-4 flex flex-col justify-center items-center shadow-2xl z-20 overflow-y-auto">
                                    <h3 class="text-base font-bold text-white mb-2">
                                        Deterministic Transformation
                                    </h3>
                                    <p class="text-xs text-white/90 leading-relaxed">
                                        CodeNavigator's deterministic models automatically
                                        transform COBOL to 100% functionally equivalent,
                                        numerically precise, performant, 12-factor style Java at a
                                        pace of millions of lines per day.
                                    </p>
                                </div>
                            </div>
                            <div class="relative flex flex-col items-center text-center group cursor-pointer" style="opacity: 1; transform: none">
                                <div class="absolute -top-3 -left-3 w-8 h-8 bg-primary text-white rounded-full flex items-center justify-center text-sm font-bold z-10">
                                    4
                                </div>
                                <div class="w-32 h-32 bg-primary rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-105 transition-transform relative z-10">
                                    <div class="text-5xl">🧪</div>
                                </div>
                                <h3 class="text-xl font-semibold mb-3">
                                    Test &amp; Validate
                                </h3>
                                <p class="text-sm text-slate-400 leading-relaxed mb-4">
                                    Hover to learn more
                                </p>
                                <div class="inline-flex items-center gap-1.5 bg-gradient-to-r from-blue-100 to-cyan-200 border border-blue-300 px-3 py-1 rounded-full mt-auto">
                                    <div class="w-1.5 h-1.5 bg-blue-600 rounded-full"></div>
                                    <span class="text-xs font-semibold text-blue-900">CodeNavigator</span>
                                </div>
                                <div class="absolute inset-0 bg-gradient-to-br from-orange-600 to-orange-700 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 p-4 flex flex-col justify-center items-center shadow-2xl z-20 overflow-y-auto">
                                    <h3 class="text-base font-bold text-white mb-2">
                                        Test &amp; Validate
                                    </h3>
                                    <p class="text-xs text-white/90 leading-relaxed">
                                        Because CodeNavigator's code output is automatically
                                        functionally equivalent, testing and validation is greatly
                                        accelerated, especially compared to hallucination prone
                                        GenAI-based solutions. Discover you need a code change
                                        during testing? Not a problem, you can retransform in
                                        minutes, not weeks, maintaining your project deadlines.
                                    </p>
                                </div>
                            </div>
                            <div class="relative flex flex-col items-center text-center group cursor-pointer" style="opacity: 1; transform: none">
                                <div class="absolute -top-3 -left-3 w-8 h-8 bg-primary text-white rounded-full flex items-center justify-center text-sm font-bold z-10">
                                    5
                                </div>
                                <div class="w-32 h-32 bg-primary rounded-2xl flex items-center justify-center mb-6 shadow-lg group-hover:scale-105 transition-transform relative z-10">
                                    <div class="text-5xl">🚀</div>
                                </div>
                                <h3 class="text-xl font-semibold mb-3">
                                    Deploy
                                </h3>
                                <p class="text-sm text-slate-400 leading-relaxed mb-4">
                                    Hover to learn more
                                </p>
                                <div class="inline-flex items-center gap-1.5 bg-gradient-to-r from-blue-100 to-cyan-200 border border-blue-300 px-3 py-1 rounded-full mt-auto">
                                    <div class="w-1.5 h-1.5 bg-blue-600 rounded-full"></div>
                                    <span class="text-xs font-semibold text-blue-900">CodeNavigator</span>
                                </div>
                                <div class="absolute inset-0 bg-gradient-to-br from-green-600 to-green-700 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 p-4 flex flex-col justify-center items-center shadow-2xl z-20 overflow-y-auto">
                                    <h3 class="text-base font-bold text-white mb-2">Deploy</h3>
                                    <p class="text-xs text-white/90 leading-relaxed">
                                        With the support of CloudFrame to understand, transform,
                                        and test your transformed code, customers routinely see
                                        modernization at rates of 2,000 to 3,000 LOC deployed per
                                        developer per day, compared to industry standard 150-350
                                        LOC deployed per developer per day.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}

        {{-- <section class="py-24 bg-[#0a1120] text-white border-t border-slate-800">
            <div class="site-container">
                <div class="max-w-6xl mx-auto">
                    <div class="text-center mb-20">
                        <h2 class="text-3xl lg:text-5xl font-extrabold tracking-tight mb-4">
                            The Modernization Journey
                        </h2>
                        <p class="text-lg text-slate-400 max-w-2xl mx-auto">
                            A deterministic, high-velocity pipeline from legacy COBOL to cloud-native Java.
                        </p>
                    </div>

                    <div class="relative">
                        <div class="absolute top-16 left-0 right-0 h-[1px] bg-gradient-to-r from-blue-500/0 via-blue-500/50 to-blue-500/0 hidden lg:block"></div>

                        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-10">

                            <div class="relative flex flex-col items-center text-center group">
                                <div class="w-24 h-24 rounded-2xl bg-slate-900 border border-slate-800 flex items-center justify-center mb-6 shadow-2xl group-hover:border-blue-500 group-hover:bg-blue-950/30 transition-all duration-300 relative z-10">
                                    <svg class="w-10 h-10 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="M12 2v4" />
                                        <path d="M12 18v4" />
                                        <path d="M4.93 4.93l2.83 2.83" />
                                        <path d="M16.24 16.24l2.83 2.83" />
                                        <path d="M2 12h4" />
                                        <path d="M18 12h4" />
                                        <path d="M4.93 19.07l2.83-2.83" />
                                        <path d="M16.24 7.76l2.83-2.83" />
                                    </svg>
                                    <span class="absolute -top-2 -right-2 w-7 h-7 bg-blue-600 rounded-full text-xs font-bold flex items-center justify-center border-2 border-[#0a1120]">01</span>
                                </div>
                                <h3 class="text-lg font-bold mb-2 tracking-wide text-blue-50">DISCOVERY</h3>
                                <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-slate-500 mb-4 px-3 py-1 bg-slate-800/50 rounded">Atlas</span>

                                <div class="absolute inset-0 z-20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                                    <div class="bg-slate-900 border border-blue-500/50 p-4 rounded-2xl shadow-2xl mt-[-10px]">
                                        <p class="text-[11px] leading-relaxed text-slate-300">Atlas scans CICS maps, COBOL, and JCL to build a hyper-accurate knowledge graph via deterministic analysis.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="relative flex flex-col items-center text-center group">
                                <div class="w-24 h-24 rounded-2xl bg-slate-900 border border-slate-800 flex items-center justify-center mb-6 shadow-2xl group-hover:border-blue-500 group-hover:bg-blue-950/30 transition-all duration-300 relative z-10">
                                    <svg class="w-10 h-10 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M20 7h-9" />
                                        <path d="M14 17H5" />
                                        <circle cx="17" cy="17" r="3" />
                                        <circle cx="7" cy="7" r="3" />
                                    </svg>
                                    <span class="absolute -top-2 -right-2 w-7 h-7 bg-blue-600 rounded-full text-xs font-bold flex items-center justify-center border-2 border-[#0a1120]">02</span>
                                </div>
                                <h3 class="text-lg font-bold mb-2 tracking-wide text-blue-50">PLANNING</h3>
                                <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-slate-500 mb-4 px-3 py-1 bg-slate-800/50 rounded">Atlas</span>

                                <div class="absolute inset-0 z-20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                                    <div class="bg-slate-900 border border-blue-500/50 p-4 rounded-2xl shadow-2xl mt-[-10px]">
                                        <p class="text-[11px] leading-relaxed text-slate-300">Leverage GenAI to generate HLDs and BRDs, providing semantic search across your entire application inventory.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="relative flex flex-col items-center text-center group">
                                <div class="w-24 h-24 rounded-2xl bg-slate-900 border border-slate-800 flex items-center justify-center mb-6 shadow-2xl group-hover:border-blue-400 group-hover:bg-blue-950/30 transition-all duration-300 relative z-10">
                                    <svg class="w-10 h-10 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M7 8l-4 4 4 4" />
                                        <path d="M17 8l4 4-4 4" />
                                        <path d="M14 4l-4 16" />
                                    </svg>
                                    <span class="absolute -top-2 -right-2 w-7 h-7 bg-blue-500 rounded-full text-xs font-bold flex items-center justify-center border-2 border-[#0a1120]">03</span>
                                </div>
                                <h3 class="text-lg font-bold mb-2 tracking-wide text-blue-50">TRANSFORM</h3>
                                <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-blue-400 mb-4 px-3 py-1 bg-blue-900/20 border border-blue-900/50 rounded">CodeNavigator</span>

                                <div class="absolute inset-0 z-20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                                    <div class="bg-slate-900 border border-blue-500/50 p-4 rounded-2xl shadow-2xl mt-[-10px]">
                                        <p class="text-[11px] leading-relaxed text-slate-300">Automated COBOL-to-Java conversion at scale—millions of lines per day with 100% functional equivalence.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="relative flex flex-col items-center text-center group">
                                <div class="w-24 h-24 rounded-2xl bg-slate-900 border border-slate-800 flex items-center justify-center mb-6 shadow-2xl group-hover:border-blue-500 group-hover:bg-blue-950/30 transition-all duration-300 relative z-10">
                                    <svg class="w-10 h-10 text-blue-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                        <path d="m9 12 2 2 4-4" />
                                    </svg>
                                    <span class="absolute -top-2 -right-2 w-7 h-7 bg-blue-600 rounded-full text-xs font-bold flex items-center justify-center border-2 border-[#0a1120]">04</span>
                                </div>
                                <h3 class="text-lg font-bold mb-2 tracking-wide text-blue-50">VALIDATION</h3>
                                <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-blue-400 mb-4 px-3 py-1 bg-blue-900/20 border border-blue-900/50 rounded">CodeNavigator</span>

                                <div class="absolute inset-0 z-20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                                    <div class="bg-slate-900 border border-blue-500/50 p-4 rounded-2xl shadow-2xl mt-[-10px]">
                                        <p class="text-[11px] leading-relaxed text-slate-300">Rapid testing cycles ensure zero-defect migration, avoiding the hallucinations common in non-deterministic AI tools.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="relative flex flex-col items-center text-center group">
                                <div class="w-24 h-24 rounded-2xl bg-slate-900 border border-slate-800 flex items-center justify-center mb-6 shadow-2xl group-hover:border-emerald-500 group-hover:bg-emerald-950/30 transition-all duration-300 relative z-10">
                                    <svg class="w-10 h-10 text-emerald-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M17.5 19l4.5-4.5L17.5 10" />
                                        <path d="M22 14.5H11c-2.2 0-4-1.8-4-4v-8" />
                                        <path d="M7 10l-4.5 4.5L7 19" />
                                    </svg>
                                    <span class="absolute -top-2 -right-2 w-7 h-7 bg-emerald-600 rounded-full text-xs font-bold flex items-center justify-center border-2 border-[#0a1120]">05</span>
                                </div>
                                <h3 class="text-lg font-bold mb-2 tracking-wide text-blue-50">DEPLOYMENT</h3>
                                <span class="text-[10px] uppercase tracking-[0.2em] font-semibold text-blue-400 mb-4 px-3 py-1 bg-blue-900/20 border border-blue-900/50 rounded">CodeNavigator</span>

                                <div class="absolute inset-0 z-20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                                    <div class="bg-slate-900 border border-emerald-500/50 p-4 rounded-2xl shadow-2xl mt-[-10px]">
                                        <p class="text-[11px] leading-relaxed text-slate-300">Launch at 10x the speed of industry standards, delivering up to 3,000 lines of code per developer daily.</p>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section> --}}

        <section class="py-20 border-t border-slate-800/50">
            <div class="site-container">
                <div class="max-w-6xl mx-auto">
                    <div class="text-center mb-16 space-y-3">
                        <h2 class="text-3xl lg:text-4xl font-bold tracking-tight">
                            The Modernization Journey with CodeNavigator
                        </h2>
                        <p class="text-base text-slate-400">
                            A proven path from legacy COBOL to production-ready Java
                        </p>
                    </div>

                    <div class="relative">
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
                </div>
            </div>
        </section>

        <section class="py-20 border-t border-slate-800/50">
            <div class="site-container">
                <div class="max-w-6xl mx-auto">
                    <h2 class="text-3xl lg:text-4xl font-bold text-center mb-12">
                        Resources
                    </h2>
                    <div class="grid md:grid-cols-3 gap-6">
                        <div class="glass-card rounded-2xl p-8 border border-violet-500/20 group">
                            <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-800 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-play size-6 text-white">
                                    <polygon points="6 3 20 12 6 21 6 3"></polygon>
                                </svg>
                            </div>
                            <h3 class="text-xl mb-2">Demo Video</h3>
                            <p class="text-slate-400 text-sm mb-4">
                                See CodeNavigator in action with a live transformation demo.
                            </p>
                            <div id="openModalBtn" class="text-primary group-hover:text-blue-700 text-sm font-medium flex items-center cursor-pointer">
                                Watch Now<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right size-4 ml-1 group-hover:translate-x-1 transition-transform">
                                    <path d="M5 12h14"></path>
                                    <path d="m12 5 7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="glass-card rounded-2xl p-8 border border-violet-500/20 group">
                            <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-800 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-code-xml size-6 text-white">
                                    <path d="m18 16 4-4-4-4"></path>
                                    <path d="m6 8-4 4 4 4"></path>
                                    <path d="m14.5 4-5 16"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl mb-2">Blog</h3>
                            <p class="text-slate-400 text-sm mb-4">
                                Deep dive into deterministic transformation methodology.
                            </p>
                            <a href="{{ asset('website/assets/pdf/whitepaper.pdf') }}" download>
                                <div class="text-primary group-hover:text-blue-700 text-sm font-medium flex items-center">
                                    Download PDF
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right size-4 ml-1 group-hover:translate-x-1 transition-transform">
                                        <path d="M5 12h14"></path>
                                        <path d="m12 5 7 7-7 7"></path>
                                    </svg>
                                </div>
                            </a>
                        </div>
                        <div class="glass-card rounded-2xl p-8 border border-violet-500/20 group">
                            <div class="w-12 h-12 bg-primary rounded-lg flex items-center justify-center mb-4 group-hover:bg-blue-800 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-circle-check size-6 text-white">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="m9 12 2 2 4-4"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl mb-2">Case Study</h3>
                            <p class="text-slate-400 text-sm mb-4">
                                How a Fortune 500 company achieved $4M annual savings.
                            </p>
                            <a href="{{ asset('website/assets/pdf/epam_case_study.pdf') }}" target="__blank">
                                <div class="text-primary group-hover:text-blue-700 text-sm font-medium flex items-center">
                                    Read More<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right size-4 ml-1 group-hover:translate-x-1 transition-transform">
                                        <path d="M5 12h14"></path>
                                        <path d="m12 5 7 7-7 7"></path>
                                    </svg>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="py-20 text-white border-t border-slate-800/50">
            <div class="site-container">
                <div class="max-w-3xl mx-auto text-center space-y-8">
                    <h2 class="text-3xl lg:text-4xl font-bold">
                        Modernize Now with CodeNavigator
                    </h2>
                    <p class="text-base text-slate-400 leading-relaxed">
                        Ready to accelerate your modernization journey? Schedule a demo
                        and see how CodeNavigator can help you transform with velocity and
                        confidence.
                    </p>
                    <div class="max-w-lg mx-auto mt-14">
                        <div class="grid sm:grid-cols-2 gap-8 text-center">
                            <a href="{{ route('contact') }}" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-md text-base font-semibold">Contact Sales</a>
                            <div id="openModalBtn2" class="px-8 py-4 border border-blue-400/50 hover:bg-blue-950/30 rounded-md text-base font-semibold cursor-pointer">Watch Demo</div>
                        </div>
                    </div>
                    {{-- <div class="flex flex-wrap justify-center gap-4 pt-4">
                        <button data-slot="button" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive h-10 rounded-md has-[&gt;svg]:px-4 bg-blue-600 hover:bg-blue-700 text-white px-8 py-6 text-base">Contact Sales</button>

                        <button data-slot="button" class="inline-flex items-center justify-center gap-2 whitespace-nowrap font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive hover:text-accent-foreground dark:bg-input/30 dark:border-input dark:hover:bg-input/50 h-10 rounded-md has-[&gt;svg]:px-4 border-2 border-blue-400/50 text-blue-200 hover:bg-blue-950/30 hover:border-blue-400 px-8 py-6 text-base bg-transparent">Watch Demo</button>
                    </div> --}}
                </div>
            </div>
        </section>
    </div>

    <!-- Watch demo modal -->
    <div id="videoModal" class="modal">
        <div class="modal-content">
            <span class="closeBtn bg-white rounded-full p-0.5">
                <!-- &times; -->
                {{-- <img src="{{ asset('website/assets/images/close.png') }}" alt="close Icon" class="w-6" /> --}}
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="black" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </span>

            <!-- <img class="footerLogo md:w-[200px] w-64" src="{{ asset('website/assets/images/logo-blue-black.png') }}" alt="Footer logo"> -->

            <video id="videoPlayer" poster="{{ asset('website/assets/images/transforming_legacy_cobol_to_cloud-native_java_automatically_with_codenavigator_thumbnail.png') }}" controls class="w-full h-full rounded-2xl">
                <source src="{{ asset('website/assets/videos/transforming_legacy_cobol_to_cloud-native_java_automatically_with_codenavigator_long.mp4') }}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <!-- <iframe src="https://youtu.be/3a9WcQir958" id="videoPlayer" width="100%" height="400" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe> -->
        </div>
    </div>
    @include('website.layouts.includes.internal-links', [
        'links' => [
            ['label' => 'Atlas', 'url' => route('atlas')],
            ['label' => 'Modernization Suite', 'url' => route('product')],
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Partners', 'url' => route('partners')],
            ['label' => 'About Us', 'url' => route('about')]
        ]
    ])
@endsection

@section('js')
    <!-- MODAL JS ==== -->
    <script>
        // Get modal, button, and close elements
        const modal = document.getElementById("videoModal");
        const btn = document.getElementById("openModalBtn");
        const btn2 = document.getElementById("openModalBtn2");
        const closeBtn = document.getElementsByClassName("closeBtn")[0];
        const video = document.getElementById("videoPlayer");

        // Open modal when the button is clicked
        btn.onclick = function() {
            modal.style.display = "block";
            video.play(); // Play video when modal opens
        };
        btn2.onclick = function() {
            modal.style.display = "block";
            video.play(); // Play video when modal opens
        };

        // Close modal when the 'x' is clicked
        closeBtn.onclick = function() {
            modal.style.display = "none";
            video.pause(); // Pause video when modal closes
            video.currentTime = 0; // Reset video to start
        };

        // Close modal when clicking outside of modal content
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
                video.pause();
                video.currentTime = 0;
            }
        };
    </script>
@endsection
