@extends('website.layouts.main')

@section('content')
    <section class="mt-16">
        <div class="text-center text-darkblue px-4">
            <img class="mx-auto w-24 md:w-36" src="{{asset('website/assets/images/cf-partner-logo-black.png')}}" alt="CloudFrame Logo">
            <img class="mx-auto w-48 md:w-80 mt-4" src="{{asset('website/assets/images/microsoft-logo-full.webp')}}" alt="Microsoft Logo">
            <p class="text-sm md:text-lg font-light mt-6">It’s easier than you think with Microsoft and CloudFrame</p>
        </div>
    </section>

    <section class="bg-lightBlue px-4 md:px-16 lg:px-32 xl:px-40 py-16 md:py-28 mt-16">
        <h2 class="text-2xl md:text-4xl font-bold mt-4 text-center">Move Mainframe Workloads to Azure</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mt-8 md:mt-16">
            @foreach($posts as $post)
                <div class="flex flex-col bg-white rounded-xl">
                    <img class="w-full rounded-t-xl object-cover h-[180px]" src="{{asset('admin_build/upload/post/'.$post->image)}}" alt="Co Sell">
                    <p class="text-sm font-light text-black font-inter h-full p-4">{!!Str::limit($post->body_text, 200, ' ...')!!}</p>
                    
                    <div class="flex justify-between text-normalBlue p-4">
                        @if($post->is_press_release)
                            <a href="{{route('singlePost', $post->slug)}}" class="text-sm">Open Press Release</a>
                        @elseif($post->pdf)
                            <a href="{{asset('admin_build/upload/post/pdf/'.$post->pdf)}}" class="text-sm" download>Download Case Study</a>
                        @else
                        <a href="{{route('singlePost', $post->slug)}}" class="text-sm">Learn More</a>
                        @endif
                        <img src="{{asset('website/assets/images/arrow-up-right.svg')}}" alt="Arrow Up Right">
                    </div>
                </div>
            @endforeach
            {{-- <div class="flex flex-col bg-white rounded-xl">
                <img class="rounded-t-xl" src="{{asset('website/assets/images/case_study/co-sell.png')}}" alt="Co Sell">
                <p class="text-sm font-light text-black font-inter h-full p-4">Microsoft's Co-Sell program is a collaborative initiative that helps partners drive joint sales opportunities by aligning Microsoft's sales resources with partner solutions. It enables partners to leverage Microsoft's vast customer network, marketing resources, and technical expertise to accelerate business growth.</p>
                <div class="flex justify-between text-normalBlue p-4">
                    <a class="text-sm" href="#">Learn More</a>
                    <img src="{{asset('website/assets/images/arrow-up-right.svg')}}" alt="Arrow Up Right">
                </div>
            </div>
            <div class="flex flex-col bg-white rounded-xl">
                <img class="rounded-t-xl" src="{{asset('website/assets/images/case_study/isv-success.png')}}" alt="ISV Success">
                <p class="text-sm font-light text-black font-inter h-full p-4">Microsoft's ISV Success program is designed to support independent software vendors (ISVs) by providing resources, tools, and guidance to help them build, market, and sell their solutions on Microsoft's cloud platforms. The program offers access to technical expertise, go-to-market strategies to accelerate growth and innovation for ISVs.</p>
                <div class="flex justify-between text-normalBlue p-4">
                    <a class="text-sm" href="#">Learn More</a>
                    <img src="{{asset('website/assets/images/arrow-up-right.svg')}}" alt="Arrow Up Right">
                </div>
            </div>
            <div class="flex flex-col bg-white rounded-xl">
                <img class="rounded-t-xl" src="{{asset('website/assets/images/case_study/azure.png')}}" alt="Azure">
                <p class="text-sm font-light text-black font-inter h-full p-4">Microsoft Azure Mainframe Transformation enables organizations to modernize and migrate their mainframe workloads to Azure, providing scalability, agility, and cost savings. The program offers tools, guidance, and support to help enterprises transition from legacy systems to cloud-based solutions, enhancing their digital transformation journey.</p>
                <div class="flex justify-between text-normalBlue p-4">
                    <a class="text-sm" href="#">Learn More</a>
                    <img src="{{asset('website/assets/images/arrow-up-right.svg')}}" alt="Arrow Up Right">
                </div>
            </div> --}}
        </div>
    </section>

    <section class="my-20 mx-4 lg:mx-16">
        <div class="bg-normalBlue text-center rounded-[18px] text-lightBlue px-4 md:px-56 py-16 md:py-36">
            <h2 class="text-3xl md:text-5xl font-bold">CloudFrame on Azure Marketplace</h2>
            <p class="text-sm md:text-lg mt-8">CloudFrame chelps organizations gather information about their current mainframe infrastructure and applications and forecast the products and costs required to deploy on Azure.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                <a href="https://calendly.com/cloudframe-introduction-mac-boyle/30min" class="inline-block text-base px-12 rounded-full bg-white text-darkBlue border border-border border-opacity-20 py-3 w-full">Schedule a Call</a>
                <a href="https://azuremarketplace.microsoft.com/en-us/marketplace/apps?search=cloudframe&page=1" class="inline-block text-base px-12 rounded-full bg-black text-white border border-border border-opacity-20 py-3 w-full">Azure Marketplace</a>
            </div>
        </div>
    </section>
@endsection
