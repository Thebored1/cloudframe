<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    @include('website.layouts.includes.seotags')
    @include('website.layouts.includes.headjs')
    @include('website.layouts.includes.headcss')
    @yield('css-links')
    @yield('css')
    @yield('head-js')
</head>

<body class="h-full bg-slate-950 overflow-auto {{ !request()->routeIs('singlePost')? 'text-slate-100 ':'' }}" style="background-color: rgb(2, 6, 23);">
{{-- <body class="{{ request()->routeIs('home')? 'bg-lightBlue':'' }}"> --}}
    @if (!View::hasSection('hide_header'))
        @include('website.layouts.includes.header')
    @endif
    @yield('breadcrumbs')
    
    <main>
        @if(auth()->check())
            <div class="fixed right-3 text-sm">
                <a href="{{route('admin.dashboard')}}" class="px-3 py-1 bg-normalBlue/20 hover:bg-normalBlue/30 text-normalBlue rounded-md ring ring-normalBlue/10 block w-full">Dashboard</a>
                <button type="button" onclick="document.getElementById('logout-form').submit();" class="px-3 py-1 bg-[#fb7185]/20 hover:bg-[#fb7185]/30 text-[#e11d48] rounded-md ring ring-[#fb7185]/10 block w-full mt-2">Sign out</button>
                <form method="post" id="logout-form" action="{{route('logout')}}">@csrf</form>
            </div>
        @endif

        @yield('content')

        @include('website.layouts.includes.agentic_ai_def')
        <button id="scrollToTop" class="fixed z-10 bottom-5 md:bottom-10 right-2 md:right-5 p-1 bg-darkBlue rounded hidden"><svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#eff3f8"><path d="M440-160v-487L216-423l-56-57 320-320 320 320-56 57-224-224v487h-80Z"/></svg></button>
    </main>
    
    <!-- FOOTER =============================== -->
    @if (!View::hasSection('hide_footer'))
        {{-- <footer> --}}
            @include('website.layouts.includes.footer')
        {{-- </footer> --}}
    @endif

    @include('website.layouts.includes.footjs')
    @yield('js-links')
    @yield('js')
</body>

</html>
