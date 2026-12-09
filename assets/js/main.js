/*--------- Mobile Menu Start ---------*/

document.addEventListener('DOMContentLoaded', function () {

    const menuToggle = document.querySelector('.mobile_menu_toggle');
    const navigation = document.querySelector('.header_navigation');

    if (!menuToggle || !navigation) {
        return;
    }

    function closeMenu() {

        menuToggle.classList.remove('active');
        navigation.classList.remove('active');

        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.setAttribute('aria-label', 'Open navigation menu');

    }

    menuToggle.addEventListener('click', function () {

        const isOpen = navigation.classList.toggle('active');

        menuToggle.classList.toggle('active', isOpen);

        menuToggle.setAttribute('aria-expanded', String(isOpen));

        menuToggle.setAttribute(
            'aria-label',
            isOpen ? 'Close navigation menu' : 'Open navigation menu'
        );

    });

    document.addEventListener('click', function (event) {

        if (!navigation.contains(event.target) &&
            !menuToggle.contains(event.target)) {

            closeMenu();

        }

    });

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape' &&
            navigation.classList.contains('active')) {

            closeMenu();
            menuToggle.focus();

        }

    });

    window.addEventListener('resize', function () {

        if (window.innerWidth > 991) {

            closeMenu();

        }

    });

    navigation.querySelectorAll('a').forEach(function (link) {

        link.addEventListener('click', closeMenu);

    });

});

/*--------- Mobile Menu End ---------*/


/*--------- Hero Slider Start ---------*/

document.addEventListener('DOMContentLoaded', function () {

    const slider = document.querySelector('.hero_slider');

    if (!slider) {
        return;
    }

    const slides = slider.querySelectorAll('.hero_slide');
    const dots = slider.querySelectorAll('.hero_dot');
    const prevButton = slider.querySelector('.hero_prev');
    const nextButton = slider.querySelector('.hero_next');
    const pagination = slider.querySelector('.hero_pagination');
    const status = slider.querySelector('.hero_status');

    let currentSlide = 0;

    if (slides.length < 2) {
        return;
    }

    prevButton.hidden = false;
    nextButton.hidden = false;
    pagination.hidden = false;

    function showSlide(index) {

        currentSlide = (index + slides.length) % slides.length;

        slides.forEach(function (slide, i) {

            slide.classList.toggle('active', i === currentSlide);

            if (i === currentSlide) {
                slide.removeAttribute('aria-hidden');
            } else {
                slide.setAttribute('aria-hidden', 'true');
            }

        });

        dots.forEach(function (dot, i) {

            dot.classList.toggle('active', i === currentSlide);

            if (i === currentSlide) {
                dot.setAttribute('aria-current', 'true');
            } else {
                dot.removeAttribute('aria-current');
            }

        });

        status.textContent = 'Slide ' + (currentSlide + 1) +
                             ' of ' + slides.length;

    }

    prevButton.addEventListener('click', function () {

        showSlide(currentSlide - 1);

    });

    nextButton.addEventListener('click', function () {

        showSlide(currentSlide + 1);

    });

    dots.forEach(function (dot, index) {

        dot.addEventListener('click', function () {

            showSlide(index);

        });

    });

    slider.addEventListener('keydown', function (event) {

        if (event.key === 'ArrowLeft') {

            event.preventDefault();
            showSlide(currentSlide - 1);

        }

        if (event.key === 'ArrowRight') {

            event.preventDefault();
            showSlide(currentSlide + 1);

        }

    });

    showSlide(0);

});

/*--------- Hero Slider End ---------*/