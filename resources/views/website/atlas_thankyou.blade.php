@extends('website.layouts.main')

@section('title', 'Atlas Thank You | CloudFrame')
@section('meta_description', 'Thank you for contacting CloudFrame about Atlas. We will be in touch shortly.')
@section('canonical', 'https://CloudFrame.com/atlas-thankyou')
@section('breadcrumbs')
    @include('website.layouts.includes.breadcrumbs', [
        'crumbs' => [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Atlas', 'url' => route('atlas')],
            ['label' => 'Thank You']
        ]
    ])
@endsection

@section('content')
<div class="bg-black text-[#d9d9d9] pt-36 px-6 lg:px-14">
    <!-- About Section -->
    <section class="flex flex-col items-center justify-center">
        <div class="bg-white p-8">
            <div class="w-full h-full rounded-2xl text-center text-black">
                <div class="flex justify-center items-center">
                    <img src="{{ asset('website/assets/email-icon.webp') }}" alt="Email Icon">
                </div>
                <h2 class="text-5xl font-bold text-[#1a4cfb] my-8">Thank You</h2>
                <p class="text-black font-['Poppins'] text-lg md:text-xl">Thank you for contacting CloudFrame. Someone from our team will contact you shortly!</p>
                <a href="{{route('atlas')}}">
                    <button class="mt-10 px-8 py-3 lg:px-14 lg:py-2 border border-gray-600 rounded-full text-base font-['Poppins'] hover:bg-black hover:text-white transition">Back to Home Page</button>
                </a>
            </div>
        </div>
    </section>
    <div class="pt-20 md:pt-40"></div>
</div>
@endsection

