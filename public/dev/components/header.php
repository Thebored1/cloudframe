<!-- Header -->
<div>
    <header class="absolute w-full z-50 py-2 px-6 lg:px-14 underline-offset-4 hover:text-black-600 font-['Poppins'] <?= $color ?? "text-gray-200" ?>">
        <div class="flex justify-between items-center max-w-[1536px] mx-auto gap-1">
            <a href="home"> <img src="./assets/CF-Logo-White-Blue (2).webp" alt="logo" class="w-[180px] md:w-[250px] lg:w-[350px]" /></a>
            <nav class="space-x-5 md:space-x-5 !hidden lg:!block text-base md:flex">
                <a href="proServices" class="<?= $page == "proServices" ? 'underline' : '' ?>">ProServices</a>
                <a href="home" class="<?= $page == "home" ? 'underline' : '' ?>">Home</a>
                <a href="about" class="<?= $page == "about" ? 'underline' : '' ?>">About</a>
                <a href="codenavigator" class="<?= $page == "codenavigator" ? 'underline' : '' ?>">CodeNavigator</a>
                <a href="team" class="<?= $page == "team" ? 'underline' : '' ?>">The Team</a>
                <a href="partner" class="<?= $page == "partner" ? 'underline' : '' ?>">Partners</a>
                <a href="articles" class="<?= $page == "articles" ? 'underline' : '' ?>">Resources</a>
            </nav>

            <button class="lg:hidden text-[#aaa]" onclick="toggleMenu()">
                <!-- <svg class="h-6 w-6" fill="#aaa" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg> -->
                <svg id="menuIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="size-8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9h16.5m-16.5 6.75h16.5" />
                </svg>
                <span id="close" class="hidden text-black text-4xl">x</span>
            </button>
        </div>

    </header>
    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden lg:hidden bg-[#F5F5F5] p-3 text-black h-screen pt-20 flex items-center justify-center flex-col text-[2rem] sm:text-[3.1rem] sm:leading-[4rem] overflow-y-auto font-[poppins]">
        <a href="proServices" class="block py-2">ProServices</a>
        <a href="home" class="block py-2">Home</a>
        <a href="about" class="block py-2">About</a>
        <a href="codenavigator" class="block py-2">CodeNavigator</a>
        <a href="team" class="block py-2">The Team</a>
        <a href="partner" class="block py-2">Partners</a>
        <a href="articles" class="block py-2">Resources</a>
    </div>
</div>