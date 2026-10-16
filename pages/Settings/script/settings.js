const tabs = Array.from(document.querySelectorAll('[role="tab"]'));

function activateTab(selectedTab) {
    tabs.forEach((tab) => {
        const active = tab === selectedTab;

        tab.setAttribute('aria-selected', String(active));
        tab.tabIndex = active ? 0 : -1;

        document.getElementById(
            tab.getAttribute('aria-controls')
        ).hidden = !active;
    });
}

tabs.forEach((tab) => {
    tab.addEventListener('click', () => activateTab(tab));

    tab.addEventListener('keydown', (event) => {
        let nextIndex;

        event.preventDefault();
        activateTab(tabs[nextIndex]);
        tabs[nextIndex].focus();
    });
});

const feedback = document.getElementById('feedback');
const feedbackMessage = document.getElementById('feedback-message');
let feedbackTimeout;

function showFeedback(message) {
    clearTimeout(feedbackTimeout);
    feedbackMessage.textContent = message;
    feedback.hidden = false;

    feedbackTimeout = setTimeout(() => {
        feedback.hidden = true;
    }, 5000);
}

const password = document.getElementById('password');
const confirmation = document.getElementById('confirm-password');

function validatePasswords() {
    const matches = password.value === confirmation.value;

    confirmation.setCustomValidity(
        matches ? '' : 'Passwords must match.'
    );

    if (!matches) {
        confirmation.reportValidity();
    }

    return matches;
}

[password, confirmation].forEach((input) => {
    input.addEventListener('input', () => {
        confirmation.setCustomValidity('');
    });
});

['account-form', 'profile-form'].forEach((id) => {
    document.getElementById(id).addEventListener('submit', (event) => {
        event.preventDefault();

        if (!password.reportValidity() || !validatePasswords()) {
            return;
        }

        showFeedback('Password has been set');
    });
});

document.getElementById('preferences-form')
    .addEventListener('submit', (event) => {
        event.preventDefault();
        showFeedback('Demo only: preferences have not been saved or applied.');
    });


const avatarButton = document.getElementById('avatar-button');
const avatarInput = document.getElementById('fileToUpload');
let avatarPreviewUrl;

avatarButton.addEventListener('click', () => {
    avatarInput.click();
});

avatarInput.addEventListener('change', () => {
    const file = avatarInput.files[0];

    if (!file) return;

    if (!file.type.startsWith('image/')) {
        showFeedback('Please select an image file.');
        avatarInput.value = '';
        return;
    }

    if (avatarPreviewUrl) {
        URL.revokeObjectURL(avatarPreviewUrl);
    }

    avatarPreviewUrl = URL.createObjectURL(file);
    avatarButton.style.backgroundImage = `url("${avatarPreviewUrl}")`;
    avatarButton.classList.add('has-image');
});