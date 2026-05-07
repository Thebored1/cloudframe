@extends('website.layouts.main')

@section('title', 'Contact CloudFrame | Mainframe Modernization')
@section('meta_description', 'Contact CloudFrame to discuss mainframe modernization, COBOL transformation, and how our platform can accelerate your journey.')
@section('canonical', 'https://CloudFrame.com/contact-us')
@section('schema')
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "CloudFrame",
            "url": "https://CloudFrame.com/",
            "contactPoint": {
                "@type": "ContactPoint",
                "contactType": "sales",
                "url": "https://CloudFrame.com/contact-us"
            }
        }
    </script>
@endsection

@section('breadcrumbs')
    @include('website.layouts.includes.breadcrumbs', [
        'crumbs' => [
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Contact']
        ]
    ])
@endsection

@section('css-links')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/css/intlTelInput.css">
@endsection

@section('css')
<style>
    input, textarea {
        color: black !important;
    }
</style>
@endsection

@section('content')
<div class="bg-black text-[#d9d9d9] pt-20 lg:pt-40 pb-20 px-6 lg:px-14">
    <section>
        <div class="text-center text-darkblue">
            <h1 class="font-medium text-[1.5rem] md:text-[3.5rem] uppercase">Contact Us</h1>
        </div>
    </section>
    <section class="mt-4">
        <div class="grid grid-cols-1 justify-items-center px-4">
            @if(session()->has('error'))
                <div class="alert-wrapper flex items-center justify-between ps-3 pe-1 py-1 rounded-md bg-[#ff8a8a] gap-4" role="alert">
                    <div class="text-sm text-black">{{session()->get('error')}}</div>
                    <button type="button" class="flex items-center justify-center rounded-full transition-all duration-300 p-1 hover:bg-black/10" data-dismiss="alert" aria-label="Close">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line> </svg>
                    </button>
                </div>
            @endif
            <form id="comment_form" action="{{ route('contact.email') }}" class="w-full md:w-auto" method="post">
                @csrf
                <div class="my-5">
                    <div class="grid md:grid-cols-2 gap-8">
                        <div>
                            <label for="first_name" class="block text-sm font-medium text-textSecondary mb-1.5">First name</label>
                            <input type="text" class="w-full rounded border border-borderPrimary py-2.5 px-3.5 text-base shadow-sm" id="first_name" name="first_name" placeholder="First name" pattern="[A-Za-z]+" title="Only alphabets are allowed" oninput="this.value = this.value.replace(/[^A-Za-z]/g, '')" required>
                        </div>
                        <div>
                            <label for="last_name" class="block text-sm font-medium text-textSecondary mb-1.5">Last name</label>
                            <input type="text" class="w-full rounded border border-borderPrimary py-2.5 px-3.5 text-base shadow-sm" id="last_name" name="last_name" placeholder="Last name" pattern="[A-Za-z]+" title="Only alphabets are allowed" oninput="this.value = this.value.replace(/[^A-Za-z]/g, '')" required>
                        </div>
                    </div>
                </div>
                <div class="my-5">
                    <label for="email" class="block text-sm font-medium text-textSecondary mb-1.5">Email</label>
                    <input type="email" class="w-full rounded border border-borderPrimary py-2.5 px-3.5 text-base shadow-sm" id="email" name="email" placeholder="you@company.com">
                    <span class="validationMsg text-xs font-inter"></span>
                </div>
                <div class="my-5">
                    <label for="company_email" class="block text-sm font-medium text-textSecondary mb-1.5">Company (optional)</label>
                    <input type="text" class="w-full rounded border border-borderPrimary py-2.5 px-3.5 text-base shadow-sm" id="company_email" name="company" placeholder="Company name">
                </div>
                <div class="my-5">
                    <label for="phone" class="block text-sm font-medium text-textSecondary mb-1.5">Phone number (optional)</label>
                    <input type="tel" class="w-full py-2.5 px-3.5 text-base shadow-sm" id="phone" name="phone">
                </div>
                <div class="my-5">
                    <label for="message" class="block text-sm font-medium text-textSecondary mb-1.5">Message (optional)</label>
                    <textarea name="message" class="w-full rounded border border-borderPrimary py-2.5 px-3.5 text-base shadow-sm" id="message" cols="30" rows="5" placeholder="Optional message"></textarea>
                </div>
                <div class="text-center mt-12">
                    <button id="contact_submit" type="submit" class="min-w-full md:min-w-56 text-base font-medium rounded-full bg-white text-black px-6 py-3">Submit</button>
                </div>
            </form>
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
            containerClass: "w-full rounded border border-white text-black",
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
