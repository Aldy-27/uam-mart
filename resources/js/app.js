import * as bootstrap from 'bootstrap';

window.bootstrap = bootstrap;

const formatRupiah = (amount) => {
    const rounded = Math.round(Number.isFinite(amount) ? amount : 0);
    const sign = rounded < 0 ? '-' : '';
    const formatted = Math.abs(rounded).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    return `${sign}Rp${formatted}`;
};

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

    document.querySelectorAll('form[data-product-ownership-form]').forEach((form) => {
        const radios = form.querySelectorAll('input[name="ownership_type"][type="radio"]');
        const lockedInput = form.querySelector('input[data-locked-ownership]');
        const kopmaFields = form.querySelector('[data-kopma-fields]');
        const titipanFields = form.querySelector('[data-titipan-fields]');
        const marginBox = form.querySelector('[data-titipan-margin-box]');
        const marginValue = form.querySelector('[data-titipan-margin-value]');
        const consignorSelect = form.querySelector('#consignor_id');
        const consignmentPriceInput = form.querySelector('#consignment_price');
        const sellingPriceInput = form.querySelector('#selling_price');
        const codeInput = form.querySelector('#code');

        const getOwnership = () => {
            if (lockedInput) {
                return lockedInput.value;
            }
            const checked = form.querySelector('input[name="ownership_type"]:checked');
            return checked ? checked.value : 'kopma';
        };

        const updateMarginPreview = () => {
            if (!marginValue || !consignmentPriceInput || !sellingPriceInput) {
                return;
            }
            const sell = parseFloat(sellingPriceInput.value || '0');
            const consign = parseFloat(consignmentPriceInput.value || '0');
            const margin = sell - consign;

            marginValue.textContent = formatRupiah(margin);
            marginValue.classList.toggle('text-danger', margin < 0);
            marginValue.classList.toggle('text-success', margin >= 0);
        };

        const syncOwnershipFields = () => {
            const isTitipan = getOwnership() === 'titipan';

            if (kopmaFields) {
                kopmaFields.classList.toggle('d-none', isTitipan);
            }
            if (titipanFields) {
                titipanFields.classList.toggle('d-none', !isTitipan);
            }
            if (marginBox) {
                marginBox.classList.toggle('d-none', !isTitipan);
            }
            if (consignorSelect) {
                consignorSelect.required = isTitipan;
            }
            if (consignmentPriceInput) {
                consignmentPriceInput.required = isTitipan;
            }
            if (codeInput && codeInput.placeholder.startsWith('Otomatis')) {
                codeInput.placeholder = isTitipan ? 'Otomatis (TTP-001)' : 'Otomatis (KPM-001)';
            }

            updateMarginPreview();
        };

        radios.forEach((radio) => radio.addEventListener('change', syncOwnershipFields));
        if (consignmentPriceInput) {
            consignmentPriceInput.addEventListener('input', updateMarginPreview);
        }
        if (sellingPriceInput) {
            sellingPriceInput.addEventListener('input', updateMarginPreview);
        }

        syncOwnershipFields();
    });
});
