(function() {
    'use strict';

    // ─── Ціни калькулятора, грн/міс ────────────────────────
    const BASE_PRICE = {
        min: 5000,
        std: 10000,
        max: 15000
    };
    const VAT_SURCHARGE = {
        min: 2000,
        std: 3000,
        max: 5000
    };
    const TOO_SURCHARGE            = 1500; // ТОВ у мінімальному пакеті
    const HR_FIRST_EMPLOYEE_PRICE  = 800;
    const HR_NEXT_EMPLOYEE_PRICE   = 400;
    const PRRO_PRICE               = 300;
    const MILITARY_PRICE           = 500;
    const LAND_TAX_PRICE           = 700;
    const PRICE_ROUND_STEP         = 100;

    // ─── Форма заявки ──────────────────────────────────────
    const SUCCESS_LOCK_MS          = 60000; // блокування кнопки після успішної заявки

    // ─── 1. Mobile menu ────────────────────────────────────
    // КРИТИЧНО: function declaration перед listener'ами (hoisting),
    // інакше ReferenceError зупинить весь JS і `.reveal` ніколи не покаже контент.
    const burgerBtn   = document.getElementById('burgerBtn');
    const mobileMenu  = document.getElementById('mobileMenu');
    const mobileClose = document.getElementById('mobileClose');

    function closeMobile() {
        if (!mobileMenu) return;
        mobileMenu.classList.remove('open');
        mobileMenu.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }
    window.closeMobile = closeMobile;

    function openMobile() {
        if (!mobileMenu) return;
        mobileMenu.classList.add('open');
        mobileMenu.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    burgerBtn?.addEventListener('click', openMobile);
    mobileClose?.addEventListener('click', closeMobile);

    // Esc — закрити меню
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeMobile();
    });

    // ─── 2. Smooth scroll з offset для fixed nav ───────────
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', (e) => {
            const href = a.getAttribute('href');
            if (!href || href === '#' || href.length < 2) return;
            const target = document.querySelector(href);
            if (!target) return;
            e.preventDefault();
            const top = target.getBoundingClientRect().top + window.pageYOffset - 80;
            window.scrollTo({ top, behavior: 'smooth' });
        });
    });

    // ─── 3. Scroll Reveal ──────────────────────────────────
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.05, rootMargin: '0px 0px -20px 0px' });

        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    } else {
        document.querySelectorAll('.reveal').forEach(el => el.classList.add('visible'));
    }
    // Страхувальний таймер — якщо щось пішло не так, через 3 сек все одно покажемо контент
    setTimeout(() => {
        document.querySelectorAll('.reveal:not(.visible)').forEach(el => {
            el.classList.add('visible');
        });
    }, 3000);

    // ─── 4. Калькулятор ───────────────────────────────────
    const PACKAGES = {
        min: {
            name: 'Пакет Мінімальний',
            base: BASE_PRICE.min,
            desc: 'Для невеликого ФОП на старті',
            includes: [
                'Ведення обліку до 10 операцій/міс',
                'Усі звіти у податкову',
                'Кадровий облік до 2 співробітників',
                'Консультації в робочий час'
            ]
        },
        std: {
            name: 'Пакет Стандарт',
            base: BASE_PRICE.std,
            desc: 'Для бізнесу, що активно розвивається',
            includes: [
                'Ведення обліку до 30 операцій/міс',
                'Уся звітність до податкової',
                'Кадровий облік до 5 співробітників',
                'Консультації без обмежень'
            ]
        },
        max: {
            name: 'Пакет Максимальний',
            base: BASE_PRICE.max,
            desc: 'Для бізнесу з активним документообігом',
            includes: [
                'Повний бухгалтерський облік',
                'Будь-яка складність звітності',
                'Військовий, рентний, екологічний податок',
                'Управлінський облік + персональний менеджер'
            ]
        }
    };

    // Без блоку калькулятора на сторінці розрахунок не виконується
    const hasCalculator = document.getElementById('calculator') !== null;

    function updateCalc() {
        if (!hasCalculator) return;

        const business = document.querySelector('input[name="business"]:checked')?.value || 'fop';
        const tax      = document.querySelector('input[name="tax"]:checked')?.value || 'single';
        const ops      = document.querySelector('input[name="ops"]:checked')?.value || '10';
        const emp      = parseInt(document.querySelector('input[name="emp"]:checked')?.value || '0', 10);
        const hr       = document.querySelector('input[name="hr"]')?.checked || false;
        const prro     = document.querySelector('input[name="prro"]')?.checked || false;
        const military = document.querySelector('input[name="military"]')?.checked || false;
        const land     = document.querySelector('input[name="land"]')?.checked || false;

        // Вибір пакету
        let pkgKey;
        if (ops === 'more' || emp > 5)                    pkgKey = 'max';
        else if (ops === '30' || emp > 2 || business === 'too') pkgKey = 'std';
        else                                              pkgKey = 'min';

        const pkg = PACKAGES[pkgKey];
        let price = pkg.base;

        // Модифікатори
        if (tax === 'vat') price += VAT_SURCHARGE[pkgKey];
        if (business === 'too' && pkgKey === 'min') price += TOO_SURCHARGE;
        if (hr && emp > 0)  price += HR_FIRST_EMPLOYEE_PRICE + (emp - 1) * HR_NEXT_EMPLOYEE_PRICE;
        if (prro)           price += PRRO_PRICE;
        if (military)       price += MILITARY_PRICE;
        if (land)           price += LAND_TAX_PRICE;

        // Округлення вгору
        price = Math.ceil(price / PRICE_ROUND_STEP) * PRICE_ROUND_STEP;

        // Оновлення UI
        document.getElementById('calcPackageName').textContent = pkg.name;
        document.getElementById('calcPackageDesc').textContent = pkg.desc;
        document.getElementById('calcPrice').textContent       = price.toLocaleString('uk-UA');
        document.getElementById('calcIncludes').innerHTML      =
            pkg.includes.map(i => `<li>${i}</li>`).join('');

        // Зберігаємо у hidden поле форми
        const fPackage = document.getElementById('fPackage');
        if (fPackage) {
            const extras = [];
            if (hr)       extras.push('кадри');
            if (prro)     extras.push('ПРРО');
            if (military) extras.push('військовий');
            if (land)     extras.push('земля');
            fPackage.value = `${pkg.name} ~${price} грн (${business.toUpperCase()}, ${tax === 'vat' ? 'ПДВ' : 'ЄП'}, ${ops === 'more' ? '>30' : ops} оп., ${emp} прац.${extras.length ? ', +' + extras.join('/') : ''})`;
        }
    }

    document.querySelectorAll('.calc-section input').forEach(el => {
        el.addEventListener('change', updateCalc);
    });
    updateCalc();

    // CTA з калькулятора → скрол до форми
    document.getElementById('calcCta')?.addEventListener('click', () => {
        const form = document.getElementById('form');
        if (!form) return;
        const top = form.getBoundingClientRect().top + window.pageYOffset - 80;
        window.scrollTo({ top, behavior: 'smooth' });
        setTimeout(() => document.getElementById('fName')?.focus(), 600);
    });

    // ─── 5. Form submit ───────────────────────────────────
    const form       = document.getElementById('form');
    const submitBtn  = document.getElementById('submitBtn');
    const formStatus = document.getElementById('formStatus');

    form?.addEventListener('submit', async (e) => {
        e.preventDefault();

        const data = {
            name:     form.name.value.trim(),
            phone:    form.phone.value.trim(),
            service:  form.service.value,
            message:  form.message.value.trim(),
            package:  form.package.value,
            website:  form.website.value,           // honeypot
            formToken: form.formToken.value,        // антиспам-мітка часу показу форми
            page_url: window.location.href,
            source:   'lev.1krok.link'
        };

        if (!data.name) {
            formStatus.textContent = 'Будь ласка, вкажіть ім\'я';
            formStatus.className   = 'form-status form-status-error';
            return;
        }
        const phoneDigits = data.phone.replace(/\D/g, '');
        if (phoneDigits.length < 7) {
            formStatus.textContent = 'Будь ласка, вкажіть коректний номер телефону';
            formStatus.className   = 'form-status form-status-error';
            return;
        }

        submitBtn.disabled    = true;
        submitBtn.textContent = 'Надсилаємо...';
        formStatus.textContent = '';
        formStatus.className   = 'form-status';

        try {
            const resp = await fetch('/accounting/create-consulting', {
                method:  'POST',
                headers: { 'Content-Type': 'application/json' },
                body:    JSON.stringify(data)
            });
            const result = await resp.json();

            if (result.success) {
                window.dataLayer = window.dataLayer || [];
                window.dataLayer.push({
                    event:          'generate_lead',
                    event_category: 'form',
                    event_label:    'landing_form_submit'
                });
                form.reset();
                updateCalc();
                // Кнопка лишається заблокованою, щоб заявку не надіслали повторно
                submitBtn.textContent = 'Дякуємо. Заявку прийнято, ми скоро зателефонуємо.';
                submitBtn.classList.add('btn-sent');
                setTimeout(() => {
                    submitBtn.classList.remove('btn-sent');
                    submitBtn.disabled    = false;
                    submitBtn.textContent = 'Залишити заявку';
                }, SUCCESS_LOCK_MS);
            } else {
                throw new Error(result.message || 'Помилка');
            }
        } catch (err) {
            formStatus.textContent = 'Сталася помилка. Будь ласка, зателефонуйте: +38 (098) 607-33-04';
            formStatus.className   = 'form-status form-status-error';
            submitBtn.disabled     = false;
            submitBtn.textContent  = 'Залишити заявку';
        }
    });

    // ─── 6. Телефонна маска ───────────────────────────────
    const phoneInput = document.getElementById('fPhone');
    phoneInput?.addEventListener('input', (e) => {
        let v = e.target.value.replace(/\D/g, '');
        if (v.startsWith('380')) v = v.slice(3);
        if (v.startsWith('0'))   v = v.slice(1);
        v = v.slice(0, 9);
        let out = '+38 (0';
        if (v.length > 0) out += v.slice(0, 2);
        if (v.length > 2) out += ') ' + v.slice(2, 5);
        if (v.length > 5) out += '-' + v.slice(5, 7);
        if (v.length > 7) out += '-' + v.slice(7, 9);
        e.target.value = out;
    });

    // ─── 7. Footer year ───────────────────────────────────
    const yEl = document.getElementById('footerYear');
    if (yEl) yEl.textContent = new Date().getFullYear();
})();
