@extends('website.layouts.main')

@section('css')
@endsection

@section('content')
<div class="text-[#d9d9d9]">
    <!-- Hero Section with Video Background -->
    <section class="relative w-full pt-44 pb-10 lg:pb-20">
        <video class="absolute top-0 left-0 w-full h-full object-cover z-0" autoplay muted loop playsinline id="myvideo">
            <source src="{{asset('website/assets/videos/code_navigator_2.mp4')}}" type="video/mp4" />
        </video>
        
        <div class="relative z-40 flex justify-center items-center px-4">
            <img src="{{asset('website/assets/images/full_logo_blue_white.webp')}}" alt="Code Navigator Logo" width="720px" />
        </div>
    </section>
    
    <!-- Accordion Section -->
    <section class="bg-black pt-12 px-0 md:px-6">
        <div class="max-w-5xl mx-auto px-6">
            <p class="text-lg md:text-2xl font-[poppins]">
                CodeNavigator provides a seamless modernization experience with minimal disruption, maximum efficiency, and a future-ready architecture. Leveraging the deep insight provided by Atlas, CodeNavigator converts legacy applications into high-quality, high-performance and highly maintainable Java with guaranteed functional equivalence and numeric precision. It then packages the converted code into application bundles using open-source frameworks. This enables a seamless transition to any environment, such as AWS, Azure, IBM Cloud, LinuxONE, or hybrid. The resulting code is free of any dependency on CloudFrame—you own the code, there is no vendor lock-in.
            </p>
        </div>
        {{-- <div class="max-w-7xl mx-auto px-6 mt-20 lg:mt-14">
            <h6 class="text-[#0a4ddc] mb-2">Purpose-Driven Understanding, Not Just Code Analysis</h6>
            <p class="text-[16px] md:text-[16px] text-left font-[poppins]">
                Atlas goes beyond surface-level code scanning. It builds a semantic understanding of legacy applications, uncovering how business logic, data structures, and system interactions are woven together across decades of technical evolution. Whether organizations are looking to Retain, Refactor, or Reimagine their legacy systems, Atlas equips teams with the insight needed to reduce risk, scope modernization waves intelligently, and preserve institutional knowledge during the transformation process. 
            </p>
        </div> --}}
    </section>
    
    <section class="bg-black py-10 px-6 md:px-12 pt-20">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-7xl mx-auto font-[poppins] text-base">
            <!-- Card 1 -->
            <div class="pt-12">
                <video class="object-cover" autoplay muted loop playsinline>
                    <source src="{{asset('website/assets/videos/conversion_machine.webm')}}" type="video/webm" />
                </video>
            </div>
    
            <!-- Card 2 -->
            <div class="text-left">
                <h6 class="text-[#0a4ddc]">Strategic Modernization</h6>
                <p class="mt-4 mb-4">
                    CodeNavigator delivers true, future-ready enterprise scale incremental modernization. Optimize and/or convert your legacy code at your own pace, avoiding risk, disruptions and dependency on third party software/libraries.
                </p>
                <ul style="list-style-type: disc" class="ml-8 2xl:ml-12 text-sm space-y-4">
                    <li>Lower MIPS consumption and reduce costs without changing your business logic (if staying on mainframe).</li> 
                    <li>AI-driven analysis & optimization for better maintainability and performance.</li> 
                    <li>100% guaranteed functional equivalence and numeric precision.</li>  
                    <li>Deterministic conversion engine governed by <button command="show-modal" commandfor="dialog" class="font-semibold text-blue-400">Agentic AI</button>.</li> 
                    <li>No vendor lock-in.</li>  
                    <li>Deploy applications anywhere.</li> 
                    <li>Seamless DevOps integration for continuous improvement.</li> 
                </ul>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-7xl mx-auto font-[poppins] text-base mt-14">
            <!-- Card 1 -->
            <div class="text-left order-last sm:order-last md:order-first">
                <h6 class="text-[#0a4ddc]">Clear Path to Cloud Native Architecture</h6>
                <p class="mt-4 mb-4">
                    For organizations looking to fully reimagine their applications, CodeNavigator provides a guided path towards the creation of an optimal cloud-native architecture, ensuring applications are built for the future.With Code BluePrint and our AI SME, teams gain instant insights into their modernized applications to design a modern, scalable architecture with confidence.  
                </p>
                <ul style="list-style-type: disc" class="ml-8 2xl:ml-12 text-sm space-y-4">
                    <li>Provides deep architectural insights for cloud-native transformation.</li>
                    <li>Leverage modern cloud capabilities—microservices, containers, Kubernetes, and serverless computing.</li>
                    <li>Ensure functional equivalence while unlocking cloud-native performance advantages.</li>
                    <li>AI-powered SME assistance gives teams on-demand technical expertise and application insight.</li>
                </ul>
            </div>
    
            <!-- Card 2 -->
            <div class="pt-10">
                <video class="object-cover" autoplay muted loop playsinline>
                    <source src="{{asset('website/assets/videos/cloud_native.webm')}}" type="video/webm" />
                </video>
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
</div>
@endsection

@section('js')
@endsection
