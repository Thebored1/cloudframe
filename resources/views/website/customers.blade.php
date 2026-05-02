@extends('website.layouts.main')

@section('content')
    <section class="mt-16">
        <div class="px-8 text-center text-darkblue">
            <h1 class="font-medium text-[1.5rem] md:text-[3.5rem] uppercase">Customers</h1>
            <p class="text-base font-light mt-1">From Mainframe to Cloud, we’ll help your application modernization projects succeed.</p>
        </div>
    </section>

    <section class="bg-lightBlue px-4 md:px-16 lg:px-32 xl:px-44 py-4 md:py-12 mt-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 my-12">
            @foreach($posts as $post)
                <div class="flex flex-col bg-white rounded-xl">
                    @if($post->image)
                        <img class="rounded-t-xl object-cover object-center min-h-[200px] max-h-[200px]" src="{{asset('admin_build/upload/post/'.$post->image)}}" alt="{{$post->slug}}">
                    @else
                        <h3 class="text-3xl font-extrabold text-center text-lightBlue uppercase">{{$post->title}}</h3>
                    @endif
                    
                    <p class="text-sm font-light text-black font-inter h-full p-4">{{Str::limit($post->body_text, 200, ' ...')}}</p>

                    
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
            
            @if(is_object($posts)) 
			   {{ $posts->links() }}
            @endif
        </div>
    </section>

    <section class="my-20 mx-4 lg:mx-16">
        <div class="bg-normalBlue text-center rounded-[18px] text-lightBlue px-4 md:px-56 py-16 md:py-36">
            <h2 class="text-3xl md:text-5xl font-bold">Schedule a call</h2>
            <p class="text-sm md:text-lg mt-8">CloudFrame frees mainframe applications from COBOL, giving customers automated, low-risk, low-cost ways to transform those applications into fully supportable cloud-native Java.</p>
            {{-- <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-8">
                <a href="https://calendly.com/cloudframe-introduction-mac-boyle/30min" class="inline-block text-base px-12 rounded-full bg-white text-darkBlue border border-border border-opacity-20 py-3 w-full">Schedule a Call</a>
                <button class="text-base px-12 rounded-full bg-black text-white border border-border border-opacity-20 py-3 w-full">COBOL Assessment</button>
            </div> --}}
            <div class="mt-8">
                <a href="https://calendly.com/cloudframe-introduction-mac-boyle/30min" class="text-base px-12 rounded-full bg-white text-darkBlue border border-border border-opacity-20 py-3 w-full">Schedule a Call</a>
            </div>
        </div>
    </section>
@endsection
