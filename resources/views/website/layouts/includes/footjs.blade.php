{{-- <script src="{{asset('website/assets/js/scrollToTop.js')}}"></script> --}}

<!-- Navbar -->
<script>
    function toggleMenu() {
        const menu = document.getElementById('mobileMenu');
        let state= menu.classList.toggle('hidden');
        document.getElementById('menuIcon').classList.toggle('hidden');
        document.getElementById('closeMenu').classList.toggle('hidden');
        document.getElementById('logo').classList.toggle('hidden');
    }

    function toggleAccordion(contentId, iconId) {
        let content = document.getElementById(contentId);
        let icon = document.getElementById(iconId);
        if (content.classList.contains("max-h-0")) {
            content.classList.remove("max-h-0");
            content.classList.add("max-h-[500px]");
            icon.textContent = "-";
        } else {
            content.classList.add("max-h-0");
            content.classList.remove("max-h-[500px]");
            icon.textContent = "+";
        }
    }
</script>

<script type="text/javascript"> _linkedin_partner_id = "8532753"; window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || []; window._linkedin_data_partner_ids.push(_linkedin_partner_id); </script><script type="text/javascript"> (function(l) { if (!l){window.lintrk = function(a,b){window.lintrk.q.push([a,b])}; window.lintrk.q=[]} var s = document.getElementsByTagName("script")[0]; var b = document.createElement("script"); b.type = "text/javascript";b.async = true; b.src = "https://snap.licdn.com/li.lms-analytics/insight.min.js"; s.parentNode.insertBefore(b, s);})(window.lintrk); </script> <noscript> <img height="1" width="1" style="display:none;" alt="" src="https://px.ads.linkedin.com/collect/?pid=8532753&fmt=gif" /> </noscript>