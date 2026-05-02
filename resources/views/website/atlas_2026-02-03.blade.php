@extends('website.layouts.main')

@section('css')
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #1a365d 0%, #2d3748 50%, #1a202c 100%);
            position: relative;
            overflow: hidden;
        }

        .animated-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.3;
            background:
                radial-gradient(circle at 20% 20%, rgba(59, 130, 246, 0.4) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(16, 185, 129, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 40% 60%, rgba(168, 85, 247, 0.3) 0%, transparent 50%);
        }

        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .shape {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 20s infinite linear;
        }

        .shape:nth-child(1) {
            width: 80px;
            height: 80px;
            left: 10%;
            animation-delay: 0s;
            animation-duration: 25s;
        }

        .shape:nth-child(2) {
            width: 120px;
            height: 120px;
            left: 20%;
            animation-delay: -5s;
            animation-duration: 30s;
        }

        .shape:nth-child(3) {
            width: 60px;
            height: 60px;
            left: 70%;
            animation-delay: -10s;
            animation-duration: 20s;
        }

        .shape:nth-child(4) {
            width: 100px;
            height: 100px;
            left: 80%;
            animation-delay: -15s;
            animation-duration: 35s;
        }

        .shape:nth-child(5) {
            width: 40px;
            height: 40px;
            left: 50%;
            animation-delay: -8s;
            animation-duration: 22s;
        }

        .data-stream {
            position: absolute;
            width: 2px;
            height: 100px;
            background: linear-gradient(to bottom, transparent, rgba(59, 130, 246, 0.6), transparent);
            animation: stream 8s infinite linear;
        }

        .data-stream:nth-child(1) {
            left: 15%;
            animation-delay: 0s;
        }

        .data-stream:nth-child(2) {
            left: 35%;
            animation-delay: -2s;
        }

        .data-stream:nth-child(3) {
            left: 55%;
            animation-delay: -4s;
        }

        .data-stream:nth-child(4) {
            left: 75%;
            animation-delay: -6s;
        }

        .data-stream:nth-child(5) {
            left: 85%;
            animation-delay: -1s;
        }

        @keyframes float {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }

        @keyframes stream {
            0% {
                transform: translateY(-100px);
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                transform: translateY(100vh);
                opacity: 0;
            }
        }

        .crisis-bg {
            background: linear-gradient(135deg, #0B4CDD 0%, #0B4CDD 100%);
        }

        .solution-bg {
            background: linear-gradient(135deg, #38a169 0%, #2f855a 100%);
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }

        .fade-in {
            opacity: 0;
            transform: translateY(40px);
            animation: fadeInUp 1s ease forwards;
        }

        .stagger-1 {
            animation-delay: 0.2s;
        }

        .stagger-2 {
            animation-delay: 0.4s;
        }

        .stagger-3 {
            animation-delay: 0.6s;
        }

        .pulse-glow {
            animation: pulseGlow 2s infinite;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulseGlow {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(37, 99, 235, 0.5);
            }

            50% {
                box-shadow: 0 0 40px rgba(37, 99, 235, 0.8);
            }
        }

        .stat-counter {
            font-variant-numeric: tabular-nums;
        }

        .knowledge-graph {
            background: radial-gradient(circle at center, rgba(37, 99, 235, 0.1) 0%, transparent 70%);
        }

        .circuit-bg {
            background-image:
                radial-gradient(circle at 25% 25%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(16, 185, 129, 0.1) 0%, transparent 50%),
                linear-gradient(90deg, rgba(59, 130, 246, 0.05) 1px, transparent 1px),
                linear-gradient(rgba(59, 130, 246, 0.05) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 20px 20px, 20px 20px;
        }

        .code-pattern {
            background-image:
                linear-gradient(45deg, rgba(55, 65, 81, 0.1) 25%, transparent 25%),
                linear-gradient(-45deg, rgba(55, 65, 81, 0.1) 25%, transparent 25%),
                linear-gradient(45deg, transparent 75%, rgba(55, 65, 81, 0.1) 75%),
                linear-gradient(-45deg, transparent 75%, rgba(55, 65, 81, 0.1) 75%);
            background-size: 30px 30px;
            background-position: 0 0, 0 15px, 15px -15px, -15px 0px;
        }

        .data-flow {
            background:
                linear-gradient(90deg, transparent 0%, rgba(59, 130, 246, 0.1) 50%, transparent 100%),
                repeating-linear-gradient(0deg,
                    transparent,
                    transparent 2px,
                    rgba(59, 130, 246, 0.05) 2px,
                    rgba(59, 130, 246, 0.05) 4px);
        }

        .network-nodes {
            background-image:
                radial-gradient(circle at 20% 20%, rgba(59, 130, 246, 0.2) 2px, transparent 2px),
                radial-gradient(circle at 80% 80%, rgba(16, 185, 129, 0.2) 2px, transparent 2px),
                radial-gradient(circle at 40% 60%, rgba(168, 85, 247, 0.2) 2px, transparent 2px),
                radial-gradient(circle at 70% 30%, rgba(245, 101, 101, 0.2) 2px, transparent 2px);
            background-size: 50px 50px, 60px 60px, 40px 40px, 55px 55px;
        }
    </style>
@endsection

@section('content')
    <div class="text-[#d9d9d9]">
        {{-- <nav class="bg-white/95 backdrop-blur-sm shadow-sm fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-lg">A</span>
                        </div>
                    </div>
                    <div class="ml-3">
                        <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-blue-700 bg-clip-text text-transparent">ATLAS</span>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                </div>
            </div>
        </div>
    </nav> --}}

        <!-- Hero Section with Video Background -->
        <section class="relative w-full pt-28 pb-10 lg:pb-20">
            <video class="absolute top-0 left-0 w-full h-full object-cover z-0" autoplay muted loop playsinline id="myvideo">
                <source src="{{ asset('website/assets/videos/atlas.mp4') }}" type="video/mp4" />
            </video>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 md:pt-16">
                <div class="text-center">

                    <h1 class="fade-in stagger-1 text-4xl md:text-6xl font-bold text-white mb-6 leading-tight">
                        Instead of dealing with an <span class="text-red-300">IT skills crisis</span>,<br>
                        experience <span class="text-yellow-300">mainframe clarity</span> like never before
                    </h1>
                    <p class="fade-in stagger-2 text-xl text-gray-100 mb-8 max-w-4xl mx-auto leading-relaxed">
                        IDC warns that more than <strong class="text-white">90% of organizations</strong> will face an IT skills crisis by 2026
                        with a cost of <strong class="text-red-300">$5.5 Trillion</strong> in delays, quality issues and revenue loss.
                    </p>
                    <div class="fade-in stagger-3">
                        <a href="{{ route('atlasContact') }}">
                            <button class="bg-white text-blue-800 hover:bg-blue-50 px-8 py-4 rounded-lg font-bold text-lg transition-all transform hover:scale-105 shadow-2xl">
                                {{-- Get Unlimited Free Access Through Dec 31, 2025 --}}
                                Get Limited Tier Access Free Through Dec 31 2025
                            </button>
                        </a>
                        <p class="text-gray-200 mt-3 text-sm">
                            <a href="https://my.idc.com/getdoc.jsp?containerId=prUS52128824" class="underline hover:text-white transition-colors" target="_blank">
                                View IDC Report →
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section id="crisis" class="py-16 crisis-bg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-3 gap-8 text-center text-white">
                    <div class="bg-white/10 backdrop-blur-sm p-8 rounded-xl" data-aos="fade-right">
                        <div class="text-5xl font-bold mb-2"><span class="stat-counter">90</span>%</div>
                        <div class="text-blue-200">Organizations facing IT skills crisis by 2026</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm p-8 rounded-xl" data-aos="fade-down">
                        <div class="text-5xl font-bold mb-2">$<span class="stat-counter">5.5</span>T</div>
                        <div class="text-blue-200">Cost in delays, quality issues &amp; revenue loss</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm p-8 rounded-xl" data-aos="fade-left">
                        <div class="text-5xl font-bold mb-2"><span class="stat-counter">58</span></div>
                        <div class="text-blue-200">Average age of COBOL programmers</div>
                    </div>
                </div>
            </div>
        </section>

        <section id="solution" class="py-20 bg-white circuit-bg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                        ATLAS: Your Answer to the Crisis
                    </h2>
                    <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                        ATLAS performs a micro-level analysis of mainframe code to create a living knowledge graph
                        that provides an unprecedented degree of actionable intelligence
                    </p>
                </div>

                <div class="grid md:grid-cols-3 gap-8 mb-16">
                    <div class="card-hover bg-gradient-to-br from-blue-50 to-blue-100 p-8 rounded-xl border border-blue-200">
                        {{-- <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                        </svg>
                    </div> --}}
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-6 p-2">
                            <img src="{{ asset('website/assets/images/Absract_techno_element86.webp') }}" alt="">
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Knowledge Preservation &amp; Risk Mitigation</h3>
                        <p class="text-gray-600 mb-4">
                            BRDs, Tech Specs, System Diagrams, and Modernization Roadmaps allow team members to self-serve
                            to remove delays, or leverage the AI SME to focus on what matters most.
                        </p>
                    </div>

                    <div class="card-hover bg-gradient-to-br from-green-50 to-emerald-50 p-8 rounded-xl border border-green-100">
                        {{-- <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div> --}}
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-6 p-2">
                            <img src="{{ asset('website/assets/images/Absract_techno_element85.webp') }}" alt="">
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Improved Planning</h3>
                        <p class="text-gray-600 mb-4">
                            Automated discovery, risk heatmaps, rule-derived test scenarios, and performance insights
                            drive faster test readiness, lower defect leakage, and reduced rework.
                        </p>
                    </div>

                    <div class="card-hover bg-gradient-to-br from-purple-50 to-violet-50 p-8 rounded-xl border border-purple-100">
                        {{-- <div class="w-16 h-16 bg-purple-500 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div> --}}
                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-6 p-2">
                            <img src="{{ asset('website/assets/images/Absract_techno_element29.webp') }}" alt="">
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Proactive Technical Debt Reduction</h3>
                        <p class="text-gray-600 mb-4">
                            Atlas identifies dead code, poor COBOL constructs, and performance bottlenecks
                            before transformation, preventing technical debt from being carried into Java.
                        </p>
                    </div>
                </div>

                <div class="px-0 md:px-28 mb-16">
                    <div class="bg-gray-800 p-4 rounded-xl" data-aos="fade-up-left">
                        <video controls loop autoplay muted>
                            <source src="{{asset('website/assets/videos/ATLAS looping demo 1080p 1.mp4')}}" type="video/mp4">
                            Your browser does not support the video tag
                        </video>
                    </div>
                </div>

                <!-- Trust Section -->
                <div class="bg-gray-50 p-8 rounded-xl text-center">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">
                        Why Should You Trust Us?
                    </h3>
                    <p class="text-lg text-gray-600 mb-6">
                        CloudFrame's deterministic engine is proven at some of the largest, most complex and most demanding enterprise environments.
                    </p>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 items-center justify-items-center mb-6">
                        <div class="text-lg font-bold text-gray-500 p-4">
                            <img src="{{ asset('website/assets/client_logo/edward-jones.webp') }}" alt="" data-aos="zoom-in-up">
                            <!-- Edward Jones -->
                        </div>
                        <div class="text-lg font-bold text-gray-500 p-4">
                            <img src="{{ asset('website/assets/client_logo/macys.webp') }}" alt="" data-aos="zoom-in-up">
                            <!--  Macy's -->
                        </div>
                        <div class="text-lg font-bold text-gray-500 p-4">
                            <img src="{{ asset('website/assets/client_logo/shell.webp') }}" alt="" data-aos="zoom-in-up">
                            <!--  Shell -->
                        </div>
                        <div class="text-lg font-bold text-gray-500 p-4">
                            <img src="{{ asset('website/assets/client_logo/deutsche-bank.webp') }}" alt="" data-aos="zoom-in-up">
                            <!--  Deutsche Bank -->
                        </div>
                        <div class="text-lg font-bold text-gray-500 p-4">
                            <img src="{{ asset('website/assets/client_logo/verizon.webp') }}" alt="" data-aos="zoom-in-up">
                            <!--  Verizon -->
                        </div>
                        <div class="text-lg font-bold text-gray-500 p-4">
                            <img src="{{ asset('website/assets/client_logo/us-bank.webp') }}" alt="" data-aos="zoom-in-up">
                            <!--  US Bank -->
                        </div>
                        <div class="text-lg font-bold text-gray-500 p-4">
                            <img src="{{ asset('website/assets/client_logo/sun-life.webp') }}" alt="" data-aos="zoom-in-up">
                            <!--  Sun Life -->
                        </div>
                        <div class="text-lg font-bold text-gray-500 p-4">
                            <img src="{{ asset('website/assets/client_logo/morgan-stanley.webp') }}" alt="" data-aos="zoom-in-up">
                            <!--  Morgan Stanley -->
                        </div>
                    </div>
                    {{-- <p class="text-lg text-gray-600">
                        These organizations are leaning on ATLAS—it takes the guesswork out and replaces it with certainty.
                    </p> --}}
                </div>
            </div>
        </section>

        <section class="crisis-bg py-16">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                    We're So Confident That ATLAS Will Transform How You Understand Your COBOL Applications
                </h2>
                <p class="text-xl text-blue-100 mb-8">
                    That we're giving <strong>qualified prospective customers free limited tier access through December 31st, 2025.*</strong>
                </p>
                <a href="{{ route('atlasContact') }}">
                    <button class="bg-white text-blue-800 hover:bg-blue-50 px-12 py-4 rounded-lg font-bold text-xl transition-all transform hover:scale-105 shadow-2xl pulse-glow mb-6">
                        Start Your Free Access Today
                    </button>
                </a>
                <p class="text-blue-100 text-sm max-w-3xl mx-auto">
                    * Subject to LOC and JCL stream limitations. Qualified prospective customers generally include organizations running mission critical applications on mainframes. Approval is at CloudFrame's discretion.
                </p>
            </div>
        </section>

        <section id="story" class="py-20 bg-gray-900 text-white code-pattern">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold mb-6">The ATLAS Story</h2>
                    <p class="text-xl text-gray-300">Modernization projects begin with code analysis. You've seen it before, and it's not very impressive.</p>
                </div>

                <!-- Story Flow -->
                <div class="space-y-20">
                    <!-- Problem 1 -->
                    <div class="grid md:grid-cols-2 gap-12 items-center">
                        <div data-aos="fade-up-right">
                            <h3 class="text-2xl font-bold mb-4 text-red-400">Atlas Goes Beyond Traditional Tools</h3>
                            <p class="text-lg text-gray-300 mb-6">
                                Most tools will tell you what you have—line counts, charts, maybe a flashy
                                dashboard. But they stop there. Atlas gives you all of the information you would have
                                if you summoned a legion of your best SMEs from the past and present and put
                                them to work creating comprehensive documentation, business requirement
                                documents and more, and then asked them to stick around to answer
                                questions—forever (no overtime!).
                            </p>
                        </div>
                        {{-- <div class="bg-gray-800 p-8 rounded-xl" data-aos="fade-up-left">
                            <div class="w-full h-48 bg-gradient-to-br from-gray-700 to-gray-600 rounded-lg flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"></path>
                                    </svg>
                                    <p class="text-gray-400">Basic Charts &amp; Dashboards</p>
                                </div>
                            </div>
                        </div> --}}
                        <div class="bg-gray-800 p-4 rounded-xl" data-aos="fade-up-left">
                            <video controls loop autoplay muted>
                                <source src="{{asset('website/assets/videos/Atlas Demo BRD 1080P.mp4')}}" type="video/mp4">
                                Your browser does not support the video tag
                            </video>
                        </div>
                    </div>

                    <!-- Problem 2 -->
                    <div class="grid md:grid-cols-2 gap-12 items-center">
                        <div class="md:order-2" data-aos="fade-up-right">
                            <h3 class="text-2xl font-bold mb-4 text-red-400">Atlas Addresses the Real Risk of Legacy Systems</h3>
                            <p class="text-lg text-blue-100 mb-6">
                                The real risk in modernization isn’t knowing how many programs you run—it’s not
                                knowing what they mean, how they connect, and where a single misstep will ripple
                                across compliance, finance, or the customer experience. Atlas gives you complete
                                insight into all logic and business aspects of your code, enabling you to take full
                                control and plan modernization and governance initiatives with confidence.
                            </p>
                        </div>
                        {{-- <div class="md:order-1 bg-red-900/20 p-8 rounded-xl border border-red-500/30" data-aos="fade-up-left">
                            <div class="w-full h-48 bg-gradient-to-br from-red-800 to-red-700 rounded-lg flex items-center justify-center">
                                <div class="text-center">
                                    <svg class="w-16 h-16 text-red-300 mx-auto mb-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"></path>
                                    </svg>
                                    <p class="text-red-300">Hidden Dependencies &amp; Risks</p>
                                </div>
                            </div>
                        </div> --}}
                        <div class="bg-gray-800 p-4 rounded-xl" data-aos="fade-up-left">
                            <video controls loop autoplay muted>
                                <source src="{{asset('website/assets/videos/Atlas Demo AI SME 1080p.mp4')}}" type="video/mp4">
                                Your browser does not support the video tag
                            </video>
                        </div>
                    </div>

                    <!-- Crisis Quote -->
                    <div class="bg-yellow-900/20 border border-yellow-500/30 p-8 rounded-xl">
                        <blockquote class="text-center">
                            <p class="text-xl italic text-yellow-200 mb-4">
                                "According to IBM, the average age of a COBOL programmer is 58, and around 10% retire annually.
                                So, a shortage of approximately 84,000 mainframe developers is a likely thing. Businesses that fail
                                to adapt in time could face major challenges as their systems and COBOL code can become too difficult to maintain."
                            </p>
                            <cite class="text-yellow-400 font-semibold">
                                - The Data Scientist
                                <a href="https://thedatascientist.com/cobols-comeback-can-it-future-proof-your-systems/" class="text-yellow-300 hover:text-yellow-100 underline ml-2" target="_blank">
                                    Read Full Article →
                                </a>
                            </cite>
                        </blockquote>
                    </div>

                    <!-- ATLAS Solution -->
                    <div class="text-center">
                        <h3 class="text-3xl font-bold mb-8 text-gray-300">The ATLAS Difference</h3>
                        <div class="bg-gradient-to-br from-gray-800/50 to-gray-700/50 p-12 rounded-xl knowledge-graph" data-aos="zoom-in-up">
                            <p class="text-xl text-gray-200 mb-8 max-w-4xl mx-auto leading-relaxed">
                                ATLAS uses a combination of an enterprise-proven deterministic engine and state-of-the-art Agentic AI
                                to perform a micro-level analysis and build a living knowledge graph of your environment. It uncovers
                                business intent, data lineage, and hidden dependencies that other tools miss.
                            </p>
                            <div class="bg-white/10 backdrop-blur-sm p-6 rounded-lg inline-block">
                                <p class="text-lg text-gray-200">
                                    <strong>It's like moving from a flat overhead map to an interactive VR environment</strong> that not only
                                    helps you navigate but also lets you go into buildings and browse store aisles.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 bg-white data-flow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                        What Does This Knowledge Graph Give You?
                    </h2>
                    <p class="text-xl text-gray-600 max-w-4xl mx-auto">
                        ATLAS doesn't just give you analysis. It's actionable and interactive. You can interrogate it like a subject matter expert:
                    </p>
                </div>

                <!-- Interactive Questions -->
                <div class="grid md:grid-cols-3 gap-6 mb-16">
                    <div class="bg-gray-50 border border-gray-200 p-6 rounded-xl">
                        <div class="text-gray-700 font-semibold mb-2">💡 Business Logic</div>
                        <p class="text-gray-700 italic">"Where is interest calculated in this system?"</p>
                    </div>
                    <div class="bg-green-50 border border-green-200 p-6 rounded-xl">
                        <div class="text-green-600 font-semibold mb-2">🔗 Dependencies</div>
                        <p class="text-gray-700 italic">"Show me every dependency tied to this job."</p>
                    </div>
                    <div class="bg-purple-50 border border-purple-200 p-6 rounded-xl">
                        <div class="text-purple-600 font-semibold mb-2">📋 Documentation</div>
                        <p class="text-gray-700 italic">"Generate a BRD for this module."</p>
                    </div>
                </div>

                <!-- Compliance Section -->
                <div class="bg-gradient-to-r from-red-50 to-orange-50 border border-red-200 p-8 rounded-xl mb-16" data-aos="zoom-in">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">But It's Not Just About Modernization</h3>
                    <div class="grid md:grid-cols-2 gap-8 items-center">
                        <div>
                            <blockquote class="text-lg font-semibold text-red-700 mb-4">
                                "92% of enterprises cite compliance as a top driver."
                            </blockquote>
                            <cite class="text-red-600">– Kyndryl 2024</cite>
                            <p class="text-gray-700 mt-4">
                                Understanding legacy systems isn't just about modernization. Without intent-level insight,
                                continued operation of legacy systems poses ever increasing risks to governance and compliance.
                                The less you know about how your legacy systems work, the more difficult compliance becomes,
                                and even small mistakes caught in audits can lead to severe consequences.
                            </p>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow-lg">
                            <div class="text-center">
                                <div class="text-4xl font-bold text-red-600 mb-2">92%</div>
                                <div class="text-gray-600">Enterprises cite compliance as top driver</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Line of Business Benefits -->
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">
                        Atlas is Invaluable for Multiple Lines of Business
                    </h3>
                </div>

                <!-- Scrollable Benefits Cards -->
                <div class="overflow-x-auto pb-4">
                    <div class="flex space-x-6 min-w-max">
                        <!-- Modernization -->
                        <div class="bg-blue-50 border border-blue-200 p-8 rounded-xl min-w-80 flex-shrink-0">
                            {{-- <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                            </svg>
                        </div> --}}
                            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-6 p-2">
                                <img src="{{ asset('website/assets/images/Absract_techno_element20.webp') }}" alt="">
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 mb-4">Modernization</h4>
                            <ul class="space-y-2 text-gray-700">
                                <li>• Reconstruct business rules embedded in code</li>
                                <li>• Generate BRDs, Tech Specs, System Diagrams</li>
                                <li>• Plan projects based on business value</li>
                                <li>• Identify bottlenecks before transformation</li>
                            </ul>
                        </div>

                        <!-- Governance -->
                        <div class="bg-green-50 border border-green-200 p-8 rounded-xl min-w-80 flex-shrink-0">
                            {{-- <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div> --}}
                            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-6 p-2">
                                <img src="{{ asset('website/assets/images/Absract_techno_element11.webp') }}" alt="">
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 mb-4">Governance &amp; Compliance</h4>
                            <ul class="space-y-2 text-gray-700">
                                <li>• Trace rules back to exact source lines</li>
                                <li>• Answer compliance questions in real time</li>
                                <li>• Understand business purpose of each code section</li>
                                <li>• Ensure regulatory compliance of functions</li>
                            </ul>
                        </div>

                        <!-- Onboarding -->
                        <div class="bg-purple-50 border border-purple-200 p-8 rounded-xl min-w-80 flex-shrink-0">
                            {{-- <div class="w-12 h-12 bg-purple-500 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                        </div> --}}
                            <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-6 p-2">
                                <img src="{{ asset('website/assets/images/Absract_techno_element34.webp') }}" alt="">
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 mb-4">Onboarding</h4>
                            <ul class="space-y-2 text-gray-700">
                                <li>• Extensive documentation for new employees</li>
                                <li>• AI SME supports quick, optimized training</li>
                                <li>• Ongoing AI support and documentation</li>
                                <li>• Continue to aid performance after onboarding</li>
                            </ul>
                        </div>

                        <!-- Development -->
                        <div class="bg-orange-50 border border-orange-200 p-8 rounded-xl min-w-80 flex-shrink-0">
                            <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            {{-- <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mb-6 p-2">
                            <img src="{{asset('website/assets/images/Absract_techno_element86.webp')}}" alt="">
                        </div> --}}
                            <h4 class="text-xl font-bold text-gray-900 mb-4">Development &amp; Testing</h4>
                            <ul class="space-y-2 text-gray-700">
                                <li>• Understanding business rules and intent in code gives you the freedom to modernize and improve</li>
                                <li>• Full traceability shows what will be impacted by changes and how</li>
                                <li>• Plan development with comprehensive understanding</li>
                                <li>• AI SME supports testing strategy</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-20 bg-gray-50 network-nodes">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                        But How Can You Trust AI When a Single Mistake Can Lead to Disaster?
                    </h2>
                </div>

                <div class="bg-white p-8 rounded-xl shadow-lg" data-aos="fade-up" data-aos-anchor-placement="center-bottom">
                    <div class="grid md:grid-cols-2 gap-8 items-center">
                        <div data-aos="fade-up-right" data-aos-delay="1000">
                            <h3 class="text-2xl font-bold text-gray-800 mb-4">ATLAS Doesn't Hallucinate</h3>
                            <p class="text-gray-700 mb-4">
                                LLMs predict the next likely word based on patterns in training data, which can lead to confidently presented wrong answers.
                            </p>
                            <p class="text-gray-700 mb-4">
                                <strong>ATLAS doesn't use LLMs (or any Gen AI) to generate knowledge.</strong> All code analysis and the resulting knowledge graph
                                is performed by our proven deterministic engine under the governorship of a context-aware, self-improving, learning,
                                and SME adjustable Agentic AI.
                            </p>
                            <p class="text-gray-700">
                                Gen AI is only used to present data in natural language format and ingest existing documentation.
                                <strong>You never have to rely on Gen AI for accuracy, only grammar and business taxonomy.</strong>
                            </p>
                        </div>
                        <div class="bg-gradient-to-br from-blue-50 to-green-50 p-8 rounded-lg" data-aos="fade-up-left" data-aos-delay="1000">
                            <div class="text-center">
                                {{-- <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div> --}}
                                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4">
                                    <img src="{{ asset('website/assets/images/Absract_techno_element25.webp') }}" alt="">
                                </div>
                                <h4 class="text-lg font-bold text-gray-900 mb-2">Deterministic Engine</h4>
                                <p class="text-gray-600">100% accurate code analysis with AI-powered presentation</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-16 bg-gray-700 circuit-bg">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
                <h2 class="text-3xl font-bold mb-6">How Long Does It Take?</h2>
                <p class="text-xl mb-8">
                    Atlas installation is quick and easy. The basic/free version runs on your Windows PC or Mac and works with uploaded mainframe artifacts.
                    With Atlas, your team gets clarity in hours—not months. And clarity is what drives speed, confidence, and cost savings.
                    It eliminates analysis paralysis, accelerates planning, and ensures every modernization dollar you spend is informed by facts, not assumptions.
                </p>
                <div class="grid md:grid-cols-3 gap-6">
                    <div class="bg-white/10 backdrop-blur-sm p-6 rounded-lg" data-aos="zoom-in-down">
                        <div class="text-3xl font-bold mb-2">Quick &amp; Easy</div>
                        <div class="text-gray-200">Installation Process</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm p-6 rounded-lg" data-aos="zoom-in-down">
                        <div class="text-3xl font-bold mb-2">PC or Mac</div>
                        <div class="text-gray-200">Basic/Free Version</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm p-6 rounded-lg" data-aos="zoom-in-down">
                        <div class="text-3xl font-bold mb-2">Hours</div>
                        <div class="text-gray-200">Get Clarity</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="gradient-bg py-20">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                    When It Comes to Your Mainframe Systems, ATLAS is Your Answer
                </h2>
                <p class="text-xl text-gray-100 mb-4">
                    Clarity drives speed, confidence, and cost savings. It eliminates analysis paralysis,
                    accelerates planning, and ensures every modernization dollar you spend is informed by facts, not assumptions.
                </p>
                <p class="text-2xl font-bold text-yellow-300 mb-8">
                    ATLAS is your answer to the impending IT skills crisis.
                </p>
                <a href="{{ route('atlasContact') }}">
                    <button class="bg-white text-blue-800 hover:bg-blue-50 px-12 py-4 rounded-lg font-bold text-xl transition-all transform hover:scale-105 shadow-2xl pulse-glow mb-6">
                        Get Your Free ATLAS Access Now
                    </button>
                </a>
                <p class="text-gray-200 text-sm max-w-3xl mx-auto">
                    * Subject to LOC limitations. Qualified prospective customers generally include organizations running mission critical applications on mainframes. Approval is at CloudFrame's discretion.
                </p>
            </div>
        </section>

        <footer class="bg-gray-900 text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <div class="flex items-center justify-center mb-4">
                        {{-- <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg flex items-center justify-center mr-3">
                        <span class="text-white font-bold text-lg">A</span>
                    </div>
                    <span class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-blue-500 bg-clip-text text-transparent">ATLAS</span> --}}
                        <img src="{{ asset('website/assets/images/atlas_logo_2.webp') }}" alt="Atlas Logo" class="w-[130px] lg:w-[180px]" />
                    </div>
                    <p class="text-gray-400 mb-4">
                        Transforming mainframe understanding through intelligent analysis
                    </p>
                    <div class="border-t border-gray-800 pt-8">
                        <p class="text-gray-500">© {{ date('Y') }} ATLAS. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
@endsection

@section('js')
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init({
            offset: 160,
            duration: 1000,
        }); // Initialize AOS

        // Function to animate the counter
        function animateCounter(counter) {
            const target = counter.textContent;
            let finalValue = target;
            let current = 0;
            const increment = finalValue / 50;

            const updateCounter = () => {
                if (current < finalValue) {
                    current += increment;
                    counter.textContent = Math.floor(current);
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target;
                }
            };
            updateCounter();
        }

        // Intersection Observer to detect visibility
        const observerOptions = {
            threshold: 1,
            rootMargin: '0px 0px -100px 0px'
        };
        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    animateCounter(counter);
                    observer.unobserve(counter); // Stop observing after first visibility
                }
            });
        }, observerOptions);

        // Elements to Observe
        const counters = document.querySelectorAll('.stat-counter');
        counters.forEach(counter => observer.observe(counter));
    </script>
@endsection
