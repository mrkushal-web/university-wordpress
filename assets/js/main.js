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