
(() => {
    const form = document.getElementById('contact-form');
    const submitButton = document.getElementById('contact-submit');
    const flightLayer = document.getElementById('contact-flight-layer');
    const status = document.getElementById('contact-status');

    if (!form || !submitButton || !flightLayer) {
        return;
    }

    const reduceMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    const LAUNCH_DELAY = reduceMotion.matches ? 0 : 300;
    const FLIGHT_TIME = reduceMotion.matches ? 900 : 2400;

    const bufferTime = () => (
        reduceMotion.matches ? 350 : 300 + Math.random() * 700
    );

    let isSending = false;

    form.addEventListener('submit', (event) => {

        // Do not prevent the normal form submission permanently.
        if (isSending) {
            event.preventDefault();
            return;
        }

        // Allow native browser validation to run.
        if (!form.checkValidity()) {
            return;
        }

        // Prevent immediate navigation while the pigeon flies.
        event.preventDefault();

        isSending = true;

        const buffer = bufferTime();
        const resetTime = buffer + LAUNCH_DELAY + FLIGHT_TIME + 200;

        submitButton.classList.remove('is-reset');
        submitButton.style.setProperty(
            '--contact-buffer-time',
            `${Math.round(buffer)}ms`
        );

        submitButton.classList.add('is-buffering');
        submitButton.setAttribute('aria-busy', 'true');

        if (status) {
            status.textContent = 'Bericht wordt verstuurd…';
        }

        window.setTimeout(() => {

            const bounds = submitButton.getBoundingClientRect();

            flightLayer.style.left =
                `${bounds.left + bounds.width / 2}px`;

            flightLayer.style.top =
                `${bounds.top + bounds.height / 2}px`;

            submitButton.classList.remove('is-buffering');
            submitButton.classList.add('is-sending');

            flightLayer.classList.remove('is-active');

            void flightLayer.offsetWidth;

            flightLayer.classList.add('is-active');

        }, buffer);

        // Submit the form after the animation finishes.
        window.setTimeout(() => {

            if (status) {
                status.textContent = 'Bericht wordt verzonden…';
            }

            // Use the native browser submission.
            HTMLFormElement.prototype.submit.call(form);

        }, resetTime);

    });

})();
