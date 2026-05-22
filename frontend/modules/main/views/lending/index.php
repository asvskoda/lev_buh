<?php

use yii\helpers\Url;
use yii\web\View;
use frontend\modules\main\assets\LendingAsset;

$this->title = 'Бухгалтерська агенція ЛЕВ — супровід ФОП і ТОВ без хаосу і штрафів';
$this->registerMetaTag([
    'name' => 'description',
    'content' => 'Повний бухгалтерський, податковий і кадровий супровід для ФОП та ТОВ. 16+ років досвіду, ПДВ, ПРРО, кадри. Безкоштовна консультація 30 хвилин.',
]);
$this->registerMetaTag([
    'name' => 'keywords',
    'content' => 'бухгалтерські послуги, бухгалтер ФОП, бухгалтер ТОВ, супровід ПДВ, податкова звітність, кадровий облік, бухгалтерська агенція Харків, Пісочин',
]);
$this->registerMetaTag(['property' => 'og:type', 'content' => 'website']);
$this->registerMetaTag(['property' => 'og:title', 'content' => 'Бухгалтерська агенція ЛЕВ — Наш супровід, Ваш спокій']);
$this->registerMetaTag(['property' => 'og:description', 'content' => 'Повний бухгалтерський супровід для ФОП і ТОВ. 16+ років досвіду. Безкоштовна консультація 30 хв.']);
$this->registerMetaTag(['property' => 'og:url', 'content' => Url::canonical()]);
$this->registerMetaTag(['property' => 'og:locale', 'content' => 'uk_UA']);
$this->registerMetaTag(['property' => 'og:site_name', 'content' => 'Бухгалтерська агенція ЛЕВ']);
$this->registerMetaTag(['name' => 'twitter:card', 'content' => 'summary_large_image']);
$this->registerMetaTag(['name' => 'twitter:title', 'content' => 'Бухгалтерська агенція ЛЕВ']);
$this->registerMetaTag(['name' => 'twitter:description', 'content' => 'Повний бухгалтерський супровід для ФОП і ТОВ. 16+ років досвіду.']);
$this->registerJs(
    json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'AccountingService',
        'name' => 'Бухгалтерська агенція ЛЕВ',
        'description' => 'Бухгалтерський, податковий і кадровий супровід для ФОП та ТОВ в Україні',
        'url' => Url::canonical(),
        'telephone' => '+380986073304',
        'email' => 'lev.buh.agency@gmail.com',
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'смт Пісочин',
            'addressRegion' => 'Харківська область',
            'streetAddress' => 'вул. Дачна 39',
            'addressCountry' => 'UA',
        ],
        'openingHoursSpecification' => [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
            'opens' => '09:00',
            'closes' => '18:00',
        ],
        'priceRange' => '₴₴',
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => '5.0',
            'reviewCount' => '13',
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
    View::POS_HEAD,
    'schema-org-accounting-service',
    ['type' => 'application/ld+json']
);

$lendingAsset = LendingAsset::register($this);
?>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PVJFG8MR"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<!-- ─────────────── 1. NAV ─────────────── -->
<nav class="nav nav-site" aria-label="Головна навігація">
    <div class="container nav-wrap">
        <a href="/" class="nav-logo nav-logo-site" aria-label="ЛЕВ — на головну">
            <img class="nav-logo-img" src="<?= $lendingAsset->baseUrl ?>/images/icon-round.webp" alt="ЛЕВ">
            <span class="nav-logo-text">
                <strong>ЛЕВ</strong>
                <span>Бухгалтерська агенція</span>
            </span>
        </a>

        <ul class="nav-menu">
            <li><a href="/">Головна</a></li>
            <li><a href="#services">Послуги</a></li>
            <li><a href="#calculator">Калькулятор</a></li>
            <li><a href="#process">Процес</a></li>
            <li><a href="#contact">Контакти</a></li>
        </ul>

        <div class="nav-right">
            <a href="tel:+380986073304" class="nav-phone" aria-label="Зателефонувати">
                <span class="nav-phone-num">+38 (098) 607-33-04</span>
                <span class="nav-phone-hours">Пн-Пт 9:00-18:00</span>
            </a>
            <a href="#contact" class="btn btn-primary nav-cta">Безкоштовна консультація</a>
            <button class="burger" id="burgerBtn" aria-label="Відкрити меню" aria-controls="mobileMenu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </div>
</nav>

<!-- ─────────────── 2. MOBILE MENU ─────────────── -->
<div class="mobile-menu" id="mobileMenu" aria-hidden="true">
    <div class="mobile-menu-head">
        <a href="/" class="nav-logo nav-logo-site" onclick="closeMobile()" aria-label="ЛЕВ — на головну">
            <img class="nav-logo-img" src="<?= $lendingAsset->baseUrl ?>/images/icon-round.webp" alt="ЛЕВ">
            <span class="nav-logo-text">
                <strong>ЛЕВ</strong>
                <span>Бухгалтерська агенція</span>
            </span>
        </a>
        <button class="mobile-close" id="mobileClose" aria-label="Закрити меню">×</button>
    </div>
    <ul class="mobile-list">
        <li><a href="#services" onclick="closeMobile()">Послуги</a></li>
        <li><a href="#calculator" onclick="closeMobile()">Калькулятор</a></li>
        <li><a href="#process" onclick="closeMobile()">Процес</a></li>
        <li><a href="#audience" onclick="closeMobile()">Для кого</a></li>
        <li><a href="#guarantees" onclick="closeMobile()">Гарантії</a></li>
        <li><a href="#faq" onclick="closeMobile()">FAQ</a></li>
        <li><a href="#contact" onclick="closeMobile()">Контакти</a></li>
    </ul>
    <div class="mobile-actions">
        <a href="tel:+380986073304" class="btn btn-ghost btn-block" onclick="closeMobile()">📞 +38 (098) 607-33-04</a>
        <a href="#contact" class="btn btn-primary btn-block" onclick="closeMobile()">Безкоштовна консультація</a>
    </div>
</div>

<!-- ─────────────── 3. HERO ─────────────── -->
<section class="hero">
    <div class="container hero-wrap">
        <div class="hero-content">
            <span class="hero-eyebrow reveal">Бухгалтерська агенція ЛЕВ • 16+ років досвіду</span>
            <h1 class="hero-title reveal">Наводимо лад у бухгалтерії — щоб ви займались бізнесом, а не звітами</h1>
            <p class="hero-sub reveal">
                Повний бухгалтерський, податковий і кадровий супровід для ФОП та ТОВ.
                Без хаосу, штрафів і нескінченних термінових ситуацій.
                <strong>Наш супровід — Ваш спокій.</strong>
            </p>
            <div class="hero-ctas reveal">
                <a href="#contact" class="btn btn-primary btn-lg">Безкоштовна консультація 30 хв</a>
                <a href="#calculator" class="btn btn-ghost btn-lg">Розрахувати вартість</a>
            </div>
            <div class="hero-trust reveal">
                <div class="hero-trust-item">
                    <strong>16+ років</strong>
                    <span>досвіду в обліку</span>
                </div>
                <div class="hero-trust-item">
                    <strong>5.0 ★</strong>
                    <span>Google (13 відгуків)</span>
                </div>
                <div class="hero-trust-item">
                    <strong>ФОП / ТОВ</strong>
                    <span>+ облік ПДВ</span>
                </div>
                <div class="hero-trust-item">
                    <strong>100%</strong>
                    <span>конфіденційно, NDA</span>
                </div>
            </div>
        </div>

        <div class="hero-visual reveal" aria-hidden="true">
            <div class="hero-bg-shape"></div>
            <div class="hero-card hero-card-1">
                <span class="hero-card-icon">📊</span>
                <div>
                    <strong>ПДВ зведено</strong>
                    <span>0 помилок за квартал</span>
                </div>
            </div>
            <div class="hero-card hero-card-2">
                <span class="hero-card-icon">✓</span>
                <div>
                    <strong>Звітність здана</strong>
                    <span>Без штрафів і нарікань</span>
                </div>
            </div>
            <div class="hero-card hero-card-3">
                <span class="hero-card-icon">🛡</span>
                <div>
                    <strong>Аудит пройдено</strong>
                    <span>Усі документи в порядку</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ─────────────── 4. PAINS ─────────────── -->
<section class="pains" id="pains">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow eyebrow-warning">⚠️ Це знайомо?</span>
            <h2>Якщо хоча б один пункт ваш — це вже не дрібниця, а зона ризику</h2>
        </div>

        <div class="pains-grid">
            <div class="pain-item reveal">
                <span class="pain-mark">×</span>
                <p>Не сходиться ПДВ або є запити чи штрафи від податкової</p>
            </div>
            <div class="pain-item reveal">
                <span class="pain-mark">×</span>
                <p>Бухгалтер пішов — і ніхто не розуміє, що було зроблено</p>
            </div>
            <div class="pain-item reveal">
                <span class="pain-mark">×</span>
                <p>Звітність здається, але впевненості в цифрах немає</p>
            </div>
            <div class="pain-item reveal">
                <span class="pain-mark">×</span>
                <p>Облік вівся з перервами або взагалі без системи</p>
            </div>
            <div class="pain-item reveal">
                <span class="pain-mark">×</span>
                <p>Директор не бачить реальної картини фінансів</p>
            </div>
            <div class="pain-item reveal">
                <span class="pain-mark">×</span>
                <p>Штрафи приходять «з нізвідки» — щомісяця нові сюрпризи</p>
            </div>
        </div>

        <div class="pains-bridge reveal">
            <h3>Проблема не в одній помилці. Проблема — у відсутності системи.</h3>
            <p>
                Документи не пов'язані між собою, ПДВ формується некоректно, звітність не відображає
                реальну картину, а власник не має зрозумілого контролю. Поки немає перевірки — здається,
                що все нормально. Ми будуємо систему, в якій бізнес працює стабільно і під контролем.
            </p>
        </div>
    </div>
</section>

<!-- ─────────────── 5. SERVICES ─────────────── -->
<section class="services" id="services">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Наші послуги</span>
            <h2>Повний цикл бухгалтерського обслуговування</h2>
            <p>Працюємо системно: від обліку щоденних операцій до експрес-аудиту і супроводу перевірок.</p>
        </div>

        <div class="services-grid">
            <article class="service-card reveal">
                <div class="service-icon" aria-hidden="true">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                </div>
                <h3>Бухгалтерський облік</h3>
                <p>Комплексний супровід щоденного обліку.</p>
                <ul class="service-list">
                    <li>Ведення обліку для ФОП і ТОВ</li>
                    <li>Підготовка фінансових звітів</li>
                    <li>Внутрішній аудит обліку</li>
                    <li>Відновлення обліку з нуля</li>
                    <li>Управлінська звітність</li>
                </ul>
                <a href="#calculator" class="service-link">Розрахувати вартість →</a>
            </article>

            <article class="service-card service-card-featured reveal">
                <span class="service-badge">Найпопулярніше</span>
                <div class="service-icon" aria-hidden="true">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </div>
                <h3>Податковий супровід</h3>
                <p>Усі податки і звіти — вчасно і без штрафів.</p>
                <ul class="service-list">
                    <li>Підготовка та подача звітності</li>
                    <li>Розблокування ПН/РК</li>
                    <li>Оцінка платника податків</li>
                    <li>Податкова оптимізація</li>
                    <li>Супровід перевірок ДПС</li>
                </ul>
                <a href="#calculator" class="service-link">Розрахувати вартість →</a>
            </article>

            <article class="service-card reveal">
                <div class="service-icon" aria-hidden="true">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h3>Кадровий облік</h3>
                <p>Всі кадрові процеси — за нормами законодавства.</p>
                <ul class="service-list">
                    <li>Кадрова документація</li>
                    <li>Облік робочого часу</li>
                    <li>Розрахунок зарплати, лікарняних</li>
                    <li>Звітність по персоналу</li>
                    <li>Військовий облік</li>
                </ul>
                <a href="#calculator" class="service-link">Розрахувати вартість →</a>
            </article>

            <article class="service-card reveal">
                <div class="service-icon" aria-hidden="true">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                </div>
                <h3>Консультації та аудит</h3>
                <p>Точкові послуги, коли потрібен експертний погляд.</p>
                <ul class="service-list">
                    <li>Індивідуальні консультації</li>
                    <li>Експрес-аудит бухгалтерії</li>
                    <li>Відкриття / закриття ФОП</li>
                    <li>Підключення ПРРО</li>
                    <li>Зміна системи оподаткування</li>
                </ul>
                <a href="#calculator" class="service-link">Розрахувати вартість →</a>
            </article>
        </div>
    </div>
</section>

<!-- ─────────────── 6. CALCULATOR ─────────────── -->
<section class="calc-section" id="calculator">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">🧮 Калькулятор вартості</span>
            <h2>Дізнайтеся орієнтовну вартість за 30 секунд</h2>
            <p>Дайте відповіді на 5 коротких питань — і побачите рекомендований пакет із ціною. Точну вартість назвемо на безкоштовній консультації.</p>
        </div>

        <div class="calc-wrap reveal">
            <div class="calc-form">
                <div class="calc-q">
                    <h3><span class="calc-num">1</span> Тип бізнесу</h3>
                    <div class="calc-options calc-options-2">
                        <label class="calc-opt"><input type="radio" name="business" value="fop" checked><span>ФОП</span></label>
                        <label class="calc-opt"><input type="radio" name="business" value="too"><span>ТОВ</span></label>
                    </div>
                </div>

                <div class="calc-q">
                    <h3><span class="calc-num">2</span> Система оподаткування</h3>
                    <div class="calc-options calc-options-2">
                        <label class="calc-opt"><input type="radio" name="tax" value="single" checked><span>Єдиний податок</span></label>
                        <label class="calc-opt"><input type="radio" name="tax" value="vat"><span>Загальна / з ПДВ</span></label>
                    </div>
                </div>

                <div class="calc-q">
                    <h3><span class="calc-num">3</span> Кількість операцій на місяць</h3>
                    <div class="calc-options calc-options-3">
                        <label class="calc-opt"><input type="radio" name="ops" value="10" checked><span>до 10</span></label>
                        <label class="calc-opt"><input type="radio" name="ops" value="30"><span>до 30</span></label>
                        <label class="calc-opt"><input type="radio" name="ops" value="more"><span>більше 30</span></label>
                    </div>
                </div>

                <div class="calc-q">
                    <h3><span class="calc-num">4</span> Кількість співробітників</h3>
                    <div class="calc-options calc-options-4">
                        <label class="calc-opt"><input type="radio" name="emp" value="0" checked><span>немає</span></label>
                        <label class="calc-opt"><input type="radio" name="emp" value="2"><span>1-2</span></label>
                        <label class="calc-opt"><input type="radio" name="emp" value="5"><span>3-5</span></label>
                        <label class="calc-opt"><input type="radio" name="emp" value="10"><span>6+</span></label>
                    </div>
                </div>

                <div class="calc-q">
                    <h3><span class="calc-num">5</span> Додатково <small>(опціонально)</small></h3>
                    <div class="calc-options calc-checks">
                        <label class="calc-opt calc-check"><input type="checkbox" name="hr"><span>Кадровий облік</span></label>
                        <label class="calc-opt calc-check"><input type="checkbox" name="prro"><span>Підключення ПРРО</span></label>
                        <label class="calc-opt calc-check"><input type="checkbox" name="military"><span>Військовий облік</span></label>
                        <label class="calc-opt calc-check"><input type="checkbox" name="land"><span>Податок на землю</span></label>
                    </div>
                </div>
            </div>

            <aside class="calc-result" aria-live="polite">
                <span class="calc-result-badge">Рекомендовано вам</span>
                <h3 id="calcPackageName">Пакет Мінімальний</h3>
                <p class="calc-result-desc" id="calcPackageDesc">Для невеликого ФОП на старті</p>

                <div class="calc-price">
                    <span id="calcPrice">5 000</span><span class="calc-price-unit">грн</span>
                </div>
                <div class="calc-price-from">на місяць, від</div>

                <ul class="calc-includes" id="calcIncludes">
                    <li>Ведення обліку до 10 операцій/міс</li>
                    <li>Усі звіти у податкову</li>
                    <li>Кадровий облік до 2 співробітників</li>
                    <li>Консультації в робочий час</li>
                </ul>

                <button type="button" class="btn btn-primary" id="calcCta">Отримати точний розрахунок</button>
                <p class="calc-note">* Орієнтовна ціна. Точну вартість назвемо після безкоштовної консультації.</p>
            </aside>
        </div>
    </div>
</section>

<!-- ─────────────── 7. PROCESS ─────────────── -->
<section class="process" id="process">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Як ми працюємо</span>
            <h2>Ми не просто «перевіряємо документи». Ми відновлюємо систему обліку.</h2>
        </div>

        <div class="process-grid">
            <div class="process-step reveal">
                <span class="process-num">01</span>
                <h3>Аналізуємо поточний стан</h3>
                <p>Перевіряємо облік, ПДВ і звітність — формуємо чітке розуміння, що працює, а що ні.</p>
            </div>
            <div class="process-step reveal">
                <span class="process-num">02</span>
                <h3>Виявляємо проблемні ділянки</h3>
                <p>Окремо ПДВ, окремо звітність, окремо документообіг — без узагальнень.</p>
            </div>
            <div class="process-step reveal">
                <span class="process-num">03</span>
                <h3>Наводимо лад</h3>
                <p>Систематизуємо документи, виправляємо логіку обліку, прибираємо «дірки».</p>
            </div>
            <div class="process-step reveal">
                <span class="process-num">04</span>
                <h3>Беремо на супровід</h3>
                <p>Продовжуємо щомісячне ведення — стабільно, без пожеж і термінових ситуацій.</p>
            </div>
        </div>

        <div class="process-cta reveal">
            <p>Наша задача — створити систему, в якій бізнес працює стабільно і ви не повертаєтесь до тих самих проблем.</p>
            <a href="#contact" class="btn btn-primary">Почати з безкоштовної консультації</a>
        </div>
    </div>
</section>

<!-- ─────────────── 8. AUDIENCE ─────────────── -->
<section class="audience" id="audience">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Для кого</span>
            <h2>Працюємо з бізнесами, для яких важливі порядок і контроль</h2>
        </div>

        <div class="audience-grid">
            <div class="audience-card reveal">
                <div class="audience-emoji" aria-hidden="true">🏢</div>
                <h3>Малий і середній бізнес</h3>
                <p>ТОВ і ФОП на спрощеній або загальній системі.</p>
            </div>
            <div class="audience-card reveal">
                <div class="audience-emoji" aria-hidden="true">💼</div>
                <h3>Фрілансери та самозайняті</h3>
                <p>ФОП-одинаки, IT-спеціалісти, консультанти.</p>
            </div>
            <div class="audience-card reveal">
                <div class="audience-emoji" aria-hidden="true">🚀</div>
                <h3>Стартапи та нові компанії</h3>
                <p>Налаштовуємо облік з нуля — щоб одразу як треба.</p>
            </div>
            <div class="audience-card reveal">
                <div class="audience-emoji" aria-hidden="true">🤝</div>
                <h3>Неприбуткові організації</h3>
                <p>Особливості обліку громадських і благодійних структур.</p>
            </div>
        </div>

        <div class="audience-tags reveal">
            <h4>Працюємо з усіма сферами:</h4>
            <div class="tag-list">
                <span class="tag">Торгівля</span>
                <span class="tag">Послуги</span>
                <span class="tag">Громадське харчування</span>
                <span class="tag">Виробництво</span>
                <span class="tag">IT</span>
                <span class="tag">Опт і роздріб</span>
            </div>
        </div>
    </div>
</section>

<!-- ─────────────── 9. VALUES ─────────────── -->
<section class="values">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Чому обирають ЛЕВ</span>
            <h2>8 причин, чому з нами спокійно</h2>
        </div>

        <div class="values-grid">
            <div class="value-card reveal">
                <span class="value-emoji" aria-hidden="true">🎓</span>
                <h3>16+ років досвіду</h3>
                <p>Працюємо з ФОП і ТОВ усіх систем — у нас немає «несподіванок».</p>
            </div>
            <div class="value-card reveal">
                <span class="value-emoji" aria-hidden="true">📋</span>
                <h3>Широкий спектр послуг</h3>
                <p>Бухгалтерія, податки, кадри, аудит, ПРРО — все під одним дахом.</p>
            </div>
            <div class="value-card reveal">
                <span class="value-emoji" aria-hidden="true">💻</span>
                <h3>Онлайн або офлайн</h3>
                <p>Працюємо повністю онлайн або з візитом у наш офіс у Пісочині.</p>
            </div>
            <div class="value-card reveal">
                <span class="value-emoji" aria-hidden="true">🎯</span>
                <h3>Індивідуальний підхід</h3>
                <p>Жодних шаблонів — пакет і ціна під ваш реальний обсяг.</p>
            </div>
            <div class="value-card reveal">
                <span class="value-emoji" aria-hidden="true">⚡</span>
                <h3>Швидкість і автоматизація</h3>
                <p>1С / BAS / клієнт-банк / хмари — мінімум рутини, максимум контролю.</p>
            </div>
            <div class="value-card reveal">
                <span class="value-emoji" aria-hidden="true">🏭</span>
                <h3>Досвід у різних галузях</h3>
                <p>Торгівля, послуги, виробництво, IT, громадське харчування.</p>
            </div>
            <div class="value-card reveal">
                <span class="value-emoji" aria-hidden="true">🔒</span>
                <h3>Безпека даних (NDA)</h3>
                <p>NDA з першого дня. Доступ до даних — тільки тим, хто веде ваш облік.</p>
            </div>
            <div class="value-card reveal">
                <span class="value-emoji" aria-hidden="true">💰</span>
                <h3>Чесні тарифи</h3>
                <p>Фіксована сума за пакет, прозоро. Без «доплат» постфактум.</p>
            </div>
        </div>
    </div>
</section>

<!-- ─────────────── 10. GUARANTEES ─────────────── -->
<section class="guarantees" id="guarantees">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">🛡 Наші гарантії</span>
            <h2>Що ви отримуєте на старті співпраці</h2>
        </div>

        <div class="guarantees-grid">
            <div class="guarantee-card reveal">
                <span class="guarantee-emoji" aria-hidden="true">📝</span>
                <h3>Договір та NDA</h3>
                <p>Офіційні відносини з першого дня — і документ про конфіденційність даних.</p>
            </div>
            <div class="guarantee-card reveal">
                <span class="guarantee-emoji" aria-hidden="true">⚖️</span>
                <h3>Відповідальність за помилки</h3>
                <p>Штраф через нашу помилку = ми компенсуємо. Прописано у договорі.</p>
            </div>
            <div class="guarantee-card reveal">
                <span class="guarantee-emoji" aria-hidden="true">📅</span>
                <h3>Звітність вчасно</h3>
                <p>Контролюємо календар звітності — ви не пропустите жодного дедлайну.</p>
            </div>
            <div class="guarantee-card reveal">
                <span class="guarantee-emoji" aria-hidden="true">📞</span>
                <h3>Зв'язок без черг</h3>
                <p>Телефон, Telegram, Viber, email — обираєте зручний канал, ми відповідаємо швидко.</p>
            </div>
        </div>
    </div>
</section>

<!-- ─────────────── 11. REVIEWS ─────────────── -->
<section class="reviews">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Відгуки клієнтів</span>
            <h2>Що кажуть ті, хто вже з нами</h2>
        </div>

        <div class="reviews-grid">
            <article class="review-card reveal">
                <div class="review-head">
                    <div class="review-avatar review-avatar-1">ОК</div>
                    <div class="review-meta">
                        <strong>Олена К.</strong>
                        <span>ТОВ, оптова торгівля</span>
                    </div>
                </div>
                <div class="review-stars" aria-label="5 із 5">★★★★★</div>
                <p>Прийшли до ЛЕВ після того, як попередній бухгалтер залишив повний хаос у звітності. За місяць команда відновила облік, розблокувала ПДВ-накладні і взяла нас на постійний супровід. Спимо спокійно вже другий рік.</p>
            </article>

            <article class="review-card reveal">
                <div class="review-head">
                    <div class="review-avatar review-avatar-2">МШ</div>
                    <div class="review-meta">
                        <strong>Марія Ш.</strong>
                        <span>ФОП, послуги</span>
                    </div>
                </div>
                <div class="review-stars" aria-label="5 із 5">★★★★★</div>
                <p>Як ФОП на ЄП я раніше витрачала купу часу на самостійне ведення обліку. З ЛЕВ — забула про це. Усі звіти подаються вчасно, питання вирішуються у Telegram за 10 хвилин. Раджу.</p>
            </article>

            <article class="review-card reveal">
                <div class="review-head">
                    <div class="review-avatar review-avatar-3">АП</div>
                    <div class="review-meta">
                        <strong>Андрій П.</strong>
                        <span>Стартап, IT</span>
                    </div>
                </div>
                <div class="review-stars" aria-label="5 із 5">★★★★★</div>
                <p>Запустили стартап і не знали, з чого почати з бухгалтерією. ЛЕВ допоміг відкрити ФОП, налаштувати ПРРО, пояснив усе по податках. Працюємо вже рік — нуль зауважень від податкової.</p>
            </article>
        </div>

        <p class="reviews-note reveal">📍 5.0 ★ на Google Maps (13 відгуків) — <a href="https://www.google.com/maps/search/?api=1&query=%D0%91%D1%83%D1%85%D0%B3%D0%B0%D0%BB%D1%82%D0%B5%D1%80%D1%81%D1%8C%D0%BA%D0%B0+%D0%B0%D0%B3%D0%B5%D0%BD%D1%86%D1%96%D1%8F+%D0%9B%D0%95%D0%92" target="_blank" rel="noopener">читати всі</a></p>
    </div>
</section>

<!-- ─────────────── 12. FAQ ─────────────── -->
<section class="faq" id="faq">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">FAQ</span>
            <h2>Часті питання</h2>
        </div>

        <div class="faq-list">
            <details class="faq-item reveal">
                <summary>Скільки коштує бухгалтерський супровід для невеликого ФОП?</summary>
                <div class="faq-answer">
                    Стартова ціна — <strong>від 5 000 грн/міс</strong> для ФОП на єдиному податку з обсягом до 10 операцій на місяць. Ціна залежить від системи оподаткування, обсягу операцій і кількості співробітників.
                    Орієнтовну вартість можна побачити в <a href="#calculator">калькуляторі</a>, точну — назвемо на безкоштовній консультації.
                </div>
            </details>

            <details class="faq-item reveal">
                <summary>Чи потрібен вам доступ до моєї 1С / BAS / іншої облікової системи?</summary>
                <div class="faq-answer">
                    Працюємо з вашою існуючою системою (1С, BAS, M.E.Doc, FlyDoc, FREDO) або налаштовуємо свою — як вам зручніше.
                    Доступ передається через захищене з'єднання, з обмеженими правами і фіксацією дій.
                </div>
            </details>

            <details class="faq-item reveal">
                <summary>Як передаємо документи? Чи треба приїжджати в офіс?</summary>
                <div class="faq-answer">
                    100% онлайн: Telegram / Viber / email / хмарне сховище. Договори підписуємо ЕЦП.
                    Якщо комфортніше особисто — можна і в офісі у Пісочині (вул. Дачна 39).
                </div>
            </details>

            <details class="faq-item reveal">
                <summary>Що з конфіденційністю даних?</summary>
                <div class="faq-answer">
                    Підписуємо NDA на старті. Доступ до вашого обліку — тільки у спеціалістів, що ведуть ваш бізнес.
                    Дотримуємось ЗУ «Про захист персональних даних». У договорі прописана фінансова відповідальність за порушення конфіденційності.
                </div>
            </details>

            <details class="faq-item reveal">
                <summary>Що буде, якщо перейдемо до вас від іншого бухгалтера?</summary>
                <div class="faq-answer">
                    Типовий сценарій: <strong>експрес-аудит → план виправлення → відновлення обліку (за потреби) → постійний супровід</strong>.
                    На етапі аудиту чесно показуємо, що знайшли, і обговорюємо обсяг робіт. Без раптових рахунків.
                </div>
            </details>

            <details class="faq-item reveal">
                <summary>А якщо термінове питання після робочого часу?</summary>
                <div class="faq-answer">
                    У робочий час (<strong>Пн-Пт 9:00–18:00</strong>) відповідаємо за 1–2 години. Поза робочим часом — пишіть у Telegram, відповідь буде наступного ранку.
                    Дійсно термінові ситуації (запит податкової, блокування ПН) — реагуємо одразу.
                </div>
            </details>

            <details class="faq-item reveal">
                <summary>Чи підкажете, як законно зменшити податки?</summary>
                <div class="faq-answer">
                    Так — це частина супроводу. Вибір оптимальної системи оподаткування, групи ЄП, використання пільг, коректне оформлення витрат.
                    Усе виключно в межах законодавства — без «сірих» схем.
                </div>
            </details>
        </div>
    </div>
</section>

<!-- ─────────────── 13. CTA + FORM ─────────────── -->
<section class="cta-section" id="contact">
    <div class="container cta-wrap">
        <div class="cta-left">
            <span class="eyebrow">Перший крок — безкоштовний</span>
            <h2>Залиште заявку — і ми зателефонуємо протягом 30 хвилин</h2>
            <p>На <strong>безкоштовній консультації</strong> ви отримаєте:</p>
            <ul class="cta-bullets">
                <li>Експрес-аналіз поточного стану обліку</li>
                <li>Підбір оптимального пакету і системи оподаткування</li>
                <li>Точну вартість супроводу для вашого бізнесу</li>
                <li>План дій на найближчий місяць</li>
            </ul>

            <div class="cta-or">
                <span class="cta-or-label">Або зв'яжіться напряму:</span>
                <div class="cta-direct">
                    <a href="tel:+380986073304" class="btn btn-white">📞 +38 (098) 607-33-04</a>
                    <a href="https://t.me/lev_buh" class="btn btn-outline-white" target="_blank" rel="noopener">Telegram</a>
                </div>
            </div>
        </div>

        <form class="form-card" id="form" novalidate>
            <h3>Безкоштовна консультація</h3>

            <input type="text" name="website" class="form-honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">

            <div class="form-row">
                <label for="fName">Ім'я *</label>
                <input type="text" id="fName" name="name" required autocomplete="name">
            </div>

            <div class="form-row">
                <label for="fPhone">Телефон *</label>
                <input type="tel" id="fPhone" name="phone" required placeholder="+38 (0__) ___-__-__" autocomplete="tel">
            </div>

            <div class="form-row">
                <label for="fService">Що цікавить?</label>
                <select id="fService" name="service">
                    <option value="">— Оберіть напрям —</option>
                    <option value="Бухгалтерський супровід">Бухгалтерський супровід</option>
                    <option value="Податковий супровід">Податковий супровід</option>
                    <option value="Кадровий облік">Кадровий облік</option>
                    <option value="Експрес-аудит">Експрес-аудит</option>
                    <option value="Відкриття/закриття ФОП">Відкриття / закриття ФОП</option>
                    <option value="Підключення ПРРО">Підключення ПРРО</option>
                    <option value="Консультація">Консультація</option>
                </select>
            </div>

            <div class="form-row">
                <label for="fMessage">Опишіть ситуацію (не обов'язково)</label>
                <textarea id="fMessage" name="message" rows="3" placeholder="Кілька слів про ваш бізнес або питання..."></textarea>
            </div>

            <input type="hidden" name="package" id="fPackage" value="">

            <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">Залишити заявку</button>

            <p class="form-note">Натискаючи кнопку, ви погоджуєтесь на обробку персональних даних відповідно до ЗУ «Про захист персональних даних».</p>
            <div class="form-status" id="formStatus" role="status"></div>
        </form>
    </div>
</section>

<!-- ─────────────── 14. FOOTER ─────────────── -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="footer-brand-logo">
                    <img src="<?= $lendingAsset->baseUrl ?>/images/icon-round.webp" alt="ЛЕВ">
                    <strong>Бухгалтерська агенція "ЛЕВ"</strong>
                </div>
                <p class="footer-tagline">Наш супровід - Ваш спокій</p>
            </div>

            <div>
                <h4>Послуги</h4>
                <ul>
                    <li><a href="#services">Бухгалтерський облік</a></li>
                    <li><a href="#services">Податковий супровід</a></li>
                    <li><a href="#services">Кадровий облік</a></li>
                    <li><a href="#services">Аудит і консультації</a></li>
                </ul>
            </div>

            <div>
                <h4>Контакти</h4>
                <ul>
                    <li><a href="tel:+380986073304">+38 (098) 607-33-04</a></li>
                    <li><a href="mailto:lev.buh.agency@gmail.com">lev.buh.agency@gmail.com</a></li>
                    <li>смт Пісочин, вул. Дачна 39</li>
                    <li>Пн-Пт 9:00 — 18:00</li>
                </ul>
            </div>

            <div>
                <h4>Соцмережі</h4>
                <div class="footer-social">
                    <a href="https://t.me/lev_buh" target="_blank" rel="noopener" aria-label="Telegram">
                        <svg viewBox="0 0 24 24"><path d="M21.5 4.5 2.5 12l5.5 2 2 6 3.5-4 5 4z"/></svg>
                    </a>
                    <a href="viber://chat?number=+380986073304" aria-label="Viber">
                        <svg viewBox="0 0 24 24"><path d="M12.1 2C6.9 2 4.2 4.5 4.2 9.4c0 1.9.5 3.6 1.6 5l-.7 4.1 4.2-1.1c.9.3 1.8.4 2.8.4 5.2 0 7.9-2.5 7.9-7.4S17.3 2 12.1 2zm3.9 11.7c-.3.8-1.6 1.5-2.2 1.6-.6.1-1.3.1-2.1-.1-.5-.2-1.2-.4-2-.8-3.5-1.6-5.8-5.1-6-5.3-.2-.2-1.4-1.9-1.4-3.6s.9-2.5 1.2-2.8c.3-.3.7-.4.9-.4h.7c.2 0 .5 0 .7.6.3.7 1 2.4 1.1 2.6.1.2.1.4 0 .6-.1.2-.2.4-.4.6l-.6.7c-.2.2-.4.4-.2.8.2.4.8 1.4 1.8 2.2 1.2 1.1 2.2 1.4 2.6 1.6.3.2.6.1.8-.1.2-.3.9-1 1.1-1.3.2-.3.5-.2.8-.1.3.1 2 .9 2.3 1.1.3.2.6.3.7.5 0 .1 0 .8-.3 1.6z"/></svg>
                    </a>
                    <a href="https://www.instagram.com/lev.buh.agency?igsh=NnFlb2ljdnRnanJu" target="_blank" rel="noopener" aria-label="Instagram">
                        <svg viewBox="0 0 24 24"><path d="M12 2c2.7 0 3 .01 4.1.06 1.1.05 1.8.22 2.4.46.7.27 1.3.63 1.9 1.2.6.6.93 1.2 1.2 1.9.24.6.41 1.3.46 2.4.05 1.1.06 1.4.06 4.1s-.01 3-.06 4.1c-.05 1.1-.22 1.8-.46 2.4a4.95 4.95 0 0 1-1.2 1.9c-.6.6-1.2.93-1.9 1.2-.6.24-1.3.41-2.4.46-1.1.05-1.4.06-4.1.06s-3-.01-4.1-.06c-1.1-.05-1.8-.22-2.4-.46a4.95 4.95 0 0 1-1.9-1.2c-.6-.6-.93-1.2-1.2-1.9-.24-.6-.41-1.3-.46-2.4C2.01 15 2 14.7 2 12s.01-3 .06-4.1c.05-1.1.22-1.8.46-2.4.27-.7.63-1.3 1.2-1.9.6-.6 1.2-.93 1.9-1.2.6-.24 1.3-.41 2.4-.46C9 2.01 9.3 2 12 2zm0 5a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm6.5-.75a1.25 1.25 0 1 0 0 2.5 1.25 1.25 0 0 0 0-2.5zM12 9a3 3 0 1 1 0 6 3 3 0 0 1 0-6z"/></svg>
                    </a>
                    <a href="https://www.facebook.com/profile.php?id=61555635522199" target="_blank" rel="noopener" aria-label="Facebook">
                        <svg viewBox="0 0 24 24"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 5 3.66 9.12 8.44 9.88V14.9H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89 1.1 0 2.24.19 2.24.19v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.77l-.44 2.9h-2.33v6.98C18.34 21.12 22 17 22 12z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <div>
                © <span id="footerYear">2026</span> Бухгалтерська агенція ЛЕВ. Усі права захищені.
            </div>
        </div>
    </div>
    <a href="#" class="footer-up" aria-label="Повернутися нагору">
        <svg width="29" height="29" viewBox="0 0 50 29" fill="none">
            <path d="M4.5 24.5L25 4L45.5 24.5" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
    </a>
</footer>

<!-- ─────────────── SCRIPTS ─────────────── -->
