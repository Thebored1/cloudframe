<!-- Header -->
<header class="absolute w-full z-50 py-2 px-6 lg:px-14 underline-offset-4 hover:text-black-600 font-['Poppins'] <?= $color??"text-gray-200" ?>">
    <div class="flex justify-between items-center max-w-[1536px] mx-auto gap-1">
        <a href="home"> <img src="./assets/CF-Logo-White-Blue (2).webp" alt="logo" class="w-[180px] md:w-[250px] lg:w-[350px]" /></a>
        <nav class="space-x-5 md:space-x-5 !hidden lg:!block text-base md:flex">
            <a href="proServices" class="<?= $page=="proServices"?'underline':'' ?>">ProServices</a>
            <a href="home" class="<?= $page=="home"?'underline':'' ?>">Home</a>
            <a href="about" class="<?= $page=="about"?'underline':'' ?>">About</a>
            <a href="codenavigator" class="<?= $page=="codenavigator"?'underline':'' ?>">CodeNavigator</a>
            <a href="team" class="<?= $page=="team"?'underline':'' ?>">The Team</a>
            <a href="partner" class="<?= $page=="partner"?'underline':'' ?>">Partners</a>
            <a href="articles" class="<?= $page=="articles"?'underline':'' ?>">Articles & Assets</a>
        </nav>

        <button class="lg:hidden" onclick="toggleMenu()">
            <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden lg:hidden bg-stone-50 p-3 text-black mt-3 rounded-lg ml-28">
        <a href="proServices" class="block py-2">ProServices</a>
        <a href="home" class="block py-2 hover:text-white">Home</a>
        <a href="about" class="block py-2 hover:text-white">About</a>
        <a href="codenavigator" class="block py-2 hover:text-white">CodeNavigator</a>
        <a href="team" class="block py-2 hover:text-white">The Team</a>
        <a href="partner" class="block py-2 hover:text-white">Partners</a>
        <a href="articles" class="block py-2 hover:text-white">Articles & Assets</a>
    </div>
</header>