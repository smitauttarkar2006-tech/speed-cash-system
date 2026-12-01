document.addEventListener('DOMContentLoaded', () => {
    const menuButton = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('.main-nav');

    if (menuButton && navigation) {
        menuButton.addEventListener('click', () => {
            const isOpen = navigation.classList.toggle('is-open');
            menuButton.setAttribute('aria-expanded', String(isOpen));
        });
    }

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm') || 'Continue?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    const registrationForm = document.querySelector('form[action="register.php"]');
    if (registrationForm) {
        registrationForm.addEventListener('submit', (event) => {
            const password = registrationForm.elements.password.value;
            const confirmation = registrationForm.elements.confirm_password.value;
            if (password.length < 8) {
                event.preventDefault();
                window.alert('Choose a password with at least 8 characters.');
                registrationForm.elements.password.focus();
            } else if (password !== confirmation) {
                event.preventDefault();
                window.alert('The passwords do not match.');
                registrationForm.elements.confirm_password.focus();
            }
        });
    }
});
