<!-- footer section -->
<footer class="bg-gray-100 py-6 text-black pt-[120px] px-5">
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row justify-between items-left md:items-start gap-10">

        <!-- Logo Section -->
        <div class="flex flex-col items-left md:items-start text-left md:text-left">
            <a href="{{route('home')}}">
                <img src="{{ asset('website/assets/Full+logo+blue black +(1).webp') }}" alt="CloudFrame Logo" class="!w-[180px] md:!w-[250px] py-6 mb-4">
            </a>
            <p class="font-['Poppins'] text-base mb-5">© {{date('Y')}} CloudFrame. All rights reserved.</p>
        </div>

        <div class="flex gap-8 flex-col md:flex-row">
            <!-- Location Section -->
            <div class="text-left">
                <h4 class="font-['Manrope'] font-semibold  text-2xl mb-6">Location</h4>
                <p class="font-['Poppins'] text-base mb-1 ">
                    CloudFrame, Inc.<br>
                    100 Overlook Center,<br>
                    2nd Floor Princeton, NJ<br>
                    08540
                </p>
            </div>

            <!-- Contact Section -->
            <div class="text-left">
                <h4 class="font-['Manrope'] font-semibold  text-2xl mb-6 ">Contact</h4>
                <p class="font-['Poppins'] text-base mb-1">
                    <!--  ==========
                        Date: 07 oct, 2025
                        Ref: Michael
                        Changes: Remove contact number and add link to contact page
                        Og: 1-833-CFRAME-3
                            <br>
                            1-833-237-2633
                    -->
                    <a href="{{route('contact')}}" class="text-sky-400">contact us</a>
                </p>
            </div>
        </div>
    </div>
</footer>