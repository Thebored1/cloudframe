<!-- Header -->
<div>
    <header class="absolute w-full z-50 py-2 px-6 lg:px-14 underline-offset-4 hover:text-black-600 font-['Poppins'] @yield('headercolor', 'text-gray-200')">
        <div class="flex justify-between items-center max-w-[1536px] mx-auto gap-1">
            <a href="{{route('home')}}">
                @if(request()->routeIs('atlasContact'))
                    <img id="logo" src="{{ asset('website/assets/Full+logo+blue black +(1).webp') }}" alt="logo" class="w-[180px] md:w-[250px] lg:w-[350px]" />
                @else
                    <img id="logo" src="{{ asset('website/assets/CF-Logo-White-Blue (2).webp') }}" alt="logo" class="w-[180px] md:w-[250px] lg:w-[350px]" />
                @endif
            </a>
            <!--  ==========
                Date: 14 Jun, 2025
                Ref: Michael
                Changes: Rename and change order of menu
                Og: {{-- <nav class="space-x-5 md:space-x-5 !hidden lg:!block text-base md:flex">
                        <a href="{{route('home')}}" class="{{request()->routeIs('home') ? 'underline' : '' }}">Home</a>
                        <a href="{{route('codeNavigator')}}" class="{{request()->routeIs('codeNavigator') ? 'underline' : '' }}">CodeNavigator</a>
                        <a href="{{route('proServices')}}" class="{{request()->routeIs('proServices') ? 'underline' : '' }}">ProServices</a>
                        <a href="{{route('about')}}" class="{{request()->routeIs('about') ? 'underline' : '' }}">About</a>
                        <a href="{{route('team')}}" class="{{request()->routeIs('team') ? 'underline' : '' }}">The Team</a>
                        <a href="{{route('partners')}}" class="{{request()->routeIs('partners') ? 'underline' : '' }}">Partners</a>
                        <a href="{{route('resources')}}" class="{{request()->routeIs('resources') ? 'underline' : '' }}">Resources</a>
                    </nav> --}}
            -->
            <nav class="space-x-5 md:space-x-5 !hidden lg:!block text-base md:flex">
                <a href="{{route('home')}}" class="{{request()->routeIs('home') ? 'underline' : '' }}">Home</a>
                <a href="{{route('about')}}" class="{{request()->routeIs('about') ? 'underline' : '' }}">About Us</a>
                <a href="{{route('codeNavigator')}}" class="{{request()->routeIs('codeNavigator') ? 'underline' : '' }}">CF Modernization Suite</a>
                <a href="{{route('team')}}" class="{{request()->routeIs('team') ? 'underline' : '' }}">The Team</a>
                <a href="{{route('partners')}}" class="{{request()->routeIs('partners') ? 'underline' : '' }}">Partners</a>
                <a href="{{route('proServices')}}" class="{{request()->routeIs('proServices') ? 'underline' : '' }}">ProServices</a>
                <!--  ==========
                    Date: 20 Aug, 2025
                    Ref: Vibha
                    Changes: Create dropdown menu and put videos menu under "Articles & Assets"
                    Og: {{-- <a href="{{route('resources')}}" class="{{request()->routeIs('resources') ? 'underline' : '' }}">Articles & Assets</a> --}}
                -->
                <div class="relative inline-block group">
                    <a href="{{route('resources')}}" class="{{request()->routeIs('resources') ? 'underline' : '' }} inline-flex">
                        Articles & Assets
                        <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="size-5">
                            <path d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" fill-rule="evenodd" />
                        </svg>
                    </a>
                    <div class="absolute hidden group-hover:block w-full rounded-md bg-white shadow-lg outline-1 outline-black/5">
                        <div class="py-1">
                            <a href="{{route('videos')}}" class="{{request()->routeIs('videos') ? 'underline' : '' }} block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 hover:outline-hidden">Videos</a>
                        </div>
                    </div>
                </div>
            </nav>

            <button class="lg:hidden text-[#aaa]" onclick="toggleMenu()">
                <!-- <svg class="h-6 w-6" fill="#aaa" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg> -->
                <svg id="menuIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="size-8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9h16.5m-16.5 6.75h16.5" />
                </svg>
                <span id="closeMenu" class="hidden text-black text-4xl">x</span>
            </button>
        </div>

    </header>
    <!--  ==========
        Date: 14 Jun, 2025
        Ref: Michael
        Changes: Had to change the text size in mobile from 2rem to 1.5rem
        Og: <div id="mobileMenu" class="hidden lg:hidden bg-[#F5F5F5] p-3 text-black w-full h-screen pt-16 flex items-center flex-col text-[2rem] sm:text-[3.1rem] sm:leading-[4rem] overflow-y-auto font-[poppins] z-50">
    -->
    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden lg:hidden bg-[#F5F5F5] p-3 text-black w-full h-screen pt-16 flex items-center flex-col text-[1.5rem] sm:text-[3.1rem] sm:leading-[4rem] overflow-y-auto font-[poppins] z-50">
        <a href="{{route('home')}}" class="block py-2">Home</a>
        <a href="{{route('about')}}" class="block py-2">About Us</a>
        <a href="{{route('codeNavigator')}}" class="block py-2">CF Modernization Suite</a>
        <a href="{{route('team')}}" class="block py-2">The Team</a>
        <a href="{{route('partners')}}" class="block py-2">Partners</a>
        <a href="{{route('proServices')}}" class="block py-2">ProServices</a>
        <a href="{{route('resources')}}" class="block py-2">Articles & Assets</a>
        <!--  ==========
            Date: 20 Aug, 2025
            Ref: Vibha
            Changes: Add videos link
        -->
        <a href="{{route('videos')}}" class="block py-2">Videos</a>
    </div>
</div>
