<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=6LcaHBobAAAAAFemGd6jA9MeVMeKMYvp3AvURng_" async defer></script>
<!-- Input mask by country -->
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@24.5.0/build/js/intlTelInput.min.js"></script>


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
                .then(function(res) {
                    return res.json();
                })
                .then(function(data) {
                    success(data.country_code);
                    $("#country").val(data.country_code)
                })
                .catch(function() {
                    failure();
                });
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
    document.getElementById('email').addEventListener('input', function() {
        validate()
    });

    function validate() {
        let emailInp = document.getElementById('email');
        let subBtn = document.getElementById('contact_submit');
        if (validateEmail(emailInp.value)) {
            let msgEle = emailInp.closest('div').getElementsByClassName("validationMsg")[0];
            msgEle.innerHTML = "";
            emailInp.style.borderColor = "";
            subBtn.disabled = false;
        } else {
            let msgEle = emailInp.closest('div').getElementsByClassName("validationMsg")[0];
            msgEle.innerHTML = "Invalid email address.";
            msgEle.style.color = "red";
            emailInp.style.borderColor = "red";
            emailInp.focus;
            subBtn.disabled = true;
        }
    }

    function validateEmail(string) {
        const regex = /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
        if (!regex.test(string)) {
            return false;
        }
        return true;
    }
</script>

<!-- Google Recaptcha -->
<script>
    function onloadCallback() {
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