@extends('website.layouts.main')

@section('css')
@endsection

@section('content')
<div class="text-[#d9d9d9]">
    <!-- Hero Section with Video Background -->
    <section class="relative w-full pt-44 pb-10 lg:pb-20">
        <video class="absolute top-0 left-0 w-full h-full object-cover z-0" autoplay muted loop playsinline id="myvideo">
            <source src="{{asset('website/assets/videos/atlas.mp4')}}" type="video/mp4" />
        </video>
        
        <div class="relative z-40 flex justify-center items-center">
            <img src="{{asset('website/assets/images/atlas_logo_2.webp')}}" alt="Code Navigator Logo" class="" />
        </div>
    </section>
    
    <!-- Accordion Section -->
    <section class="bg-black pt-12 px-0 md:px-6">
        <div class="max-w-5xl mx-auto px-6">
            <p class="text-lg md:text-2xl font-[poppins]">
                In today’s complex enterprise environments, the true challenge of application modernization is not just transforming code—it’s understanding what that code does, why it exists, and how it connects to the broader business. COBOL and mainframe SMEs are retiring much faster than replacements can be trained, and they are taking that knowledge with them. CloudFrame Atlas was built to solve this problem. Atlas is a powerful analysis engine designed to provide deep visibility into legacy COBOL applications, enabling organizations to make informed, confident modernization decisions with clarity and speed.
            </p>
        </div>
        <div class="max-w-7xl mx-auto px-6 mt-20 lg:mt-14">
            <h6 class="text-[#0a4ddc] mb-2">Purpose-Driven Understanding, Not Just Code Analysis</h6>
            <p class="text-[16px] md:text-[16px] text-left font-[poppins]">
                Atlas goes beyond surface-level code scanning. It builds a semantic understanding of legacy applications, uncovering how business logic, data structures, and system interactions are woven together across decades of technical evolution. Whether organizations are looking to Retain, Refactor, or Reimagine their legacy systems, Atlas equips teams with the insight needed to reduce risk, scope modernization waves intelligently, and preserve institutional knowledge during the transformation process.
            </p>
        </div>
    </section>
    
    <section class="bg-black py-10 px-6 md:px-12">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-7xl mx-auto font-[poppins] text-base">
            <!-- Card 1 -->
            <div class="pt-8">
                <video class="object-cover" autoplay muted loop playsinline>
                    <source src="{{asset('website/assets/videos/opening_mainframe.webm')}}" type="video/webm" />
                </video>
            </div>
    
            <!-- Card 2 -->
            <div class="text-left">
                <h6 class="text-[#0a4ddc]">Business Value: Turning Legacy Complexity into Strategic Insight</h6>
                <ul style="list-style-type: disc" class="ml-8 2xl:ml-12 text-sm space-y-4">
                    <li>Reduce total modernization costs by eliminating unnecessary code and effort.</li>
                    <li>Accelerate decision-making with fast, AI-assisted code comprehension and lineage tracing</li>
                    <li>Reduce modernization risk by identifying hidden dependencies and logic paths before changes are made</li>
                    <li>Unlock talent efficiency by enabling non-COBOL teams to engage with legacy code via natural language queries and human-readable outputs</li>
                    <li>Drive modernization ROI by targeting transformation where it matters most to business goals and outcomes</li>
                    <li>Support compliance and governance with documentation-ready analysis of business-critical logic and data flows</li>
                    <li>Enable cross-functional collaboration by providing business-friendly documentation and logic clarity.</li>
                    <li>Support compliance and governance with documentation-ready analysis of business-critical logic and data flows</li>
                </ul>
            </div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-7xl mx-auto font-[poppins] text-base mt-14">
            <!-- Card 1 -->
            <div class="text-left order-last sm:order-last md:order-first">
                <h6 class="text-[#0a4ddc]">Key Differentiators</h6>
                <ul style="list-style-type: disc" class="ml-8 2xl:ml-12 text-sm space-y-4">
                    <li>Agentic AI + Deterministic Analysis: Atlas combines deterministic code parsing with generative AI, enabling users to query business logic like an SME would—across programs, conditions, and datasets.</li>
                    <li>End-to-End Lineage and Traceability: Visualize how data is used and transformed, from file or field to business output. Understand cross-program flows and interactions that would otherwise require weeks of manual review.</li>
                    <li>Business Rule Extraction at Scale: Atlas doesn’t just document what’s running—it interprets why it’s running. Business rules, exceptions, and logic flows are extracted and mapped to human-readable knowledge artifacts.</li>
                    <li>Business Intent Preservation: Legacy applications often encode decades of institutional knowledge. Atlas surfaces this logic, making it visible and transferable - preserving the "why" behind the "what."</li>
                    <li>Knowledge Graph Generation: With each analysis, Atlas builds a semantic knowledge graph of the legacy estate. This is not just documentation—it’s an interconnected map of application behavior, data flow, control logic, and interdependencies.</li>
                    <li>Natural Language Interface: Ask Atlas questions like “How is interest calculated?” and receive detailed, contextualized answers across COBOL modules.</li>
                    <li>
                        Micro-Level Metrics That Matter: Instead of telling you that an application is “moderate complexity,” Atlas tells you:
                        <ul style="list-style-type: square" class="ml-8 2xl:ml-12 text-sm space-y-1">
                            <li>The number of business rules</li>
                            <li>Decision point density</li>
                            <li>Code churn velocity</li>
                            <li>Data I/O lineage</li>
                            <li>Hidden technical debt areas</li>
                            <li>Reuse opportunities</li>
                        </ul>
                    </li>
                    <li>Enterprise-Scale Proven: Deployed successfully on large, complex legacy portfolios with millions of lines of COBOL.</li>
                </ul>
            </div>
    
            <!-- Card 2 -->
            <div class="pt-8">
                <video class="object-cover" autoplay muted loop playsinline>
                    <source src="{{asset('website/assets/videos/atlas_inspection.webm')}}" type="video/webm" />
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
                    Og: <a href="https://calendly.com/cloudframe-introduction-mac-boyle/30min" class="border border-gray-600 px-10 py-2 lg:px-20 rounded-full text-base font-['Poppins'] text-black-600s hover:bg-black hover:text-white transition">Arrange a Demo</a>
                -->
                <a href="https://calendly.com/jonathan-morris-cloudframe/30min" class="border border-gray-600 px-10 py-2 lg:px-20 rounded-full text-base font-['Poppins'] text-black-600s hover:bg-black hover:text-white transition">Arrange a Demo</a>
            </div>
        </div>
    </section>
</div>
@endsection

@section('js')
@endsection
