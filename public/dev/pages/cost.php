<style>
    .transition-scale {
        transition: transform 1s ease-in-out;
    }

    .scale-zoom {
        transform: scale(1.2);
    }
</style>

<main class="text-[#d9d9d9]">
    <section class="relative w-full pb-24 bg-[#f5f5f5]">
        <!-- Background video -->
        <!-- <video class="absolute w-full h-[720px] object-cover transition-all duration-500" autoplay muted loop playsinline id="ivideo">
            <source src="./assets/Business Abstract2.webm" type="video/mp4" />
        </video> -->
        <video class="absolute top-0 left-0 w-full h-full object-cover z-0 curve-down" autoplay muted loop playsinline id="ivideo">
            <source src="./assets/Business Abstract2.webm" type="video/webm" />
        </video>
    
        <!-- Centered Content -->
        <div class="relative text-center pt-20">
            <h1 class="px-5 text-xl md:text-5xl lg:text-4xl font-bold mb-3 mt-10 lg:mt-24 text-center font-[Manrope] text-white">The Cost of Mainframe Modernization</h1>
            <section class="py-6 px-4">
                <div class="max-w-2xl mx-auto space-y-6">
                    <!-- Accordion-like buttons -->
                    <div>
                        <button onclick="toggleAccordion('accordionn1', 'togglee1')" class="w-full flex justify-between items-center border-b border-white backdrop-blur-lg py-5">
                            <h2 class="text-lg md:text-2xl font-[Manrope] font-medium">The Problem</h2>
                            <span id="togglee1" class="text-5xl font-['Manrope']">+</span>
                        </button>
                        <div id="accordionn1" class="overflow-hidden max-h-0 transition-all duration-500 ease-in-out bg-opacity-60 backdrop-blur-md px-4">
                            <div class="w-full text-left text-base font-[poppins] space-y-4">
                                <p class="pt-4 font-[poppins]">Mainframe costs are well outpacing inflation.
                                    As organization grow and more end customers leverage online and mobile,
                                    mainframe capacity requirements are increasing by more than 10% per year.
                                    Third parties providers are taking advantage, renegotiating contracts while you are
                                    held
                                    captive.<br>
                                </p>
                            </div>
                        </div>
    
                        <button onclick="toggleAccordion('accordionn2', 'togglee2')" class="w-full flex justify-between items-center border-b border-white backdrop-blur-md py-5">
                            <h2 class=" text-lg md:text-2xl font-[Manrope] font-medium">Why You Haven't Solve it Yet</h2>
    
                            <span id="togglee2" class="text-5xl font-['Manrope']">+</span>
                        </button>
                        <div id="accordionn2" class="overflow-hidden max-h-0 transition-all duration-500 ease-in-out bg-opacity-60 backdrop-blur-md px-4">
                            <div class="w-full text-left text-base font-[poppins] space-y-4">
                                <p class="pt-4 font-[poppins]">The answer seems obvious—modernize and get off the
                                    mainframe.
                                    Yet, modernization is often seen as cost prohibitive. Once you add up hosting costs,
                                    SI
                                    specialists,
                                    staff engineers, modernization software and tools,
                                    don’t forget to factor in long-term contracts with your modernization
                                    solution/software provider. With all of that, it seems cheaper to do nothing and pay
                                    the
                                    ransom,
                                    and that’s not even considering the risks associated with change and what a severe
                                    outage would cost you.
                                </p>
                            </div>
                        </div>
    
                        <button onclick="toggleAccordion('accordionn3', 'togglee3')" class="w-full flex justify-between items-center border-b border-white backdrop-blur-md py-5">
                            <h2 class=" text-lg md:text-2xl font-[Manrope] font-medium">Why CloudFrame is The Answer</h2>
                            <span id="togglee3" class="text-5xl font-['Manrope']">+</span>
                        </button>
                        <div id="accordionn3" class="overflow-hidden max-h-0 transition-all duration-500 ease-in-out bg-opacity-60 backdrop-blur-md px-4">
                            <div class="w-full text-left text-base font-[poppins] space-y-4">
                                <p class="font-[poppins]">At CloudFrame, we focus on accelerating and de-risking your
                                    modernization through iterative strategies.
                                    Our CodeNavigator software very quickly delivers high-quality performant java code
                                    maintainable by your java developers with no
                                    mainframe knowledge, allowing for immediate ROI and confidence for the next project.
                                    The converted code is 100% functionally equivalent, performs as well or better than its
                                    mainframe counterpart,
                                    is non-proprietary and completely yours—there are no ongoing vendor contracts/costs.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </section>
    <!-- <section class="relative shape-divider -mt-3 md:-mt-5 lg:-mt-9">
        <svg viewBox="0 0 1440 50" preserveAspectRatio="none">
            <path d="M0,0 C480,50 960,50 1440,0 L1440,50 L0,50 Z" fill="#f5f5f5" />
        </svg>
    </section> -->
    
    <!-- CTA -->
    <section class="bg-gray-100 pt-20 pb-10 text-black">
        <div class="text-center p-4 max-w-3xl mx-auto">
            <p class="text-base md:text-base leading-relaxed font-[poppins] text-left">
                Sandbox CodeNavigator either online or at your location, using either our demo code or your own
                mainframe
                artifacts.
                Take it for a free test drive, kick the tires, even keep the code you convert.
                We’re that confident you’ll choose us as your modernization partner.
                Once you understand what we can do, you’ll understand why.
            </p>
    
            <button class="mt-14 px-10 py-2 mb-10 border border-gray-800 rounded-full  font-[poppins] hover:bg-black hover:text-white transition">
                <a href="https://calendly.com/CloudFrame-introduction-mac-boyle/30min">
                    <p class="px-10">Arrange a Demo</p>
                </a>
            </button>
        </div>
    </section>
</main>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const video = document.getElementById("ivideo");
        video.playbackRate = 0.5; // adjust this to control the speed
    });

    function toggleAccordion(contentId, iconId) {
            let content = document.getElementById(contentId);
            let icon = document.getElementById(iconId);
            const video = document.getElementById('ivideo');

            if (content.classList.contains("max-h-0")) {
                content.classList.remove("max-h-0");
                content.classList.add("max-h-[1000px]");
                icon.textContent = "-";
                video.classList.add('scale-1.1');

                // kpk ---
                video.classList.add('h-[1000px]');
            } else {
                content.classList.add("max-h-0");
                content.classList.remove("max-h-[1000px]");
                icon.textContent = "+";
                video.classList.remove('scale-1.1');

                // kpk---
                video.classList.remove('h-[1000px]');

            }
        }
</script>