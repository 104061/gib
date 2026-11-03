(() => {
    const form = document.getElementById('contact-form');
    const submitButton = document.getElementById('contact-submit');
    const flightLayer = document.getElementById('contact-flight-layer');
    const status = document.getElementById('contact-status');

    if (!form || !submitButton || !flightLayer) {
        return;
    }

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    // Click -> buffer -> the bar morphs into the pigeon -> the pigeon flies off.
    // The buffer length varies between 0.3s and 1s so it feels like a real request.
    const LAUNCH_DELAY = reduceMotion.matches ? 0 : 300;
    const FLIGHT_TIME = reduceMotion.matches ? 900 : 2400;
    const RESET_PADDING = 200;

    const bufferTime = () => (reduceMotion.matches ? 350 : 300 + Math.random() * 700);

    let isSending = false;

    form.addEventListener('submit', (event) => {
        // Demo only: the message is never sent anywhere.
        event.preventDefault();

        if (isSending) {
            return;
        }

        isSending = true;

        const buffer = bufferTime();
        const resetTime = buffer + LAUNCH_DELAY + FLIGHT_TIME + RESET_PADDING;

        submitButton.classList.remove('is-reset');
        submitButton.style.setProperty('--contact-buffer-time', `${Math.round(buffer)}ms`);
        submitButton.classList.add('is-buffering');
        submitButton.setAttribute('aria-busy', 'true');

        if (status) {
            status.textContent = 'Bericht wordt verstuurd…';
        }

        window.setTimeout(() => {
            const bounds = submitButton.getBoundingClientRect();
            flightLayer.style.left = `${bounds.left + bounds.width / 2}px`;
            flightLayer.style.top = `${bounds.top + bounds.height / 2}px`;

            submitButton.classList.remove('is-buffering');
            submitButton.classList.add('is-sending');

            // Restart the CSS animations on every submit.
            flightLayer.classList.remove('is-active');
            void flightLayer.offsetWidth;
            flightLayer.classList.add('is-active');

            if (status) {
                status.textContent = 'Bericht verstuurd (demo).';
            }
        }, buffer);

        window.setTimeout(() => {
            isSending = false;
            submitButton.classList.add('is-reset');
            submitButton.classList.remove('is-buffering', 'is-sending');
            void submitButton.offsetWidth;
            submitButton.classList.remove('is-reset');
            submitButton.removeAttribute('aria-busy');
            flightLayer.classList.remove('is-active');
        }, resetTime);
    });
})();
