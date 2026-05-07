@extends('website.layouts.main')

{{-- @section('headercolor', 'text-black-600') --}}
@section('title', 'CloudFrame Help')
@section('meta_description', 'Get help and resources for CloudFrame products and mainframe modernization initiatives.')
@section('canonical', 'https://CloudFrame.com/help')
@section('breadcrumbs')
    @include('website.layouts.includes.breadcrumbs', [
        'crumbs' => [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Help']
        ]
    ])
@endsection
@section('content')
    <!-- Main Content -->
<div class="bg-gray-100">
    <section class="bg-black pt-20 lg:pt-40 pb-20 text-white">
        <h2 class="text-center text-3xl lg:text-5xl font-[Manrope] font-semibold ">Help</h2>
        <p class="mt-8 font-[Poppins] px-6 lg:px-40 xl:px-52"></p>
    </section>
    <section class="py-10 px-6">
        {{-- <div class="max-w-6xl mx-auto text-center mb-4">
            <img src="{{asset('website/assets/CF AgenticAI Icon.webp')}}" class="mx-auto w-[200px] md:w-[300px]" alt="Agentic AI">
        </div>
    
        <div class="max-w-7xl mx-auto bg-opacity-60 backdrop-blur-md mb-20">
            <p class="text-base text-left font-[poppins] mx-0 lg:mx-32">
                CodeNavigator is a comprehensive modernization suite with six components that work in harmony to deliver your
                modernization goals, coordinated by an Agentic AI that is trained on real-world legacy systems and learns and
                scales with every project to adapt to real world situations. It understands your goals and systems, plans
                accordingly, coordinates resources, and delivers real results.
            </p>
        </div> --}}

        <div class="max-w-4xl mx-auto text-center mt-10 mb-28">
            <div class="flex flex-col md:flex-row">
                <img src="{{asset('website/assets/CF AgenticAI Icon.webp')}}" alt="SmartDoc" class="w-[200px] md:w-[250px] mb-4 md:mb-0 mx-auto md:mx-0" />
                <p class="text-base text-left font-[poppins] mx-0 lg:mx-8">
                    CodeNavigator is a comprehensive modernization suite with six components that work in harmony to deliver your
                    modernization goals, coordinated by an Agentic AI that is trained on real-world legacy systems and learns and
                    scales with every project to adapt to real world situations. It understands your goals and systems, plans
                    accordingly, coordinates resources, and delivers real results.
                </p>
            </div>
        </div>
    
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-6xl mx-auto font-[poppins] text-sm">
            <!-- Card 1 -->
            <div class="flex flex-col md:flex-row">
                <img src="{{asset('website/assets/screen.webp')}}" alt="SmartDoc" class="w-[200px] md:h-[150px] md:!min-w-[150px] md:!max-w-[150px] mb-4 md:mb-0 mx-auto md:mx-0" />
                <div class="md:ml-4 text-left">
                    <strong>
                        <h3>SmartDoc</h3>
                    </strong>
                    <p>Thoroughly analyzes and documents
                        COBOL code and creates detailed reports on properties such as cyclomatic complexity, dependency maps,
                        business rules, and more. This information is used to create not only comprehensive documentation, but also
                        a queryable knowledge base.</p>
                </div>
            </div>
    
            <!-- Card 2 -->
            <div class="flex flex-col md:flex-row">
                <img src="{{asset('website/assets/drive.webp')}}" alt="App Packager" class="w-[200px] md:h-[150px] md:!min-w-[150px] md:!max-w-[150px] mb-4 md:mb-0 mx-auto md:mx-0" />
                <div class="md:ml-4 text-left">
                    <strong>
                        <h3>Application Packager</h3>
                    </strong>
                    <p>Creates cloud-ready bundles that
                        simplify deployment using open-source frameworks like Spring Boot or Spring Batch. Once converted and
                        deployed, there is no dependency on our products or services—no vendor lock-in.</p>
                </div>
            </div>
    
            <!-- Card 3 -->
            <div class="flex flex-col md:flex-row">
                <img src="{{asset('website/assets/server.webp')}}" alt="Optimizer" class="w-[200px] md:h-[150px] md:!min-w-[150px] md:!max-w-[150px] mb-4 md:mb-0 mx-auto md:mx-0" />
                <div class="md:ml-4 text-left">
                    <strong>
                        <h3>COBOL Optimizer</h3>
                    </strong>
                    <p>Uses the information gathered by
                        SmartDoc to optimize your COBOL code, making your existing applications run faster and more efficiently,
                        delivering immediate cost savings and ROI. It simplifies maintenance, due to both reduced complexity and
                        comprehensive documentation.</p>
                </div>
            </div>
    
            <!-- Card 4 -->
            <div class="flex flex-col md:flex-row">
                <img src="{{asset('website/assets/Hosting drive.webp')}}" alt="Blueprint" class="w-[200px] md:h-[150px] md:!min-w-[150px] md:!max-w-[150px] mb-4 md:mb-0 mx-auto md:mx-0" />
                <div class="md:ml-4 text-left">
                    <strong>
                        <h3>Code Blueprint</h3>
                    </strong>
                    <p>As an invaluable tool in an
                        architect’s toolkit, Code Blueprint provides AI-driven analysis that maps dependencies, data flows, and
                        execution paths in a clear, human-readable format. It enables architects to deconstruct monolithic COBOL
                        applications, identify modularization opportunities, and design a modern, scalable architecture with
                        confidence—eliminating guesswork, reducing risk, and accelerating reengineering efforts.</p>
                </div>
            </div>
    
            <!-- Card 5 -->
            <div class="flex flex-col md:flex-row">
                <img src="{{asset('website/assets/cloud.webp')}}" alt="AI Orchestrator" class="w-[200px] md:h-[150px] md:!min-w-[150px] md:!max-w-[150px] mb-4 md:mb-0 mx-auto md:mx-0" />
                <div class="md:ml-4 text-left">
                    <strong>
                        <h3>Transformer</h3>
                    </strong>
                    <p>Uses reliable deterministic AI to
                        automatically convert COBOL to high quality, human-readable Java that is easy to maintain. The converted
                        code does not require any human intervention—no tweaking, fixing, or debugging needed. We guarantee complete
                        functional equivalence and numeric precision, every time. </p>
                </div>
            </div>
    
            <!-- Card 6 -->
            <div class="flex flex-col md:flex-row">
                <img src="{{asset('website/assets/AI SME.webp')}}" alt="AI SME" class="w-[200px] md:h-[150px] md:!min-w-[150px] md:!max-w-[150px] mb-4 md:mb-0 mx-auto md:mx-0" />
                <div class="md:ml-4 text-left">
                    <strong>
                        <h3>AI SME</h3>
                    </strong>
                    <p class="md:text-[14px] text-16px] mt-1">Our AI SME uses the knowledge base
                        created by SmartDoc, along with a foundation of general mainframe and COBOL insights to act as a Subject
                        Matter Expert that can answer both technical and business queries in natural language.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="relative shape-divider mt-20">
        <svg viewBox="0 0 1440 50" preserveAspectRatio="none">
            <path d="M0,0 C480,50 960,50 1440,0 L1440,50 L0,50 Z" fill="black" />
        </svg>
    </section>
    <section class="!bg-[#000] -mt-0.5 pb-14 pt-10 text-white px-6">
        <div class="text-center max-w-3xl mx-auto">
            {{-- <p class="text-base md:text-base leading-relaxed font-[poppins] text-center">
                Sandbox CodeNavigator either online or at your location, using either our demo code or your own mainframe artifacts. Take it for a free test drive, kick the tires, even keep the code you convert. We’re that confident you’ll choose us as your modernization partner. Once you understand what we can do, you’ll understand why.
            </p> --}}

            <button class="mt-4 px-10 py-2 border border-white rounded-full  font-[poppins] hover:bg-white hover:text-black transition">
                <a href="https://calendly.com/CloudFrame-introduction-mac-boyle/30min">
                    <p class="px-10">Arrange a Demo</p>
                </a>
            </button>
        </div>
    </section>
</div>
@endsection
