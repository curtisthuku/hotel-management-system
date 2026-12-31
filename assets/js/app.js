'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.menu-toggle');
    const navigation = document.querySelector('.main-nav');

    if (toggle && navigation) {
        toggle.addEventListener('click', () => {
            const isOpen = navigation.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(isOpen));
            toggle.textContent = isOpen ? '×' : '☰';
        });
    }

    // Keep the check-out date at least one day after check-in on search forms.
    document.querySelectorAll('form').forEach((form) => {
        const checkIn = form.querySelector('input[name="check_in"]');
        const checkOut = form.querySelector('input[name="check_out"]');
        if (!checkIn || !checkOut) return;

        const updateCheckoutMinimum = () => {
            if (!checkIn.value) return;
            const date = new Date(`${checkIn.value}T00:00:00`);
            date.setDate(date.getDate() + 1);
            const minDate = date.toISOString().slice(0, 10);
            checkOut.min = minDate;
            if (checkOut.value && checkOut.value < minDate) checkOut.value = minDate;
        };

        checkIn.addEventListener('change', updateCheckoutMinimum);
        updateCheckoutMinimum();
    });
});
