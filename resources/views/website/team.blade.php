@extends('website.layouts.main')

@section('title', 'CloudFrame Leadership Team | Mainframe Modernization')
@section('meta_description', 'Meet the CloudFrame leadership team—experts in mainframe modernization and COBOL transformation helping enterprises modernize legacy systems with confidence.')
@section('canonical', 'https://CloudFrame.com/team')
@section('schema')
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "CloudFrame",
            "url": "https://CloudFrame.com/",
            "member": [
                { "@type": "Person", "name": "Venkat Pillay" },
                { "@type": "Person", "name": "Roseann Palmieri" },
                { "@type": "Person", "name": "Hans Otharsson" },
                { "@type": "Person", "name": "Balaji Swaminathan" },
                { "@type": "Person", "name": "Jonathan Morris" },
                { "@type": "Person", "name": "Mohamed Uvais" },
                { "@type": "Person", "name": "Yulia Zimmermann" },
                { "@type": "Person", "name": "John Winquist" }
            ]
        }
    </script>
@endsection

@section('breadcrumbs')
    @include('website.layouts.includes.breadcrumbs', [
        'crumbs' => [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Team']
        ]
    ])
@endsection

@section('content')
<div class="bg-black text-[#d9d9d9] pt-20 lg:pt-40 pb-20 px-6 lg:px-14">
    <!-- Team Section -->
    <section class="text-center">
        <h1 class="text-3xl lg:text-5xl mb-12 font-[Manrope]">Meet the CloudFrame Team</h1>
        <!-- <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-12 sm:gap-14 lg:gap-20 max-w-7xl mx-auto">
            <div class="space-y-2">
                <img src="{{asset('website/assets/venkat.webp')}}" alt="CloudFrame executive name portrait - Venkat Pillay" class="w-full h-[450px] lg:h-60 object-cover">
                <div class="text-left">
                    <p class="font-[Manrope] text-xl font-medium">Venkat Pillay</p>
                    <p class="font-[poppins] text-sm">Bossman</p>
                </div>
            </div>

            <div class="space-y-2">
                <img src="{{asset('website/assets/Hans.webp')}}" alt="CloudFrame executive name portrait - Hans Otharsson" class="w-full h-[450px] lg:h-60 object-cover">
                <div class="text-left">
                    <p class="font-[Manrope] text-xl font-medium">Hans Otharsson</p>
                    <p class="font-[poppins] text-sm">Angry Viking</p>
                </div>
            </div>

            <div class="space-y-2">
                <img src="{{asset('website/assets/jonathan.webp')}}" alt="CloudFrame executive name portrait - Jonathan Morris" class="w-full h-[450px] lg:h-60 object-cover">
                <div class="text-left">
                    <p class="font-[Manrope] text-xl font-medium">Jonathan Morris</p>
                    <p class=" font-[poppins] text-sm">Sales Bro Guy</p>
                </div>
            </div>

            <div class="space-y-2">
                <img src="{{asset('website/assets/vibha.webp')}}" alt="Vibha Balaji" class="w-full h-[450px] lg:h-60 object-cover">
                <div class="text-left">
                    <p class="font-[Manrope] text-xl font-medium">Vibha Balaji</p>
                    <p class="font-[poppins] text-sm">Bond Villain</p>
                </div>
            </div>

            <div class="space-y-2">
                <img src="{{asset('website/assets/mike2.webp')}}" alt="Mike Edelson" class="w-full h-[450px] lg:h-60 object-cover">
                <div class="text-left">
                    <p class="font-[Manrope] text-xl font-medium">Mike Edelson</p>
                    <p class="font-[poppins] text-sm">Basically the Best<br> Person Ever</p>
                </div>
            </div>
        </div> -->

        <!--  ==========
            Date: 06 Nov, 2025
            Ref: Vibha (https://mail.google.com/mail/u/0/#inbox/FMfcgzQcqbhDrKpqDgQtCHWQjPZDvVjt)
            Changes: Change designation of all team member and add a new memebr (John Winquist)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 mt-8 md:mt-16 text-left px-4 lg:px-40">
                <div class="team-member">
                    <img class="w-full" src="{{asset('website/assets/team/VenkatWS.webp')}}" alt="CloudFrame executive name portrait - Venkat Pillay">
                    <div class="flex justify-between mt-4">
                        <h6 class="text-2xl font-medium">Venkat Pillay</h6>
                        <a href="https://www.linkedin.com/in/venkatpillay/" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                    </div>
                    <p class="text-lg font-light mt-2">Founder & Chief Executive Officer</p>
                </div>
                <div class="team-member">
                    <img class="w-full" src="{{asset('website/assets/team/RoseannWS.webp')}}" alt="CloudFrame executive name portrait - Roseann Palmieri">
                    <div class="flex justify-between mt-4">
                        <h6 class="text-2xl font-medium">Roseann Palmieri</h6>
                        <a href="https://www.linkedin.com/in/roseannpalmieri/" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                    </div>
                    <p class="text-lg font-light mt-2">Executive Chair</p>
                </div>
                <div class="team-member">
                    <img class="w-full" src="{{asset('website/assets/team/HansWS.webp')}}" alt="CloudFrame executive name portrait - Hans Otharsson">
                    <div class="flex justify-between mt-4">
                        <h6 class="text-2xl font-medium">Hans Otharsson</h6>
                        <a href="https://www.linkedin.com/in/hansotharsson/" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                    </div>
                    <p class="text-lg font-light mt-2">Chief Operating Officer</p>
                </div>
                <div class="team-member">
                    <img class="w-full" src="{{asset('website/assets/team/BalajiWS.webp')}}" alt="CloudFrame executive name portrait - Balaji Swaminath">
                    <div class="flex justify-between mt-4">
                        <h6 class="text-2xl font-medium">Balaji Swaminathan</h6>
                        <a href="https://www.linkedin.com/in/balaji-swaminathan-807684234/" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                    </div>
                    <p class="text-lg font-light mt-2">Chief Scientist</p>
                </div>
                <div class="team-member">
                    <img class="w-full" src="{{asset('website/assets/team/VivekWS.webp')}}" alt="Vivek Mangal">
                    <div class="flex justify-between mt-4">
                        <h6 class="text-2xl font-medium">Vivek Mangal</h6>
                        <a href="https://www.linkedin.com/in/vivekm/" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                    </div>
                    <p class="text-lg font-light mt-2">Vice President of Engineering</p>
                </div>
                <div class="team-member">
                    <img class="w-full" src="{{asset('website/assets/team/JonathanWS.webp')}}" alt="CloudFrame executive name portrait - Jonathan Morris">
                    <div class="flex justify-between mt-4">
                        <h6 class="text-2xl font-medium">Jonathan Morris</h6>
                        <a href="https://www.linkedin.com/in/linkjm/" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                    </div>
                    <p class="text-lg font-light mt-2">Vice President of Sales</p>
                </div>
                <div class="team-member">
                    <img class="w-full" src="{{asset('website/assets/team/UvaisWS3.webp')}}" alt="CloudFrame executive name portrait - Mohamed Uvais">
                    <div class="flex justify-between mt-4">
                        <h6 class="text-2xl font-medium">Mohamed Uvais</h6>
                        <a href="https://www.linkedin.com/in/mohamed-uvais/" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                    </div>
                    <p class="text-lg font-light mt-2">Director of Technical Success</p>
                </div>
                <div class="team-member">
                    <img class="w-full" src="{{asset('website/assets/team/YuliaWS3.webp')}}" alt="CloudFrame executive name portrait - Mohamed Uvais">
                    <div class="flex justify-between mt-4">
                        <h6 class="text-2xl font-medium">Yulia Zimmermann</h6>
                        <a href="https://www.linkedin.com/in/yulia-zimmermann-80201580/" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                    </div>
                    <p class="text-lg font-light mt-2">Director of Partnerships</p>
                </div>
                <div class="team-member">
                    <img class="w-full" src="{{asset('website/assets/team/MikeWS2.webp')}}" alt="CloudFrame executive name portrait - Mohamed Uvais">
                    <div class="flex justify-between mt-4">
                        <h6 class="text-2xl font-medium">Michael Edelson</h6>
                        <a href="https://www.linkedin.com/in/michael-edelson-33656950/" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                    </div>
                    <p class="text-lg font-light mt-2">Director of Marketing and Communications</p>
                </div>
            </div>
        -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 mt-8 md:mt-16 text-left px-4 lg:px-40">
            <div class="team-member">
                <img class="w-full" src="{{asset('website/assets/team/VenkatWS.webp')}}" alt="CloudFrame executive name portrait - Venkat Pillay">
                <div class="flex justify-between mt-4">
                    <h6 class="text-2xl font-medium">Venkat Pillay</h6>
                    <a href="https://www.linkedin.com/in/venkatpillay/" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                </div>
                <p class="text-lg font-light mt-2">Founder & Chief Executive Officer</p>
            </div>
            <div class="team-member">
                <img class="w-full" src="{{asset('website/assets/team/RoseannWS.webp')}}" alt="CloudFrame executive name portrait - Roseann Palmieri">
                <div class="flex justify-between mt-4">
                    <h6 class="text-2xl font-medium">Roseann Palmieri</h6>
                    <a href="https://www.linkedin.com/in/roseannpalmieri/" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                </div>
                <p class="text-lg font-light mt-2">Executive Chair</p>
            </div>
            <div class="team-member">
                <img class="w-full" src="{{asset('website/assets/team/HansWS.webp')}}" alt="CloudFrame executive name portrait - Hans Otharsson">
                <div class="flex justify-between mt-4">
                    <h6 class="text-2xl font-medium">Hans Otharsson</h6>
                    <a href="https://www.linkedin.com/in/hansotharsson/" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                </div>
                <p class="text-lg font-light mt-2">Chief Operating Officer</p>
            </div>
            <div class="team-member">
                <img class="w-full" src="{{asset('website/assets/team/BalajiWS.webp')}}" alt="CloudFrame executive name portrait - Balaji Swaminath">
                <div class="flex justify-between mt-4">
                    <h6 class="text-2xl font-medium">Balaji Swaminathan</h6>
                    <a href="https://www.linkedin.com/in/balaji-swaminathan-807684234/" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                </div>
                <p class="text-lg font-light mt-2">Chief Scientist</p>
            </div>
            {{-- <div class="team-member">
                <img class="w-full" src="{{asset('website/assets/team/VivekWS.webp')}}" alt="Vivek Mangal">
                <div class="flex justify-between mt-4">
                    <h6 class="text-2xl font-medium">Vivek Mangal</h6>
                    <a href="https://www.linkedin.com/in/vivekm/" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                </div>
                <p class="text-lg font-light mt-2">Head of Product</p>
            </div> --}}
            <div class="team-member">
                <img class="w-full" src="{{asset('website/assets/team/JonathanWS.webp')}}" alt="CloudFrame executive name portrait - Jonathan Morris">
                <div class="flex justify-between mt-4">
                    <h6 class="text-2xl font-medium">Jonathan Morris</h6>
                    <a href="https://www.linkedin.com/in/linkjm/" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                </div>
                <p class="text-lg font-light mt-2">Head of Sales</p>
            </div>
            <div class="team-member">
                <img class="w-full" src="{{asset('website/assets/team/UvaisWS3.webp')}}" alt="CloudFrame executive name portrait - Mohamed Uvais">
                <div class="flex justify-between mt-4">
                    <h6 class="text-2xl font-medium">Mohamed Uvais</h6>
                    <a href="https://www.linkedin.com/in/mohamed-uvais/" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                </div>
                <p class="text-lg font-light mt-2">Head of Product and Engineering</p>
            </div>
            <div class="team-member">
                <img class="w-full" src="{{asset('website/assets/team/YuliaWS3.webp')}}" alt="CloudFrame executive name portrait - Yulia Zimmermann">
                <div class="flex justify-between mt-4">
                    <h6 class="text-2xl font-medium">Yulia Zimmermann</h6>
                    <a href="https://www.linkedin.com/in/yulia-zimmermann-80201580/" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                </div>
                <p class="text-lg font-light mt-2">Director of Partnerships</p>
            </div>
            {{-- <div class="team-member">
                <img class="w-full" src="{{asset('website/assets/team/MikeWS2.webp')}}" alt="CloudFrame executive name portrait - Mohamed Uvais">
                <div class="flex justify-between mt-4">
                    <h6 class="text-2xl font-medium">Michael Edelson</h6>
                    <a href="https://www.linkedin.com/in/michael-edelson-33656950/" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                </div>
                <p class="text-lg font-light mt-2">Head of Marketing and Communications</p>
            </div> --}}
            <div class="team-member">
                <img class="w-full" src="{{asset('website/assets/team/JohnWinquistWS.webp')}}" alt="CloudFrame executive name portrait - John Winquist">
                <div class="flex justify-between mt-4">
                    <h6 class="text-2xl font-medium">John Winquist</h6>
                    <a href="https://www.linkedin.com/in/john-winquist" target="_blank"><img src="{{asset('website/assets/linkedIn-icon.svg')}}" alt="Linkedin Icon"></a>
                </div>
                <p class="text-lg font-light mt-2">Head of Customer Success & Services</p>
            </div>
        </div>
        @include('website.layouts.includes.internal-links', [
            'links' => [
                ['label' => 'About Us', 'url' => route('about')],
                ['label' => 'Partners', 'url' => route('partners')]
            ]
        ])
    </section>
</div>
@endsection
