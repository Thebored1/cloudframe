@extends('website.layouts.main')

{{-- @section('headercolor', 'text-black-600') --}}
@section('title', 'Mainframe Modernization Suite | CloudFrame Platform')
@section('meta_description', 'The CloudFrame Modernization Suite combines Atlas and CodeNavigator to analyze, understand, and transform COBOL and mainframe applications into modern Java architectures.')
@section('canonical', 'https://CloudFrame.com/products-2')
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
            "url": "https://CloudFrame.com/products-2",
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

@section('content')
    <!-- Main Content -->
    <div class="bg-gray-100">
        <section class="bg-black pt-20 lg:pt-40 pb-20 text-white">
            <h1 class="text-center text-3xl lg:text-5xl font-[Manrope] font-semibold">Unified Mainframe Modernization Suite</h1>
            <p class="mt-8 font-[Poppins] px-6 lg:px-40 xl:px-52"></p>
        </section>
        <section class="px-6 lg:px-14">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Page Title -->
                <div class="text-center mb-16">
                    <p class="mt-5 max-w-xl mx-auto text-xl text-gray-500">Modernize your mainframe applications with our innovative solutions.</p>
                </div>

                <!-- Product Grid -->
                <div class="grid grid-cols-1 gap-y-10 gap-x-6 sm:grid-cols-2 lg:grid-cols-3 xl:gap-x-8">
                    <!-- Renovate Product Card -->
                    <div class="group relative bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <div class="h-48 bg-blue-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" />
                            </svg>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">CloudFrame Renovate</h3>
                            <p class="text-gray-600 mb-4">Transform existing COBOL applications to Java with automated conversion tools.</p>
                            <ul class="space-y-2 mb-6 text-sm text-gray-500">
                                <li class="flex items-center">
                                    <svg class="h-4 w-4 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    COBOL to Java conversion
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-4 w-4 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Automated scanning
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-4 w-4 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Reduces technical debt
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Relocate Product Card -->
                    <div class="group relative bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <div class="h-48 bg-purple-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">CloudFrame Relocate</h3>
                            <p class="text-gray-600 mb-4">Move mainframe workloads to the cloud while maintaining business logic.</p>
                            <ul class="space-y-2 mb-6 text-sm text-gray-500">
                                <li class="flex items-center">
                                    <svg class="h-4 w-4 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Cloud integration
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-4 w-4 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Cost reduction
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-4 w-4 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Maintains performance
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Velocity Product Card -->
                    <div class="group relative bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                        <div class="h-48 bg-green-600 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-gray-900 mb-2">CloudFrame Velocity</h3>
                            <p class="text-gray-600 mb-4">Optimize performance of mainframe applications in cloud environments.</p>
                            <ul class="space-y-2 mb-6 text-sm text-gray-500">
                                <li class="flex items-center">
                                    <svg class="h-4 w-4 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Performance analytics
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-4 w-4 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Resource optimization
                                </li>
                                <li class="flex items-center">
                                    <svg class="h-4 w-4 text-green-500 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    Real-time monitoring
                                </li>
                            </ul>
                        </div>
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
                {{-- <p class="text-base md:text-base leading-relaxed font-[poppins] text-center mb-4">
                    Sandbox CodeNavigator either online or at your location, using either our demo code or your own mainframe artifacts. Take it for a free test drive, kick the tires, even keep the code you convert. We’re that confident you’ll choose us as your modernization partner. Once you understand what we can do, you’ll understand why.
                </p> --}}

                <button class="px-10 py-2 border border-white rounded-full  font-[poppins] hover:bg-white hover:text-black transition">
                    <a href="https://calendly.com/CloudFrame-introduction-mac-boyle/30min">
                        <p class="px-10">Arrange a Demo</p>
                    </a>
                </button>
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
