let headerToggle = false;
        let headerToggleBtn = document.getElementById("headerMenuToggleBtn");

        // mobile header menu items 
        headerToggleBtn.addEventListener("click", () => {
            headerToggle = headerToggle ? false : true;
            // mobileMenu.innerHTML="HELLO MENU"
            if (headerToggle) {

                let mobileMenu = document.getElementById("mobileMenu");
                mobileMenu.innerHTML = `<div class="py-6">
                    <nav class="mob-navbar-links px-4 text-sm flex flex-col">
                        <a class="mob-link-item py-3" href="{{route('customers')}}">Customers</a>
                        <a class="mob-link-item py-3" href="{{route('partners')}}">Partners</a>
                        <a class="mob-link-item py-3" href="{{route('resources')}}">Resources</a>
                        <a class="mob-link-item py-3" href="{{route('team')}}">Team</a>
                        <a class="mob-link-item py-3" href="{{route('contact')}}">Contact Sales</a>

                        <!-- <a href="{{route('codeNavigator')}}"><button class="bg-normalBlue rounded-full px-4 py-2 text-white mt-3">Code Navigator</button></a> -->

                    </nav>
                </div>
                `


            } else {
                mobileMenu.innerHTML = "";
            }
            headerToggle ? headerToggleBtn.removeChild(toggleBtnX) : headerToggleBtn.removeChild(toggleBtnThree);
            headerIconController()

        })
        // close open toggle icon 
        const toggleBtnX = document.createElement('div');
        const toggleBtnThree = document.createElement('div');
        toggleBtnX.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>`;
        toggleBtnThree.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>`;

        function headerIconController() {
            headerToggle ? headerToggleBtn.appendChild(toggleBtnThree) : headerToggleBtn.appendChild(toggleBtnX);
        }
        headerIconController();