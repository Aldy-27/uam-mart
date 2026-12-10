import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-password-toggle');
            const input = targetId ? document.getElementById(targetId) : null;

            if (!input) {
                return;
            }

            const isCurrentlyPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isCurrentlyPassword ? 'text' : 'password');
            button.setAttribute('aria-pressed', isCurrentlyPassword ? 'true' : 'false');
            button.setAttribute(
                'aria-label',
                isCurrentlyPassword ? 'Sembunyikan password' : 'Tampilkan password',
            );

            const icon = button.querySelector('i');
            if (icon) {
                icon.className = isCurrentlyPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
            }
        });
    });

    document.querySelectorAll('form[data-prevent-double-submit]').forEach((form) => {
        form.addEventListener('submit', () => {
            const submitButton = form.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.setAttribute('disabled', 'disabled');
            }
        });
    });
});
