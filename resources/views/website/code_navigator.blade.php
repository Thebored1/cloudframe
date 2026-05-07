@extends('website.layouts.main')

@section('title', 'Mainframe Modernization Suite | CloudFrame Platform')
@section('meta_description', 'The CloudFrame Modernization Suite combines Atlas and CodeNavigator to analyze, understand, and transform COBOL and mainframe applications into modern Java architectures.')
@section('canonical', 'https://CloudFrame.com/CFModernizationSuite')
@section('schema')
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Product",
            "name": "CloudFrame Modernization Suite",
            "brand": {
                "@type": "Organization",
                "name": "CloudFrame"
            },
            "url": "https://CloudFrame.com/CFModernizationSuite",
            "description": "The CloudFrame Modernization Suite combines Atlas and CodeNavigator to analyze, understand, and transform COBOL and mainframe applications into modern Java architectures."
        }
    </script>
@endsection

@section('breadcrumbs')
    @include('website.layouts.includes.breadcrumbs', [
        'crumbs' => [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Modernization Suite']
        ]
    ])
@endsection

@section('css')
@endsection

@section('content')
<div class="text-[#d9d9d9]">
    <!-- Hero Section with Video Background -->
    <section class="relative w-full pt-44 pb-10 lg:pb-20">
        <video class="absolute top-0 left-0 w-full h-full object-cover z-0" autoplay muted loop playsinline id="myvideo">
            <source src="{{asset('website/assets/Scrolling Code.mp4')}}" type="video/mp4" />
        </video>
    
        <!--  ==========
            Date: 14 Jun, 2025
            Ref: Michael
            Changes: comment
            Og: {{-- <!-- CodeNavigator Logo Centered -->
                    <div class="relative z-40 flex justify-center items-center">
                        <img src="{{asset('website/assets/Asset 2.webp')}}" alt="Code Navigator Logo" class="w-[330px] lg:w-[930px]" />
                    </div>
                
                    <!-- Hero Text Blurred Box -->
                    <div class="relative max-w-6xl mx-auto px-6 mt-20 lg:mt-14">
                        <div class="bg-opacity-200 backdrop-blur-md text-center md:text-left">
                            <p class="text-[16px] md:text-[16px] text-left font-[poppins]">
                                CodeNavigator provides a structured, guided transformation journey, ensuring a seamless modernization
                                experience
                                with minimal disruption, maximum efficiency, and a future-ready architecture. Recognizing that every
                                organization
                                is at a unique stage in its modernization journey, CodeNavigator offers three strategic pathways —
                                <strong>Retain, Refactor, and Reimagine</strong> — allowing you to modernize at your own pace while optimizing
                                cost,
                                risk, and long-term scalability.
                            </p>
                        </div>
                    </div> --}}
        -->
        <!-- CodeNavigator Logo Centered -->
        <!--  ==========
            Date: 28 Aug, 2025
            Ref: Vibha
            Changes: change codenavigator logo to CloudFrame logo and add atlas and codenavigator logo below
            Og: <div class="relative z-40 flex justify-center items-center">
            <img src="{{asset('website/assets/images/modernization_suite.webp')}}" alt="CodeNavigator Logo" class="w-[330px] lg:w-[930px]" />
        </div>
        -->
        <div class="relative z-40 flex justify-center items-center">
            <div class="pd-8 lg:w-[36rem] xl:w-auto">
                <a href="{{route('codeNavigator')}}">
                    <img src="{{ asset('website/assets/images/cf_modernization_suite.webp') }}" alt="CloudFrame Modernization Suite platform logo" class="w-[330px] lg:w-[612px] lg:mt-0 justify-self-center" />
                </a>

                <div class="flex justify-evenly">
                    <div>
                        <a href="{{route('atlas')}}">
                            <img src="{{ asset('website/assets/images/atlas_logo_2.webp') }}" alt="Atlas product logo" class="w-[130px] lg:w-[180px] mt-4 lg:mt-0" />
                        </a>
                    </div>
                    <div>
                        <a href="{{route('codeNavigatorDetail')}}">
                            <img src="{{ asset('website/assets/images/full_logo_blue_white.webp') }}" alt="CodeNavigator COBOL modernization platform by CloudFrame" class="w-[130px] lg:w-[210px] mt-6 lg:mt-2" />
                        </a>
                    </div>

                </div>
                
            </div>
        </div>
    
        <!-- Hero Text Blurred Box -->
        <div class="relative max-w-6xl mx-auto px-6 mt-20 lg:mt-14">
            <div class="bg-opacity-200 backdrop-blur-md text-center md:text-left">
                <h1 class="text-3xl md:text-5xl font-bold mb-6">Unified Mainframe Modernization Suite</h1>
                <p class="text-[16px] md:text-[16px] text-left font-[poppins]">
                    The CloudFrame Modernization Suite—powered by Atlas and CodeNavigator—delivers a structured, guided modernization journey designed to minimize disruption, maximize efficiency, and position your applications for a future-ready architecture. Recognizing that every organization is at a different stage of its transformation, the Suite provides deep insight into your legacy applications through Atlas, while CodeNavigator enables precise, high-fidelity transformation to modern cloud-native targets. Together, they support three strategic pathways—<strong>Retain, Refactor, and Reimagine</strong>—allowing you to modernize at your own pace, with full visibility and control. This approach helps you optimize cost, manage risk, and ensure long-term scalability as your business evolves.
                </p>
            </div>
        </div>
    </section>
    
    <!-- Accordion Section -->
    <section class="bg-black pt-12 px-6">
        <div class="w-auto lg:w-[725px] mx-auto font-[Manrope]">
            <!-- Accordion Items -->
            <div>
                <hr class="border-[#d9d9d9]" />
                <button id="toggleBtn1" onclick="toggleAccordion('accordion1', 'toggle1', 'toggleBtn1')" class="w-full flex justify-between items-center border-b border-[#d9d9d9] py-5">
                    <h2 class="text-left md:text-[24px] text-[18px] text-gray-300 font-[Manrope]">Retain Strategy</h2>
                    <span id="toggle1" class="text-4xl text-gray-300 font-['Manrope']">+</span>
                </button>
                <div id="accordion1" class="overflow-hidden max-h-0 transition-all duration-500 ease-in-out bg-opacity-60 backdrop-blur-md pr-8 text-base">
                    <div class="pb-6">
                        <p class="pt-2 font-[poppins]">
                            Not ready to move off the mainframe or give up COBOL? Atlas extracts business rules, logic, and intent from legacy applications—delivering micro-level intelligence that drives strategic modernization at enterprise scale. We can’t bring back retiring SMEs, but we can replace them.
                            <br><br>
                            If deep insight into your legacy applications isn’t enough, CodeNavigator can optimize your existing code, making applications faster, easier to maintain, consume fewer resources, and reduce MIPS costs—all while preserving business logic.
                            <br><br>
                            Key advantages:<br>
                            <br>
                            <ul style="list-style-type: '- '" class="ml-11">
                                <li>AI-driven analysis & deep insight for retaining critical business logic in spite of accelerating SME attrition.</li>
                                <li>Lower MIPS consumption and reduce costs without changing your business logic.</li>
                                <li>Future-proof your applications so you're ready for the next step—on your terms.</li>
                            </ul>
                        </p>
                    </div>
                </div>
            </div>
    
            <div>
                <button id="toggleBtn2" onclick="toggleAccordion('accordion2', 'toggle2', 'toggleBtn2')" class="w-full flex justify-between items-center border-b border-[#d9d9d9] py-5">
                    <h2 class="text-left md:text-[24px] text-[18px] text-gray-300 font-[Manrope]">Refactor Strategy</h2>
                    <span id="toggle2" class="text-4xl text-gray-300 font-['Manrope']">+</span>
                </button>
                <div id="accordion2" class="overflow-hidden max-h-0 transition-all duration-500 ease-in-out bg-opacity-60 backdrop-blur-md pr-8 text-base">
                    <br>
                    <div class="pb-6">
                        <p class="pt-2 font-[poppins]">
                            Using Atlas’ analysis and deep insight as a foundation, CodeNavigator ensures true modernization by converting COBOL into clean, maintainable, functionally equivalent, object-oriented Java—bundled and ready for cloud deployment with modern  open-source frameworks. This enables a seamless transition to any environment, such as AWS, Azure, IBM Cloud, LinuxONE, or hybrid. Once converted, your applications are fully independent—no runtime dependencies, no vendor lock-in.
                            <br><br>
                            Key advantages:
                            <br><br>
                            <ul style="list-style-type: '- '" class="ml-11">
                                <li>Automated COBOL-to-Java transformation with clean, maintainable code.</li>
                                <li>100% Functional equivalence and numeric precision.</li>
                                <li>No Vendor Lock-In.</li>
                                <li>Deploy your applications anywhere.</li>
                                <li>Seamless DevOps integration for continuous improvement.</li>
                            </ul>
                        </p>
                    </div>
                </div>
            </div>
    
            <div>
                <button id="toggleBtn3" onclick="toggleAccordion('accordion3', 'toggle3', 'toggleBtn3')" class="w-full flex justify-between items-center border-b border-[#d9d9d9] py-5">
                    <h2 class="text-left md:text-[24px] text-[18px] text-gray-300 font-[Manrope]">Reimagine Strategy</h2>
                    <span id="toggle3" class="text-4xl text-gray-300 font-['Manrope']">+</span>
                </button>
                <div id="accordion3" class="overflow-hidden max-h-0 transition-all duration-500 ease-in-out bg-opacity-60 backdrop-blur-md pr-8 text-base">
                    <br>
                    <div class="pb-6">
                        <p class="pt-2 font-[poppins]">
                            For organizations looking to fully reimagine their applications, the CloudFrame Modernization Suite provides a guided path towards the creation of an optimal cloud-native architecture, ensuring applications are built for the future.
                            <br><br>
                            With Atlas, teams gain instant insights into their modernized applications to design a modern, scalable architecture with confidence.
                            <br><br>
                            Key advantages:
                            <br><br>
                            <ul style="list-style-type: '- '" class="ml-11">
                                <li>Gain deep architectural insights for cloud-native transformation.</li>
                                <li>Leverage modern cloud capabilities—microservices, containers, Kubernetes, and serverless computing.</li>
                                <li>Ensure functional equivalence while unlocking cloud-native performance advantages.</li>
                                <li>AI-powered SME assistance gives teams on-demand technical expertise and application insight.</li>
                            </ul>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Agentic AI and Feature Cards Section -->
    <section class="bg-black py-10 px-6">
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
                <!--  ==========
                    Date: 14 Jun, 2025
                    Ref: Michael
                    Changes: comment
                    Og: <p class="text-base text-left font-[poppins] mx-0 lg:mx-8">
                            CodeNavigator is a comprehensive modernization suite with six components that work in harmony to deliver your
                            modernization goals, coordinated by an Agentic AI that is trained on real-world legacy systems and learns and
                            scales with every project to adapt to real world situations. It understands your goals and systems, plans
                            accordingly, coordinates resources, and delivers real results.
                        </p>
                -->
                <p class="text-base text-left font-[poppins] mx-0 lg:mx-8">
                    The CloudFrame Modernization Suite is coordinated by an <button command="show-modal" commandfor="dialog" class="font-semibold text-blue-400">Agentic AI</button> that is trained on real-world legacy systems and learns and scales with every project to adapt to complex situations. It understands your goals and systems, plans accordingly, coordinates resources, and delivers real results. Able to accept and learn from both SME correction and internal evaluation and feedback, it is always learning and improving its performance.
                </p>
            </div>
        </div>
    
        <!--  ==========
            Date: 14 Jun, 2025
            Ref: Michael
            Changes: remove old section and create new
            Og: {{-- <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-6xl mx-auto font-[poppins] text-sm">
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
                </div> --}}
        -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 max-w-6xl mx-auto font-[poppins] text-base">
            <!-- Card 1 -->
            <div class="flex flex-col">
                <div class="mx-auto mb-10">
                    <a href="{{route('atlas')}}">
                        <img src="{{asset('website/assets/images/atlas_logo_2.webp')}}" alt="Atlas logo" class="w-[290px] mb-4 md:mb-0 mx-auto md:mx-0" />
                    </a>
                </div>
                <div class="md:ml-4 text-left">
                    <p class="md:h-[680px] lg:h-[550px] xl:h-[480px]">
                        Clarity, Confidence, and Control for Legacy Modernization
                        <br><br>
                        CloudFrame Atlas is an AI-driven discovery and application intelligence platform built for legacy mainframe application understanding. It extracts business rules, logic, and intent from legacy applications—delivering micro-level intelligence that drives strategic modernization at enterprise scale.
                        <br><br>
                        You can’t innovate what you don’t understand. Atlas captures and protects business intent—even after the last SME retires.
                        <br><br>
                        Atlas goes beneath the surface and into the DNA of your COBOL applications, creating a Micro Assessment that captures the true behavior, dependencies, and business rules within your legacy systems. Along with a knowledge graph to fuel detailed reports, Atlas can create comprehensive documentation and a queryable knowledge base. Using that in conjunction with a foundation of general mainframe and COBOL insights, Atlas can act as a Subject Matter Expert that can answer both technical and business queries in natural language.
                    </p>
                </div>
                <div class="mx-auto mt-10">
                    <a href="{{route('atlas')}}"><button class="mt-0 px-28 py-3 lg:px-14 lg:py-2 border border-white text-white rounded-full text-base font-['Poppins'] hover:bg-white hover:text-black transition">Learn More</button></a>
                </div>
            </div>
    
            <!-- Card 2 -->
            <div class="flex flex-col">
                <div class="mx-auto mb-10 py-[21.93px]">
                    <a href="{{route('codeNavigatorDetail')}}">
                        <img src="{{asset('website/assets/images/full_logo_blue_white.webp')}}" alt="CF Modernization Suite Logo" class="w-[320px] mb-4 md:mb-0 mx-auto md:mx-0" />
                    </a>
                </div>
                <div class="md:ml-4 text-left">
                    <p class="md:h-[680px] lg:h-[550px] xl:h-[480px]">
                        CodeNavigator is a deterministic and AI-augmented code transformation and system architecture engine that converts legacy COBOL into optimized, maintainable Java and aids in the planning and design of cloud-native applications. It guarantees functional equivalence, numeric precision, and deployment readiness, enabling rapid modernization with minimal disruption.
                        <br><br>
                        Unlike traditional “lift and shift” approaches, CodeNavigator ensures true modernization by converting COBOL into clean, maintainable, object-oriented Java—bundled and ready for cloud deployment with open-source frameworks. This enables a seamless transition to any environment, such as AWS, Azure, IBM Cloud, LinuxONE, or hybrid. Once converted, applications are fully independent—no runtime dependencies, no vendor lock-in.
                    </p>
                </div>
                <div class="mx-auto mt-10">
                    <a href="{{route('codeNavigatorDetail')}}"><button class="mt-0 px-28 py-3 lg:px-14 lg:py-2 border border-white text-white rounded-full text-base font-['Poppins'] hover:bg-white hover:text-black transition">Learn More</button></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom CTA -->
    <section class="pt-10 lg:pt-20 items-center justify-center bg-[#f5f5f5] text-black">
        <div class="flex flex-col px-6 lg:px-80">
            {{-- <p class="text-base font-['Poppins'] py-3">
                Sandbox CodeNavigator either online or at your location, using either our demo code or your own mainframe artifacts. Take it for a free test drive, kick the tires, even keep the code you convert. We’re that confident you’ll choose us as your modernization partner. Once you understand what we can do, you’ll understand why.
            </p> --}}
            <div class="text-center mt-10">
                <!--  ==========
                    Date: 03 Sep, 2025
                    Ref: Elango
                    Changes: Change link from mac boyle to jonathan morris
                    Og: <a href="https://calendly.com/CloudFrame-introduction-mac-boyle/30min" class="border border-gray-600 px-10 py-2 lg:px-20 rounded-full text-base font-['Poppins'] text-black-600s hover:bg-black hover:text-white transition">Arrange a Demo</a>
                -->
                <a href="https://calendly.com/jonathan-morris-CloudFrame/30min" class="border border-gray-600 px-10 py-2 lg:px-20 rounded-full text-base font-['Poppins'] text-black-600s hover:bg-black hover:text-white transition">Arrange a Demo</a>
            </div>
        </div>
    </section>

    @include('website.layouts.includes.internal-links', [
        'links' => [
            ['label' => 'Atlas', 'url' => route('atlas')],
            ['label' => 'CodeNavigator', 'url' => route('codeNavigatorDetail')],
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Partners', 'url' => route('partners')]
        ]
    ])
</div>
@endsection

@section('js')
    <script>
        function toggleAccordion(contentId, iconId, toggleBtn) {
            let content = document.getElementById(contentId);
            let icon = document.getElementById(iconId);
            const toggle = document.getElementById(toggleBtn);

            if (content.classList.contains("max-h-0")) {
                content.classList.remove("max-h-0");
                content.classList.add("max-h-[1000px]");
                icon.textContent = "-";

                // kpk---------
                content.classList.add("border-b");
                toggle.classList.remove("border-b");
            } else {
                content.classList.add("max-h-0");
                content.classList.remove("max-h-[1000px]");
                icon.textContent = "+";

                // kpk-----------
                content.classList.remove("border-b");
                setTimeout(() => {
                    toggle.classList.add("border-b");
                }, [500]);
            }
        }
    </script>
@endsection
