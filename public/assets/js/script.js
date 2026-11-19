document.addEventListener('DOMContentLoaded', function () {

    // Automatically close Bootstrap mobile navigation
    // when a navigation link is clicked.
    const navLinks = document.querySelectorAll(
        '.navbar-collapse .nav-link'
    );

    const navbarCollapse = document.querySelector(
        '.navbar-collapse'
    );

    if (navbarCollapse && window.bootstrap) {
        navLinks.forEach(function (link) {
            link.addEventListener('click', function () {
                if (
                    navbarCollapse.classList.contains('show')
                ) {
                    const collapse = bootstrap.Collapse.getOrCreateInstance(
                        navbarCollapse
                    );

                    collapse.hide();
                }
            });
        });
    }

    // Update the footer year automatically.
    const yearElement = document.querySelector('[data-current-year]');

    if (yearElement) {
        yearElement.textContent = new Date().getFullYear();
    }

});
