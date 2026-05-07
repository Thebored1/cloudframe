<main class="text-[#d9d9d9]">
    <!-- Hero Section with Video Background -->
    <section class="relative w-full pt-44 pb-10 lg:pb-20">
        <video class="absolute top-0 left-0 w-full h-full object-cover z-0" autoplay muted loop playsinline id="myvideo">
            <source src="./assets/Scrolling Code.webm" type="video/webm" />
        </video>
    
        <!-- CodeNavigator Logo Centered -->
        <div class="relative z-40 flex justify-center items-center">
            <img src="./assets/Asset 2.webp" alt="Code Navigator Logo" class="w-[330px] lg:w-[930px]" />
        </div>
    
        <!-- Hero Text Blurred Box -->
        <div class="relative max-w-6xl mx-auto px-6 mt-20 lg:mt-14">
            <div class="bg-opacity-200 backdrop-blur-md text-center md:text-left">
                <p class="text-[16px] md:text-[16px] text-left font-[poppins]">
                    CodeNavigator provides a structured, guided transformation journey, ensuring a seamless modernization
                    experience
                    with minimal disruption, maximum efficiency, and a future-ready architecture. Recognizing that every
                    organization
                    is at a unique stage in its modernization journey, CodeNavigator offers three strategic pathways —
                    <strong>Retain, Refactor, and Reimagine</strong> — allowing you to modernize at your own pace while optimizing
                    cost,
                    risk, and long-term scalability.
                </p>
            </div>
        </div>
    </section>
    
    <!-- Accordion Section -->
    <section class="bg-black pt-12 px-6">
        <div class="w-auto lg:w-[725px] mx-auto font-[Manrope]">
            <!-- Accordion Items -->
            <div>
                <hr class="border-[#d9d9d9]" />
                <button onclick="toggleAccordion('accordion1', 'toggle1')" class="w-full flex justify-between items-center border-b border-[#d9d9d9] py-5">
                    <h2 class="lg:text-2xl text-[18px] font-semibold text-gray-300">Retain Strategy</h2>
                    <span id="toggle1" class="text-4xl text-gray-300">+</span>
                </button>
                <div id="accordion1" class="overflow-hidden max-h-0 transition-all duration-500 ease-in-out bg-opacity-60 backdrop-blur-md pr-8 text-base">
                    <p class="pt-2 font-[poppins]">
                        Not ready to move off the mainframe or give up COBOL? CodeNavigator’s AI-driven SmartDoc thoroughly
                        analyzes, maps, and documents your COBOL applications, providing deep insight into their structure and
                        dependencies. Then, our deterministic AI refactors and optimizes your existing code, making applications
                        faster, easier to maintain, consume fewer resources, and reduce MIPS costs—all while preserving business
                        logic.
                        <br><br>
                        Why it matters:<br>
                        <br>
                        <!-- ☑️ Lower MIPS consumption and reduce costs without changing your business logic.
                        <br><br>
                        ☑️ AI-driven analysis & optimization for better maintainability and performance. <br><br>
                        ☑️ Future-proof your applications so you’re ready for the next step—on your terms. -->

                        <ul style="list-style-type: '- '" class="ml-11">
                            <li>Lower MIPS consumption and reduce costs without changing your business logic.</li>
                            <li>AI-driven analysis & optimization for better maintainability and performance.</li>
                            <li>Future-proof your applications so you’re ready for the next step—on your terms.</li>
                        </ul>
                    </p>
                </div>
            </div>
    
            <div>
                <button onclick="toggleAccordion('accordion2', 'toggle2')" class="w-full flex justify-between items-center border-b border-[#d9d9d9] py-5">
                    <h2 class="md:text-[24px] text-[18px] font-semibold text-gray-300">Refactor Strategy</h2>
                    <span id="toggle2" class="text-4xl text-gray-300">+</span>
                </button>
                <div id="accordion2" class="overflow-hidden max-h-0 transition-all duration-500 ease-in-out bg-opacity-60 backdrop-blur-md pr-8 text-base">
                    <br>
                    <p class="pt-2 font-[poppins]">
                        Unlike traditional “lift and shift” approaches, CodeNavigator ensures true modernization by converting COBOL
                        into clean, maintainable, object-oriented Java—bundled and ready for cloud deployment with open-source
                        frameworks like Spring Boot and Spring Batch. This enables a seamless transition to any environment, such as
                        AWS, Azure, IBM Cloud, LinuxONE, or hybrid. Once converted, your applications are fully independent—no
                        runtime dependencies, no vendor lock-in.
                        <br><br>
                        Why it matters:
                        <br><br>
                        <!-- ☑️ Automated COBOL-to-Java transformation with clean, maintainable code.
                        <br><br>
                        ☑️ No Vendor Lock-In.
                        <br><br>
    
                        ☑️ Deploy your applications anywhere.
                        <br><br>
    
                        ☑️ Seamless DevOps integration for continuous improvement. -->

                        <ul style="list-style-type: '- '" class="ml-11">
                            <li>Automated COBOL-to-Java transformation with clean, maintainable code.</li>
                            <li>No Vendor Lock-In.</li>
                            <li>Deploy your applications anywhere.</li>
                            <li>Seamless DevOps integration for continuous improvement.</li>
                        </ul>
                    </p>
                </div>
            </div>
    
            <div>
                <button onclick="toggleAccordion('accordion3', 'toggle3')" class="w-full flex justify-between items-center border-b border-[#d9d9d9] py-5">
                    <h2 class="md:text-[24px] text-[18px] font-semibold text-gray-300">Reimagine Strategy</h2>
                    <span id="toggle3" class="text-4xl text-gray-300">+</span>
                </button>
                <div id="accordion3" class="overflow-hidden max-h-0 transition-all duration-500 ease-in-out bg-opacity-60 backdrop-blur-md pr-8 text-base">
                    <br>
                    <p class="pt-2 font-[poppins]">
                        For organizations looking to fully reimagine their applications, CodeNavigator provides a guided path
                        towards the creation of an optimal cloud-native architecture, ensuring applications are built for the
                        future. <br>
                        <br>
                        With Code BluePrint and our AI SME, teams gain instant insights into their modernized applications to design
                        a modern, scalable architecture with confidence.
    
                        <br>
                        Why It Matters:
                        <br><br>
                        <!-- ☑️ CodeNavigator provides deep architectural insights for cloud-native transformation.
                        <br><br>
    
                        ☑️ Leverage modern cloud capabilities—microservices, containers, Kubernetes, and serverless computing.
                        <br><br>
    
                        ☑️ Ensure functional equivalence while unlocking cloud-native performance advantages.
                        <br><br>
                        ☑️ AI-powered SME assistance gives teams on-demand technical expertise and application insight. -->

                        <ul style="list-style-type: '- '" class="ml-11">
                            <li>CodeNavigator provides deep architectural insights for cloud-native transformation.</li>
                            <li>Leverage modern cloud capabilities—microservices, containers, Kubernetes, and serverless computing.</li>
                            <li>Ensure functional equivalence while unlocking cloud-native performance advantages.</li>
                            <li>AI-powered SME assistance gives teams on-demand technical expertise and application insight.</li>
                        </ul>
                    </p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Agentic AI and Feature Cards Section -->
    <section class="bg-black py-10 px-6">
        <div class="max-w-6xl mx-auto text-center mb-4">
            <img src="./assets/agentic+AI.webp" class="mx-auto w-[200px] md:w-[300px]" alt="Agentic AI">
        </div>
    
        <div class="max-w-7xl mx-auto bg-opacity-60 backdrop-blur-md mb-20">
            <p class="text-base text-left font-[poppins] mx-0 lg:mx-32">
                CodeNavigator is a comprehensive modernization suite with six components that work in harmony to deliver your
                modernization goals, coordinated by an Agentic AI that is trained on real-world legacy systems and learns and
                scales with every project to adapt to real world situations. It understands your goals and systems, plans
                accordingly, coordinates resources, and delivers real results.
            </p>
        </div>
    
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-6xl mx-auto font-[poppins] text-sm">
            <!-- Card 1 -->
            <div class="flex flex-col md:flex-row">
                <img src="./assets/screen.webp" alt="SmartDoc" class="w-[200px] md:w-[150px] mb-4 md:mb-0" />
                <div class="md:ml-4 text-left">
                    <strong>
                        <h3>SmartDoc</h3>
                    </strong>
                    <p>Thoroughly analyzes and documents
                        COBOL code and creates detailed reports on properties such as cyclomatic complexity, dependency maps,
                        business rules, and more. This information is used to create not only comprehensive documentation, but also
                        a queryable knowledge base.</p>
                </div>
            </div>
    
            <!-- Card 2 -->
            <div class="flex flex-col md:flex-row">
                <img src="./assets/drive.webp" alt="App Packager" class="w-[200px] md:w-[150px] mb-4 md:mb-0" />
                <div class="md:ml-4 text-left">
                    <strong>
                        <h3>Application Packager</h3>
                    </strong>
                    <p>Creates cloud-ready bundles that
                        simplify deployment using open-source frameworks like Spring Boot or Spring Batch. Once converted and
                        deployed, there is no dependency on our products or services—no vendor lock-in.</p>
                </div>
            </div>
    
            <!-- Card 3 -->
            <div class="flex flex-col md:flex-row">
                <img src="./assets/server.webp" alt="Optimizer" class="w-[200px] md:w-[150px] mb-4 md:mb-0" />
                <div class="md:ml-4 text-left">
                    <strong>
                        <h3>COBOL Optimizer</h3>
                    </strong>
                    <p>Uses the information gathered by
                        SmartDoc to optimize your COBOL code, making your existing applications run faster and more efficiently,
                        delivering immediate cost savings and ROI. It simplifies maintenance, due to both reduced complexity and
                        comprehensive documentation.</p>
                </div>
            </div>
    
            <!-- Card 4 -->
            <div class="flex flex-col md:flex-row">
                <img src="./assets/Hosting drive.webp" alt="Blueprint" class="w-[200px] md:w-[150px] mb-4 md:mb-0" />
                <div class="md:ml-4 text-left">
                    <strong>
                        <h3 class="text-lg ">Code Blueprint</h3>
                    </strong>
                    <p>As an invaluable tool in an
                        architect’s toolkit, Code Blueprint provides AI-driven analysis that maps dependencies, data flows, and
                        execution paths in a clear, human-readable format. It enables architects to deconstruct monolithic COBOL
                        applications, identify modularization opportunities, and design a modern, scalable architecture with
                        confidence—eliminating guesswork, reducing risk, and accelerating reengineering efforts.</p>
                </div>
            </div>
    
            <!-- Card 5 -->
            <div class="flex flex-col md:flex-row">
                <img src="./assets/cloud.webp" alt="AI Orchestrator" class="w-[200px] md:w-[150px] mb-4 md:mb-0" />
                <div class="md:ml-4 text-left">
                    <strong>
                        <h3>Transformer</h3>
                    </strong>
                    <p>Uses reliable deterministic AI to
                        automatically convert COBOL to high quality, human-readable Java that is easy to maintain. The converted
                        code does not require any human intervention—no tweaking, fixing, or debugging needed. We guarantee complete
                        functional equivalence and numeric precision, every time. </p>
                </div>
            </div>
    
            <!-- Card 6 -->
            <div class="flex flex-col md:flex-row">
                <img src="./assets/AI SME.webp" alt="AI SME" class="w-[200px] md:w-[150px] mb-4 md:mb-0" />
                <div class="md:ml-4 text-left">
                    <strong>
                        <h3>AI SME</h3>
                    </strong>
                    <p class="md:text-[14px] text-16px] mt-1">Our AI SME uses the knowledge base
                        created by SmartDoc, along with a foundation of general mainframe and COBOL insights to act as a Subject
                        Matter Expert that can answer both technical and business queries in natural language.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Bottom CTA -->
    <section class="pt-10 lg:pt-20 items-center justify-center bg-[#f5f5f5] text-black">
        <div class="flex flex-col px-6 lg:px-80">
            <p class="text-base font-['Poppins'] py-3">
                Sandbox CodeNavigator either online or at your location, using either our demo code or your own mainframe artifacts. Take it for a free test drive, kick the tires, even keep the code you convert. We’re that confident you’ll choose us as your modernization partner. Once you understand what we can do, you’ll understand why.
            </p>
            <div class="text-center mt-10">
                <a href="https://calendly.com/CloudFrame-introduction-mac-boyle/30min" class="border border-gray-600 px-10 py-2 lg:px-20 rounded-full text-base font-['Poppins'] text-black-600s hover:bg-black hover:text-white transition">Arrange a Demo</a>
            </div>
        </div>
    </section>
</main>