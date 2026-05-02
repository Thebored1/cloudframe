@extends('website.layouts.main')

@section('css')
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body {
            box-sizing: border-box;
        }

        /* Smooth focus ring for accessibility */
        .focus-ring:focus-visible {
            outline: 2px solid rgba(255, 255, 255, 0.9);
            outline-offset: 2px;
        }

        .focus-ring-dark:focus-visible {
            outline: 2px solid rgba(15, 23, 42, 0.9);
            outline-offset: 2px;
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

        .float-animation {
            animation: float 3s ease-in-out infinite;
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

        .stat-counter {
            transition: all 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .slide-in {
            animation: slideIn 0.6s ease-out forwards;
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
    </style>
    <style>
        @keyframes slideShow {

            0%,
            30% {
                transform: translateX(0%);
            }

            33%,
            63% {
                transform: translateX(-100%);
            }

            66%,
            96% {
                transform: translateX(-200%);
            }

            100% {
                transform: translateX(0%);
            }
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

        <!-- Hero Section -->
        <section class="w-full bg-slate-950">
            <div class="max-w-6xl mx-auto px-6 pt-32 pb-16 md:pb-20 grid md:grid-cols-2 gap-12 md:gap-16 items-start">
                <!-- Hero Copy -->
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-sky-400/40 bg-slate-900/60 px-3 py-1 mb-4"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span> <span id="chip-text" class="text-[11px] font-medium tracking-[0.2em] uppercase text-sky-200"> New &amp; production-proven </span>
                    </div>
                    <h1 id="hero-title" class="text-3xl sm:text-4xl md:text-5xl font-semibold tracking-tight text-slate-50 mb-4">Atlas: Human Expertise, Captured in Machine Intelligence</h1>
                    <p id="hero-subtitle" class="text-sm sm:text-base text-slate-300 leading-relaxed mb-6">Atlas performs a context-aware analysis of mainframe code to provide an unprecedented degree of actionable intelligence. Built on the production-proven Deterministic Machine Learning Engine that powers CloudFrame's COBOL-to-Java conversion, Atlas exposes deep, expert-level understanding, delivering insights no generative AI can match.</p>
                    <div class="flex flex-col sm:flex-row gap-3 mb-6">
                        <a href="{{ route('atlasContact') }}">
                            <button type="button" id="hero-primary-cta" class="focus-ring inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-sky-400 text-slate-950 text-sm font-semibold tracking-wide hover:bg-sky-300 transition-colors shadow-md shadow-sky-500/25"> Request an Atlas walkthrough </button>
                        </a>
                        {{-- <button type="button" id="hero-secondary-cta" class="focus-ring inline-flex items-center justify-center px-5 py-2.5 rounded-full border border-sky-400/40 text-sky-200 text-sm font-medium hover:bg-slate-900/60 transition-colors"> Explore Atlas insights </button> --}}
                    </div>
                    <p class="text-[11px] text-slate-400 max-w-sm">Built on CloudFrame's Deterministic Machine Learning Engine, already trusted for large-scale COBOL-to-Java modernization in production environments.</p>
                </div>
                <!-- Sample Interaction Card -->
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
        </section>

        <!-- Difference Section -->
        <section class="w-full border-t border-slate-800/80 bg-slate-950">
            <div class="max-w-6xl mx-auto px-6 py-12 md:py-14 grid md:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)] gap-12 md:gap-16 items-start">
                <div>
                    <h2 id="difference-heading" class="text-xl sm:text-2xl font-semibold tracking-tight text-slate-50 mb-4">The Atlas Difference</h2>
                    <p id="difference-paragraph-one" class="text-sm sm:text-base text-slate-300 leading-relaxed mb-4">The deterministic Machine Learning model at the heart of Atlas was painstakingly trained by top mainframe experts. It achieved what we are calling "encoded human expertise," giving it full context awareness. True contextual understanding is our biggest feature differentiator, and it is one of the things that enables the DML Engine to figure out the business intent behind legacy code.</p>
                    <p id="difference-paragraph-two" class="text-sm sm:text-base text-slate-300 leading-relaxed">The ability to maintain context awareness also allows Atlas to parse unconventional coding styles, unorthodox methods and just about every quirk present in a typical decades-old application. More importantly, because of its enormous context window, the model can process massive code bases, delivering results at enterprise scales. This allows it to not only uncover business intent but to also recover and maintain lost tribal knowledge, a key requirement in an age of rapidly retiring SMEs.</p>
                </div><!-- Pillars card -->
                <div class="rounded-2xl bg-slate-900/70 border border-slate-800/90 p-5 md:p-6 space-y-4">
                    <h3 class="text-sm font-semibold tracking-[0.18em] uppercase text-slate-300">Why it matters</h3>
                    <div class="space-y-3">
                        <div class="flex gap-3">
                            <div class="mt-1 w-6 h-6 rounded-full bg-sky-500/15 flex items-center justify-center"><span class="w-2.5 h-2.5 rounded-full bg-sky-400"></span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-100 mb-1">Encoded human expertise</p>
                                <p class="text-xs text-slate-300 leading-relaxed">Deterministic models trained on real-world modernization projects, not synthetic code labs.</p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <div class="mt-1 w-6 h-6 rounded-full bg-emerald-500/15 flex items-center justify-center"><span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-100 mb-1">True context awareness</p>
                                <p class="text-xs text-slate-300 leading-relaxed">Sees the entire application landscape, not just isolated programs or files.</p>
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <div class="mt-1 w-6 h-6 rounded-full bg-sky-500/15 flex items-center justify-center"><span class="w-2.5 h-2.5 rounded-full bg-sky-400"></span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-100 mb-1">Enterprise-scale insight</p>
                                <p class="text-xs text-slate-300 leading-relaxed">Handles unconventional patterns and decades of change to recover lost tribal knowledge.</p>
                            </div>
                        </div>
                    </div>
                    <div class="pt-2">
                        <a href="{{ route('atlasContact') }}">
                            <button type="button" id="difference-cta" class="focus-ring-dark inline-flex items-center justify-center px-4 py-2 rounded-full bg-slate-100 text-slate-950 text-xs font-semibold tracking-wide hover:bg-white transition-colors"> See Atlas on your code </button>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Expert Quote Section -->
        <section class="w-full border-t border-slate-800/80 bg-gradient-to-b from-slate-950 to-slate-900/50">
            <div class="max-w-4xl mx-auto px-6 py-12 md:py-16">
                <div class="rounded-2xl bg-slate-900/60 border border-sky-400/30 p-8 md:p-10 shadow-xl shadow-sky-900/40 relative overflow-hidden">
                    <!-- Decorative quote mark -->
                    <div class="absolute top-4 left-4 opacity-10">
                        <svg class="w-16 h-16 text-sky-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M6 17h3l2-4V7H5v6h3zm8 0h3l2-4V7h-6v6h3z"></path>
                        </svg>
                    </div>
                    <blockquote class="relative z-10">
                        <p id="expert-quote-text" class="text-lg sm:text-xl md:text-2xl text-slate-50 leading-relaxed mb-6 font-medium">"The data needed to train a GenAI model to do what CloudFrame Atlas can do is not available — it simply doesn't exist in any accessible manner."</p>
                        <footer class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-full bg-gradient-to-br from-sky-400 to-emerald-400 flex items-center justify-center flex-shrink-0"><span class="text-lg font-bold text-slate-950">SD</span>
                            </div>
                            <div><cite class="not-italic">
                                    <p id="expert-quote-name" class="text-base font-semibold text-slate-100 mb-1">Steven Dickens</p>
                                    <p id="expert-quote-title" class="text-sm text-sky-300">CEO and Principal Analyst | HyperFRAME Research</p>
                                </cite>
                            </div>
                        </footer>
                    </blockquote>
                </div>
            </div>
        </section>

        <!-- Trust & Accuracy Section -->
        <section class="w-full border-t border-slate-800/80 bg-slate-950">
            <div class="max-w-6xl mx-auto px-6 py-12 md:py-16">
                <div class="max-w-3xl mx-auto text-center">
                    <h2 id="trust-heading" class="text-2xl sm:text-3xl font-semibold tracking-tight text-slate-50 mb-5">Don't Gamble with AI Hallucinations</h2>
                    <p id="trust-paragraph" class="text-base sm:text-lg text-slate-300 leading-relaxed">What Atlas can do is far beyond what the best gen AI models of today can accomplish, and that will continue to be true until a major paradigm shift in how gen AI operates takes place. When it comes to your mission critical legacy systems, you need accurate intelligence that you can trust, and Atlas is the only tool on the market that can deliver it.</p>
                </div>
            </div>
        </section>

        <!-- Proof Points Section -->
        <section class="w-full border-t border-slate-800/80 bg-slate-950">
            <div class="max-w-6xl mx-auto px-6 py-12 md:py-14">
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
                    <!-- Proof Point 1 -->
                    <div class="text-center space-y-2 interactive-card p-4 rounded-xl">
                        <div class="w-12 h-12 mx-auto rounded-xl bg-gradient-to-br from-sky-400 to-emerald-400 flex items-center justify-center mb-3 float-animation">
                            <svg class="w-6 h-6 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-slate-50">Proven in Fortune 100 environments</h3>
                        <p class="text-xs text-slate-300 leading-relaxed">The same engine that powers production-proven code modernization.</p>
                    </div>

                    <!-- Proof Point 2 -->
                    <div class="text-center space-y-2 interactive-card p-4 rounded-xl">
                        <div class="w-12 h-12 mx-auto rounded-xl bg-gradient-to-br from-emerald-400 to-sky-400 flex items-center justify-center mb-3 float-animation" style="animation-delay: 0.5s;">
                            <svg class="w-6 h-6 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-slate-50">Human expertise encoded</h3>
                        <p class="text-xs text-slate-300 leading-relaxed">Deterministic ML model trained under human supervision, not just mass data ingestion.</p>
                    </div>

                    <!-- Proof Point 3 -->
                    <div class="text-center space-y-2 interactive-card p-4 rounded-xl">
                        <div class="w-12 h-12 mx-auto rounded-xl bg-gradient-to-br from-sky-400 to-emerald-400 flex items-center justify-center mb-3 float-animation" style="animation-delay: 1s;">
                            <svg class="w-6 h-6 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-slate-50">Explainable, not opaque</h3>
                        <p class="text-xs text-slate-300 leading-relaxed">Every insight traceable back to specific lines of code.</p>
                    </div>

                    <!-- Proof Point 4 -->
                    <div class="text-center space-y-2 interactive-card p-4 rounded-xl">
                        <div class="w-12 h-12 mx-auto rounded-xl bg-gradient-to-br from-emerald-400 to-sky-400 flex items-center justify-center mb-3 float-animation" style="animation-delay: 1.5s;">
                            <svg class="w-6 h-6 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="text-sm font-semibold text-slate-50">Fast, reliable, actionable</h3>
                        <p class="text-xs text-slate-300 leading-relaxed">From question to clarity in seconds.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Breakthrough Story Section -->
        <section class="w-full border-t border-slate-800/80 bg-slate-950">
            <div class="max-w-6xl mx-auto px-6 py-12 md:py-16">
                <div class="max-w-4xl mx-auto">
                    <h2 id="breakthrough-heading" class="text-2xl sm:text-3xl font-semibold tracking-tight text-slate-50 mb-6 text-center">One engine. Two breakthroughs.</h2>
                    <p class="text-base sm:text-lg text-center text-sky-300 mb-8 font-medium">Code conversion and code comprehension.</p>
                    <div class="space-y-4 text-sm sm:text-base text-slate-300 leading-relaxed">
                        <p>The deterministic ML engine behind CloudFrame's Modernization Suite—the only technology proven in Fortune 100 environments to automatically convert COBOL into 100% functionally equivalent Java was trained, tuned, and guided by human experts. This captured human expertise eliminates the uncertainty of Gen AI and allows the tool to understand not only the functional rules of code, but the business logic and intent (the why behind the how).</p>
                        <p>Without that understanding, fully automated conversion would be impossible, but its potential does not end there. Seeing a need to fill the gap created by retiring experts, CloudFrame engineered a Living Knowledge Graph accessible to humans via natural language interface, restoring decades of lost institutional knowledge in minutes.</p>
                        <p class="text-slate-50 font-medium">The result…Atlas.</p>
                    </div>

                    <!-- Key differentiators -->
                    <div class="mt-10 grid sm:grid-cols-2 gap-4">
                        <div class="rounded-xl bg-slate-900/70 border border-slate-800/90 p-4 flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5"><span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            </div>
                            <p class="text-xs text-slate-300 leading-relaxed">Proven machine learning technology combined with the latest and greatest in gen AI</p>
                        </div>
                        <div class="rounded-xl bg-slate-900/70 border border-slate-800/90 p-4 flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full bg-sky-400/20 flex items-center justify-center flex-shrink-0 mt-0.5"><span class="w-2 h-2 rounded-full bg-sky-400"></span>
                            </div>
                            <p class="text-xs text-slate-300 leading-relaxed">Long track record of successful projects at numerous high-profile clients</p>
                        </div>
                        <div class="rounded-xl bg-slate-900/70 border border-slate-800/90 p-4 flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full bg-emerald-400/20 flex items-center justify-center flex-shrink-0 mt-0.5"><span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            </div>
                            <p class="text-xs text-slate-300 leading-relaxed">A depth of understanding that no one else can match</p>
                        </div>
                        <div class="rounded-xl bg-slate-900/70 border border-slate-800/90 p-4 flex items-start gap-3">
                            <div class="w-5 h-5 rounded-full bg-sky-400/20 flex items-center justify-center flex-shrink-0 mt-0.5"><span class="w-2 h-2 rounded-full bg-sky-400"></span>
                            </div>
                            <p class="text-xs text-slate-300 leading-relaxed">No AI hallucinations, guaranteed</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Our Technology Section -->
        <section class="w-full border-t border-slate-800/80 bg-slate-950">
            <div class="max-w-6xl mx-auto px-6 py-12 md:py-16">
                <h2 id="technology-heading" class="text-2xl sm:text-3xl font-semibold tracking-tight text-slate-50 mb-4 text-center">Our Technology — The CloudFrame Difference</h2>
                <p class="text-base text-slate-300 text-center mb-12 max-w-3xl mx-auto">Two groundbreaking innovations working together to deliver unmatched code intelligence</p>
                <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
                    <!-- DML Engine Card -->
                    <article class="rounded-2xl bg-slate-900/70 border border-slate-800/90 p-8 space-y-4 interactive-card">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-sky-400 to-emerald-400 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 id="dml-tech-title" class="text-lg font-semibold text-slate-50 mb-2">Deterministic Machine Learning Engine</h3>
                                <div class="inline-flex items-center rounded-full bg-emerald-500/15 border border-emerald-500/30 px-3 py-1 mb-3"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400 mr-2"></span> <span class="text-[10px] font-medium tracking-[0.15em] uppercase text-emerald-300">Production-proven since 2018</span>
                                </div>
                            </div>
                        </div>
                        <p id="dml-tech-intro" class="text-sm text-slate-300 leading-relaxed">The revolutionary technology that got us started and funded is at the heart of every CloudFrame product.</p>
                        <p id="dml-tech-expertise" class="text-sm text-slate-300 leading-relaxed">Guided by human experts during its training, the model gained an unprecedented understanding of COBOL systems. We call this understanding <span class="font-semibold text-sky-300">"Encoded Human Expertise"</span>.</p>
                        <p id="dml-tech-proven" class="text-sm text-slate-300 leading-relaxed">This technology is proven in production at high profile client sites since 2018.</p>
                        <div class="pt-2 flex flex-wrap gap-2"><span class="inline-flex items-center rounded-full bg-slate-800/80 px-2.5 py-1 text-[10px] text-slate-300"> Human-Supervised Training </span> <span class="inline-flex items-center rounded-full bg-slate-800/80 px-2.5 py-1 text-[10px] text-slate-300"> Fortune 100 Proven </span> <span class="inline-flex items-center rounded-full bg-slate-800/80 px-2.5 py-1 text-[10px] text-slate-300"> Context-Aware </span>
                        </div>
                    </article>

                    <!-- Living Knowledge Graph Card -->
                    <article class="rounded-2xl bg-slate-900/70 border border-slate-800/90 p-8 space-y-4 interactive-card">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-sky-400 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 id="knowledge-graph-title" class="text-lg font-semibold text-slate-50 mb-2">Living Knowledge Graph</h3>
                                <div class="inline-flex items-center rounded-full bg-sky-500/15 border border-sky-500/30 px-3 py-1 mb-3"><span class="w-1.5 h-1.5 rounded-full bg-sky-400 mr-2"></span> <span class="text-[10px] font-medium tracking-[0.15em] uppercase text-sky-300">Verifiable &amp; Enrichable</span>
                                </div>
                            </div>
                        </div>
                        <p id="knowledge-graph-foundation" class="text-sm text-slate-300 leading-relaxed">Our Deterministic Machine Learning Engine gains a deep understanding of COBOL applications, including context, and feeds it into our Knowledge Graph.</p>
                        <p id="knowledge-graph-accuracy" class="text-sm text-slate-300 leading-relaxed">The knowledge graph only contains <span class="font-semibold text-emerald-300">correct and verifiable information</span>. Our customers are never reliant on Gen AI for anything other than making information available in human-readable formats.</p>
                        <p id="knowledge-graph-sme" class="text-sm text-slate-300 leading-relaxed">The Knowledge Graph also allows SMEs to add context that is not in the source code.</p>
                        <div class="pt-2 flex flex-wrap gap-2"><span class="inline-flex items-center rounded-full bg-slate-800/80 px-2.5 py-1 text-[10px] text-slate-300"> Verifiable Data </span> <span class="inline-flex items-center rounded-full bg-slate-800/80 px-2.5 py-1 text-[10px] text-slate-300"> SME Enrichment </span> <span class="inline-flex items-center rounded-full bg-slate-800/80 px-2.5 py-1 text-[10px] text-slate-300"> No Hallucinations </span>
                        </div>
                    </article>

                    <!-- Semantic Bridge Card -->
                    <article class="rounded-2xl bg-slate-900/70 border border-slate-800/90 p-8 space-y-4 interactive-card">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-sky-400 to-emerald-400 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 id="semantic-bridge-tech-title" class="text-lg font-semibold text-slate-50 mb-2">Semantic Bridge</h3>
                                <div class="inline-flex items-center rounded-full bg-emerald-500/15 border border-emerald-500/30 px-3 py-1 mb-3"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400 mr-2"></span> <span class="text-[10px] font-medium tracking-[0.15em] uppercase text-emerald-300">Human-Readable Intelligence</span>
                                </div>
                            </div>
                        </div>
                        <p id="semantic-bridge-tech-intro" class="text-sm text-slate-300 leading-relaxed">We developed an innovative mechanism that can access our Living Knowledge Graph and make its data available to human beings and LLMs.</p>
                        <p id="semantic-bridge-tech-connection" class="text-sm text-slate-300 leading-relaxed">It connects code-level facts to natural language so that users can query by meaning, not by raw COBOL or keywords, allowing for context sensitive information retrieval.</p>
                        <p id="semantic-bridge-tech-capabilities" class="text-sm text-slate-300 leading-relaxed">The Semantic Bridge enables the creation of in-depth documentation, BRDs and other technical data and allows LLM-based AI SMEs to answer using graph-backed facts, improving accuracy and eliminating hallucinations.</p>
                        <div class="pt-2 flex flex-wrap gap-2"><span class="inline-flex items-center rounded-full bg-slate-800/80 px-2.5 py-1 text-[10px] text-slate-300"> Natural Language Query </span> <span class="inline-flex items-center rounded-full bg-slate-800/80 px-2.5 py-1 text-[10px] text-slate-300"> Context-Sensitive </span> <span class="inline-flex items-center rounded-full bg-slate-800/80 px-2.5 py-1 text-[10px] text-slate-300"> Graph-Backed Facts </span>
                        </div>
                    </article>

                    <!-- Automated Code Converter Card -->
                    <article class="rounded-2xl bg-slate-900/70 border border-slate-800/90 p-8 space-y-4 interactive-card">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 to-sky-400 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <h3 id="code-converter-title" class="text-lg font-semibold text-slate-50 mb-2">Automated Code Converter</h3>
                                <div class="inline-flex items-center rounded-full bg-sky-500/15 border border-sky-500/30 px-3 py-1 mb-3"><span class="w-1.5 h-1.5 rounded-full bg-sky-400 mr-2"></span> <span class="text-[10px] font-medium tracking-[0.15em] uppercase text-sky-300">No Vendor Lock-In</span>
                                </div>
                            </div>
                        </div>
                        <p id="code-converter-intro" class="text-sm text-slate-300 leading-relaxed">A key component of CodeNavigator, this technology uses the deep, context rich data stored in the Living Knowledge Graph to convert COBOL applications into functionally equivalent, human readable and maintainable Java.</p>
                        <p id="code-converter-freedom" class="text-sm text-slate-300 leading-relaxed">This code can be deployed on any platform and is free from any sort of proprietary libraries—<span class="font-semibold text-emerald-300">you own your code, there is no vendor lock-in</span>.</p>
                        <p id="code-converter-proven" class="text-sm text-slate-300 leading-relaxed">It is proven in production at high profile client sites since 2018.</p>
                        <div class="pt-2 flex flex-wrap gap-2"><span class="inline-flex items-center rounded-full bg-slate-800/80 px-2.5 py-1 text-[10px] text-slate-300"> COBOL to Java </span> <span class="inline-flex items-center rounded-full bg-slate-800/80 px-2.5 py-1 text-[10px] text-slate-300"> 100% Ownership </span> <span class="inline-flex items-center rounded-full bg-slate-800/80 px-2.5 py-1 text-[10px] text-slate-300"> Production-Ready </span>
                        </div>
                    </article>
                </div>
                <!-- Technology Connection Statement -->
                <div class="mt-12 max-w-3xl mx-auto">
                    <div class="rounded-2xl bg-gradient-to-r from-sky-950/40 to-emerald-950/40 border border-sky-500/30 p-6 text-center">
                        <p class="text-base sm:text-lg text-slate-100 font-medium leading-relaxed">Together, these technologies form the foundation of Atlas—delivering <span class="text-sky-300">trustworthy intelligence</span> from your legacy systems without the risks of AI hallucinations.</p>
                    </div>
                </div>
            </div>
        </section>
        <!-- Features Section -->
        <section class="w-full border-t border-slate-800/80 bg-slate-950">
            <div class="max-w-6xl mx-auto px-6 py-12 md:py-16">
                <h2 id="features-heading" class="text-xl sm:text-2xl font-semibold tracking-tight text-slate-50 mb-10 text-center">Atlas Features &amp; Capabilities</h2>
                <div class="grid md:grid-cols-3 gap-6 md:gap-8">
                    <!-- Feature 1 -->
                    <article class="rounded-2xl bg-slate-900/70 border border-slate-800/90 p-6 space-y-3 interactive-card">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-sky-400 to-emerald-400 flex items-center justify-center">
                            <svg class="w-5 h-5 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        </div>
                        <h3 id="feature-one-title" class="text-base font-semibold text-slate-50">Knowledge Preservation &amp; Risk Mitigation</h3>
                        <p id="feature-one-description" class="text-sm text-slate-300 leading-relaxed">BRDs, Tech Specs, System Diagrams, and Modernization Roadmaps allow team members to self-serve to remove delays, or leverage the AI SME to focus on what matters most.</p>
                    </article>
                    <!-- Feature 2 -->
                    <article class="rounded-2xl bg-slate-900/70 border border-slate-800/90 p-6 space-y-3 interactive-card">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 to-sky-400 flex items-center justify-center">
                            <svg class="w-5 h-5 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <h3 id="feature-two-title" class="text-base font-semibold text-slate-50">Improved Planning</h3>
                        <p id="feature-two-description" class="text-sm text-slate-300 leading-relaxed">Automated discovery, risk heatmaps, rule-derived test scenarios, and performance insights drive faster test readiness, lower defect leakage, and reduced rework.</p>
                    </article>
                    <!-- Feature 3 -->
                    <article class="rounded-2xl bg-slate-900/70 border border-slate-800/90 p-6 space-y-3 interactive-card">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-sky-400 to-emerald-400 flex items-center justify-center">
                            <svg class="w-5 h-5 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 id="feature-three-title" class="text-base font-semibold text-slate-50">Proactive Technical Debt Reduction</h3>
                        <p id="feature-three-description" class="text-sm text-slate-300 leading-relaxed">Atlas identifies dead code, poor COBOL constructs, and performance bottlenecks, empowering teams to reduce technical debt.</p>
                    </article>
                </div>
            </div>
        </section>
        <!-- Showcase Section with Rotating Visuals -->
        <section class="w-full border-t border-slate-800/80 bg-slate-950">
            <div class="max-w-6xl mx-auto px-6 py-12 md:py-16">
                <div class="grid md:grid-cols-2 gap-12 md:gap-16 items-center">
                    <!-- Rotating showcase -->
                    <div class="relative w-full aspect-[4/3] rounded-2xl bg-slate-900/80 border border-sky-400/25 shadow-xl shadow-sky-900/60 overflow-hidden group">
                        <!-- Navigation dots -->
                        <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex gap-2 z-10">
                            <button type="button" class="showcase-dot w-2 h-2 rounded-full bg-sky-400 transition-all" data-index="0" aria-label="View AI SME demo"></button>
                            <button type="button" class="showcase-dot w-2 h-2 rounded-full bg-slate-600 hover:bg-slate-400 transition-all" data-index="1" aria-label="View Risk Heatmap demo"></button>
                            <button type="button" class="showcase-dot w-2 h-2 rounded-full bg-slate-600 hover:bg-slate-400 transition-all" data-index="2" aria-label="View BRD demo"></button>
                        </div>
                        <div class="relative w-full h-full">
                            <!-- Screenshot 1: AI SME Questions -->
                            <div class="showcase-item absolute inset-0 flex flex-col p-6 transition-all duration-500 ease-in-out transform translate-x-0 opacity-100">
                                <div class="flex items-center gap-2 mb-4">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-sky-400 to-emerald-400 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div><span class="text-xs font-semibold tracking-[0.18em] uppercase text-slate-300">AI SME</span>
                                </div>
                                <div class="flex-1 space-y-3">
                                    <div class="rounded-xl bg-slate-950/80 border border-slate-700/70 p-3">
                                        <p class="text-xs text-slate-200 mb-1 font-medium">Question:</p>
                                        <p class="text-[11px] text-slate-300 leading-relaxed">"What dependencies does the PAYROLL module have on external systems?"</p>
                                    </div>
                                    <div class="rounded-xl bg-sky-950/60 border border-sky-500/50 p-3">
                                        <p class="text-xs text-slate-100 mb-1 font-medium">Atlas Response:</p>
                                        <p class="text-[11px] text-slate-200 leading-relaxed">The PAYROLL module interfaces with 3 external systems: HR_MASTER (employee data), TAX_ENGINE (withholding calculations), and BANK_INTERFACE (direct deposit processing).</p>
                                    </div>
                                </div>
                            </div>
                            <!-- Screenshot 2: Graph/Analytics -->
                            <div class="showcase-item absolute inset-0 flex flex-col p-6 transition-all duration-500 ease-in-out transform translate-x-full opacity-0">
                                <div class="flex items-center gap-2 mb-4">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-400 to-sky-400 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                        </svg>
                                    </div><span class="text-xs font-semibold tracking-[0.18em] uppercase text-slate-300">Risk Heatmap</span>
                                </div>
                                <div class="flex-1 rounded-xl bg-slate-950/80 border border-slate-700/70 p-4">
                                    <div class="space-y-3">
                                        <div class="flex items-center gap-3">
                                            <div class="flex-1 h-6 rounded-full bg-gradient-to-r from-emerald-500/30 to-emerald-500/80" style="width: 85%"></div><span class="text-[10px] text-slate-300 w-12 text-right">Low: 85%</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <div class="flex-1 h-6 rounded-full bg-gradient-to-r from-amber-500/30 to-amber-500/80" style="width: 45%"></div><span class="text-[10px] text-slate-300 w-12 text-right">Med: 45%</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <div class="flex-1 h-6 rounded-full bg-gradient-to-r from-red-500/30 to-red-500/80" style="width: 12%"></div><span class="text-[10px] text-slate-300 w-12 text-right">High: 12%</span>
                                        </div>
                                    </div>
                                    <p class="text-[11px] text-slate-400 mt-4">Code complexity and change risk across 2,847 programs analyzed</p>
                                </div>
                            </div>
                            <!-- Screenshot 3: BRD Document -->
                            <div class="showcase-item absolute inset-0 flex flex-col p-6 transition-all duration-500 ease-in-out transform translate-x-full opacity-0">
                                <div class="flex items-center gap-2 mb-4">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-sky-400 to-emerald-400 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                    </div><span class="text-xs font-semibold tracking-[0.18em] uppercase text-slate-300">Business Requirements</span>
                                </div>
                                <div class="flex-1 rounded-xl bg-slate-950/80 border border-slate-700/70 p-4 space-y-2">
                                    <div class="flex items-start gap-2"><span class="text-[10px] font-semibold text-sky-400 mt-0.5">1.0</span>
                                        <p class="text-[11px] text-slate-200 leading-relaxed">Customer Account Management System processes daily transactions and maintains account balances.</p>
                                    </div>
                                    <div class="flex items-start gap-2"><span class="text-[10px] font-semibold text-sky-400 mt-0.5">1.1</span>
                                        <p class="text-[11px] text-slate-300 leading-relaxed">System must support real-time balance inquiries with sub-second response times.</p>
                                    </div>
                                    <div class="flex items-start gap-2"><span class="text-[10px] font-semibold text-sky-400 mt-0.5">1.2</span>
                                        <p class="text-[11px] text-slate-300 leading-relaxed">Batch processing window limited to 4 hours for end-of-day settlement.</p>
                                    </div>
                                    <p class="text-[10px] text-slate-500 pt-2 border-t border-slate-800">Auto-generated from legacy COBOL codebase analysis</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- CTA Content -->
                    <div>
                        <p id="showcase-caption" class="text-2xl sm:text-3xl font-semibold tracking-tight text-slate-50 mb-6">The Larger and More Complex Your Applications, the Better Atlas Distinguishes Itself</p>
                        <p class="text-sm sm:text-base text-slate-300 leading-relaxed mb-8">Rather than breaking code down into smaller units or other attempts to overcome Gen AI's limited context window, Atlas' Agentic AI works with massive code bases (the more, the better) to see the big picture, to understand your applications from the smallest detail of a single program to the largest and most complex web of interdependent jobs. And because it is goal and context aware, Atlas continuously learns, adapts and improves, based on both its own agentic feedback loops and optional human SME guidance.</p>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('atlasContact') }}">
                                <button type="button" id="showcase-cta-primary" class="focus-ring inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-sky-400 text-slate-950 text-sm font-semibold tracking-wide hover:bg-sky-300 transition-colors shadow-md shadow-sky-500/25"> Talk to Us </button>
                            </a>
                            {{-- <button type="button" id="showcase-cta-secondary" class="focus-ring inline-flex items-center justify-center px-5 py-2.5 rounded-full border border-sky-400/40 text-sky-200 text-sm font-medium hover:bg-slate-900/60 transition-colors"> See How Atlas Works </button> --}}
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- See Atlas in Action Section -->
        <section class="w-full border-t border-slate-800/80 bg-slate-950">
            <div class="max-w-6xl mx-auto px-6 py-12 md:py-20">
                <h2 id="demo-videos-heading" class="text-2xl sm:text-3xl font-semibold tracking-tight text-slate-50 mb-4 text-center">See Atlas in Action</h2>
                <p class="text-base text-slate-300 text-center mb-12 max-w-2xl mx-auto">Watch recorded demos showcasing Atlas' major capabilities with real-world examples</p>
                <div class="grid md:grid-cols-2 gap-8">
                    <!-- AI SME Demo -->
                    <article class="rounded-2xl bg-slate-900/70 border border-slate-800/90 overflow-hidden interactive-card">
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
                            <h3 class="text-base font-semibold text-slate-50">AI Subject Matter Expert</h3>
                            <p class="text-sm text-slate-300 leading-relaxed">Ask natural language questions about your codebase and get instant, context-aware answers from Atlas' AI SME.</p>
                            <div class="flex items-center gap-2 pt-2"><span class="inline-flex items-center rounded-full bg-slate-800/80 px-2 py-1 text-[10px] text-slate-300"> Natural Language </span> <span class="inline-flex items-center rounded-full bg-slate-800/80 px-2 py-1 text-[10px] text-slate-300"> Context-Aware </span>
                            </div>
                        </div>
                    </article>
                    <!-- BRD Generation Demo -->
                    <article class="rounded-2xl bg-slate-900/70 border border-slate-800/90 overflow-hidden interactive-card">
                        <div class="w-full aspect-video bg-slate-900/80 border-b border-slate-800/90 flex items-center justify-center cursor-pointer hover:bg-slate-900 transition-colors">
                            {{-- <div class="text-center space-y-3">
                                <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-br from-emerald-400 to-sky-400 flex items-center justify-center shadow-lg shadow-emerald-500/30">
                                    <svg class="w-10 h-10 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-slate-200 font-semibold">BRD Generation Demo</p>
                                    <p class="text-xs text-slate-400">Click to play</p>
                                </div>
                            </div> --}}
                            <video controls loop muted>
                                <source src="{{ asset('website/assets/videos/Atlas Demo BRD 1080P.mp4') }}" type="video/mp4">
                                Your browser does not support the video tag
                            </video>
                        </div>
                        <div class="p-5 space-y-2">
                            <h3 class="text-base font-semibold text-slate-50">Business Requirements Documents</h3>
                            <p class="text-sm text-slate-300 leading-relaxed">Automatically generate comprehensive BRDs from legacy code, capturing business logic and requirements.</p>
                            <div class="flex items-center gap-2 pt-2"><span class="inline-flex items-center rounded-full bg-slate-800/80 px-2 py-1 text-[10px] text-slate-300"> Auto-Generated </span> <span class="inline-flex items-center rounded-full bg-slate-800/80 px-2 py-1 text-[10px] text-slate-300"> Business Logic </span>
                            </div>
                        </div>
                    </article>
                    <!-- Documentation Demo -->
                    <article class="rounded-2xl bg-slate-900/70 border border-slate-800/90 overflow-hidden interactive-card">
                        <div class="w-full aspect-video bg-slate-900/80 border-b border-slate-800/90 flex items-center justify-center cursor-pointer hover:bg-slate-900 transition-colors">
                            {{-- <div class="text-center space-y-3">
                                <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-br from-sky-400 to-emerald-400 flex items-center justify-center shadow-lg shadow-sky-500/30">
                                    <svg class="w-10 h-10 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-slate-200 font-semibold">Documentation Demo</p>
                                    <p class="text-xs text-slate-400">Click to play</p>
                                </div>
                            </div> --}}
                            <video controls loop muted>
                                <source src="{{ asset('website/assets/videos/ATLAS looping demo 1080p 1.mp4') }}" type="video/mp4">
                                Your browser does not support the video tag
                            </video>
                        </div>
                        <div class="p-5 space-y-2">
                            <h3 class="text-base font-semibold text-slate-50">Technical Documentation</h3>
                            <p class="text-sm text-slate-300 leading-relaxed">Create detailed technical specs and system diagrams that capture the full architecture and dependencies.</p>
                            <div class="flex items-center gap-2 pt-2"><span class="inline-flex items-center rounded-full bg-slate-800/80 px-2 py-1 text-[10px] text-slate-300"> Tech Specs </span> <span class="inline-flex items-center rounded-full bg-slate-800/80 px-2 py-1 text-[10px] text-slate-300"> System Diagrams </span>
                            </div>
                        </div>
                    </article>
                    {{-- <!-- Risk Analysis Demo -->
                    <article class="rounded-2xl bg-slate-900/70 border border-slate-800/90 overflow-hidden interactive-card">
                        <div class="w-full aspect-video bg-slate-900/80 border-b border-slate-800/90 flex items-center justify-center cursor-pointer hover:bg-slate-900 transition-colors">
                            <div class="text-center space-y-3">
                                <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-br from-emerald-400 to-sky-400 flex items-center justify-center shadow-lg shadow-emerald-500/30">
                                    <svg class="w-10 h-10 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-slate-200 font-semibold">Risk Analysis Demo</p>
                                    <p class="text-xs text-slate-400">Click to play</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-5 space-y-2">
                            <h3 class="text-base font-semibold text-slate-50">Risk Heatmaps &amp; Analysis</h3>
                            <p class="text-sm text-slate-300 leading-relaxed">Identify high-risk areas, technical debt, and performance bottlenecks with visual heatmaps and detailed analysis.</p>
                            <div class="flex items-center gap-2 pt-2"><span class="inline-flex items-center rounded-full bg-slate-800/80 px-2 py-1 text-[10px] text-slate-300"> Risk Detection </span> <span class="inline-flex items-center rounded-full bg-slate-800/80 px-2 py-1 text-[10px] text-slate-300"> Visual Heatmaps </span>
                            </div>
                        </div>
                    </article>
                    <!-- Modernization Roadmap Demo -->
                    <article class="rounded-2xl bg-slate-900/70 border border-slate-800/90 overflow-hidden interactive-card">
                        <div class="w-full aspect-video bg-slate-900/80 border-b border-slate-800/90 flex items-center justify-center cursor-pointer hover:bg-slate-900 transition-colors">
                            <div class="text-center space-y-3">
                                <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-br from-sky-400 to-emerald-400 flex items-center justify-center shadow-lg shadow-sky-500/30">
                                    <svg class="w-10 h-10 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-slate-200 font-semibold">Modernization Roadmap Demo</p>
                                    <p class="text-xs text-slate-400">Click to play</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-5 space-y-2">
                            <h3 class="text-base font-semibold text-slate-50">Modernization Planning</h3>
                            <p class="text-sm text-slate-300 leading-relaxed">Generate strategic roadmaps for modernization with prioritized recommendations and effort estimates.</p>
                            <div class="flex items-center gap-2 pt-2"><span class="inline-flex items-center rounded-full bg-slate-800/80 px-2 py-1 text-[10px] text-slate-300"> Strategic Planning </span> <span class="inline-flex items-center rounded-full bg-slate-800/80 px-2 py-1 text-[10px] text-slate-300"> Prioritization </span>
                            </div>
                        </div>
                    </article>
                    <!-- Dependency Mapping Demo -->
                    <article class="rounded-2xl bg-slate-900/70 border border-slate-800/90 overflow-hidden interactive-card">
                        <div class="w-full aspect-video bg-slate-900/80 border-b border-slate-800/90 flex items-center justify-center cursor-pointer hover:bg-slate-900 transition-colors">
                            <div class="text-center space-y-3">
                                <div class="w-20 h-20 mx-auto rounded-full bg-gradient-to-br from-emerald-400 to-sky-400 flex items-center justify-center shadow-lg shadow-emerald-500/30">
                                    <svg class="w-10 h-10 text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm text-slate-200 font-semibold">Dependency Mapping Demo</p>
                                    <p class="text-xs text-slate-400">Click to play</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-5 space-y-2">
                            <h3 class="text-base font-semibold text-slate-50">Dependency Analysis</h3>
                            <p class="text-sm text-slate-300 leading-relaxed">Visualize complex dependencies and relationships across your entire application landscape.</p>
                            <div class="flex items-center gap-2 pt-2"><span class="inline-flex items-center rounded-full bg-slate-800/80 px-2 py-1 text-[10px] text-slate-300"> Dependency Graph </span> <span class="inline-flex items-center rounded-full bg-slate-800/80 px-2 py-1 text-[10px] text-slate-300"> Impact Analysis </span>
                            </div>
                        </div>
                    </article> --}}
                </div>
                <!-- CTA after demos -->
                <div class="mt-12 text-center">
                    <p class="text-base text-slate-300 mb-6">Ready to see Atlas work on your codebase?</p>
                    <a href="{{ route('atlasContact') }}">
                        <button type="button" class="focus-ring inline-flex items-center justify-center px-6 py-3 rounded-full bg-sky-400 text-slate-950 text-sm font-semibold tracking-wide hover:bg-sky-300 transition-colors shadow-lg shadow-sky-500/25"> Schedule Your Atlas Demo </button>
                    </a>
                </div>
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
        const items = document.querySelectorAll('.showcase-item');
        const dots = document.querySelectorAll('.showcase-dot');
        let currentIndex = 0;

        function showSlide(index) {
            items.forEach((item, i) => {
                // Remove existing states
                item.classList.remove('translate-x-0', 'translate-x-full', '-translate-x-full', 'opacity-100', 'opacity-0');

                if (i === index) {
                    // The Active Slide
                    item.classList.add('translate-x-0', 'opacity-100', 'z-10');
                } else if (i < index) {
                    // Slides to the Left
                    item.classList.add('-translate-x-full', 'opacity-0', 'z-0');
                } else {
                    // Slides to the Right
                    item.classList.add('translate-x-full', 'opacity-0', 'z-0');
                }
            });

            // Update Dots
            dots.forEach((dot, i) => {
                dot.classList.toggle('bg-sky-400', i === index);
                dot.classList.toggle('bg-slate-600', i !== index);
            });
        }

        // Add click listeners to dots
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentIndex = index;
                showSlide(currentIndex);
            });
        });

        // Optional: Auto-play
        setInterval(() => {
            currentIndex = (currentIndex + 1) % items.length;
            showSlide(currentIndex);
        }, 5000);
        // const wrapper = document.getElementById('carouselWrapper');
        // const dots = document.querySelectorAll('.dot');

        // dots.forEach(dot => {
        //     dot.addEventListener('click', () => {
        //         const index = parseInt(dot.dataset.index);
        //         wrapper.style.transform = `translateX(-${index * 100}%)`;

        //         // update dot colors
        //         dots.forEach(d => d.classList.remove('bg-sky-400'));
        //         dot.classList.add('bg-sky-400');
        //     });
        // });

        // const dots = document.querySelectorAll('.showcase-dot');
        // const slides = document.querySelectorAll('.showcase-item');

        // dots.forEach(dot => {
        //     dot.addEventListener('click', () => {
        //         const index = dot.dataset.index;

        //         // Reset all slides
        //         slides.forEach((slide, i) => {
        //             slide.style.opacity = (i == index) ? '1' : '0';
        //             slide.style.zIndex = (i == index) ? '1' : '0';
        //         });

        //         // Reset all dots
        //         dots.forEach(d => d.classList.remove('bg-sky-400'));
        //         dots.forEach(d => d.classList.add('bg-slate-600'));

        //         // Highlight active dot
        //         dot.classList.remove('bg-slate-600');
        //         dot.classList.add('bg-sky-400');
        //     });
        // });
    </script>
@endsection
