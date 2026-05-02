<!-- Header -->
<div>
    <nav class="z-[10001] sticky top-0 glass-card border-b border-slate-800/50">
        <div class="max-w-7xl mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}">
                        @if (request()->routeIs('atlasContact'))
                            <img id="logo" src="{{ asset('website/assets/Full+logo+blue black +(1).webp') }}" alt="CloudFrame logo" class="w-[180px] md:w-[250px] lg:w-[250px]" />
                        @else
                            <img id="logo" src="{{ asset('website/assets/CF-Logo-White-Blue (2).webp') }}" alt="CloudFrame logo" class="w-[180px] md:w-[250px] lg:w-[250px]" />
                        @endif
                    </a>
                </div>

                <!-- Mobile Menu Buttons -->
                <div class="md:hidden">
                    <!-- Hamburger -->
                    <button id="menu-toggle" class="text-slate-300 hover:text-white focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <!-- Close -->
                    <button id="menu-close" class="hidden text-slate-300 hover:text-white focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Desktop Nav -->
                <div class="hidden md:flex items-center gap-4">
                    <a href="{{ route('home') }}" class="text-slate-300 hover:text-white text-sm font-medium {{ request()->routeIs('home') ? 'underline' : '' }}">Home</a>
                    {{-- <a href="{{ route('codeNavigator') }}" class="text-slate-300 hover:text-white text-sm font-medium {{ request()->routeIs('codeNavigator') ? 'underline' : '' }}">CF Modernization Suite</a> --}}
                    {{-- <div class="relative inline-block group">
                        <a href="#" class="text-slate-300 hover:text-white transition-colors text-sm font-medium {{ request()->routeIs('resources') ? 'underline' : '' }} inline-flex">
                            Products
                            <svg viewBox="0 0 20 20" fill="currentColor" data-slot="icon" aria-hidden="true" class="size-5">
                                <path d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" fill-rule="evenodd" />
                            </svg>
                        </a>
                        <div class="absolute hidden group-hover:block w-full rounded-md bg-white shadow-lg outline-1 outline-black/5">
                            <div class="py-1">
                                <a href="{{ route('atlas') }}" class="text-slate-300 hover:text-white transition-colors text-sm font-medium {{ request()->routeIs('atlas') ? 'underline' : '' }} block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 hover:outline-hidden">Atlas</a>
                                <a href="{{ route('codeNavigatorDetail') }}" class="text-slate-300 hover:text-white transition-colors text-sm font-medium {{ request()->routeIs('codeNavigatorDetail') ? 'underline' : '' }} block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-gray-900 hover:outline-hidden">Codenavigator</a>
                            </div>
                        </div>
                    </div> --}}
                    <div class="relative group">
                        <button class="flex items-center text-slate-300 hover:text-primary text-sm font-medium focus:outline-none">
                            Products
                            <svg class="ml-1 w-5 h-5 transition-transform duration-200 group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div class="absolute z-[10001]">
                            <div class="left-0 mt-2 w-48 rounded-md bg-slate-900 shadow-lg ring-1 ring-slate-700 hidden group-hover:block z-90">
                                <a href="{{ route('codeNavigatorDetail') }}" class="block px-4 py-2 text-sm hover:bg-slate-800 hover:text-cyan-300">CodeNavigator</a>
                                <a href="{{ route('atlas') }}" class="block px-4 py-2 text-sm hover:bg-slate-800 hover:text-cyan-300">Atlas</a>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('proServices') }}" class="text-slate-300 hover:text-white text-sm font-medium {{ request()->routeIs('proServices') ? 'underline' : '' }}">Services</a>
                    <a href="{{ route('partners') }}" class="text-slate-300 hover:text-white text-sm font-medium {{ request()->routeIs('partners') ? 'underline' : '' }}">Partners</a>
                    {{-- <div class="relative group">
                        <a href="{{ route('resources') }}">
                            <button class="flex items-center text-slate-300 hover:text-primary text-sm font-medium focus:outline-none">
                                Articles & Assets
                                <svg class="ml-1 w-5 h-5 transition-transform duration-200 group-hover:rotate-180" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </a>
                        <div class="absolute z-[10001]">
                            <div class="left-0 mt-2 w-48 rounded-md bg-slate-900 shadow-lg ring-1 ring-slate-700 hidden group-hover:block z-90">
                                <a href="{{ route('videos') }}" class="block px-4 py-2 text-sm hover:bg-slate-800 hover:text-cyan-300">Videos</a>
                            </div>
                        </div>
                    </div> --}}
                    <a href="{{ route('about') }}" class="text-slate-300 hover:text-white text-sm font-medium {{ request()->routeIs('about') ? 'underline' : '' }}">About Us</a>
                    {{-- <a href="{{ route('team') }}" class="text-slate-300 hover:text-white text-sm font-medium {{ request()->routeIs('team') ? 'underline' : '' }}">Team</a> --}}
                    {{-- <a href="{{ route('codeNavigatorDetail') }}" class="hidden sm:inline-flex text-sm font-medium text-primary hover:text-cyan-300">Product Tour</a> --}}
                    {{-- <a href="https://calendly.com/jonathan-morris-cloudframe/30min" class="px-4 py-2 bg-gradient-to-r from-emerald-500 to-cyan-500 hover:from-emerald-400 hover:to-cyan-400 text-white text-sm font-semibold rounded-lg transition-all transform hover:scale-105">Schedule Demo</a> --}}
                    <a href="https://calendly.com/jonathan-morris-cloudframe/30min" class="px-4 py-2 bg-[#0b62db] text-white text-sm font-semibold rounded-lg transition-all transform hover:scale-105">Schedule Demo</a>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden mt-4 space-y-4 transform transition-all duration-300 ease-in-out text-center">
                <a href="{{ route('home') }}" class="menu-item block text-slate-300 hover:text-white text-base font-medium">Home</a>
                {{-- <a href="{{ route('codeNavigator') }}" class="menu-item block text-slate-300 hover:text-white text-base font-medium">CF Modernization Suite</a> --}}
                <div class="mobile-dropdown-container">
                    <button class="mobile-dropdown-btn text-left hover:text-primary">Products <span class="ms-1">▼</span></button>
                    <div class="hidden pl-4 mt-2 space-y-3 border-l border-slate-500 w-fit mx-auto bg-slate-800 p-2">
                        <a href="{{ route('codeNavigatorDetail') }}" class="block text-sm">CodeNavigator</a>
                        <a href="{{ route('atlas') }}" class="block text-sm">Atlas</a>
                    </div>
                </div>
                <a href="{{ route('proServices') }}" class="menu-item block text-slate-300 hover:text-white text-base font-medium">Services</a>
                <a href="{{ route('partners') }}" class="menu-item block text-slate-300 hover:text-white text-base font-medium">Partners</a>
                {{-- <a href="{{ route('resources') }}" class="menu-item block text-slate-300 hover:text-white text-base font-medium">Articles & Assets</a> --}}
                {{-- <div class="mobile-dropdown-container">
                    <button class="mobile-dropdown-btn text-left hover:text-primary">Articles & Assets <span class="ms-1">▼</span></button>
                    <div class="hidden pl-4 mt-2 space-y-3 border-l border-slate-500 w-fit mx-auto bg-slate-800 p-2">
                        <a href="{{ route('resources') }}" class="block text-sm">Articles</a>
                        <a href="{{ route('videos') }}" class="block text-sm">Videos</a>
                    </div>
                </div> --}}
                <a href="{{ route('about') }}" class="menu-item block text-slate-300 hover:text-white text-base font-medium">About Us</a>
                {{-- <a href="{{ route('team') }}" class="menu-item block text-slate-300 hover:text-white text-base font-medium">Team</a> --}}
                {{-- <a href="{{ route('codeNavigatorDetail') }}" class="menu-item block text-primary hover:text-cyan-300 text-base font-medium">Product Tour</a> --}}
                {{-- <a href="https://calendly.com/jonathan-morris-cloudframe/30min" class="menu-item block px-4 py-2 mt-2 bg-gradient-to-r from-emerald-500 to-cyan-500 hover:from-emerald-400 hover:to-cyan-400 text-white text-base font-semibold rounded-lg transform hover:scale-105">Schedule Demo</a> --}}
                <a href="https://calendly.com/jonathan-morris-cloudframe/30min" class="menu-item block px-4 py-2 mt-2 bg-[#0b62db] text-white text-base font-semibold rounded-lg transform hover:scale-105">Schedule Demo</a>
            </div>
        </div>
    </nav>
</div>

<script>
    const menuToggle = document.getElementById('menu-toggle');
    const menuClose = document.getElementById('menu-close');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuItems = mobileMenu.querySelectorAll('.menu-item');

    menuToggle.addEventListener('click', () => {
        mobileMenu.classList.remove('hidden');
        menuToggle.classList.add('hidden');
        menuClose.classList.remove('hidden');

        // Animate items one by one
        menuItems.forEach((item, index) => {
            item.style.opacity = 0;
            item.style.transform = 'translateY(10px)';
            setTimeout(() => {
                item.style.transition = 'all 0.3s ease';
                item.style.opacity = 1;
                item.style.transform = 'translateY(0)';
            }, index * 100); // staggered delay
        });
    });

    menuClose.addEventListener('click', () => {
        // Animate out
        menuItems.forEach((item, index) => {
            setTimeout(() => {
                item.style.transition = 'all 0.2s ease';
                item.style.opacity = 0;
                item.style.transform = 'translateY(10px)';
            }, index * 50);
        });

        setTimeout(() => {
            mobileMenu.classList.add('hidden');
            menuToggle.classList.remove('hidden');
            menuClose.classList.add('hidden');
        }, 400);
    });

    // 2. Handle ALL Mobile Dropdowns (Universal Loop)
    const dropdownBtns = document.querySelectorAll('.mobile-dropdown-btn');

    dropdownBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            // Find the menu right after the button
            const menu = btn.nextElementSibling;
            const arrow = btn.querySelector('span');

            menu.classList.toggle('hidden');
            arrow.classList.toggle('rotate-180');
        });
    });
</script>
