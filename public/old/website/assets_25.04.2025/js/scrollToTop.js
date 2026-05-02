// Get the button
let scrollToTopBtn = document.getElementById("scrollToTop");

// When the user scrolls down 20px from the top of the document, show the button
window.onscroll = function () { scrollFunction() };
// When the user clicks on the button, scroll to the top of the document
scrollToTopBtn.addEventListener('click', topFunction);

function scrollFunction() {
    if (document.body.scrollTop > 30 || document.documentElement.scrollTop > 30) {
        scrollToTopBtn.style.display = "block";
    } else {
        scrollToTopBtn.style.display = "none";
    }
}

function topFunction() {
    window.scrollTo({ top: 0, behavior: 'smooth' }); // this changes the scrolling behavior to "smooth"
    // document.body.scrollTop = 0;
    // document.documentElement.scrollTop = 0;
}