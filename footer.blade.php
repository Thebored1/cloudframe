<!-- footer section -->
<footer class="bg-white py-10 md:py-12 text-black border-t border-gray-200">
    <div class="max-w-[1248px] mx-auto px-6 md:px-8">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-10 md:gap-10">
            <!-- Logo Section -->
            <div class="md:col-span-1 flex flex-col items-start text-left">
                <a href="{{route('home')}}">
                    <img src="{{ asset('website/assets/logo-new.png') }}" alt="Cloudframe Logo" class="w-[170px] md:w-[185px] mb-6 object-contain">
                </a>
                <div class="font-['Poppins'] text-[13px] text-[#4B5563] leading-[1.6]">
                    <span class="font-semibold text-slate-800">CloudFrame, Inc.</span><br>
                    100 Overlook Center,<br>
                    2nd Floor Princeton, NJ<br>
                    08540
                </div>
            </div>

            <!-- Products -->
            <div class="md:pl-6">
                <h4 class="font-bold text-slate-900 mb-4 text-[16px] font-['Manrope']">Products</h4>
                <ul class="flex flex-col space-y-3">
                    <li><a href="{{route('codeNavigator')}}" class="text-[14px] text-[#4B5563] no-underline hover:text-blue-600 transition-colors font-['Poppins']">CodeNavigator</a></li>
                    <li><a href="{{route('atlas')}}" class="text-[14px] text-[#4B5563] no-underline hover:text-blue-600 transition-colors font-['Poppins']">Atlas</a></li>
                </ul>
            </div>

            <!-- Get Started -->
            <div>
                <h4 class="font-bold text-slate-900 mb-4 text-[16px] font-['Manrope']">Get Started</h4>
                <ul class="flex flex-col space-y-3">
                    <li><a href="{{route('proServices')}}" class="text-[14px] text-[#4B5563] no-underline hover:text-blue-600 transition-colors font-['Poppins']">Professional Services</a></li>
                    <li><a href="{{route('contact')}}" class="text-[14px] text-[#4B5563] no-underline hover:text-blue-600 transition-colors font-['Poppins']">Schedule Demo</a></li>
                </ul>
            </div>

            <!-- Resources -->
            <div>
                <h4 class="font-bold text-slate-900 mb-4 text-[16px] font-['Manrope']">Resources</h4>
                <ul class="flex flex-col space-y-3">
                    <li><a href="{{route('resources')}}" class="text-[14px] text-[#4B5563] no-underline hover:text-blue-600 transition-colors font-['Poppins']">Blog</a></li>
                    <li><a href="#" class="text-[14px] text-[#4B5563] no-underline hover:text-blue-600 transition-colors font-['Poppins']">Tech Articles</a></li>
                    <li><a href="{{route('videos')}}" class="text-[14px] text-[#4B5563] no-underline hover:text-blue-600 transition-colors font-['Poppins']">Product Videos</a></li>
                </ul>
            </div>

            <!-- Company -->
            <div>
                <h4 class="font-bold text-slate-900 mb-4 text-[16px] font-['Manrope']">Company</h4>
                <ul class="flex flex-col space-y-3">
                    <li><a href="{{route('about')}}" class="text-[14px] text-[#4B5563] no-underline hover:text-blue-600 transition-colors font-['Poppins']">About</a></li>
                    <li><a href="{{route('partners')}}" class="text-[14px] text-[#4B5563] no-underline hover:text-blue-600 transition-colors font-['Poppins']">Partners</a></li>
                    <li><a href="{{route('contact')}}" class="text-[14px] text-[#4B5563] no-underline hover:text-blue-600 transition-colors font-['Poppins']">Contact Us</a></li>
                </ul>
            </div>
        </div>

        <hr class="border-t border-gray-200 mt-10 mb-6" />

        <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0 text-xs text-gray-500 font-['Poppins']">
            <p>© 2026 CloudFrame, Inc. All rights reserved.</p>
            <div class="flex items-end space-x-5 leading-none">
                <a href="https://www.linkedin.com/company/cloudframe" target="_blank" class="flex items-end group" aria-label="LinkedIn">
                    <svg viewBox="0 0 24 24" class="w-5 h-5 text-slate-500 transition-colors group-hover:text-[#0A66C2]" fill="currentColor" aria-hidden="true">
                        <path d="M20,22H18.33a2,2,0,0,1-2-2V14.63a.92.92,0,0,0-.69-.93.84.84,0,0,0-.67.19.85.85,0,0,0-.3.65V20a2,2,0,0,1-2,2H11a2,2,0,0,1-2-2V14.54a6.5,6.5,0,1,1,13,0V20A2,2,0,0,1,20,22ZM15.5,11.69a3.73,3.73,0,0,1,.47,0,2.91,2.91,0,0,1,2.36,2.9V20H20V14.54a4.5,4.5,0,1,0-9,0V20h1.67V14.54a2.85,2.85,0,0,1,2.83-2.85Z"/>
                        <path d="M6,22H4a2,2,0,0,1-2-2V10A2,2,0,0,1,4,8H6a2,2,0,0,1,2,2V20A2,2,0,0,1,6,22ZM4,10H4V20H6V10Z"/>
                        <path d="M5,7A3,3,0,1,1,8,4,3,3,0,0,1,5,7ZM5,3A1,1,0,1,0,6,4,1,1,0,0,0,5,3Z"/>
                    </svg>
                </a>
                <a href="https://www.youtube.com/channel/UC8DihHhZ3yYCuL9L7K6kqFg" target="_blank" class="flex items-end group" aria-label="YouTube">
                    <svg viewBox="0 0 24 24" class="w-6 h-6 text-slate-500 transition-colors group-hover:text-[#FF0000]" fill="currentColor" aria-hidden="true">
                        <path d="M23.5 7.1a3.3 3.3 0 0 0-2.3-2.3C19.1 4.2 12 4.2 12 4.2s-7.1 0-9.2.6A3.3 3.3 0 0 0 .5 7.1 34.5 34.5 0 0 0 0 12a34.5 34.5 0 0 0 .5 4.9 3.3 3.3 0 0 0 2.3 2.3c2.1.6 9.2.6 9.2.6s7.1 0 9.2-.6a3.3 3.3 0 0 0 2.3-2.3A34.5 34.5 0 0 0 24 12a34.5 34.5 0 0 0-.5-4.9ZM9.6 15.5V8.5L15.8 12l-6.2 3.5Z"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</footer>
