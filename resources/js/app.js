document.querySelectorAll('[data-rail-toggle]').forEach((toggle) => {
    const rail = toggle.closest('[data-rail]');

    toggle.addEventListener('click', () => {
        const open = rail.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', String(open));
    });
});

document.querySelectorAll('[data-loading-form]').forEach((form) => {
    form.addEventListener('submit', () => {
        const submitButton = form.querySelector('button[type="submit"][data-loading-label]');

        if (!submitButton) {
            return;
        }

        form.setAttribute('aria-busy', 'true');
        submitButton.setAttribute('aria-live', 'polite');
        submitButton.disabled = true;
        submitButton.textContent = submitButton.dataset.loadingLabel;
        const targetId = form.getAttribute('aria-controls');

        if (targetId) {
            document.getElementById(targetId)?.setAttribute('aria-busy', 'true');
        }
    });
});

const clockDate = document.querySelector('[data-clock-date]');
const clockTime = document.querySelector('[data-clock-time]');

if (clockDate && clockTime) {
    const tick = () => {
        const now = new Date();

        clockDate.textContent = now.toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });
        clockTime.textContent = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        clockTime.dateTime = now.toISOString();
    };

    tick();
    setInterval(tick, 1000);
}

