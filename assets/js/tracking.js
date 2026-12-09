/*--------- Click Tracking Start ---------*/

(function () {

    'use strict';

    if (
        typeof universityTracking === 'undefined' ||
        !universityTracking.endpoint ||
        !universityTracking.nonce
    ) {
        return;
    }

    document.addEventListener('click', function (event) {

        if (!(event.target instanceof Element)) {
            return;
        }

        const trackedElement = event.target.closest('[data-track]');

        if (!trackedElement) {
            return;
        }

        const trackingData = trackedElement.getAttribute('data-track');

        if (!trackingData) {
            return;
        }

        let payload;

        try {

            payload = JSON.parse(trackingData);

        } catch (error) {

            return;

        }

        if (
            !payload ||
            payload.type !== 'click' ||
            !['link', 'button'].includes(payload.event)
        ) {
            return;
        }


        /*--------- Prepare Tracking Data ---------*/

        const requestData = {

            page_url: window.location.pathname,

            payload: payload

        };


        /*--------- Send Tracking Event ---------*/

        fetch(universityTracking.endpoint, {

            method: 'POST',

            credentials: 'same-origin',

            keepalive: true,

            headers: {

                'Content-Type': 'application/json',

                'X-WP-Nonce': universityTracking.nonce

            },

            body: JSON.stringify(requestData)

        }).catch(function () {

            /*
             * Tracking failures must never interrupt
             * the existing website functionality.
             */

        });

    }, true);

})();

/*--------- Click Tracking End ---------*/