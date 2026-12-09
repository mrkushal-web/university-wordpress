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


/*--------- Lead Form Popup Start ---------*/

document.addEventListener('DOMContentLoaded', function () {

    const popup = document.getElementById('lead_popup');

    if (!popup) {
        return;
    }

    const openButtons = document.querySelectorAll('[data-lead-popup="open"]');
    const closeButton = popup.querySelector('.lead_popup_close');

    let activeTrigger = null;

    openButtons.forEach(function (button) {

        button.addEventListener('click', function (event) {

            event.preventDefault();

            if (!popup.open) {

                activeTrigger = button;

                popup.showModal();

                document.body.classList.add('lead_popup_open');

            }

        });

    });

    closeButton.addEventListener('click', function () {

        popup.close();

    });

    popup.addEventListener('click', function (event) {

        if (event.target === popup) {

            const rect = popup.getBoundingClientRect();

            if (
                event.clientX < rect.left ||
                event.clientX > rect.right ||
                event.clientY < rect.top ||
                event.clientY > rect.bottom
            ) {

                popup.close();

            }

        }

    });

    popup.addEventListener('close', function () {

        document.body.classList.remove('lead_popup_open');

        if (activeTrigger) {

            activeTrigger.focus();

        }

    });

});

/*--------- Lead Form Popup End ---------*/


/*--------- Dynamic Programme Selection Start ---------*/

document.addEventListener('DOMContentLoaded', function () {

    const levelSelect = document.getElementById('level_of_interest');
    const programmeSelect = document.getElementById('programme_of_interest');

    if (!levelSelect || !programmeSelect) {
        return;
    }

    let activeRequest = null;

    levelSelect.addEventListener('change', async function () {

        const termId = this.value;
        const endpoint = programmeSelect.dataset.endpoint;

        if (activeRequest) {
            activeRequest.abort();
        }

        programmeSelect.innerHTML = '';
        programmeSelect.disabled = true;

        programmeSelect.add(new Option('Select an option', ''));

        if (!termId) {
            return;
        }

        const controller = new AbortController();

        activeRequest = controller;

        programmeSelect.options[0].text = 'Loading programmes...';

        try {

            const programs = [];
            let page = 1;
            let totalPages = 1;

            do {

                const url = new URL(endpoint);

                url.searchParams.set('program-type', termId);
                url.searchParams.set('per_page', '100');
                url.searchParams.set('page', page);
                url.searchParams.set('orderby', 'title');
                url.searchParams.set('order', 'asc');
                url.searchParams.set('_fields', 'id,title');

                const response = await fetch(url.toString(), {
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error('Unable to load programmes.');
                }

                const results = await response.json();

                programs.push(...results);

                totalPages = Number(
                    response.headers.get('X-WP-TotalPages') || 1
                );

                page++;

            } while (page <= totalPages);

            if (controller.signal.aborted) {
                return;
            }

            programmeSelect.innerHTML = '';

            if (!programs.length) {

                programmeSelect.add(
                    new Option('No programmes available', '')
                );

                return;

            }

            programmeSelect.add(
                new Option('Select an option', '')
            );

            programs.forEach(function (program) {

                const title = new DOMParser().parseFromString(
                    program.title.rendered,
                    'text/html'
                ).body.textContent;

                programmeSelect.add(
                    new Option(title, program.id)
                );

            });

            programmeSelect.disabled = false;

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            programmeSelect.innerHTML = '';

            programmeSelect.add(
                new Option('Unable to load programmes', '')
            );

            console.error(error);

        }

    });

});

/*--------- Dynamic Programme Selection End ---------*/


/*--------- Dynamic Country and City Selection Start ---------*/

document.addEventListener('DOMContentLoaded', function () {

    const countrySelect = document.getElementById('lead_country');
    const citySelect = document.getElementById('lead_city');
    const phoneInput = document.getElementById('lead_phone');

    if (!countrySelect || !citySelect || !phoneInput) {
        return;
    }

    const countryData = {

        'India': {
            code: '+91',
            cities: [
                'Mumbai',
                'Kolkata',
                'Delhi',
                'Bengaluru',
                'Chennai',
                'Hyderabad',
                'Pune',
                'Ahmedabad',
                'Jaipur',
                'Lucknow',
                'Chandigarh',
                'Other'
            ]
        },

        'United Kingdom': {
            code: '+44',
            cities: [
                'London',
                'Aberdeen',
                'Edinburgh',
                'Glasgow',
                'Manchester',
                'Birmingham',
                'Other'
            ]
        },

        'United States': {
            code: '+1',
            cities: [
                'New York',
                'Los Angeles',
                'Chicago',
                'Boston',
                'San Francisco',
                'Houston',
                'Other'
            ]
        },

        'Canada': {
            code: '+1',
            cities: [
                'Toronto',
                'Vancouver',
                'Montreal',
                'Ottawa',
                'Calgary',
                'Other'
            ]
        },

        'Australia': {
            code: '+61',
            cities: [
                'Sydney',
                'Melbourne',
                'Brisbane',
                'Perth',
                'Adelaide',
                'Other'
            ]
        },

        'United Arab Emirates': {
            code: '+971',
            cities: [
                'Dubai',
                'Abu Dhabi',
                'Sharjah',
                'Ajman',
                'Other'
            ]
        },

        'Other': {
            code: '',
            cities: ['Other']
        }

    };

    let previousCode = '';

    countrySelect.addEventListener('change', function () {

        const selectedCountry = this.value;
        const selectedData = countryData[selectedCountry];

        let phoneNumber = phoneInput.value.trim();

        if (previousCode && phoneNumber.startsWith(previousCode)) {

            phoneNumber = phoneNumber
                .substring(previousCode.length)
                .trim();

        }

        citySelect.innerHTML = '';

        citySelect.add(
            new Option('Select an option', '')
        );

        citySelect.disabled = true;

        if (!selectedData) {

            phoneInput.value = phoneNumber;
            phoneInput.placeholder = '+91';

            previousCode = '';

            return;

        }

        selectedData.cities.forEach(function (city) {

            citySelect.add(
                new Option(city, city)
            );

        });

        citySelect.disabled = false;

        phoneInput.value = (
            selectedData.code + ' ' + phoneNumber
        ).trim();

        phoneInput.placeholder = selectedData.code || '+';

        previousCode = selectedData.code;

    });

});

/*--------- Dynamic Country and City Selection End ---------*/


/*--------- Lead Form Validation and Submission Start ---------*/

document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('university_lead_form');

    if (!form) {
        return;
    }

    const submitButton = form.querySelector('.lead_submit_btn');
    const messageBox = form.querySelector('.lead_form_message');
    const programmeSelect = document.getElementById('programme_of_interest');
    const citySelect = document.getElementById('lead_city');
    const phoneInput = document.getElementById('lead_phone');

    const popup = document.getElementById('lead_popup');
    const successMessage = popup.querySelector('.lead_success_message');

    let isSubmitting = false;

    submitButton.disabled = false;


    /*--------- Reset Lead Form After Success ---------*/

    popup.addEventListener('close', function () {

        if (!successMessage.hidden) {

            form.reset();

            form.elements.level_of_interest.dispatchEvent(
                new Event('change', { bubbles: true })
            );

            form.elements.country.dispatchEvent(
                new Event('change', { bubbles: true })
            );

            phoneInput.value = '';

            messageBox.textContent = '';
            messageBox.classList.remove('success', 'error');

            successMessage.hidden = true;

            form.hidden = false;

        }

    });


    /*--------- Display Form Message ---------*/

    function showMessage(message, type) {

        messageBox.textContent = message;

        messageBox.classList.remove('success', 'error');
        messageBox.classList.add(type);

    }


    /*--------- Clear Previous Message ---------*/

    form.addEventListener('input', function () {

        messageBox.textContent = '';

        messageBox.classList.remove('success', 'error');

    });


    /*--------- Form Submission ---------*/

    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        if (isSubmitting) {
            return;
        }

        messageBox.textContent = '';


        /*--------- Required Field Validation ---------*/

        if (!form.reportValidity()) {
            return;
        }


        /*--------- Programme Validation ---------*/

        if (programmeSelect.disabled || !programmeSelect.value) {

            showMessage('Please select a valid programme.', 'error');

            return;

        }


        /*--------- City Validation ---------*/

        if (citySelect.disabled || !citySelect.value) {

            showMessage('Please select your city.', 'error');

            return;

        }


        /*--------- Name Validation ---------*/

        if (
            !form.elements.first_name.value.trim() ||
            !form.elements.last_name.value.trim()
        ) {

            showMessage('Please enter your first and last name.', 'error');

            return;

        }


        /*--------- Phone Number Validation ---------*/

        const phoneNumber = phoneInput.value
            .replace(/[\s().-]+/g, '');

        if (!/^\+[1-9][0-9]{1,14}$/.test(phoneNumber)) {

            showMessage(
                'Please enter a valid mobile number with its country code.',
                'error'
            );

            phoneInput.focus();

            return;

        }


        /*--------- AJAX Submission ---------*/

        isSubmitting = true;

        submitButton.disabled = true;
        submitButton.textContent = 'Submitting...';

        form.setAttribute('aria-busy', 'true');

        try {

            const response = await fetch(form.getAttribute('action'), {

                method: 'POST',

                body: new FormData(form),

                credentials: 'same-origin'

            });

            const result = await response.json();

            if (!response.ok || !result.success) {

                throw new Error(
                    result.data?.message ||
                    'Unable to submit the form. Please try again.'
                );

            }

            /*--------- Display Thank You Message ---------*/

            form.hidden = true;

            successMessage.hidden = false;

            messageBox.textContent = '';

            popup.scrollTop = 0;

            if (popup.open) {

                successMessage.focus();

            }

        } catch (error) {

            showMessage(
                error.message || 'Something went wrong. Please try again.',
                'error'
            );

        } finally {

            isSubmitting = false;

            submitButton.disabled = false;
            submitButton.textContent = 'Submit';

            form.removeAttribute('aria-busy');

        }

    });

});

/*--------- Lead Form Validation and Submission End ---------*/



/*--------- Lead Form Name Input Validation Start ---------*/

document.addEventListener('DOMContentLoaded', function () {

    const nameFields = document.querySelectorAll(
        '#first_name, #last_name'
    );

    nameFields.forEach(function (field) {

        field.addEventListener('input', function (event) {

            if (event.isComposing) {
                return;
            }

            this.value = this.value.replace(
                /[^\p{L}\p{M} .'\-’]/gu, ''
            );

        });

        field.addEventListener('compositionend', function () {

            this.value = this.value.replace(
                /[^\p{L}\p{M} .'\-’]/gu, ''
            );

        });

    });

});

/*--------- Lead Form Name Input Validation End ---------*/


/*--------- Lead Phone Input Validation Start ---------*/

document.addEventListener('DOMContentLoaded', function () {

    const phoneInput = document.getElementById('lead_phone');

    if (!phoneInput) {
        return;
    }

    phoneInput.addEventListener('input', function () {

        this.value = this.value
            .replace(/[^0-9+\s]/g, '')
            .replace(/(?!^)\+/g, '');

    });

});

/*--------- Lead Phone Input Validation End ---------*/