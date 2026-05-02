@extends('website.layouts.main')

@section('content')
    <section class="mt-16">
        <div class="text-center text-darkblue px-4">
            <img class="mx-auto w-24 md:w-36" src="{{asset('website/assets/images/cf-partner-logo-black.png')}}" alt="CloudFrame Logo">
            <img class="mx-auto w-48 md:w-80 mt-4" src="{{asset('website/assets/images/gft-logo-full.webp')}}" alt="Epam Logo">
            <p class="text-sm md:text-lg font-light mt-6">It’s easier than you think with GFT and CloudFrame</p>
        </div>
    </section>

    <section class="bg-lightBlue px-4 md:px-16 lg:px-32 xl:px-40 py-16 md:py-28 mt-16">
        <h2 class="text-2xl md:text-4xl font-bold mt-4 text-center">How we work together</h2>
        <p class="text-sm md:text-lg font-light font-inter mt-4">GFT has extensive experience with large-enterprise mission-critical application and system modernization projects, making them a powerful partner to help deliver COBOL application transformation success.</p>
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
        </div>
    </section>

    <section class="my-20 mx-4 lg:mx-16">
        <div class="bg-normalBlue text-center rounded-[18px] text-lightBlue px-4 md:px-56 py-16 md:py-36">
            <h2 class="text-3xl md:text-5xl font-bold">Schedule a Call</h2>
            <p class="text-sm md:text-lg mt-8">CloudFrame frees mainframe applications from COBOL, giving customers automated, low-risk, low-cost ways to transform those applications into fully supportable cloud-native Java.</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                <a href="https://calendly.com/cloudframe-introduction-mac-boyle/30min" class="inline-block text-base px-12 rounded-full bg-white text-darkBlue border border-border border-opacity-20 py-3 w-full">Schedule a Call</a>
                <button class="text-base px-12 rounded-full bg-black text-white border border-border border-opacity-20 py-3 w-full">Watch Demo</button>
            </div>
        </div>
    </section>
@endsection
