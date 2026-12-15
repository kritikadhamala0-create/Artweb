document.addEventListener('DOMContentLoaded', function () {
    // Smooth scroll for nav links
    document.querySelectorAll('a[href^="#"]').forEach(function (a) {
        a.addEventListener('click', function (e) {
            var t = document.querySelector(this.getAttribute('href'));
            if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth' }); }
        });
    });
    // Navbar shadow on scroll
    var nav = document.querySelector('.navbar');
    window.addEventListener('scroll', function () {
        nav.classList.toggle('shadow-sm', window.scrollY > 40);
    });
});
