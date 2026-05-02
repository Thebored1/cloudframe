<div class="h-full md:h-[472px] bg-darkBlue mt-14 text-lightBlue text-sm">
    <div class="footerWrapper h-[550px] md:h-[352px] flex flex-col items-start md:items-center md:flex-row md:justify-between max-w-[1248px] mx-auto">
        <div class="mt-11 mb-6">
            <img class="footerLogo md:w-[478px] w-72" src="{{ asset('website/assets/images/logo-white.webp') }}" alt="Footer logo">
            <div class="hidden md:block">

                <div class="flex flex-row items-end justify-between mt-20">
                    <div class="">
                        CloudFrame, Inc. <br />
                        100 Overlook Center, <br />
                        2nd Floor Princeton, NJ 08540 <br />
                    </div>
                    <div class="">
                        1-833-CFRAME-3<br />
                        1-833-237-2633<br />
                    </div>
                </div>
            </div>
        </div>
        <div class="">
            <nav class="flex flex-col items-start">
                <a class="md:px-4 py-2" href="{{route('customers')}}">Customers</a>
                <a class="md:px-4 py-2" href="{{route('partners')}}">Partners</a>
                <a class="md:px-4 py-2" href="{{route('resources')}}">Blog</a>
                <a class="md:px-4 py-2" href="{{route('team')}}">About CloudFrame</a>
                <a class="md:px-4 py-2" href="{{route('team')}}">Join the Team</a>
                <a class="md:px-4 py-2" href="{{route('contact')}}">Contact Us</a>
            </nav>

            <div class="block md:hidden">

                <div class="flex flex-col items-start justify-between mt-11">
                    <div class="">
                        CloudFrame, Inc. <br />
                        100 Overlook Center, <br />
                        2nd Floor Princeton, NJ 08540 <br />
                    </div>
                    <div class="mt-6">
                        1-833-CFRAME-3<br />
                        1-833-237-2633<br />
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr class="text-footerBorderClr" />
    <div class="footerWrapper h-[100px] md:h-[120px] max-w-[1248px] mx-auto flex flex-col-reverse md:flex-row items-start justify-center md:items-center md:justify-between gap-6 md:gap-0 mt-16 md:mt-0">
        <div class="mb-16 md:mb-0">
            © 2024 CloudFrame. All rights reserved.
        </div>
        <div class="social-icons flex items-center">
            {{-- <a href="#">
                <img src="{{ asset('website/assets/images/social-icon.svg') }}" alt="social icon" class="mr-6 md:ml-6 md:mr-0 w-[24px] h-[24px]" />
            </a> --}}
            <a href="https://www.youtube.com/channel/UC8DihHhZ3yYCuL9L7K6kqFg">
                <img src="{{ asset('website/assets/images/social-icon-1.svg') }}" alt="social icon" class="mr-6 md:ml-6 md:mr-0 w-[30px] h-[30px]" />
            </a>
            <a href="https://www.linkedin.com/company/cloudframe" target="_blank">
                <img src="{{ asset('website/assets/images/social-icon-2.svg') }}" alt="social icon" class="mr-6 md:ml-6 md:mr-0 w-[24px] h-[24px]" />
            </a>
            {{-- <a href="#">
                <img src="{{ asset('website/assets/images/social-icon-3.svg') }}" alt="social icon" class="mr-6 md:ml-6 md:mr-0 w-[24px] h-[24px]" />
            </a> --}}
            {{-- <a href="#">
                <img src="{{ asset('website/assets/images/social-icon-4.svg') }}" alt="social icon" class="mr-6 md:ml-6 md:mr-0 w-[24px] h-[24px]" />
            </a> --}}
        </div>
    </div>
</div>