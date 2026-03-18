document.addEventListener('DOMContentLoaded', () => {
    initNav();
    initCompareCards();
    initLiveValidation();
    initStatsPolling();
});

function initNav() {
    const toggle = document.querySelector('[data-nav-toggle]');
    const panel = document.querySelector('[data-nav-panel]');

    if (!toggle || !panel) return;

    toggle.addEventListener('click', () => {
        panel.classList.toggle('is-open');
    });
}

function initCompareCards() {
    document.querySelectorAll('[data-compare]').forEach((card) => {
        const range = card.querySelector('.compare-card__range');
        const after = card.querySelector('.compare-card__after');
        const handle = card.querySelector('.compare-card__handle');

        if (!range || !after || !handle) return;

        const update = () => {
            const value = Number(range.value);
            after.style.clipPath = `inset(0 0 0 ${value}%)`;
            handle.style.left = `${value}%`;
        };

        range.addEventListener('input', update);
        update();
    });
}

function initLiveValidation() {
    const form = document.querySelector('[data-live-validate]');
    if (!form) return;

    const errorBox = form.querySelector('[data-live-errors]');
    const fields = {
        fio: form.querySelector('[name="fio"]'),
        login: form.querySelector('[name="login"]'),
        email: form.querySelector('[name="email"]'),
        password: form.querySelector('[name="password"]'),
        password_confirmation: form.querySelector('[name="password_confirmation"]'),
        consent: form.querySelector('[name="consent"]'),
    };

    const validators = {
        fio: (value) => /^[А-Яа-яЁё]+ [А-Яа-яЁё]+ [А-Яа-яЁё]+$/.test(value) && !value.includes('  ') ? '' : 'ФИО должно состоять из трёх слов на кириллице через один пробел.',
        login: (value) => /^[A-Za-z]+$/.test(value) ? '' : 'Логин должен содержать только латинские буквы.',
        email: (value) => /\S+@\S+\.\S+/.test(value) ? '' : 'Введите корректный email.',
        password: (value) => value.length >= 6 ? '' : 'Пароль должен содержать не менее 6 символов.',
        password_confirmation: (value) => value === fields.password.value ? '' : 'Пароли должны совпадать.',
        consent: () => fields.consent.checked ? '' : 'Необходимо подтвердить согласие на обработку данных.',
    };

    const renderErrors = () => {
        const messages = [];

        Object.entries(fields).forEach(([name, field]) => {
            if (!field) return;
            const value = field.type === 'checkbox' ? field.checked : field.value.trim();
            const message = validators[name](value);

            if (field.type !== 'checkbox') {
                field.style.borderColor = message ? 'rgba(207, 79, 79, 0.7)' : '';
            }

            if (message && !messages.includes(message)) {
                messages.push(message);
            }
        });

        if (!messages.length) {
            errorBox.textContent = '';
            errorBox.classList.remove('is-visible');
            return true;
        }

        errorBox.textContent = messages[0];
        errorBox.classList.add('is-visible');
        return false;
    };

    form.addEventListener('input', renderErrors);
    form.addEventListener('change', renderErrors);
    form.addEventListener('submit', (event) => {
        if (!renderErrors()) event.preventDefault();
    });
}

function initStatsPolling() {
    const root = document.querySelector('[data-stats-root]');
    if (!root) return;

    const url = root.dataset.statsUrl;
    const elements = root.querySelectorAll('[data-stat-value]');
    const previous = {};

    elements.forEach((element) => {
        previous[element.dataset.statValue] = element.textContent.trim();
    });

    const beep = () => {
        const Context = window.AudioContext || window.webkitAudioContext;
        if (!Context) return;

        const context = new Context();
        const oscillator = context.createOscillator();
        const gain = context.createGain();

        oscillator.type = 'sine';
        oscillator.frequency.value = 880;
        gain.gain.value = 0.04;

        oscillator.connect(gain);
        gain.connect(context.destination);
        oscillator.start();
        oscillator.stop(context.currentTime + 0.12);
    };

    const refresh = async () => {
        try {
            const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            const data = await response.json();
            let changed = false;

            elements.forEach((element) => {
                const key = element.dataset.statValue;
                const nextValue = String(data[key] ?? '');

                if (previous[key] !== nextValue) {
                    element.textContent = nextValue;
                    element.classList.remove('is-updating');
                    void element.offsetWidth;
                    element.classList.add('is-updating');
                    previous[key] = nextValue;
                    changed = true;
                }
            });

            if (changed) beep();
        } catch (error) {
            console.error('Не удалось обновить счётчики', error);
        }
    };

    setInterval(refresh, 5000);
}
