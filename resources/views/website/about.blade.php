@extends('website.layouts.main')

@section('title', 'CloudFrame |  Mainframe Modernization Experts')
@section('meta_description', 'CloudFrame is a leader in mainframe modernization, helping enterprises transform COBOL applications into modern, functionally equivalent, cloud-ready Java with precision, speed, and reduced risk.')
@section('canonical', 'https://CloudFrame.com/about')
@section('schema')
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "CloudFrame",
            "url": "https://CloudFrame.com/",
            "logo": "https://CloudFrame.com/website/assets/CF-Logo-White-Blue%20(2).webp"
        }
    </script>
@endsection

@section('breadcrumbs')
    @include('website.layouts.includes.breadcrumbs', [
        'crumbs' => [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'About Us']
        ]
    ])
@endsection

@section('css')
    <style>
        .canvas-layer {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        #cobolCanvas {
            z-index: 1;
        }

        .label {
            position: fixed;
            left: 12px;
            bottom: 10px;
            font-size: 11px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(239, 243, 248, 0.7);
            display: flex;
            gap: 10px;
            align-items: center;
            font-weight: 600;
            pointer-events: none;
            z-index: 5;
        }

        .label .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--cf-sky);
            box-shadow: 0 0 12px rgba(14, 165, 233, 0.7);
        }

        @media (max-width: 720px) {
            .label {
                left: 8px;
                bottom: 8px;
                font-size: 9px;
            }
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

            {{-- <canvas id="cobolCanvas" class="absolute inset-0 w-full h-full canvas-layer" aria-hidden="true"></canvas> --}}

            <div class="absolute top-0 right-0 w-full h-full z-0 overflow-hidden">
                <video class="w-full h-full object-cover opacity-60 lg:opacity-100" style="mask-image: linear-gradient(to left, black 40%, transparent 100%); -webkit-mask-image: linear-gradient(to left, black 40%, transparent 100%);" autoplay muted loop playsinline id="myvideo">
                    <source src="{{ asset('website/assets/videos/about_hero_bg.mp4') }}" type="video/mp4" />
                </video>
            </div>

            <div class="absolute top-0 right-0 w-full h-full" style="background-color: black; opacity: 0.2"></div>

            <!-- Hero content -->
            <div class="site-container relative z-10">
                <span class="text-base tracking-[0.2em] font-medium mt-8">cloud<span class="text-primary">frame</span> | About</span>
                <h1 class="text-5xl lg:text-6xl xl:text-7xl font-bold leading-tight mt-8 mb-4">
                    About <span class="text-primary">CloudFrame</span>
                </h1>
                <p class="text-base md:text-xl text-slate-300 leading-relaxed">
                    Founded in 2017 and headquartered in New Jersey, U.S., CloudFrame is a software-driven mainframe modernization company delivering deterministic COBOL transformation at enterprise scale. Its unified platform combines Atlas™ for deep application intelligence and documentation with CodeNavigator® for model-driven transformation of COBOL into maintainable, cloud-ready Java. CloudFrame emphasizes functional equivalence, numeric precision, and governance to ensure predictable, auditable modernization outcomes across cloud, hybrid, or on-premises environments—without vendor lock-in. Trusted by F500 leaders and a vast network of global systems integrators, CloudFrame is the proven path for mainframe application transformation—enabling enterprises to modernize with velocity and confidence.
                </p>
            </div>

            {{-- <div class="label" aria-hidden="true">
                <span class="dot"></span>
                COBOL TO JAVA TRANSFORMATION
            </div> --}}
        </section>

        {{-- <section class="relative py-20 px-6 lg:px-8 overflow-hidden">
            <div class="absolute inset-0 overflow-hidden pointer-events-none">
                <div class="absolute inset-0 opacity-60" style="background: radial-gradient(circle, rgba(59, 130, 246, 0.35) 0%, transparent 50%); transform: scale(1.00861);"></div><svg class="absolute inset-0 w-full h-full opacity-25">
                    <defs>
                        <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                            <path d="M 40 0 L 0 0 0 40" fill="none" stroke="rgba(59, 130, 246, 0.6)" stroke-width="1.5" opacity="1" pathLength="1" stroke-dashoffset="0px" stroke-dasharray="1px 1px"></path>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#grid)"></rect>
                </svg>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 11.7871%; top: 32.0764%; width: 5.453px; height: 5.453px; transform: translateY(-89.4756px) scale(0.798252);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 10.0959%; top: 43.5553%; width: 5.95197px; height: 5.95197px; transform: translateY(-0.0988141px) scale(0.500329);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 18.5859%; top: 91.0689%; width: 4.67268px; height: 4.67268px; transform: translateY(-1.37744px) scale(0.504591);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 43.0319%; top: 29.7723%; width: 4.82415px; height: 4.82415px; transform: translateY(-10.3397px) scale(0.534466);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 75.1055%; top: 5.27934%; width: 4.61796px; height: 4.61796px; transform: translateY(-93.0241px) scale(0.81008);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 78.8137%; top: 46.8811%; width: 2.40937px; height: 2.40937px; transform: translateY(-90.9852px) scale(0.803284);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 32.3313%; top: 18.3558%; width: 2.72378px; height: 2.72378px; transform: translateY(-149.964px) scale(0.999878);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 6.18866%; top: 85.129%; width: 5.14442px; height: 5.14442px; transform: translateY(-97.6952px) scale(0.825651);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 28.8957%; top: 62.2834%; width: 5.27691px; height: 5.27691px; transform: translateY(-133.841px) scale(0.946135);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 32.5476%; top: 62.2776%; width: 5.6248px; height: 5.6248px; transform: translateY(-61.8226px) scale(0.706075);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 93.0472%; top: 17.1374%; width: 5.02164px; height: 5.02164px; transform: translateY(-83.6074px) scale(0.778691);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 77.6484%; top: 3.51664%; width: 5.18839px; height: 5.18839px; transform: translateY(-96.7461px) scale(0.822487);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 75.9015%; top: 22.7401%; width: 4.18144px; height: 4.18144px; transform: translateY(-1.28542px) scale(0.504285);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 76.0771%; top: 92.5029%; width: 3.10895px; height: 3.10895px; transform: translateY(-28.8771px) scale(0.596257);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 22.0758%; top: 77.4617%; width: 2.06418px; height: 2.06418px; transform: translateY(-42.1326px) scale(0.640442);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 12.5067%; top: 89.4296%; width: 4.17132px; height: 4.17132px; transform: translateY(-22.6596px) scale(0.575532);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 65.3129%; top: 20.3864%; width: 5.30372px; height: 5.30372px; transform: translateY(-149.052px) scale(0.99684);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 66.8302%; top: 53.6802%; width: 5.90146px; height: 5.90146px; transform: translateY(-95.2629px) scale(0.817543);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 47.8961%; top: 55.2683%; width: 4.64888px; height: 4.64888px; transform: translateY(-17.759px) scale(0.559197);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 30.5536%; top: 53.9963%; width: 3.83891px; height: 3.83891px; transform: translateY(-109.556px) scale(0.865187);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 69.073%; top: 88.6241%; width: 4.87542px; height: 4.87542px; transform: translateY(-120.588px) scale(0.901962);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 14.1094%; top: 16.9378%; width: 5.67891px; height: 5.67891px; transform: translateY(-147.537px) scale(0.99179);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 91.0029%; top: 82.4264%; width: 4.71401px; height: 4.71401px; transform: translateY(-3.95425px) scale(0.513181);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 56.8822%; top: 40.5904%; width: 3.22407px; height: 3.22407px; transform: translateY(-41.7335px) scale(0.639112);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 84.3974%; top: 4.64693%; width: 3.77945px; height: 3.77945px; transform: translateY(-77.6911px) scale(0.75897);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 91.7905%; top: 71.6999%; width: 2.71973px; height: 2.71973px; transform: translateY(-148.575px) scale(0.995251);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 50.2261%; top: 46.7348%; width: 2.66695px; height: 2.66695px; transform: translateY(-80.9819px) scale(0.76994);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 62.8316%; top: 4.98199%; width: 5.01763px; height: 5.01763px; transform: translateY(-70.7723px) scale(0.735908);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 43.4431%; top: 45.236%; width: 4.45886px; height: 4.45886px; transform: translateY(-146.674px) scale(0.988915);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 42.6526%; top: 6.58318%; width: 3.63007px; height: 3.63007px; transform: translateY(-53.8886px) scale(0.679629);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 2.83767%; top: 6.28538%; width: 5.61018px; height: 5.61018px; transform: translateY(-41.0377px) scale(0.636792);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 53.663%; top: 4.2586%; width: 5.22027px; height: 5.22027px; transform: translateY(-126.768px) scale(0.922561);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 86.3965%; top: 14.1099%; width: 5.7671px; height: 5.7671px; transform: translateY(-149.992px) scale(0.999974);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 2.73086%; top: 99.8035%; width: 3.00226px; height: 3.00226px; transform: translateY(-95.5814px) scale(0.818605);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 16.1086%; top: 93.8313%; width: 3.2987px; height: 3.2987px; transform: translateY(-113.737px) scale(0.879123);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 85.235%; top: 68.8096%; width: 5.06635px; height: 5.06635px; transform: translateY(-78.2401px) scale(0.7608);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 12.9416%; top: 0.898577%; width: 3.73636px; height: 3.73636px; transform: translateY(-74.0662px) scale(0.746887);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 36.8886%; top: 13.3585%; width: 3.3993px; height: 3.3993px; transform: translateY(-7.93236px) scale(0.526441);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 72.4218%; top: 95.8427%; width: 4.15662px; height: 4.15662px; transform: translateY(-49.6874px) scale(0.665625);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 46.8435%; top: 22.3523%; width: 4.00744px; height: 4.00744px; transform: translateY(-135.651px) scale(0.952171);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 86.6177%; top: 19.6513%; width: 4.54088px; height: 4.54088px; transform: translateY(-149.202px) scale(0.99734);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 44.452%; top: 34.3385%; width: 3.14488px; height: 3.14488px; transform: translateY(-23.2318px) scale(0.577439);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 14.2283%; top: 65.1542%; width: 2.92958px; height: 2.92958px; transform: translateY(-0.0638862px) scale(0.500213);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 17.7458%; top: 42.2057%; width: 2.4472px; height: 2.4472px; transform: translateY(-85.0257px) scale(0.783419);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 14.3135%; top: 20.0573%; width: 5.51856px; height: 5.51856px; transform: translateY(-23.2318px) scale(0.577439);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 82.6935%; top: 14.9804%; width: 3.41601px; height: 3.41601px; transform: translateY(-2.4322px) scale(0.508107);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 49.0788%; top: 38.5145%; width: 3.71694px; height: 3.71694px; transform: translateY(-144.683px) scale(0.982278);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 61.844%; top: 33.4271%; width: 3.36961px; height: 3.36961px; transform: translateY(-30.3096px) scale(0.601032);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 17.6224%; top: 99.8536%; width: 2.47772px; height: 2.47772px; transform: translateY(-121.918px) scale(0.906394);"></div>
                <div class="absolute bg-blue-400 rounded-full shadow-lg shadow-blue-500/50" style="left: 22.3764%; top: 4.61009%; width: 4.91515px; height: 4.91515px; transform: translateY(-74.8352px) scale(0.749451);"></div>
                <div class="absolute h-0.5 bg-gradient-to-r from-transparent via-blue-400 to-transparent shadow-lg shadow-blue-500/50" style="top: 16%; width: 100%; transform: scaleX(0.119382);"></div>
                <div class="absolute h-0.5 bg-gradient-to-r from-transparent via-blue-400 to-transparent shadow-lg shadow-blue-500/50" style="top: 32%; width: 100%; transform: scaleX(0.269626);"></div>
                <div class="absolute h-0.5 bg-gradient-to-r from-transparent via-blue-400 to-transparent shadow-lg shadow-blue-500/50" style="top: 48%; width: 100%; transform: scaleX(0.996813);"></div>
                <div class="absolute h-0.5 bg-gradient-to-r from-transparent via-blue-400 to-transparent shadow-lg shadow-blue-500/50" style="top: 64%; width: 100%; transform: scaleX(0.398459);"></div>
                <div class="absolute h-0.5 bg-gradient-to-r from-transparent via-blue-400 to-transparent shadow-lg shadow-blue-500/50" style="top: 80%; width: 100%; transform: scaleX(0.051138);"></div>
                <div class="absolute w-[600px] h-[600px] rounded-full" style="top: 5%; left: 15%; background: radial-gradient(circle, rgba(59, 130, 246, 0.25) 0%, rgba(37, 99, 235, 0.15) 40%, transparent 70%); filter: blur(60px); transform: translateX(1.46549px) translateY(0.915929px) scale(1.00366);"></div>
                <div class="absolute w-[500px] h-[500px] rounded-full" style="bottom: 15%; right: 5%; background: radial-gradient(circle, rgba(59, 130, 246, 0.2) 0%, rgba(37, 99, 235, 0.1) 40%, transparent 70%); filter: blur(60px); transform: translateX(-0.627652px) translateY(-0.878712px) scale(1.00188);"></div>
                <div class="absolute border-2 border-blue-500/40 rounded-lg" style="left: 15%; top: 20%; width: 40px; height: 40px; transform: translateY(-1.924px) rotate(11.544deg);"></div>
                <div class="absolute border-2 border-blue-500/40 rounded-lg" style="left: 30%; top: 40%; width: 50px; height: 50px; transform: translateY(-8.75647px) rotate(52.5388deg);"></div>
                <div class="absolute border-2 border-blue-500/40 rounded-lg" style="left: 45%; top: 60%; width: 60px; height: 60px; transform: translateY(-20.5863px) rotate(236.482deg);"></div>
                <div class="absolute border-2 border-blue-500/40 rounded-lg" style="left: 60%; top: 20%; width: 70px; height: 70px; transform: translateY(-27.0886px) rotate(162.531deg);"></div>
                <div class="absolute border-2 border-blue-500/40 rounded-lg" style="left: 75%; top: 40%; width: 80px; height: 80px; transform: translateY(-27.3417px) rotate(164.05deg);"></div>
                <div class="absolute border-2 border-blue-500/40 rounded-lg" style="left: 90%; top: 60%; width: 90px; height: 90px; transform: translateY(-22.8456px) rotate(222.926deg);"></div>
                <div class="absolute top-1/4 left-1/3 w-32 h-32 rounded-full border-2 border-blue-500/50" style="transform: scale(1.47182);"></div>
                <div class="absolute bottom-1/3 right-1/4 w-40 h-40 rounded-full border-2 border-blue-400/50" style="transform: scale(1.14966);"></div>
            </div>
            <div class="max-w-7xl mx-auto relative z-10">
                <div class="text-center mb-16">
                    <h1 class="mb-6 text-blue-500">About CloudFrame</h1>
                    <p class="text-lg leading-relaxed text-gray-300 max-w-5xl mx-auto">Founded in 2017 and headquartered in New Jersey, U.S., CloudFrame is a software-driven mainframe modernization company delivering deterministic COBOL transformation at enterprise scale. Its unified platform combines Atlas™ for deep application intelligence and documentation with CodeNavigator® for model-driven transformation of COBOL into maintainable, cloud-ready Java. CloudFrame emphasizes functional equivalence, numeric precision, and governance to ensure predictable, auditable modernization outcomes across cloud, hybrid, or on-premises environments—without vendor lock-in. Trusted by F500 leaders and a vast network of global systems integrators, CloudFrame is the proven path for mainframe application transformation—enabling enterprises to modernize with velocity and confidence.</p>
                </div>
            </div>
        </section> --}}

        {{-- <section class="py-20 px-6 lg:px-8 bg-[#0d1d35]">
            <div class="max-w-7xl mx-auto text-center">
                <h2 class="mb-4 text-blue-500">Trusted By</h2>
                <p class="mb-8 text-xl text-gray-300">Fortune 500 and Global 2000</p>
                <div class="flex flex-wrap justify-center gap-3"><span class="inline-flex items-center justify-center rounded-md font-medium w-fit whitespace-nowrap shrink-0 [&amp;&gt;svg]:size-3 gap-1 [&amp;&gt;svg]:pointer-events-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive transition-[color,box-shadow] overflow-hidden [a&amp;]:hover:bg-secondary/90 px-4 py-2 text-sm bg-blue-950 text-blue-300 border border-blue-800 hover:bg-blue-900">Banking</span><span class="inline-flex items-center justify-center rounded-md font-medium w-fit whitespace-nowrap shrink-0 [&amp;&gt;svg]:size-3 gap-1 [&amp;&gt;svg]:pointer-events-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive transition-[color,box-shadow] overflow-hidden [a&amp;]:hover:bg-secondary/90 px-4 py-2 text-sm bg-blue-950 text-blue-300 border border-blue-800 hover:bg-blue-900">Insurance</span><span class="inline-flex items-center justify-center rounded-md font-medium w-fit whitespace-nowrap shrink-0 [&amp;&gt;svg]:size-3 gap-1 [&amp;&gt;svg]:pointer-events-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive transition-[color,box-shadow] overflow-hidden [a&amp;]:hover:bg-secondary/90 px-4 py-2 text-sm bg-blue-950 text-blue-300 border border-blue-800 hover:bg-blue-900">Healthcare</span><span class="inline-flex items-center justify-center rounded-md font-medium w-fit whitespace-nowrap shrink-0 [&amp;&gt;svg]:size-3 gap-1 [&amp;&gt;svg]:pointer-events-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive transition-[color,box-shadow] overflow-hidden [a&amp;]:hover:bg-secondary/90 px-4 py-2 text-sm bg-blue-950 text-blue-300 border border-blue-800 hover:bg-blue-900">Government</span><span class="inline-flex items-center justify-center rounded-md font-medium w-fit whitespace-nowrap shrink-0 [&amp;&gt;svg]:size-3 gap-1 [&amp;&gt;svg]:pointer-events-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive transition-[color,box-shadow] overflow-hidden [a&amp;]:hover:bg-secondary/90 px-4 py-2 text-sm bg-blue-950 text-blue-300 border border-blue-800 hover:bg-blue-900">Telecommunications</span></div>
            </div>
        </section>

        <section class="py-24 px-6 lg:px-8 bg-[#040c18] relative overflow-hidden">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-[1px] bg-gradient-to-r from-transparent via-[#007bff]/50 to-transparent"></div>

            <div class="max-w-7xl mx-auto text-center relative z-10">
                <h2 class="mb-4 text-xs font-bold tracking-[0.4em] uppercase text-[#60a5fa] opacity-90">
                    Trusted By
                </h2>

                <p class="mb-16 text-3xl md:text-5xl font-bold text-white tracking-tight">
                    Fortune 500 and <span class="text-[#007bff] drop-shadow-[0_0_15px_rgba(0,123,255,0.4)]">Global 2000</span>
                </p>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">

                    <div class="group relative">
                        <div class="absolute -inset-0.5 bg-[#007bff] rounded-xl blur opacity-0 group-hover:opacity-15 transition duration-500"></div>
                        <div class="relative flex flex-col items-center justify-center gap-5 p-10 bg-[#0d1d35]/30 border border-blue-900/40 rounded-xl hover:border-[#007bff]/50 transition-all duration-300">
                            <svg class="w-12 h-12 text-[#60a5fa] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                            </svg>
                            <span class="text-blue-100/60 group-hover:text-white font-semibold tracking-widest text-xs uppercase">Banking</span>
                        </div>
                    </div>

                    <div class="group relative">
                        <div class="absolute -inset-0.5 bg-[#007bff] rounded-xl blur opacity-0 group-hover:opacity-15 transition duration-500"></div>
                        <div class="relative flex flex-col items-center justify-center gap-5 p-10 bg-[#0d1d35]/30 border border-blue-900/40 rounded-xl hover:border-[#007bff]/50 transition-all duration-300">
                            <svg class="w-12 h-12 text-[#60a5fa] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            <span class="text-blue-100/60 group-hover:text-white font-semibold tracking-widest text-xs uppercase">Insurance</span>
                        </div>
                    </div>

                    <div class="group relative">
                        <div class="absolute -inset-0.5 bg-[#007bff] rounded-xl blur opacity-0 group-hover:opacity-15 transition duration-500"></div>
                        <div class="relative flex flex-col items-center justify-center gap-5 p-10 bg-[#0d1d35]/30 border border-blue-900/40 rounded-xl hover:border-[#007bff]/50 transition-all duration-300">
                            <svg class="w-12 h-12 text-[#60a5fa] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                            <span class="text-blue-100/60 group-hover:text-white font-semibold tracking-widest text-xs uppercase">Healthcare</span>
                        </div>
                    </div>

                    <div class="group relative">
                        <div class="absolute -inset-0.5 bg-[#007bff] rounded-xl blur opacity-0 group-hover:opacity-15 transition duration-500"></div>
                        <div class="relative flex flex-col items-center justify-center gap-5 p-10 bg-[#0d1d35]/30 border border-blue-900/40 rounded-xl hover:border-[#007bff]/50 transition-all duration-300">
                            <svg class="w-12 h-12 text-[#60a5fa] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <span class="text-blue-100/60 group-hover:text-white font-semibold tracking-widest text-xs uppercase">Government</span>
                        </div>
                    </div>

                    <div class="group relative">
                        <div class="absolute -inset-0.5 bg-[#007bff] rounded-xl blur opacity-0 group-hover:opacity-15 transition duration-500"></div>
                        <div class="relative flex flex-col items-center justify-center gap-5 p-10 bg-[#0d1d35]/30 border border-blue-900/40 rounded-xl hover:border-[#007bff]/50 transition-all duration-300">
                            <svg class="w-12 h-12 text-[#60a5fa] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071a9 9 0 0112.728 0M6.343 17.657l-.707.707M17.657 17.657l.707.707M16 10l4.553-2.276A1 1 0 0122 8.618v6.764a1 1 0 01-1.447.894L16 14v-4z"></path>
                            </svg>
                            <span class="text-blue-100/60 group-hover:text-white font-semibold tracking-widest text-xs uppercase text-center">Telecomm</span>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <section class="py-24 px-6 bg-[#040c18] relative overflow-hidden font-sans">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-4xl h-px bg-gradient-to-r from-transparent via-blue-500/40 to-transparent"></div>

            <div class="max-w-5xl mx-auto text-center relative z-10">

                <h2 class="mb-4 text-xs font-bold tracking-[0.3em] uppercase text-[#60a5fa] opacity-80">
                    Trusted By
                </h2>

                <p class="mb-14 text-3xl md:text-4xl font-bold text-white tracking-tight max-w-2xl mx-auto leading-snug">
                    Fortune 500 and <span class="text-[#007bff] drop-shadow-[0_0_12px_rgba(0,123,255,0.3)]">Global 2000</span>
                </p>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 lg:gap-5">

                    <div class="group relative">
                        <div class="absolute -inset-0.5 bg-[#007bff] rounded-xl blur opacity-0 group-hover:opacity-15 transition duration-500"></div>
                        <div class="relative flex flex-col items-center justify-center gap-4 p-6 bg-[#0d1d35]/30 border border-blue-900/30 rounded-xl hover:border-[#007bff]/40 transition-all duration-300">
                            <svg class="w-10 h-10 text-[#60a5fa] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                            </svg>
                            <span class="text-blue-100/50 group-hover:text-white font-semibold tracking-wider text-[10px] uppercase">Banking</span>
                        </div>
                    </div>

                    <div class="group relative">
                        <div class="absolute -inset-0.5 bg-[#007bff] rounded-xl blur opacity-0 group-hover:opacity-15 transition duration-500"></div>
                        <div class="relative flex flex-col items-center justify-center gap-4 p-6 bg-[#0d1d35]/30 border border-blue-900/30 rounded-xl hover:border-[#007bff]/40 transition-all duration-300">
                            <svg class="w-10 h-10 text-[#60a5fa] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            <span class="text-blue-100/50 group-hover:text-white font-semibold tracking-wider text-[10px] uppercase">Insurance</span>
                        </div>
                    </div>

                    <div class="group relative">
                        <div class="absolute -inset-0.5 bg-[#007bff] rounded-xl blur opacity-0 group-hover:opacity-15 transition duration-500"></div>
                        <div class="relative flex flex-col items-center justify-center gap-4 p-6 bg-[#0d1d35]/30 border border-blue-900/30 rounded-xl hover:border-[#007bff]/40 transition-all duration-300">
                            <svg class="w-10 h-10 text-[#60a5fa] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                            <span class="text-blue-100/50 group-hover:text-white font-semibold tracking-wider text-[10px] uppercase">Healthcare</span>
                        </div>
                    </div>

                    <div class="group relative">
                        <div class="absolute -inset-0.5 bg-[#007bff] rounded-xl blur opacity-0 group-hover:opacity-15 transition duration-500"></div>
                        <div class="relative flex flex-col items-center justify-center gap-4 p-6 bg-[#0d1d35]/30 border border-blue-900/30 rounded-xl hover:border-[#007bff]/40 transition-all duration-300">
                            <svg class="w-10 h-10 text-[#60a5fa] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <span class="text-blue-100/50 group-hover:text-white font-semibold tracking-wider text-[10px] uppercase">Govt</span>
                        </div>
                    </div>

                    <div class="group relative">
                        <div class="absolute -inset-0.5 bg-[#007bff] rounded-xl blur opacity-0 group-hover:opacity-15 transition duration-500"></div>
                        <div class="relative flex flex-col items-center justify-center gap-4 p-6 bg-[#0d1d35]/30 border border-blue-900/30 rounded-xl hover:border-[#007bff]/40 transition-all duration-300">
                            <svg class="w-10 h-10 text-[#60a5fa] group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071a9 9 0 0112.728 0M6.343 17.657l-.707.707M17.657 17.657l.707.707M16 10l4.553-2.276A1 1 0 0122 8.618v6.764a1 1 0 01-1.447.894L16 14v-4z"></path>
                            </svg>
                            <span class="text-blue-100/50 group-hover:text-white font-semibold tracking-wider text-[10px] uppercase">Telecom</span>
                        </div>
                    </div>

                </div>
            </div>
        </section> --}}

        <section class="py-20 px-6 relative overflow-hidden font-sans text-center">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-4xl h-px bg-gradient-to-r from-transparent via-blue-500/40 to-transparent"></div>

            <div class="max-w-5xl mx-auto relative z-10">

                <h2 class="mb-4 text-xs font-bold tracking-[0.4em] uppercase text-[#60a5fa] opacity-90">
                    Trusted By
                </h2>

                <p class="mb-16 text-3xl md:text-4xl font-bold text-white tracking-tight leading-tight max-w-3xl mx-auto">
                    Fortune 500 and <span class="text-[#007bff] drop-shadow-[0_0_15px_rgba(0,123,255,0.4)]">Global 2000</span>
                </p>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">

                    <div class="group relative">
                        <div class="absolute -inset-0.5 bg-[#007bff] rounded-xl blur opacity-0 group-hover:opacity-15 transition duration-500"></div>
                        <div class="relative flex flex-col items-center justify-center gap-5 p-10 bg-[#0d1d35]/30 border border-blue-900/40 rounded-xl hover:border-[#007bff]/50 transition-all duration-300 h-full">
                            <svg class="w-12 h-12 text-[#60a5fa] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path>
                            </svg>
                            <span class="text-blue-100/60 group-hover:text-white font-semibold tracking-widest text-xs uppercase">Banking</span>
                        </div>
                    </div>

                    <div class="group relative">
                        <div class="absolute -inset-0.5 bg-[#007bff] rounded-xl blur opacity-0 group-hover:opacity-15 transition duration-500"></div>
                        <div class="relative flex flex-col items-center justify-center gap-5 p-10 bg-[#0d1d35]/30 border border-blue-900/40 rounded-xl hover:border-[#007bff]/50 transition-all duration-300 h-full">
                            <svg class="w-12 h-12 text-[#60a5fa] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            <span class="text-blue-100/60 group-hover:text-white font-semibold tracking-widest text-xs uppercase">Insurance</span>
                        </div>
                    </div>

                    <div class="group relative">
                        <div class="absolute -inset-0.5 bg-[#007bff] rounded-xl blur opacity-0 group-hover:opacity-15 transition duration-500"></div>
                        <div class="relative flex flex-col items-center justify-center gap-5 p-10 bg-[#0d1d35]/30 border border-blue-900/40 rounded-xl hover:border-[#007bff]/50 transition-all duration-300 h-full">
                            <svg class="w-12 h-12 text-[#60a5fa] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                            <span class="text-blue-100/60 group-hover:text-white font-semibold tracking-widest text-xs uppercase">Healthcare</span>
                        </div>
                    </div>

                    <div class="group relative">
                        <div class="absolute -inset-0.5 bg-[#007bff] rounded-xl blur opacity-0 group-hover:opacity-15 transition duration-500"></div>
                        <div class="relative flex flex-col items-center justify-center gap-5 p-10 bg-[#0d1d35]/30 border border-blue-900/40 rounded-xl hover:border-[#007bff]/50 transition-all duration-300 h-full">
                            <svg class="w-12 h-12 text-[#60a5fa] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <span class="text-blue-100/60 group-hover:text-white font-semibold tracking-widest text-xs uppercase">Government</span>
                        </div>
                    </div>

                    <div class="group relative">
                        <div class="absolute -inset-0.5 bg-[#007bff] rounded-xl blur opacity-0 group-hover:opacity-15 transition duration-500"></div>
                        <div class="relative flex flex-col items-center justify-center gap-5 p-10 bg-[#0d1d35]/30 border border-blue-900/40 rounded-xl hover:border-[#007bff]/50 transition-all duration-300 h-full">
                            <svg class="w-12 h-12 text-[#60a5fa] group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071a9 9 0 0112.728 0M6.343 17.657l-.707.707M17.657 17.657l.707.707M16 10l4.553-2.276A1 1 0 0122 8.618v6.764a1 1 0 01-1.447.894L16 14v-4z"></path>
                            </svg>
                            <span class="text-blue-100/60 group-hover:text-white font-semibold tracking-widest text-xs uppercase">Telecomm</span>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- <section class="py-20 px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <h2 class="mb-12 text-center text-blue-500">What Makes Us Different</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="bg-[#0d1d35] p-6 rounded-lg border border-blue-900/30 hover:border-blue-700/50 transition-all hover:shadow-lg hover:shadow-blue-900/20">
                        <h3 class="mb-3 text-white">Deterministic Transformation</h3>
                        <p class="text-gray-400">Our compiler-based approach converts COBOL to functionally equivalent, maintainable Java. The output is proven, repeatable, and production-ready.</p>
                    </div>
                    <div class="bg-[#0d1d35] p-6 rounded-lg border border-blue-900/30 hover:border-blue-700/50 transition-all hover:shadow-lg hover:shadow-blue-900/20">
                        <h3 class="mb-3 text-white">No Vendor Lock-In</h3>
                        <p class="text-gray-400">You own the generated code. Deploy, run, and extend it on your terms—on the mainframe or in the cloud.</p>
                    </div>
                    <div class="bg-[#0d1d35] p-6 rounded-lg border border-blue-900/30 hover:border-blue-700/50 transition-all hover:shadow-lg hover:shadow-blue-900/20">
                        <h3 class="mb-3 text-white">Pragmatic, Phased Modernization</h3>
                        <p class="text-gray-400">We prioritize risk-aware, step by step modernization. Smaller steps, fewer surprises, faster wins. Every phase delivers measurable ROI before the next begins.</p>
                    </div>
                    <div class="bg-[#0d1d35] p-6 rounded-lg border border-blue-900/30 hover:border-blue-700/50 transition-all hover:shadow-lg hover:shadow-blue-900/20">
                        <h3 class="mb-3 text-white">Your Standards, Your Platform</h3>
                        <p class="text-gray-400">Target clean 12-factor cloud-native patterns or preserve legacy naming and structures. Configure output governance to your rules. Deploy anywhere.</p>
                    </div>
                    <div class="bg-[#0d1d35] p-6 rounded-lg border border-blue-900/30 hover:border-blue-700/50 transition-all hover:shadow-lg hover:shadow-blue-900/20">
                        <h3 class="mb-3 text-white">Deep Mainframe Expertise</h3>
                        <p class="text-gray-400">Our team consists of seasoned mainframe engineers, AI specialists, and modernization experts who have worked inside the enterprises we serve.</p>
                    </div>
                </div>
            </div>
        </section> --}}

        <section class="py-20 px-6 relative overflow-hidden">
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-4xl h-px bg-gradient-to-r from-transparent via-blue-500/40 to-transparent"></div>
            <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-600/10 blur-[120px] rounded-full"></div>

            <div class="max-w-6xl mx-auto relative z-10">
                <h2 class="mb-16 text-center text-3xl md:text-4xl font-bold tracking-tight leading-tight">
                    What Makes Us <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-blue-600">Different</span>
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <div class="group p-8 rounded-2xl bg-[#0d1d35]/20 border border-blue-900/30 hover:border-blue-500/50 transition-all duration-500">
                        <div class="mb-6 w-12 h-12 flex items-center justify-center rounded-lg bg-blue-500/10 text-blue-400 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <h3 class="mb-4 text-xl font-bold text-white group-hover:text-blue-400 transition-colors">Deterministic Transformation</h3>
                        <p class="text-gray-400 leading-relaxed text-sm">Our compiler-based approach converts COBOL to functionally equivalent, maintainable Java. The output is proven, repeatable, and production-ready.</p>
                    </div>

                    <div class="group p-8 rounded-2xl bg-[#0d1d35]/20 border border-blue-900/30 hover:border-blue-500/50 transition-all duration-500">
                        <div class="mb-6 w-12 h-12 flex items-center justify-center rounded-lg bg-blue-500/10 text-blue-400 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2m0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                        <h3 class="mb-4 text-xl font-bold text-white group-hover:text-blue-400 transition-colors">Pragmatic, Phased Modernization</h3>
                        <p class="text-gray-400 leading-relaxed text-sm">We prioritize risk-aware, step by step modernization. Smaller steps, fewer surprises, faster wins. Every phase delivers measurable ROI before the next begins.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="group p-8 rounded-2xl bg-[#0d1d35]/20 border border-blue-900/30 hover:border-blue-500/50 transition-all duration-500">
                        <div class="mb-6 w-12 h-12 flex items-center justify-center rounded-lg bg-blue-500/10 text-blue-400 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="mb-4 text-xl font-bold text-white group-hover:text-blue-400 transition-colors">No Vendor Lock-In</h3>
                        <p class="text-gray-400 leading-relaxed text-sm">You own the generated code. Deploy, run, and extend it on your terms—on the mainframe or in the cloud.</p>
                    </div>

                    <div class="group p-8 rounded-2xl bg-[#0d1d35]/20 border border-blue-900/30 hover:border-blue-500/50 transition-all duration-500">
                        <div class="mb-6 w-12 h-12 flex items-center justify-center rounded-lg bg-blue-500/10 text-blue-400 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                            </svg>
                        </div>
                        <h3 class="mb-4 text-xl font-bold text-white group-hover:text-blue-400 transition-colors">Your Standards, Your Platform</h3>
                        <p class="text-gray-400 leading-relaxed text-sm">Target clean 12-factor cloud-native patterns or preserve legacy naming and structures. Configure output governance to your rules. Deploy anywhere.</p>
                    </div>

                    <div class="group p-8 rounded-2xl bg-[#0d1d35]/20 border border-blue-900/30 hover:border-blue-500/50 transition-all duration-500">
                        <div class="mb-6 w-12 h-12 flex items-center justify-center rounded-lg bg-blue-500/10 text-blue-400 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <h3 class="mb-4 text-xl font-bold text-white group-hover:text-blue-400 transition-colors">Deep Mainframe Expertise</h3>
                        <p class="text-gray-400 leading-relaxed text-sm">Our team consists of seasoned mainframe engineers, AI specialists, and modernization experts who have worked inside the enterprises we serve.</p>
                    </div>
                </div>
            </div>
        </section>

        @if (0 == 1)
            <section class="py-20 px-6 relative overflow-hidden">
                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-4xl h-px bg-gradient-to-r from-transparent via-blue-500/40 to-transparent"></div>
                <div class="absolute -top-24 -right-24 w-96 h-96 bg-blue-600/10 blur-[120px] rounded-full"></div>

                <div class="max-w-6xl mx-auto relative z-10">
                    {{-- <div class="flex justify-center mb-4">
                    <span class="px-3 py-1 text-[10px] font-bold tracking-[0.3em] uppercase text-blue-400 border border-blue-500/30 rounded-full bg-blue-500/5">
                        Our Advantage
                    </span>
                </div> --}}

                    <h2 class="mb-16 text-center text-3xl md:text-4xl font-bold tracking-tight leading-tight">
                        What Makes Us <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-blue-600">Different</span>
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                        <div class="group p-8 rounded-2xl bg-[#0d1d35]/20 border border-blue-900/30 hover:border-blue-500/50 transition-all duration-500">
                            <div class="mb-6 w-12 h-12 flex items-center justify-center rounded-lg bg-blue-500/10 text-blue-400 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h3 class="mb-4 text-xl font-bold text-white group-hover:text-blue-400 transition-colors">Deterministic Transformation</h3>
                            <p class="text-gray-400 leading-relaxed text-sm">Our compiler-based approach converts COBOL to functionally equivalent, maintainable Java. The output is proven, repeatable, and production-ready.</p>
                        </div>

                        <div class="group p-8 rounded-2xl bg-[#0d1d35]/20 border border-blue-900/30 hover:border-blue-500/50 transition-all duration-500">
                            <div class="mb-6 w-12 h-12 flex items-center justify-center rounded-lg bg-blue-500/10 text-blue-400 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <h3 class="mb-4 text-xl font-bold text-white group-hover:text-blue-400 transition-colors">No Vendor Lock-In</h3>
                            <p class="text-gray-400 leading-relaxed text-sm">You own the generated code. Deploy, run, and extend it on your terms—on the mainframe or in the cloud.</p>
                        </div>

                        <div class="group p-8 rounded-2xl bg-[#0d1d35]/20 border border-blue-900/30 hover:border-blue-500/50 transition-all duration-500">
                            <div class="mb-6 w-12 h-12 flex items-center justify-center rounded-lg bg-blue-500/10 text-blue-400 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <h3 class="mb-4 text-xl font-bold text-white group-hover:text-blue-400 transition-colors">Pragmatic, Phased Modernization</h3>
                            <p class="text-gray-400 leading-relaxed text-sm">We prioritize risk-aware, step by step modernization. Smaller steps, fewer surprises, faster wins. Every phase delivers measurable ROI before the next begins.</p>
                        </div>

                        <div class="group p-8 rounded-2xl bg-[#0d1d35]/20 border border-blue-900/30 hover:border-blue-500/50 transition-all duration-500">
                            <div class="mb-6 w-12 h-12 flex items-center justify-center rounded-lg bg-blue-500/10 text-blue-400 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                </svg>
                            </div>
                            <h3 class="mb-4 text-xl font-bold text-white group-hover:text-blue-400 transition-colors">Your Standards, Your Platform</h3>
                            <p class="text-gray-400 leading-relaxed text-sm">Target clean 12-factor cloud-native patterns or preserve legacy naming and structures. Configure output governance to your rules. Deploy anywhere.</p>
                        </div>

                        <div class="group p-8 rounded-2xl bg-[#0d1d35]/20 border border-blue-900/30 hover:border-blue-500/50 transition-all duration-500 md:col-span-2 lg:col-span-1">
                            <div class="mb-6 w-12 h-12 flex items-center justify-center rounded-lg bg-blue-500/10 text-blue-400 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                            </div>
                            <h3 class="mb-4 text-xl font-bold text-white group-hover:text-blue-400 transition-colors">Deep Mainframe Expertise</h3>
                            <p class="text-gray-400 leading-relaxed text-sm">Our team consists of seasoned mainframe engineers, AI specialists, and modernization experts who have worked inside the enterprises we serve.</p>
                        </div>

                    </div>
                </div>
            </section>
        @endif

        {{-- <section class="py-20 px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-16">
                    <h1 class="mb-6 text-blue-500">Our CloudFrame Team</h1>
                    <p class="text-lg leading-relaxed text-gray-300 max-w-4xl mx-auto mb-8">Meet the team behind CloudFrame—modernization experts, engineers, and advisors helping enterprise organizations transform complex mainframe systems with confidence, precision, and measurable results. Their experience guides some of the most critical modernization initiatives across global industries.</p><button class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive h-10 rounded-md px-6 has-[&gt;svg]:px-4 bg-blue-600 hover:bg-blue-700 text-white">Contact Us</button>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 mt-8 md:mt-16 text-left px-4 lg:px-40">
                    <div class="team-member">
                        <img class="w-full" src="{{ asset('website/assets/team/VenkatWS.webp') }}" alt="Venkat Pillay">
                        <div class="flex justify-between mt-4">
                            <h6 class="text-2xl font-medium">Venkat Pillay</h6>
                            <a href="https://www.linkedin.com/in/venkatpillay/" target="_blank"><img src="{{ asset('website/assets/linkedIn-icon.svg') }}" alt="Linkedin Icon"></a>
                        </div>
                        <p class="text-lg font-light mt-2">Founder & Chief Executive Officer</p>
                    </div>
                    <div class="team-member">
                        <img class="w-full" src="{{ asset('website/assets/team/RoseannWS.webp') }}" alt="Roseann Palmieri">
                        <div class="flex justify-between mt-4">
                            <h6 class="text-2xl font-medium">Roseann Palmieri</h6>
                            <a href="https://www.linkedin.com/in/roseannpalmieri/" target="_blank"><img src="{{ asset('website/assets/linkedIn-icon.svg') }}" alt="Linkedin Icon"></a>
                        </div>
                        <p class="text-lg font-light mt-2">Executive Chair</p>
                    </div>
                    <div class="team-member">
                        <img class="w-full" src="{{ asset('website/assets/team/HansWS.webp') }}" alt="Hans Otharsson">
                        <div class="flex justify-between mt-4">
                            <h6 class="text-2xl font-medium">Hans Otharsson</h6>
                            <a href="https://www.linkedin.com/in/hansotharsson/" target="_blank"><img src="{{ asset('website/assets/linkedIn-icon.svg') }}" alt="Linkedin Icon"></a>
                        </div>
                        <p class="text-lg font-light mt-2">Chief Operating Officer</p>
                    </div>
                    <div class="team-member">
                        <img class="w-full" src="{{ asset('website/assets/team/BalajiWS.webp') }}" alt="Balaji Swaminath">
                        <div class="flex justify-between mt-4">
                            <h6 class="text-2xl font-medium">Balaji Swaminathan</h6>
                            <a href="https://www.linkedin.com/in/balaji-swaminathan-807684234/" target="_blank"><img src="{{ asset('website/assets/linkedIn-icon.svg') }}" alt="Linkedin Icon"></a>
                        </div>
                        <p class="text-lg font-light mt-2">Chief Scientist</p>
                    </div>
                    <div class="team-member">
                        <img class="w-full" src="{{ asset('website/assets/team/JonathanWS.webp') }}" alt="Jonathan Morris">
                        <div class="flex justify-between mt-4">
                            <h6 class="text-2xl font-medium">Jonathan Morris</h6>
                            <a href="https://www.linkedin.com/in/linkjm/" target="_blank"><img src="{{ asset('website/assets/linkedIn-icon.svg') }}" alt="Linkedin Icon"></a>
                        </div>
                        <p class="text-lg font-light mt-2">Head of Sales</p>
                    </div>
                    <div class="team-member">
                        <img class="w-full" src="{{ asset('website/assets/team/UvaisWS3.webp') }}" alt="Mohamed Uvais">
                        <div class="flex justify-between mt-4">
                            <h6 class="text-2xl font-medium">Mohamed Uvais</h6>
                            <a href="https://www.linkedin.com/in/mohamed-uvais/" target="_blank"><img src="{{ asset('website/assets/linkedIn-icon.svg') }}" alt="Linkedin Icon"></a>
                        </div>
                        <p class="text-lg font-light mt-2">Head of Product and Engineering</p>
                    </div>
                    <div class="team-member">
                        <img class="w-full" src="{{ asset('website/assets/team/YuliaWS3.webp') }}" alt="Yulia Zimmermann">
                        <div class="flex justify-between mt-4">
                            <h6 class="text-2xl font-medium">Yulia Zimmermann</h6>
                            <a href="https://www.linkedin.com/in/yulia-zimmermann-80201580/" target="_blank"><img src="{{ asset('website/assets/linkedIn-icon.svg') }}" alt="Linkedin Icon"></a>
                        </div>
                        <p class="text-lg font-light mt-2">Director of Partnerships</p>
                    </div>
                    <div class="team-member">
                        <img class="w-full" src="{{ asset('website/assets/team/JohnWinquistWS.webp') }}" alt="John Winquist">
                        <div class="flex justify-between mt-4">
                            <h6 class="text-2xl font-medium">John Winquist</h6>
                            <a href="#" target="_blank"><img src="{{ asset('website/assets/linkedIn-icon.svg') }}" alt="Linkedin Icon"></a>
                        </div>
                        <p class="text-lg font-light mt-2">Head of Customer Success & Services</p>
                    </div>
                </div>
            </div>
        </section> --}}

        <section class="py-20 px-6 border-t border-slate-800/50">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-16">
                    {{-- <h2 class="mb-4 text-xs font-bold tracking-[0.4em] uppercase text-[#60a5fa] opacity-90">Leadership</h2> --}}
                    <h1 class="mb-6 text-4xl md:text-4xl font-bold text-white tracking-tight">Our <span class="text-[#007bff]">CloudFrame</span> Team</h1>
                    <p class="text-lg leading-relaxed text-blue-100/70 max-w-4xl mx-auto mb-8">
                        Meet the team behind CloudFrame—modernization experts, engineers, and advisors helping enterprise organizations transform complex mainframe systems with confidence, precision, and measurable results. Their experience guides some of the most critical modernization initiatives across global industries.
                    </p>
                    <div class="text-center mt-16">
                        <a href="{{ route('contact') }}" class="group inline-flex justify-center items-center gap-2 px-8 py-4 bg-primary text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25">
                            Contact Us
                            <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 px-4 lg:px-20">
                    <div class="group">
                        <div class="relative overflow-hidden rounded-xl bg-[#0d1d35] aspect-square mb-6 border border-blue-900/30">
                            <img class="w-full h-full object-cover object-top grayscale group-hover:grayscale-0 transition-all duration-500 scale-100 group-hover:scale-105" src="{{ asset('website/assets/team/VenkatWS.webp') }}" alt="Venkat Pillay">
                        </div>
                        <div class="flex justify-between items-start">
                            <div class="pr-4">
                                <h6 class="text-2xl font-bold text-white group-hover:text-[#007bff] transition-colors">Venkat Pillay</h6>
                                <p class="text-blue-100/50 font-medium mt-1 leading-tight uppercase text-sm tracking-wide">Founder & Chief Executive Officer</p>
                            </div>
                            <a href="https://www.linkedin.com/in/venkatpillay/" target="_blank" class="shrink-0 transition-all duration-300">
                                <svg class="w-7 h-7 fill-white group-hover:fill-[#0077b5] transition-colors" viewBox="0 0 24 24">
                                    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="relative overflow-hidden rounded-xl bg-[#0d1d35] aspect-square mb-6 border border-blue-900/30">
                            <img class="w-full h-full object-cover object-top grayscale group-hover:grayscale-0 transition-all duration-500 scale-100 group-hover:scale-105" src="{{ asset('website/assets/team/RoseannWS.webp') }}" alt="Roseann Palmieri">
                        </div>
                        <div class="flex justify-between items-start">
                            <div class="pr-4">
                                <h6 class="text-2xl font-bold text-white group-hover:text-[#007bff] transition-colors">Roseann Palmieri</h6>
                                <p class="text-blue-100/50 font-medium mt-1 leading-tight uppercase text-sm tracking-wide">Executive Chair</p>
                            </div>
                            <a href="https://www.linkedin.com/in/roseannpalmieri/" target="_blank" class="shrink-0 transition-all duration-300">
                                <svg class="w-7 h-7 fill-white group-hover:fill-[#0077b5] transition-colors" viewBox="0 0 24 24">
                                    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="relative overflow-hidden rounded-xl bg-[#0d1d35] aspect-square mb-6 border border-blue-900/30">
                            <img class="w-full h-full object-cover object-top grayscale group-hover:grayscale-0 transition-all duration-500 scale-100 group-hover:scale-105" src="{{ asset('website/assets/team/HansWS.webp') }}" alt="Hans Otharsson">
                        </div>
                        <div class="flex justify-between items-start">
                            <div class="pr-4">
                                <h6 class="text-2xl font-bold text-white group-hover:text-[#007bff] transition-colors">Hans Otharsson</h6>
                                <p class="text-blue-100/50 font-medium mt-1 leading-tight uppercase text-sm tracking-wide">Chief Operating Officer</p>
                            </div>
                            <a href="https://www.linkedin.com/in/hansotharsson/" target="_blank" class="shrink-0 transition-all duration-300">
                                <svg class="w-7 h-7 fill-white group-hover:fill-[#0077b5] transition-colors" viewBox="0 0 24 24">
                                    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="relative overflow-hidden rounded-xl bg-[#0d1d35] aspect-square mb-6 border border-blue-900/30">
                            <img class="w-full h-full object-cover object-top grayscale group-hover:grayscale-0 transition-all duration-500 scale-100 group-hover:scale-105" src="{{ asset('website/assets/team/BalajiWS.webp') }}" alt="Balaji Swaminathan">
                        </div>
                        <div class="flex justify-between items-start">
                            <div class="pr-4">
                                <h6 class="text-2xl font-bold text-white group-hover:text-[#007bff] transition-colors">Balaji Swaminathan</h6>
                                <p class="text-blue-100/50 font-medium mt-1 leading-tight uppercase text-sm tracking-wide">Chief Scientist</p>
                            </div>
                            <a href="https://www.linkedin.com/in/balaji-swaminathan-807684234/" target="_blank" class="shrink-0 transition-all duration-300">
                                <svg class="w-7 h-7 fill-white group-hover:fill-[#0077b5] transition-colors" viewBox="0 0 24 24">
                                    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="relative overflow-hidden rounded-xl bg-[#0d1d35] aspect-square mb-6 border border-blue-900/30">
                            <img class="w-full h-full object-cover object-top grayscale group-hover:grayscale-0 transition-all duration-500 scale-100 group-hover:scale-105" src="{{ asset('website/assets/team/JonathanWS.webp') }}" alt="Jonathan Morris">
                        </div>
                        <div class="flex justify-between items-start">
                            <div class="pr-4">
                                <h6 class="text-2xl font-bold text-white group-hover:text-[#007bff] transition-colors">Jonathan Morris</h6>
                                <p class="text-blue-100/50 font-medium mt-1 leading-tight uppercase text-sm tracking-wide">VP of Sales</p>
                            </div>
                            <a href="https://www.linkedin.com/in/linkjm/" target="_blank" class="shrink-0 transition-all duration-300">
                                <svg class="w-7 h-7 fill-white group-hover:fill-[#0077b5] transition-colors" viewBox="0 0 24 24">
                                    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="group">
                        <div class="relative overflow-hidden rounded-xl bg-[#0d1d35] aspect-square mb-6 border border-blue-900/30">
                            <img class="w-full h-full object-cover object-top grayscale group-hover:grayscale-0 transition-all duration-500 scale-100 group-hover:scale-105" src="{{ asset('website/assets/team/UvaisWS.webp') }}" alt="Mohamed Uvais">
                        </div>
                        <div class="flex justify-between items-start">
                            <div class="pr-4">
                                <h6 class="text-2xl font-bold text-white group-hover:text-[#007bff] transition-colors">Mohamed Uvais</h6>
                                <p class="text-blue-100/50 font-medium mt-1 leading-tight uppercase text-sm tracking-wide">Head of Product and Engineering</p>
                            </div>
                            <a href="https://www.linkedin.com/in/mohamed-uvais/" target="_blank" class="shrink-0 transition-all duration-300">
                                <svg class="w-7 h-7 fill-white group-hover:fill-[#0077b5] transition-colors" viewBox="0 0 24 24">
                                    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                    {{-- <div class="group">
                        <div class="relative overflow-hidden rounded-xl bg-[#0d1d35] aspect-square mb-6 border border-blue-900/30">
                            <img class="w-full h-full object-cover object-top grayscale group-hover:grayscale-0 transition-all duration-500 scale-100 group-hover:scale-105" src="{{ asset('website/assets/team/YuliaWS3.webp') }}" alt="Yulia Zimmermann">
                        </div>
                        <div class="flex justify-between items-start">
                            <div class="pr-4">
                                <h6 class="text-2xl font-bold text-white group-hover:text-[#007bff] transition-colors">Yulia Zimmermann</h6>
                                <p class="text-blue-100/50 font-medium mt-1 leading-tight uppercase text-sm tracking-wide">Director of Partnerships</p>
                            </div>
                            <a href="https://www.linkedin.com/in/yulia-zimmermann-80201580/" target="_blank" class="shrink-0 transition-all duration-300">
                                <svg class="w-7 h-7 fill-white group-hover:fill-[#0077b5] transition-colors" viewBox="0 0 24 24">
                                    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                                </svg>
                            </a>
                        </div>
                    </div> --}}
                    <div class="group">
                        <div class="relative overflow-hidden rounded-xl bg-[#0d1d35] aspect-square mb-6 border border-blue-900/30">
                            <img class="w-full h-full object-cover object-top grayscale group-hover:grayscale-0 transition-all duration-500 scale-100 group-hover:scale-105" src="{{ asset('website/assets/team/JohnWinquistWS.webp') }}" alt="John Winquist">
                        </div>
                        <div class="flex justify-between items-start">
                            <div class="pr-4">
                                <h6 class="text-2xl font-bold text-white group-hover:text-[#007bff] transition-colors">John Winquist</h6>
                                <p class="text-blue-100/50 font-medium mt-1 leading-tight uppercase text-sm tracking-wide">Head of Customer Success & Services</p>
                            </div>
                            <a href="#" target="_blank" class="shrink-0 transition-all duration-300">
                                <svg class="w-7 h-7 fill-white group-hover:fill-[#0077b5] transition-colors" viewBox="0 0 24 24">
                                    <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 max-w-6xl mx-auto">
            <div class="flex flex-col items-center text-center">
                <div class="mb-4 overflow-hidden rounded-lg w-full aspect-square max-w-sm bg-gray-800"><img src="blob:https://212162df-27de-48f7-bc41-863316f3c305-v2-figmaiframepreview.figma.site/ff3620e9-6f7f-4dc2-b7f6-0063839473ea#filename=0ad570f1bddbf44ea15721697a3d035209e18e28.png" alt="Venkat Pillay" class="w-full h-full object-cover grayscale"></div>
                <div class="flex items-start justify-between w-full">
                    <div class="flex-1 text-left">
                        <h3 class="mb-1 text-gray-100">Venkat Pillay</h3>
                        <p class="text-gray-400">Founder &amp; Chief Executive Officer</p>
                    </div><button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive hover:text-accent-foreground dark:hover:bg-accent/50 h-8 rounded-md gap-1.5 has-[&gt;svg]:px-2.5 p-2 hover:bg-blue-950"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-linkedin w-5 h-5 text-blue-500">
                            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                            <rect width="4" height="12" x="2" y="9"></rect>
                            <circle cx="4" cy="4" r="2"></circle>
                        </svg></button>
                </div>
            </div>
            <div class="flex flex-col items-center text-center">
                <div class="mb-4 overflow-hidden rounded-lg w-full aspect-square max-w-sm bg-gray-800"><img src="blob:https://212162df-27de-48f7-bc41-863316f3c305-v2-figmaiframepreview.figma.site/5da39aca-2ab1-4389-8d4b-1c6972b0da25#filename=3bf5baf96895a0e62767adb5821cfdb58db8e58f.png" alt="Roseann Palmieri" class="w-full h-full object-cover grayscale"></div>
                <div class="flex items-start justify-between w-full">
                    <div class="flex-1 text-left">
                        <h3 class="mb-1 text-gray-100">Roseann Palmieri</h3>
                        <p class="text-gray-400">Executive Chair</p>
                    </div><button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive hover:text-accent-foreground dark:hover:bg-accent/50 h-8 rounded-md gap-1.5 has-[&gt;svg]:px-2.5 p-2 hover:bg-blue-950"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-linkedin w-5 h-5 text-blue-500">
                            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                            <rect width="4" height="12" x="2" y="9"></rect>
                            <circle cx="4" cy="4" r="2"></circle>
                        </svg></button>
                </div>
            </div>
            <div class="flex flex-col items-center text-center">
                <div class="mb-4 overflow-hidden rounded-lg w-full aspect-square max-w-sm bg-gray-800"><img src="blob:https://212162df-27de-48f7-bc41-863316f3c305-v2-figmaiframepreview.figma.site/3741f304-f6e1-4192-ab46-bacf174adb5c#filename=a6614a70d184a8490c34e397f1233d286490c71d.png" alt="Hans Otharsson" class="w-full h-full object-cover grayscale"></div>
                <div class="flex items-start justify-between w-full">
                    <div class="flex-1 text-left">
                        <h3 class="mb-1 text-gray-100">Hans Otharsson</h3>
                        <p class="text-gray-400">Chief Operating Officer</p>
                    </div><button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive hover:text-accent-foreground dark:hover:bg-accent/50 h-8 rounded-md gap-1.5 has-[&gt;svg]:px-2.5 p-2 hover:bg-blue-950"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-linkedin w-5 h-5 text-blue-500">
                            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                            <rect width="4" height="12" x="2" y="9"></rect>
                            <circle cx="4" cy="4" r="2"></circle>
                        </svg></button>
                </div>
            </div>
            <div class="flex flex-col items-center text-center">
                <div class="mb-4 overflow-hidden rounded-lg w-full aspect-square max-w-sm bg-gray-800"><img src="blob:https://212162df-27de-48f7-bc41-863316f3c305-v2-figmaiframepreview.figma.site/ccfa84e5-486f-4d05-b314-9fe4643d448f#filename=122f3df27b8e463c8453c8f1e92ade6079d10d6e.png" alt="Balaji Swaminathan" class="w-full h-full object-cover grayscale"></div>
                <div class="flex items-start justify-between w-full">
                    <div class="flex-1 text-left">
                        <h3 class="mb-1 text-gray-100">Balaji Swaminathan</h3>
                        <p class="text-gray-400">Chief Scientist</p>
                    </div><button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive hover:text-accent-foreground dark:hover:bg-accent/50 h-8 rounded-md gap-1.5 has-[&gt;svg]:px-2.5 p-2 hover:bg-blue-950"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-linkedin w-5 h-5 text-blue-500">
                            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                            <rect width="4" height="12" x="2" y="9"></rect>
                            <circle cx="4" cy="4" r="2"></circle>
                        </svg></button>
                </div>
            </div>
            <div class="flex flex-col items-center text-center">
                <div class="mb-4 overflow-hidden rounded-lg w-full aspect-square max-w-sm bg-gray-800"><img src="blob:https://212162df-27de-48f7-bc41-863316f3c305-v2-figmaiframepreview.figma.site/357032cc-4718-4258-a884-a882f25a96a7#filename=54ad22763c21d0dd227fd44c60b96552ed8e6889.png" alt="Jonathan Morris" class="w-full h-full object-cover grayscale"></div>
                <div class="flex items-start justify-between w-full">
                    <div class="flex-1 text-left">
                        <h3 class="mb-1 text-gray-100">Jonathan Morris</h3>
                        <p class="text-gray-400">VP of Sales</p>
                    </div><button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive hover:text-accent-foreground dark:hover:bg-accent/50 h-8 rounded-md gap-1.5 has-[&gt;svg]:px-2.5 p-2 hover:bg-blue-950"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-linkedin w-5 h-5 text-blue-500">
                            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                            <rect width="4" height="12" x="2" y="9"></rect>
                            <circle cx="4" cy="4" r="2"></circle>
                        </svg></button>
                </div>
            </div>
            <div class="flex flex-col items-center text-center">
                <div class="mb-4 overflow-hidden rounded-lg w-full aspect-square max-w-sm bg-gray-800"><img src="blob:https://212162df-27de-48f7-bc41-863316f3c305-v2-figmaiframepreview.figma.site/6189d957-4b97-4f53-9e92-150dcfdc66a1#filename=7f773db17c40f2024bfcfcdc999f46a3bee18aae.png" alt="Mohamed Uvais" class="w-full h-full object-cover grayscale"></div>
                <div class="flex items-start justify-between w-full">
                    <div class="flex-1 text-left">
                        <h3 class="mb-1 text-gray-100">Mohamed Uvais</h3>
                        <p class="text-gray-400">Head of Product and Engineering</p>
                    </div><button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive hover:text-accent-foreground dark:hover:bg-accent/50 h-8 rounded-md gap-1.5 has-[&gt;svg]:px-2.5 p-2 hover:bg-blue-950"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-linkedin w-5 h-5 text-blue-500">
                            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                            <rect width="4" height="12" x="2" y="9"></rect>
                            <circle cx="4" cy="4" r="2"></circle>
                        </svg></button>
                </div>
            </div>
            <div class="flex flex-col items-center text-center">
                <div class="mb-4 overflow-hidden rounded-lg w-full aspect-square max-w-sm bg-gray-800">
                    <img src="blob:https://212162df-27de-48f7-bc41-863316f3c305-v2-figmaiframepreview.figma.site/4384cfe2-486f-45f0-8207-9a2c3945481f#filename=565bcd6aabeb1e87ff3cdd6565582a5307214b59.png" alt="John Winquist" class="w-full h-full object-cover grayscale"></div>
                <div class="flex items-start justify-between w-full">
                    <div class="flex-1 text-left">
                        <h3 class="mb-1 text-gray-100">John Winquist</h3>
                        <p class="text-gray-400">Head of Customer Success &amp; Services</p>
                    </div><button class="inline-flex items-center justify-center whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive hover:text-accent-foreground dark:hover:bg-accent/50 h-8 rounded-md gap-1.5 has-[&gt;svg]:px-2.5 p-2 hover:bg-blue-950"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-linkedin w-5 h-5 text-blue-500">
                            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
                            <rect width="4" height="12" x="2" y="9"></rect>
                            <circle cx="4" cy="4" r="2"></circle>
                        </svg></button>
                </div>
            </div>
        </div> --}}
        {{-- <section class="py-20 px-6 lg:px-8">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="mb-6 text-blue-500">Your Modernization. Your Way.</h2>
                <p class="mb-8 text-lg text-gray-300">Whether you're looking to reduce mainframe costs today, modernize COBOL applications incrementally, or strategically migrate to cloud-native architectures—CloudFrame provides the expertise, automation, and roadmap to help you achieve success on your terms.</p>
                <div class="flex gap-4 justify-center flex-wrap"><button class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive h-10 rounded-md px-6 has-[&gt;svg]:px-4 bg-blue-600 hover:bg-blue-700 text-white">Learn More</button><button class="inline-flex items-center justify-center gap-2 whitespace-nowrap text-sm font-medium transition-all disabled:pointer-events-none disabled:opacity-50 [&amp;_svg]:pointer-events-none [&amp;_svg:not([class*='size-'])]:size-4 shrink-0 [&amp;_svg]:shrink-0 outline-none focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive border bg-background hover:text-accent-foreground dark:bg-input/30 dark:border-input dark:hover:bg-input/50 h-10 rounded-md px-6 has-[&gt;svg]:px-4 border-blue-500 text-blue-400 hover:bg-blue-950">Contact Us</button></div>
            </div>
        </section> --}}
        <section class="py-20 text-white border-t border-slate-800/50">
            <div class="site-container">
                <div class="max-w-3xl mx-auto text-center space-y-8">
                    <h2 class="text-3xl lg:text-4xl font-bold text-primary">
                        Your Modernization. Your Way.
                    </h2>
                    <p class="text-base text-slate-400 leading-relaxed">
                        Whether you're looking to reduce mainframe costs today, modernize COBOL applications incrementally, or strategically migrate to cloud-native architectures—CloudFrame provides the expertise, automation, and roadmap to help you achieve success on your terms.
                    </p>
                    <div class="max-w-lg mx-auto mt-14">
                        <div class="grid sm:grid-cols-1 gap-8 text-center">
                            <a href="{{ route('contact') }}" class="group flex justify-center items-center gap-2 px-8 py-4 bg-primary text-white font-semibold rounded-xl transition-all transform hover:scale-105 shadow-lg shadow-emerald-500/25 mx-auto">
                                Learn More
                                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                            {{-- <a href="{{ route('contact') }}" class="group flex justify-center items-center gap-2 px-8 py-4 glass-card hover:bg-slate-800/80 text-white font-semibold rounded-xl transition-all">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-primary lucide lucide-calendar h-5 w-5">
                                    <path d="M8 2v4"></path>
                                    <path d="M16 2v4"></path>
                                    <rect width="18" height="18" x="3" y="4" rx="2"></rect>
                                    <path d="M3 10h18"></path>
                                </svg>
                                Contact Us
                            </a> --}}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    @include('website.layouts.includes.internal-links', [
        'links' => [
            ['label' => 'Atlas', 'url' => route('atlas')],
            ['label' => 'CodeNavigator', 'url' => route('codeNavigatorDetail')],
            ['label' => 'Modernization Suite', 'url' => route('product')],
            ['label' => 'Partners', 'url' => route('partners')]
        ]
    ])
@endsection

@section('js')
    <script>
        const cobolTokens = [
            'IDENTIFICATION', 'DIVISION', 'PROGRAM-ID', 'WORKING-STORAGE', 'PIC', 'PROCEDURE',
            'MOVE', 'PERFORM', 'VARYING', 'UNTIL', 'IF', 'END-IF', 'READ', 'WRITE', 'OPEN', 'CLOSE',
            'DISPLAY', 'ADD', 'SUBTRACT', 'COMPUTE', 'FUNCTION', 'CURRENT-DATE', 'EXEC', 'SQL',
            'SELECT', 'FROM', 'END-EXEC', 'STATUS-CODE', 'NEXT', 'SENTENCE', 'GO', 'TO', 'ERROR',
            'HANDLER', 'ACCOUNT', 'CUSTOMER', 'LEGACY', 'PIPELINE', 'BATCH', 'SYNC', 'REPORT',
            'WS-COUNT', 'WS-STATE', 'WS-FLAGS', 'WS-RETRY', 'WS-OK', 'A', 'N'
        ];

        const replacements = [
            [/\bIDENTIFICATION\b/g, 'public'],
            [/\bDIVISION\b/g, 'class'],
            [/\bPROGRAM-ID\b/g, 'class'],
            [/\bWORKING-STORAGE\b/g, 'private'],
            [/\bPROCEDURE\b/g, 'void'],
            [/\bPERFORM\b/g, 'for'],
            [/\bVARYING\b/g, 'i='],
            [/\bUNTIL\b/g, 'while'],
            [/\bIF\b/g, 'if'],
            [/\bEND-IF\b/g, '}'],
            [/\bREAD\b/g, 'read'],
            [/\bWRITE\b/g, 'write'],
            [/\bOPEN\b/g, 'open'],
            [/\bCLOSE\b/g, 'close'],
            [/\bDISPLAY\b/g, 'System.out.println'],
            [/\bMOVE\b/g, '='],
            [/\bADD\b/g, '+='],
            [/\bSUBTRACT\b/g, '-='],
            [/\bCOMPUTE\b/g, 'var'],
            [/\bFUNCTION\b/g, 'fn'],
            [/\bCURRENT-DATE\b/g, 'Instant.now()'],
            [/\bEXEC\b/g, ''],
            [/\bSQL\b/g, 'sql'],
            [/\bSELECT\b/g, 'select'],
            [/\bFROM\b/g, 'from'],
            [/\bEND-EXEC\b/g, ';'],
            [/\bSTATUS-CODE\b/g, 'statusCode'],
            [/\bNEXT\b/g, 'continue'],
            [/\bGO\b/g, 'goto'],
            [/\bERROR\b/g, 'error'],
            [/\bHANDLER\b/g, 'handler'],
            [/\bACCOUNT\b/g, 'Account'],
            [/\bCUSTOMER\b/g, 'Customer'],
            [/\bLEGACY\b/g, 'Legacy'],
            [/\bPIPELINE\b/g, 'Pipeline'],
            [/\bBATCH\b/g, 'Batch'],
            [/\bSYNC\b/g, 'Sync'],
            [/\bREPORT\b/g, 'Report'],
            [/\bWS-COUNT\b/g, 'count'],
            [/\bWS-STATE\b/g, 'state'],
            [/\bWS-FLAGS\b/g, 'flags'],
            [/\bWS-RETRY\b/g, 'retries'],
            [/\bWS-OK\b/g, 'ok']
        ];

        const fontSize = 16;
        const lineHeight = 1.25;
        const font = `${fontSize}px "Inter", ui-monospace, SFMono-Regular, Menlo, Consolas, monospace`;

        const cobolCanvas = document.getElementById('cobolCanvas');
        const cobolCtx = cobolCanvas.getContext('2d');

        const cobolBase = document.createElement('canvas');
        const cobolBaseCtx = cobolBase.getContext('2d');

        let clickGrid = [];
        let animatingWords = new Set();
        let layout = {
            width: 0,
            height: 0,
            lineHeightPx: fontSize * lineHeight
        };
        let pointer = {
            x: window.innerWidth / 2,
            y: window.innerHeight / 2,
            active: false
        };

        function sizeCanvas(canvas, ctx) {
            const dpr = window.devicePixelRatio || 1;
            const rect = canvas.getBoundingClientRect();
            canvas.width = Math.floor(rect.width * dpr);
            canvas.height = Math.floor(rect.height * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            return {
                width: rect.width,
                height: rect.height,
                dpr
            };
        }

        function sizeOffscreen(canvas, ctx, width, height, dpr) {
            canvas.width = Math.floor(width * dpr);
            canvas.height = Math.floor(height * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        }

        function buildWall(tokens, ctx, targetPx, rows) {
            clickGrid = [];
            animatingWords.clear();
            for (let r = 0; r < rows; r++) {
                const shift = r % tokens.length;
                const rotated = tokens.slice(shift).concat(tokens.slice(0, shift));
                let rowWords = [];
                let i = 0;
                let currentX = 0;

                while (currentX < targetPx) {
                    let token = rotated[i % rotated.length];
                    let width = ctx.measureText(token).width;

                    rowWords.push({
                        token: token,
                        javaToken: convertLine(token),
                        x: currentX,
                        w: width,
                        r: r,
                        progress: 0
                    });

                    let spaceWidth = ctx.measureText(" ").width;
                    currentX += width + spaceWidth;
                    i++;
                    if (i > 6000) break;
                }
                clickGrid.push(rowWords);
            }
        }

        function camelize(word) {
            return word
                .split('-')
                .map(part => part.charAt(0).toUpperCase() + part.slice(1).toLowerCase())
                .join('');
        }

        function convertLine(line) {
            let out = line;
            for (const [rx, rep] of replacements) {
                out = out.replace(rx, rep);
            }
            out = out.replace(/\b[A-Z]+(?:-[A-Z]+)+\b/g, (m) => camelize(m));
            return out;
        }

        function renderWall(ctx, grid, color) {
            ctx.clearRect(0, 0, layout.width, layout.height);
            ctx.font = font;
            ctx.fillStyle = color;
            ctx.textBaseline = 'top';
            ctx.shadowColor = color;
            ctx.shadowBlur = 12;
            for (let r = 0; r < grid.length; r++) {
                let y = r * layout.lineHeightPx;
                for (let word of grid[r]) {
                    ctx.fillText(word.token, word.x, y);
                }
            }
            ctx.shadowBlur = 0;
        }

        function rebuild() {
            const size = sizeCanvas(cobolCanvas, cobolCtx);
            sizeOffscreen(cobolBase, cobolBaseCtx, size.width, size.height, size.dpr);

            layout.width = size.width;
            layout.height = size.height;
            layout.lineHeightPx = fontSize * lineHeight;

            cobolBaseCtx.font = font;
            const targetPx = layout.width + 1200;
            const rows = Math.ceil(layout.height / layout.lineHeightPx) + 6;

            buildWall(cobolTokens, cobolBaseCtx, targetPx, rows);

            renderWall(cobolBaseCtx, clickGrid, 'rgba(11, 98, 219, 0.35)');
        }

        function drawFrame(t) {
            cobolCtx.clearRect(0, 0, layout.width, layout.height);
            cobolCtx.drawImage(cobolBase, 0, 0);

            let currentHovered = new Set();

            if (pointer.active) {
                let r = Math.floor(pointer.y / layout.lineHeightPx);
                if (r >= 0 && r < clickGrid.length) {
                    let rowWords = clickGrid[r];
                    let hoveredIdx = -1;
                    for (let i = 0; i < rowWords.length; i++) {
                        let word = rowWords[i];
                        let nextX = (i + 1 < rowWords.length) ? rowWords[i + 1].x : word.x + word.w + 10;
                        if (pointer.x >= word.x && pointer.x < nextX) {
                            hoveredIdx = i;
                            break;
                        }
                    }

                    if (hoveredIdx !== -1) {
                        function getWordAt(rowIdx, targetX) {
                            if (rowIdx < 0 || rowIdx >= clickGrid.length) return -1;
                            let rw = clickGrid[rowIdx];
                            for (let i = 0; i < rw.length; i++) {
                                let nx = (i + 1 < rw.length) ? rw[i + 1].x : rw[i].x + rw[i].w + 10;
                                if (targetX >= rw[i].x && targetX < nx) return i;
                            }
                            return -1;
                        }

                        let spread = 2; // words left/right
                        let vSpread = 2; // lines up/down

                        for (let dy = -vSpread; dy <= vSpread; dy++) {
                            let targetR = r + dy;
                            if (targetR >= 0 && targetR < clickGrid.length) {
                                let rw = clickGrid[targetR];
                                let centerIdx = (dy === 0) ? hoveredIdx : getWordAt(targetR, pointer.x);
                                if (centerIdx !== -1) {
                                    let start = Math.max(0, centerIdx - spread);
                                    let end = Math.min(rw.length - 1, centerIdx + spread);
                                    for (let k = start; k <= end; k++) {
                                        currentHovered.add(rw[k]);
                                    }
                                }
                            }
                        }
                    }
                }
            }

            for (let word of currentHovered) {
                animatingWords.add(word);
            }

            for (let word of animatingWords) {
                if (currentHovered.has(word)) {
                    word.progress = Math.min(1.0, word.progress + 0.15);
                } else {
                    word.progress = Math.max(0.0, word.progress - 0.05);
                }

                if (word.progress <= 0) {
                    animatingWords.delete(word);
                }
            }

            if (animatingWords.size > 0) {
                cobolCtx.save();
                cobolCtx.font = font;

                // Erase phase
                for (let word of animatingWords) {
                    let javaWidth = cobolCtx.measureText(word.javaToken).width;
                    let offset = (word.w - javaWidth) / 2;
                    let centeredX = word.x + offset;

                    let startX = Math.min(word.x, centeredX);
                    let endX = Math.max(word.x + word.w, centeredX + javaWidth);
                    let clearWidth = endX - startX;

                    let margin = 6;
                    cobolCtx.globalAlpha = word.progress;
                    cobolCtx.globalCompositeOperation = 'destination-out';

                    // Use rounded rectangle for a smoother cleared region
                    cobolCtx.beginPath();
                    cobolCtx.roundRect(startX - margin, word.r * layout.lineHeightPx - 2, clearWidth + margin * 2, layout.lineHeightPx + 4, 6);
                    cobolCtx.fill();
                }

                // Draw phase
                cobolCtx.fillStyle = 'rgba(14, 165, 233, 0.9)';
                cobolCtx.textBaseline = 'top';
                cobolCtx.globalCompositeOperation = 'source-over';

                for (let word of animatingWords) {
                    let javaWidth = cobolCtx.measureText(word.javaToken).width;
                    let offset = (word.w - javaWidth) / 2;
                    let centeredX = word.x + offset;

                    let yOffset = (1 - word.progress) * 4;

                    // Draw subtle dark shadow to ensure overlapping Java texts don't fuse together unreadably
                    cobolCtx.shadowColor = 'rgba(2, 6, 23, 0.95)';
                    cobolCtx.shadowBlur = 4;

                    cobolCtx.globalAlpha = word.progress;
                    cobolCtx.fillText(word.javaToken, centeredX, word.r * layout.lineHeightPx - yOffset);
                }

                cobolCtx.restore();
            }

            requestAnimationFrame(drawFrame);
        }

        function movePointer(x, y) {
            pointer.x = x;
            pointer.y = y;
            pointer.active = true;
        }

        window.addEventListener('mousemove', (e) => movePointer(e.clientX, e.clientY));
        window.addEventListener('mouseenter', (e) => movePointer(e.clientX, e.clientY));
        window.addEventListener('mouseleave', () => {
            pointer.active = false;
        });

        window.addEventListener('touchstart', (e) => {
            const t = e.touches[0];
            if (t) movePointer(t.clientX, t.clientY);
        }, {
            passive: true
        });
        window.addEventListener('touchmove', (e) => {
            const t = e.touches[0];
            if (t) movePointer(t.clientX, t.clientY);
        }, {
            passive: true
        });
        window.addEventListener('touchend', () => {
            pointer.active = false;
        });

        window.addEventListener('resize', rebuild);
        rebuild();
        requestAnimationFrame(drawFrame);
    </script>
@endsection
