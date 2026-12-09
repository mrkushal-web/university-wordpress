/*--------- WordPress Interactivity API Start ---------*/
import { store, getContext, getElement, withSyncEvent } from '@wordpress/interactivity';
let activeLeadTrigger = null;
let activeProgrammeRequest = null;
let previousCountryCode = '';

/*--------- Country and City Data Start ---------*/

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
/*--------- Country and City Data End ---------*/

/*--------- Lead Form Helper Functions Start ---------*/

function resetLeadForm(context) {
    const form = document.getElementById('university_lead_form');
    const programmeSelect = document.getElementById('programme_of_interest');
    const citySelect = document.getElementById('lead_city');
    const phoneInput = document.getElementById('lead_phone');
    if (activeProgrammeRequest) {
        activeProgrammeRequest.abort();
        activeProgrammeRequest = null;
    }

    if (form) {
        form.reset();
    }

    if (programmeSelect) {
        programmeSelect.innerHTML = '';
        programmeSelect.add(
            new Option('Select an option', '')
        );
        programmeSelect.disabled = true;
    }

    if (citySelect) {
        citySelect.innerHTML = '';
        citySelect.add(
            new Option('Select an option', '')
        );
        citySelect.disabled = true;
    }

    if (phoneInput) {
        phoneInput.value = '';
        phoneInput.placeholder = '+91';
    }

    previousCountryCode = '';
    context.isSubmitting = false;
    context.isSuccess = false;
    context.formMessage = '';
    context.messageType = '';
}

function showLeadMessage(context, message, type) {
    context.formMessage = message;
    context.messageType = type;
}

/*--------- Lead Form Helper Functions End ---------*/

store('university', {
    state: {

        /*--------- Mobile Navigation State Start ---------*/
        get menuLabel() {
            return getContext().isMenuOpen
                ? 'Close navigation menu'
                : 'Open navigation menu';
        },

        /*--------- Mobile Navigation State End ---------*/

        /*--------- Hero Slider State Start ---------*/
        get isActiveSlide() {
            const context = getContext();
            return context.currentSlide === context.slideIndex;
        },

        get slideAriaHidden() {
            const context = getContext();
            return context.currentSlide === context.slideIndex
                ? null
                : 'true';
        },

        get dotAriaCurrent() {
            const context = getContext();
            return context.currentSlide === context.slideIndex
                ? 'true'
                : null;
        },

        get slideStatus() {
            const context = getContext();
            return 'Slide ' + (context.currentSlide + 1) +
                ' of ' + context.totalSlides;
        },

        /*--------- Hero Slider State End ---------*/

        /*--------- Lead Form State Start ---------*/
        get isSubmitDisabled() {
            const context = getContext();
            return !context.isFormReady || context.isSubmitting;
        },

        get submitButtonText() {
            return getContext().isSubmitting
                ? 'Submitting...'
                : 'Submit';
        },

        get formAriaBusy() {
            return getContext().isSubmitting
                ? 'true'
                : null;
        },

        get hasFormError() {
            return getContext().messageType === 'error';
        },

        get hasFormSuccess() {
            return getContext().messageType === 'success';
        }

        /*--------- Lead Form State End ---------*/
    },

    actions: {

        /*--------- Mobile Navigation Start ---------*/
        toggleMenu() {
            const context = getContext();
            context.isMenuOpen = !context.isMenuOpen;
        },

        closeMenu() {
            getContext().isMenuOpen = false;
        },

        closeMenuOnOutsideClick(event) {
            const context = getContext();
            const { ref } = getElement();
            if (!context.isMenuOpen || !ref) {
                return;
            }

            const navigation = ref.querySelector('.header_navigation');
            const menuToggle = ref.querySelector('.mobile_menu_toggle');
            if (
                navigation &&
                menuToggle &&
                !navigation.contains(event.target) &&
                !menuToggle.contains(event.target)
            ) {
                context.isMenuOpen = false;
            }
        },

        closeMenuOnEscape(event) {
            const context = getContext();
            const { ref } = getElement();
            if (event.key === 'Escape' && context.isMenuOpen) {
                context.isMenuOpen = false;
                ref?.querySelector('.mobile_menu_toggle')?.focus();
            }
        },

        closeMenuOnResize() {
            if (window.innerWidth > 991) {
                getContext().isMenuOpen = false;
            }
        },

        closeMenuOnLinkClick(event) {
            if (event.target.closest('a')) {
                getContext().isMenuOpen = false;
            }
        },

        /*--------- Mobile Navigation End ---------*/

        /*--------- Hero Slider Actions Start ---------*/
        previousSlide() {
            const context = getContext();
            context.currentSlide = (
                context.currentSlide - 1 + context.totalSlides
            ) % context.totalSlides;
        },

        nextSlide() {
            const context = getContext();
            context.currentSlide = (
                context.currentSlide + 1
            ) % context.totalSlides;
        },

        selectSlide() {
            const context = getContext();
            context.currentSlide = context.slideIndex;
        },

        handleSliderKeyboard: withSyncEvent(function (event) {
            const context = getContext();
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                context.currentSlide = (
                    context.currentSlide - 1 + context.totalSlides
                ) % context.totalSlides;
            }

            if (event.key === 'ArrowRight') {
                event.preventDefault();
                context.currentSlide = (
                    context.currentSlide + 1
                ) % context.totalSlides;
            }
        }),
        /*--------- Hero Slider Actions End ---------*/

        /*--------- Lead Form Popup Actions Start ---------*/
        openLeadPopup: withSyncEvent(function (event) {
            event.preventDefault();
            const popup = document.getElementById('lead_popup');
            if (!popup || popup.open) {
                return;
            }

            const { ref } = getElement();
            activeLeadTrigger = ref;
            popup.showModal();
            document.body.classList.add('lead_popup_open');
            getContext().isMenuOpen = false;
        }),
        closeLeadPopup() {
            const context = getContext();
            if (context.isSubmitting) {
                return;
            }

            const popup = document.getElementById('lead_popup');
            if (popup && popup.open) {
                popup.close();
            }
        },

        closeLeadPopupOnBackdrop(event) {
            const context = getContext();
            const { ref } = getElement();
            if (
                context.isSubmitting ||
                !ref ||
                event.target !== ref
            ) {
                return;
            }

            const rect = ref.getBoundingClientRect();
            if (
                event.clientX < rect.left ||
                event.clientX > rect.right ||
                event.clientY < rect.top ||
                event.clientY > rect.bottom
            ) {
                ref.close();
            }
        },

        preventPopupCancel: withSyncEvent(function (event) {
            if (getContext().isSubmitting) {
                event.preventDefault();
            }
        }),
        handleLeadPopupClose() {
            const context = getContext();
            document.body.classList.remove('lead_popup_open');
            if (context.isSuccess) {
                resetLeadForm(context);
            }

            if (activeLeadTrigger) {
                if (activeLeadTrigger.getClientRects().length) {
                    activeLeadTrigger.focus();
                } else {
                    document.querySelector('.mobile_menu_toggle')?.focus();
                }

                activeLeadTrigger = null;
            }
        },

        /*--------- Lead Form Popup Actions End ---------*/

        /*--------- Dynamic Programme Selection Start ---------*/
        *loadProgrammes(event) {
            const termId = event.target.value;
            const programmeSelect = document.getElementById(
                'programme_of_interest'
            );
            if (!programmeSelect) {
                return;
            }

            const endpoint = programmeSelect.dataset.endpoint;
            if (activeProgrammeRequest) {
                activeProgrammeRequest.abort();
                activeProgrammeRequest = null;
            }

            programmeSelect.innerHTML = '';
            programmeSelect.disabled = true;
            programmeSelect.add(
                new Option('Select an option', '')
            );
            if (!termId) {
                return;
            }

            const controller = new AbortController();
            activeProgrammeRequest = controller;
            const timeout = window.setTimeout(() => controller.abort(), 15000);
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
                    const response = yield fetch(url.toString(), {
                        signal: controller.signal
                    });

                    if (!response.ok) {
                        throw new Error('Unable to load programmes.');
                    }

                    const results = yield response.json();
                    programs.push(...results);
                    totalPages = Number(
                        response.headers.get('X-WP-TotalPages') || 1
                    );
                    page++;
                } while (page <= totalPages);
                if (activeProgrammeRequest !== controller) {
                    return;
                }
                if (controller.signal.aborted) {
                    throw new Error('Programme request timed out.');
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
                if (
                    activeProgrammeRequest !== controller
                ) {
                    return;
                }

                programmeSelect.innerHTML = '';
                programmeSelect.add(
                    new Option('Unable to load programmes', '')
                );
                showLeadMessage(getContext(), 'Unable to load programmes. Please select the level again.', 'error');
            } finally {
                window.clearTimeout(timeout);
                if (activeProgrammeRequest === controller) {
                    activeProgrammeRequest = null;
                }
            }
        },

        /*--------- Dynamic Programme Selection End ---------*/

        /*--------- Dynamic Country and City Selection Start ---------*/
        updateCountryFields(event) {
            const selectedCountry = event.target.value;
            const citySelect = document.getElementById('lead_city');
            const phoneInput = document.getElementById('lead_phone');
            if (!citySelect || !phoneInput) {
                return;
            }

            const selectedData = countryData[selectedCountry];
            let phoneNumber = phoneInput.value.trim();
            if (
                previousCountryCode &&
                phoneNumber.startsWith(previousCountryCode)
            ) {
                phoneNumber = phoneNumber
                    .substring(previousCountryCode.length)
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
                previousCountryCode = '';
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
            previousCountryCode = selectedData.code;
        },

        /*--------- Dynamic Country and City Selection End ---------*/

        /*--------- Lead Form Input Validation Start ---------*/
        sanitizeNameInput: withSyncEvent(function (event) {
            if (event.isComposing) {
                return;
            }

            event.target.value = event.target.value.replace(
                /[^\p{L}\p{M} .'\-’]/gu, ''
            );
        }),
        sanitizePhoneInput: withSyncEvent(function (event) {
            event.target.value = event.target.value
                .replace(/[^0-9+\s]/g, '')
                .replace(/(?!^)\+/g, '');
        }),
        clearFormMessage() {
            const context = getContext();
            if (!context.isSubmitting) {
                context.formMessage = '';
                context.messageType = '';
            }
        },

        /*--------- Lead Form Input Validation End ---------*/

        /*--------- Lead Form Submission Start ---------*/
        submitLeadForm: withSyncEvent(function* (event) {
            event.preventDefault();
            const context = getContext();
            const { ref: form } = getElement();
            if (
                !form ||
                !context.isFormReady ||
                context.isSubmitting ||
                context.isSuccess
            ) {
                return;
            }

            const programmeSelect = document.getElementById(
                'programme_of_interest'
            );
            const citySelect = document.getElementById('lead_city');
            const phoneInput = document.getElementById('lead_phone');
            context.formMessage = '';
            context.messageType = '';
            /*--------- Required Field Validation ---------*/
            if (!form.reportValidity()) {
                return;
            }

            /*--------- Programme Validation ---------*/
            if (
                !programmeSelect ||
                programmeSelect.disabled ||
                !programmeSelect.value
            ) {
                showLeadMessage(
                    context,
                    'Please select a valid programme.',
                    'error'
                );
                return;
            }

            /*--------- City Validation ---------*/
            if (
                !citySelect ||
                citySelect.disabled ||
                !citySelect.value
            ) {
                showLeadMessage(
                    context,
                    'Please select your city.',
                    'error'
                );
                return;
            }

            /*--------- Name Validation ---------*/
            if (
                !form.elements.first_name.value.trim() ||
                !form.elements.last_name.value.trim()
            ) {
                showLeadMessage(
                    context,
                    'Please enter your first and last name.',
                    'error'
                );
                return;
            }

            /*--------- Phone Number Validation ---------*/
            const phoneNumber = phoneInput.value
                .replace(/[\s().-]+/g, '');
            if (!/^\+[1-9][0-9]{1,14}$/.test(phoneNumber)) {
                showLeadMessage(
                    context,
                    'Please enter a valid mobile number with its country code.',
                    'error'
                );
                phoneInput.focus();
                return;
            }

            /*--------- AJAX Submission ---------*/
            const formData = new FormData(form);
            const controller = new AbortController();
            const timeout = window.setTimeout(function () {
                controller.abort();
            }, 30000);
            context.isSubmitting = true;
            try {
                const response = yield fetch(
                    form.getAttribute('action'),
                    {
                        method: 'POST',
                        body: formData,
                        credentials: 'same-origin',
                        signal: controller.signal
                    }
                );
                const result = yield response.json().catch(error => {
                    if (controller.signal.aborted) throw error;
                    return null;
                });
                if (!response.ok || !result?.success) {
                    throw new Error(
                        result?.data?.message ||
                        'Unable to submit the form. Please try again.'
                    );
                }

                /*--------- Display Thank You Message ---------*/
                context.formMessage = '';
                context.messageType = '';
                context.isSuccess = true;
            } catch (error) {
                showLeadMessage(
                    context,
                    error.name === 'AbortError'
                        ? 'The request timed out. Please try again.'
                        : (
                            error.message === 'Failed to fetch'
                            ? 'Unable to connect. Please try again.'
                            : (error.message || 'Something went wrong. Please try again.')
                        ),
                    'error'
                );
            } finally {
                window.clearTimeout(timeout);
                context.isSubmitting = false;
            }
        })
        /*--------- Lead Form Submission End ---------*/
    },

    callbacks: {

        /*--------- Hero Slider Initialization Start ---------*/
        initSlider() {
            const context = getContext();
            context.isSliderReady = true;
        },

        /*--------- Hero Slider Initialization End ---------*/

        /*--------- Lead Form Initialization Start ---------*/
        initLeadForm() {
            getContext().isFormReady = true;
        },

        focusLeadSuccess() {
            const context = getContext();
            const { ref } = getElement();
            if (!context.isSuccess || !ref) {
                return;
            }

            window.requestAnimationFrame(function () {
                const popup = document.getElementById('lead_popup');
                if (popup && popup.open && !ref.hidden) {
                    popup.scrollTop = 0;
                    ref.focus();
                }
            });
        }

        /*--------- Lead Form Initialization End ---------*/
    }
});

/*--------- WordPress Interactivity API End ---------*/
/*--------- Programme Listing Filter Start ---------*/
let listingRequest = null;

function* changeListing(context, key, pushHistory) {
    if (!Object.prototype.hasOwnProperty.call(context.filters, key)) return;
    if (listingRequest) listingRequest.abort();
    if (key === context.selectedFilter) {
        listingRequest = null;
        context.loading = false;
        context.error = '';
        return;
    }
    const controller = new AbortController();
    listingRequest = controller;
    context.loading = true;
    context.error = '';
    const timeout = window.setTimeout(() => controller.abort(), 15000);
    try {
        const url = new URL(context.endpoint);
        url.searchParams.set('filter', key);
        const response = yield fetch(url, { signal: controller.signal, credentials: 'same-origin' });
        if (!response.ok) throw new Error('Unable to load programmes.');
        const result = yield response.json();
        if (listingRequest !== controller) return;
        if (controller.signal.aborted) throw new Error('Request timed out.');
        const container = document.getElementById('university_programme_results');
        if (!container || typeof result.html !== 'string' || !Number.isInteger(result.count)) throw new Error('Invalid response.');
        if (pushHistory) window.history.pushState(null, '', context.filters[key].url);
        container.innerHTML = result.html;
        context.selectedFilter = key;
        context.count = result.count;
        document.title = (key === 'all' ? 'Our Programmes' : context.filters[key].label + ' Programmes') + ' – ' + context.siteName;
    } catch (error) {
        if (listingRequest !== controller) return;
        if (!pushHistory) { window.location.reload(); return; }
        context.error = 'Unable to load programmes. Please select the filter again.';
    } finally {
        window.clearTimeout(timeout);
        if (listingRequest === controller) {
            listingRequest = null;
            context.loading = false;
        }
    }
}

store('university-programmes', {
    state: {
        get isAll() { return getContext().selectedFilter === 'all'; },
        get heading() {
            const c = getContext();
            return c.selectedFilter === 'all' ? 'Our Programmes' : c.filters[c.selectedFilter].label + ' Programmes';
        },
        get breadcrumb() {
            const c = getContext();
            return c.selectedFilter === 'all' ? 'Programmes' : c.filters[c.selectedFilter].label;
        },
        get isSelected() { const c = getContext(); return c.selectedFilter === c.filterKey; },
        get filterCurrent() { const c = getContext(); return c.selectedFilter === c.filterKey ? 'page' : null; },
        get busy() { return getContext().loading ? 'true' : 'false'; },
        get status() {
            const c = getContext();
            return c.loading ? 'Loading programmes...' : c.error || (c.count + (c.count === 1 ? ' programme found.' : ' programmes found.'));
        }
    },
    actions: {
        selectFilter: withSyncEvent(function* (event) {
            if (event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            const c = getContext();
            yield* changeListing(c, c.filterKey, true);
        }),
        *restoreFilter() {
            const c = getContext();
            const normalize = url => new URL(url, window.location.href).pathname.replace(/\/+$/, '');
            const key = Object.keys(c.filters).find(key => normalize(c.filters[key].url) === normalize(window.location.href));
            if (!key) { window.location.reload(); return; }
            yield* changeListing(c, key, false);
        }
    }
});
/*--------- Programme Listing Filter End ---------*/
