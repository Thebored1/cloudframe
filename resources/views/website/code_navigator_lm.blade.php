@extends('website.layouts.main')

@section('css')
@endsection

@section('content')
    <!-- Top -->
    <section class="mt-16 mb-16">
        <div class="px-32">
            <div class="grid grid-cols-2 gap-28">
                <div>
                    <img class="w-60" src="{{asset('website/assets/images/logo-blue-black.webp')}}" alt="CodeNavigator">
                    <h2 class="font-bold text-xl">CodeNavigator</h2>
                    <h1 class="text-2xl md:text-4xl font-bold mt-12">Let Our Platform Guide Your Journey </h1>
                </div>
                <div>
                    <video controls class="w-full rounded-xl">
                        <source src="{{ asset('website/assets/videos/demo.mp4') }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    <div class="text-sm font-medium mt-4">Crush Risks, Accelerate Modernization, Guarantee Success!</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Overview -->
    <section class="bg-lightBlue">
        <div class="py-20 px-32">
            <h2 class="text-2xl md:text-4xl font-bold text-center">Overview</h2>
            <div class="text-sm md:text-lg text-justify font-light font-inter mt-6">
                <p>CloudFrame’s CodeNavigator is a self-guided modernization platform designed to keep you in charge. By providing a revolutionary approach to legacy application modernization, CodeNavigator sets itself apart with a comprehensive process that covers every critical aspect from source code extraction to target deployment preparation. It's your AI-powered partner in assessing, visualizing, transforming, and enhancing your modernization journey.</p>
        
                <p class="mt-5">Code Navigator guarantees a smooth, successful modernization journey that empowers your enterprise to thrive in the digital age.</p>
            </div>
        </div>
    </section>

    <!-- CodeNavigator Difference -->
    <section>
        <div class="py-20 px-32">
            <h2 class="text-2xl md:text-4xl font-bold text-center">The CodeNavigator Difference</h2>
            <div class="mt-6">
                {{-- <x-cnd :t1="Text1" :t2="Text-2" /> --}}
                <div class="flex justify-between spaces-2 mt-4">
                    <div class="min-w-60 max-w-60 bg-normalBlue rounded-full px-3 py-2">
                        <div class="text-xs text-white">AI-Driven Analysis and Insights</div>
                    </div>
                    <p class="ml-4">AI-driven automation that enhances accuracy and reduces the need for manual code analysis.</p>
                </div>
                <div class="flex justify-between spaces-2 mt-4">
                    <div class="min-w-60 max-w-60 bg-normalBlue rounded-full px-3 py-2">
                        <div class="text-xs text-white">Accelerating Time-to-Value</div>
                    </div>
                    <p class="ml-4">Exhaustive documentation and impact analysis that ensures complete visibility and informed decision-making.</p>
                </div>
                <div class="flex justify-between spaces-2 mt-4">
                    <div class="min-w-60 max-w-60 bg-normalBlue rounded-full px-3 py-2">
                        <div class="text-xs text-white">Code Optimization and Modernization Recommendations</div>
                    </div>
                    <p class="ml-4">Proactive optimization and modernization recommendations that facilitate a smooth transition to modern architectures.</p>
                </div>
                <div class="flex justify-between spaces-2 mt-4">
                    <div class="min-w-60 max-w-60 bg-normalBlue rounded-full px-3 py-2">
                        <div class="text-xs text-white">Integration with Modern Development and DevOps Pipelines</div>
                    </div>
                    <p class="ml-4">Seamless integration with modern DevOps pipelines, enabling continuous modernization and deployment.</p>
                </div>
                <div class="flex justify-between spaces-2 mt-4">
                    <div class="min-w-60 max-w-60 bg-normalBlue rounded-full px-3 py-2">
                        <div class="text-xs text-white">Flexibility in Modernization Approaches</div>
                    </div>
                    <p class="ml-4">Flexible support for various modernization approaches, allowing for tailored solutions that align with organizational goals. </p>
                </div>
                <div class="flex justify-between spaces-2 mt-4">
                    <div class="min-w-60 max-w-60 bg-normalBlue rounded-full px-3 py-2">
                        <div class="text-xs text-white">Cost-Effective Solution with Measurable ROI</div>
                    </div>
                    <p class="ml-4">Cost-effective solution with a clear and measurable ROI, ensuring long-term financial benefits.</p>
                </div>
                <div class="flex justify-between spaces-2 mt-4">
                    <div class="min-w-60 max-w-60 bg-normalBlue rounded-full px-3 py-2">
                        <div class="text-xs text-white">Proven Track Record and Industry Expertise</div>
                    </div>
                    <p class="ml-4">Proven industry expertise and a strong track record of successful modernization projects, ensuring reliable outcomes.</p>
                </div>
                <div class="flex justify-between spaces-2 mt-4">
                    <div class="min-w-60 max-w-60 bg-normalBlue rounded-full px-3 py-2">
                        <div class="text-xs text-white">Scalability and Adaptability</div>
                    </div>
                    <p class="ml-4">Scalable and adaptable to handle large and complex environments, making it suitable for enterprises of all sizes and industries.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Story -->
    <section class="bg-lightBlue">
        <div class="py-20 px-32">
            <div class="grid grid-cols-2 gap-24 content-center">
                <div>
                    <h2 class="text-2xl md:text-4xl font-bold">Our Story</h2>
                    <div class="text-sm md:text-lg text-justify font-light font-inter mt-6">
                        <p>CodeNavigator represents the next step in CloudFrame’s evolution, building on the success of our market-proven Relocate™ and Renovate™ products. It is designed to meet the needs of our customers, whether they are modernizing a single application or an entire portfolio.</p>
                        <p class="mt-5">CodeNavigator guides organizations through their modernization journey, from source extract to transformation, testing, and deployment. It ensures a seamless transition at every stage and is based on direct feedback from our customers who have leveraged our technology in various modernization scenarios.</p>
                    </div>
                </div>
                <div>
                    <img class="w-full rounded-xl" src="{{asset('website/assets/images/ourstory.webp')}}" alt="ourstory">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-24 mt-24">
                <div>
                    <img class="w-full rounded-xl" src="{{asset('website/assets/images/what_sets_us_apart.webp')}}" alt="what_sets_us_apart">
                </div>
                <div>
                    <h2 class="text-2xl md:text-4xl font-bold">What sets us apart:</h2>
                    <div class="text-sm md:text-lg text-justify font-light font-inter mt-6">
                        <p>CodeNavigator represents the next step in CloudFrame’s evolution, building on the success of our market-proven Relocate™ and Renovate™ products. It is designed to meet the needs of our customers, whether they are modernizing a single application or an entire portfolio.</p>
                        <p class="mt-5">CodeNavigator guides organizations through their modernization journey, from source extract to transformation, testing, and deployment. It ensures a seamless transition at every stage and is based on direct feedback from our customers who have leveraged our technology in various modernization scenarios.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="my-20 mx-4 lg:mx-16">
        <div class="bg-normalBlue text-center rounded-[18px] text-lightBlue px-4 md:px-56 py-16 md:py-36">
            <h2 class="text-3xl md:text-5xl font-bold">Schedule a call</h2>
            <p class="text-sm md:text-lg mt-8">CloudFrame frees mainframe applications from COBOL, giving customers automated, low-risk, low-cost ways to transform those applications into fully supportable cloud-native Java.</p>
            {{-- <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-8">
                <a href="https://calendly.com/CloudFrame-introduction-mac-boyle/30min" class="inline-block text-base px-12 rounded-full bg-white text-darkBlue border border-border border-opacity-20 py-3 w-full">Schedule a Call</a>
                <button class="text-base px-12 rounded-full bg-black text-white border border-border border-opacity-20 py-3 w-full">COBOL Assessment</button>
            </div> --}}
            <div class="mt-8">
                <a href="https://calendly.com/CloudFrame-introduction-mac-boyle/30min" class="text-base px-12 rounded-full bg-white text-darkBlue border border-border border-opacity-20 py-3 w-full">Schedule a Call</a>
            </div>
        </div>
    </section>
@endsection
