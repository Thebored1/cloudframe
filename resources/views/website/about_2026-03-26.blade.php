@extends('website.layouts.main')

@section('content')
<div class="bg-black text-[#d9d9d9] pt-36 px-6 lg:px-14">
    <!-- ✅ About Section -->
    <section class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start text-justify">
        <!-- LEFT: About Text -->
        <div class="">
            <strong>
                <h5 class="text-2xl font-[Manrope] font-medium mb-4 text-gray-200 ">About Us</h5>
            </strong>
            <p class="mb-4 text-base font-[poppins] text-gray-200">At CloudFrame, we believe that legacy should never mean limitation. Founded in 2017 and with our first production deployment in 2018, we have been at the forefront of mainframe application modernization for nearly a decade, helping enterprises unlock agility, cost efficiency, and cloud readiness without disruption.
            </p>
            <p class="text-base text-gray-200 font-[poppins]">Headquartered in Princeton, NJ, CloudFrame operates with a globally distributed team of engineers, modernization experts, and support professionals. Our modernization software primarily serves the Fortune 500 and Global 2000, spanning industries such as financial services, insurance, telecommunications, healthcare, and government—where performance, security, and precision are non-negotiable.</p>
        </div>

        <!-- RIGHT: Image (Mobile me "Headquartered" aur "Culture" ke beech me) -->
        <div class="order-1 md:order-2 flex w-full justify-center self-center">
            <img src="{{asset('website/assets/CloudFrame2.webp')}}" alt="Company Building" class="shadow-lg md:w-[470px] w-full" />
        </div>
    </section>

    <!-- ✅ Culture Section -->
    <section class="mt-4 pr-24 text-justify">
        <strong>
            <h4 class="text-bold text-gray-200 font-[poppins] mb-2">A Culture of Partnership and Innovation</h4>
        </strong>
        <p class="text-base text-gray-200 font-[poppins]">At CloudFrame, we don’t believe in one-size-fits-all modernization. Every organization has unique constraints, priorities, and modernization goals. That’s why we work collaboratively with our customers and trusted Service Integrators to identify achievable first modernization wins and build on early successes to scale transformation efforts with confidence.</p>
        <br>
        <h4 class="text-base  text-gray-200 mb-4 font-[poppins]">Our approach is rooted in:</h4>
        <p class="mb-4 text-gray-200 font-[poppins] text-base">- Customer-Centric Innovation – We listen, adapt, and refine our technology based on real-world customer needs</p>
        </p>
        <p class="mb-4 text-base text-gray-200 font-[poppins]">- Pragmatic Modernization - We prioritize risk-aware, phased modernization that delivers measurable ROI at every step</p>
        <p class="mb-4 text-base text-gray-200 font-[poppins]">- Technical Excellence- Our team consists of seasoned mainframe experts, AI specialists, and software engineers dedicated to delivering world-class modernization solutions.</p>
        <p class="mb-4 text-gray-200 font-[poppins] text-base">Your Modernization, Your Way</p>
        <p class="mb-4 text-gray-200 font-[poppins] text-base">Modernization doesn’t have to be an all-or-nothing gamble. Whether you’re looking to reduce mainframe costs today, modernize COBOL applications incrementally, or strategically migrate to cloud-native architectures, CloudFrame provides the expertise, automation, and roadmap to help you achieve success—on your terms.</p>
    </section>
    <div class="pt-20 md:pt-40"></div>
</div>
@endsection

