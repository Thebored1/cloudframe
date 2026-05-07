@extends('website.layouts.main')

@section('title', 'Atlas Contact | CloudFrame')
@section('meta_description', 'Contact CloudFrame to learn more about Atlas and mainframe application understanding.')
@section('canonical', 'https://CloudFrame.com/atlas-contact')
@section('breadcrumbs')
    @include('website.layouts.includes.breadcrumbs', [
        'crumbs' => [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Atlas', 'url' => route('atlas')],
            ['label' => 'Contact']
        ]
    ])
@endsection

@section('headercolor') text-black @endsection

@section('css-links')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
@endsection

@section('css')
<style>
    input, textarea {
        color: black !important;
    }

    .data-flow {
        background: 
            linear-gradient(90deg, transparent 0%, rgba(59, 130, 246, 0.1) 50%, transparent 100%),
            repeating-linear-gradient(
                0deg,
                transparent,
                transparent 2px,
                rgba(59, 130, 246, 0.05) 2px,
                rgba(59, 130, 246, 0.05) 4px
            );
    }
</style>
@endsection

@section('content')
<div class="text-[#d9d9d9]">
    {{-- <nav class="bg-white/95 backdrop-blur-sm shadow-sm fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-600 to-blue-700 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-lg">A</span>
                        </div>
                    </div>
                    <div class="ml-3">
                        <span class="text-2xl font-bold bg-gradient-to-r from-blue-600 to-blue-700 bg-clip-text text-transparent">ATLAS</span>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                </div>
            </div>
        </div>
    </nav> --}}

    <section class="py-20 bg-white data-flow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16 mt-12">
                {{-- <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                    Have questions? Curious about a demo?
                </h2> --}}
                <p class="text-xl text-gray-600 max-w-4xl mx-auto">
                    Atlas is built to simplify your journey—whether you're exploring new possibilities or need support along the way. Fill out the form below and our team will get back to you shortly.
                </p>
            </div>

            <div class="grid md:grid-cols-1 justify-items-center">
                <div class="bg-white p-8 rounded-xl shadow-lg">
                    <div class="grid md:grid-cols-1 gap-16 items-center px-0 md:px-12">
                        <div class="text-black">
                            @if(session()->has('error'))
                                <div class="alert-wrapper flex items-center justify-between ps-3 pe-1 py-1 rounded-md bg-[#ff8a8a] gap-4" role="alert">
                                    <div class="text-sm text-black">{{session()->get('error')}}</div>
                                    <button type="button" class="flex items-center justify-center rounded-full transition-all duration-300 p-1 hover:bg-black/10" data-dismiss="alert" aria-label="Close">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line> </svg>
                                    </button>
                                </div>
                            @endif
                            <form id="comment_form" action="{{ route('atlasContact.email') }}" class="w-full md:w-auto" method="post">
                                @csrf
                                <div class="my-5">
                                    <div class="grid md:grid-cols-2 gap-8">
                                        <div>
                                            <label for="first_name" class="block text-sm font-medium mb-1.5">First name</label>
                                            <input type="text" class="w-full rounded border border-borderPrimary py-2.5 px-3.5 text-base shadow-sm" id="first_name" name="first_name" placeholder="First name" pattern="[A-Za-z]+" title="Only alphabets are allowed" oninput="this.value = this.value.replace(/[^A-Za-z]/g, '')" required>
                                        </div>
                                        <div>
                                            <label for="last_name" class="block text-sm font-medium mb-1.5">Last name</label>
                                            <input type="text" class="w-full rounded border border-borderPrimary py-2.5 px-3.5 text-base shadow-sm" id="last_name" name="last_name" placeholder="Last name" pattern="[A-Za-z]+" title="Only alphabets are allowed" oninput="this.value = this.value.replace(/[^A-Za-z]/g, '')" required>
                                        </div>
                                    </div>
                                </div>
                                <div class="my-5">
                                    <label for="email" class="block text-sm font-medium mb-1.5">Email</label>
                                    <input type="email" class="w-full rounded border border-borderPrimary py-2.5 px-3.5 text-base shadow-sm" id="email" name="email" placeholder="you@company.com" required>
                                    <span class="validationMsg text-xs font-inter"></span>
                                </div>
                                <div class="my-5">
                                    <label for="company_email" class="block text-sm font-medium mb-1.5">Company (optional)</label>
                                    <input type="text" class="w-full rounded border border-borderPrimary py-2.5 px-3.5 text-base shadow-sm" id="company_email" name="company" placeholder="Company name">
                                </div>
                                <div class="my-5">
                                    <label for="phone" class="block text-sm font-medium mb-1.5">Phone number (optional)</label>
                                    <input type="tel" class="w-full py-2.5 px-3.5 text-base shadow-sm" id="phone" name="phone">
                                </div>
                                <div class="my-5">
                                    <label for="message" class="block text-sm font-medium text-textSecondary mb-1.5">Message (optional)</label>
                                    <textarea name="message" class="w-full rounded border border-borderPrimary py-2.5 px-3.5 text-base shadow-sm" id="message" cols="30" rows="5" placeholder="Optional message"></textarea>
                                </div>
                                <div class="text-center mt-12">
                                    <button id="contact_submit" type="submit" class="bg-white text-blue-800 hover:bg-blue-50 px-12 py-4 rounded-lg font-bold text-xl transition-all transform hover:scale-105 shadow-2xl pulse-glow mb-6">Submit</button>
                                </div>
                            </form>
                        </div>
                        {{-- <div class="bg-gradient-to-br from-blue-50 to-green-50 p-8 rounded-lg">
                            <div class="text-center">
                                <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <h4 class="text-lg font-bold text-gray-900 mb-2">Deterministic Engine</h4>
                                <p class="text-gray-600">100% accurate code analysis with AI-powered presentation</p>
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Thank you modal START -->
    <div id="thankYouModal" class="modal z-20" style="display:{{ session()->has('success') ? 'block' : 'none' }}; z-index:15;">
        <div class="modal-content bg-white p-8" style="max-width: 500px">
            <span class="closeBtn bg-lightBlue rounded-full p-0.5">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </span>
            <div class="w-full h-full rounded-2xl text-center">
                <div class="flex justify-center items-center">
                    <img src="{{ asset('website/assets/email-icon.webp') }}" alt="Email Icon">
                </div>
                <h2 class="text-5xl font-bold text-[#83abff] my-8">Thank You</h2>
                <p class="text-black">Your message is sent successfully. Our team will contact you soon!</p>
            </div>
        </div>
    </div>
    <!-- Thank you modal END -->
</div>
@endsection

@section('js-links')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=6LcaHBobAAAAAFemGd6jA9MeVMeKMYvp3AvURng_" async defer></script>
    <!-- Input mask by country -->
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>
@endsection

@section('js')
    <!-- Input -->
    <script>
        const input = document.querySelector("#phone");
        window.intlTelInput(input, {
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/utils.js",
            initialCountry: "auto",
            separateDialCode: true,
            strictMode: true,
            containerClass: "w-full rounded border text-black",
            geoIpLookup: function(success, failure) {
                fetch("https://ipapi.co/json")
                .then(function(res) { return res.json(); })
                .then(function(data) { success(data.country_code); $("#country").val(data.country_code) })
                .catch(function() { failure(); });
            },
            hiddenInput: function(telInputName) {
                return {
                phone: "phone_full",
                country: "country_code"
                };
            }
        });
    </script>
    
    <!-- Alert -->
    <script>
        const dismissAlert = document?.querySelectorAll('[data-dismiss="alert"]');
        dismissAlert.forEach((button) => {
            button.addEventListener("click", () => {
                button.closest('[role="alert"]').remove();
            });
        });
    </script>

    <!-- Input Validation -->
    <script>
        document.getElementById('email').addEventListener('input', function(){validate()});
        function validate(){
            let emailInp= document.getElementById('email');
            let subBtn= document.getElementById('contact_submit');
            if(validateEmail(emailInp.value)){
                let msgEle= emailInp.closest('div').getElementsByClassName("validationMsg")[0];
                msgEle.innerHTML= "";
                emailInp.style.borderColor= "";
                subBtn.disabled= false;
            }else{
                let msgEle= emailInp.closest('div').getElementsByClassName("validationMsg")[0];
                msgEle.innerHTML= "Invalid email address.";
                msgEle.style.color= "red";
                emailInp.style.borderColor= "red";
                emailInp.focus;
                subBtn.disabled= true;
            }
        }
        function validateEmail(string){
            const regex= /^(([^!#$%^&*<>()\[\]\\.,;:\s@"]+(\.[^!#$%^&*<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
            if (!regex.test(string)) {
                return false;
            }
            return true;
        }
    </script>

    <!-- Google Recaptcha -->
    <script>
        function onloadCallback(){
            grecaptcha.ready(function() {
                // do request for recaptcha token
                // response is promise with passed token
                grecaptcha.execute('6LcaHBobAAAAAFemGd6jA9MeVMeKMYvp3AvURng_', {
                    action: "validate_captcha"
                }).then(function(token) {
                    // add token to form
                    $('#comment_form').prepend('<input type="hidden" name="g_recaptcha_response" value="' + token + '">');
                });
            });
        }
    </script>

    <!-- MODAL JS ==== -->
    <script>
        // Get modal, button, and close elements
        const modal = document.getElementById("thankYouModal");
        const closeBtn = document.getElementsByClassName("closeBtn")[0];
        // Close modal when the 'x' is clicked
        closeBtn.onclick = function() {
            modal.style.display = "none";
        };
    </script>
@endsection
