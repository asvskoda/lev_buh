<?php

use common\modules\notifications\services\antispam\ConsultingFormToken;
use yii\helpers\Html;
use yii\helpers\Url;
use frontend\modules\lending\assets\AccountingAsset;

$this->title = 'Бухгалтерська агенція «ЛЕВ» — системний бухгалтерський супровід ТОВ і ФОП';
$this->registerMetaTag([
    'name' => 'description',
    'content' => 'Бухгалтерський, податковий і кадровий супровід ТОВ та ФОП: ведення обліку, контроль ПДВ і звітності. Харків та вся Україна. Безкоштовна зустріч-знайомство.',
]);
$this->registerMetaTag([
    'name' => 'keywords',
    'content' => 'бухгалтерський супровід ТОВ, головний бухгалтер на аутсорсингу, бухгалтерські послуги Харків, облік ПДВ, бухгалтер ФОП, податкова звітність, кадровий облік, бухгалтерська агенція',
]);
$this->registerMetaTag(['property' => 'og:type', 'content' => 'website']);
$this->registerMetaTag(['property' => 'og:title', 'content' => 'Бухгалтерська агенція «ЛЕВ» — наш супровід, ваш спокій']);
$this->registerMetaTag(['property' => 'og:description', 'content' => 'Системний бухгалтерський, податковий і кадровий супровід ТОВ і ФОП. Харків та вся Україна.']);
$this->registerMetaTag(['property' => 'og:url', 'content' => Url::canonical()]);
$this->registerMetaTag(['property' => 'og:locale', 'content' => 'uk_UA']);
$this->registerMetaTag(['property' => 'og:site_name', 'content' => 'Бухгалтерська агенція ЛЕВ']);
$this->registerMetaTag(['name' => 'twitter:card', 'content' => 'summary_large_image']);
$this->registerMetaTag(['name' => 'twitter:title', 'content' => 'Бухгалтерська агенція ЛЕВ']);
$this->registerMetaTag(['name' => 'twitter:description', 'content' => 'Системний бухгалтерський супровід ТОВ і ФОП.']);
$schema = [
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
        'reviewCount' => '28',
    ],
];

$accountingAsset = AccountingAsset::register($this);
?>
<?= Html::script(
    json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
    ['type' => 'application/ld+json']
) ?>

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PVJFG8MR"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

<!-- ─────────────── 1. NAV ─────────────── -->
<nav class="nav nav-site" aria-label="Головна навігація">
    <div class="container nav-wrap">
        <a href="/" class="nav-logo nav-logo-site" aria-label="ЛЕВ — на головну">
            <span class="nav-logo-frame">
                <img class="nav-logo-img" src="<?= $accountingAsset->baseUrl ?>/images/icon-round.webp" alt="ЛЕВ">
            </span>
            <span class="nav-logo-text">
                <strong>ЛЕВ</strong>
                <span>Бухгалтерська агенція</span>
            </span>
        </a>

        <ul class="nav-menu">
            <li><a href="/">Головна</a></li>
            <li><a href="#services">Послуги</a></li>
            <li><a href="#process">Процес</a></li>
            <li><a href="#contact">Контакти</a></li>
        </ul>

        <div class="nav-right">
            <a href="tel:+380986073304" class="nav-phone" aria-label="Зателефонувати">
                <span class="nav-phone-num">+38 (098) 607-33-04</span>
                <span class="nav-phone-hours">Пн-Пт 9:00-18:00</span>
            </a>
            <a href="#contact" class="btn btn-primary nav-cta">Обговорити співпрацю</a>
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
            <span class="nav-logo-frame">
                <img class="nav-logo-img" src="<?= $accountingAsset->baseUrl ?>/images/icon-round.webp" alt="ЛЕВ">
            </span>
            <span class="nav-logo-text">
                <strong>ЛЕВ</strong>
                <span>Бухгалтерська агенція</span>
            </span>
        </a>
        <button class="mobile-close" id="mobileClose" aria-label="Закрити меню">×</button>
    </div>
    <ul class="mobile-list">
        <li><a href="#services" onclick="closeMobile()">Послуги</a></li>
        <li><a href="#process" onclick="closeMobile()">Процес</a></li>
        <li><a href="#audience" onclick="closeMobile()">Для кого</a></li>
        <li><a href="#guarantees" onclick="closeMobile()">Гарантії</a></li>
        <li><a href="#faq" onclick="closeMobile()">FAQ</a></li>
        <li><a href="#contact" onclick="closeMobile()">Контакти</a></li>
    </ul>
    <div class="mobile-actions">
        <a href="tel:+380986073304" class="btn btn-ghost btn-block" onclick="closeMobile()">📞 +38 (098) 607-33-04</a>
        <a href="#contact" class="btn btn-primary btn-block" onclick="closeMobile()">Обговорити співпрацю</a>
    </div>
</div>

<!-- ─────────────── 3. HERO ─────────────── -->
<section class="hero">
    <div class="container hero-wrap">
        <div class="hero-content">
            <span class="hero-eyebrow reveal">Бухгалтерська агенція «ЛЕВ» • Харків та вся Україна</span>
            <h1 class="hero-title reveal">Системна бухгалтерія для бізнесу, якому важливі порядок і контроль</h1>
            <p class="hero-sub reveal">
                Бухгалтерський, податковий та кадровий супровід ТОВ і ФОП. Беремо на себе ведення обліку,
                контролюємо податки та звітність, допомагаємо своєчасно виявляти ризики.
                <br>
                <strong>Порядок та відповідальність — основа стабільного бізнесу</strong>
            </p>
            <div class="hero-ctas reveal">
                <a href="#contact" class="btn btn-primary btn-lg">Обговорити співпрацю</a>
            </div>
            <div class="hero-trust reveal">
                <div class="hero-trust-item">
                    <strong>16+ років</strong>
                    <span>Досвіду в бухгалтерському обліку</span>
                </div>
                <div class="hero-trust-item">
                    <strong>5.0 ★</strong>
                    <span>Оцінка клієнтів у Google</span>
                </div>
                <div class="hero-trust-item">
                    <strong>ПДВ</strong>
                    <span>Досвід ведення складного обліку</span>
                </div>
                <div class="hero-trust-item">
                    <strong>Команда</strong>
                    <span>Профільних бухгалтерів</span>
                </div>
            </div>
        </div>

        <div class="hero-visual reveal" aria-hidden="true">
            <div class="hero-bg-shape"></div>
            <div class="hero-card hero-card-1">
                <span class="hero-card-icon">📊</span>
                <div>
                    <strong>ПДВ під контролем</strong>
                    <span>Податкові зобов’язання та податковий кредит</span>
                </div>
            </div>
            <div class="hero-card hero-card-2">
                <span class="hero-card-icon">✓</span>
                <div>
                    <strong>Звітність вчасно</strong>
                    <span>Контроль строків подання та сплати</span>
                </div>
            </div>
            <div class="hero-card hero-card-3">
                <span class="hero-card-icon">🛡</span>
                <div>
                    <strong>Порядок в обліку</strong>
                    <span>Документи, розрахунки та податкові ризики</span>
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
            </article>

            <article class="service-card service-card-featured reveal">
                <span class="service-badge">Найпопулярніше</span>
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
            </article>
        </div>
    </div>
</section>

<?php
// ─── 6. CALCULATOR: тут підключається калькулятор (зараз вимкнений) ───
// echo $this->render('_calculator');
?>

<!-- ─────────────── 7. PROCESS ─────────────── -->
<section class="process" id="process">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Як ми працюємо</span>
            <h2>Від знайомства з вашим бізнесом до системного бухгалтерського супроводу</h2>
        </div>

        <div class="process-grid">
            <div class="process-step reveal">
                <span class="process-num">01</span>
                <h3>Знайомимося з бізнесом</h3>
                <p>Вивчаємо специфіку діяльності, систему оподаткування, обсяг операцій та ваші потреби.</p>
            </div>
            <div class="process-step reveal">
                <span class="process-num">02</span>
                <h3>Оцінюємо стан обліку</h3>
                <p>Аналізуємо поточну бухгалтерію, визначаємо можливі ризики та погоджуємо обсяг робіт.</p>
            </div>
            <div class="process-step reveal">
                <span class="process-num">03</span>
                <h3>Організовуємо роботу</h3>
                <p>Приймаємо справи, розподіляємо відповідальність, налагоджуємо документообіг та комунікацію.</p>
            </div>
            <div class="process-step reveal">
                <span class="process-num">04</span>
                <h3>Забезпечуємо супровід</h3>
                <p>Ведемо облік, контролюємо податки та звітність, інформуємо про важливі зміни й ризики.</p>
            </div>
        </div>

        <div class="process-cta reveal">
            <p>Наша мета — не просто вести вашу бухгалтерію, а побудувати систему обліку, якій ви можете довіряти.</p>
            <a href="#contact" class="btn btn-primary">Обговорити співпрацю</a>
        </div>
    </div>
</section>

<!-- ─────────────── 8. AUDIENCE ─────────────── -->
<section class="audience" id="audience">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Для кого</span>
            <h2>Працюємо з бізнесом, для якого важливі порядок і відповідальність</h2>
        </div>

        <div class="audience-grid">
            <div class="audience-card reveal">
                <div class="audience-icon" aria-hidden="true"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/></svg></div>
                <h3>Підприємства з ПДВ</h3>
                <p>Комплексний бухгалтерський та податковий супровід, контроль ПДВ, звітності та податкових ризиків.</p>
            </div>
            <div class="audience-card reveal">
                <div class="audience-icon" aria-hidden="true"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20"/><path d="M22 7v3a2 2 0 0 1-2 2a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7"/></svg></div>
                <h3>Підприємства без ПДВ</h3>
                <p>Професійне ведення бухгалтерії без необхідності утримувати штатного головного бухгалтера.</p>
            </div>
            <div class="audience-card reveal">
                <div class="audience-icon" aria-hidden="true"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/><rect width="20" height="14" x="2" y="6" rx="2"/></svg></div>
                <h3>Фізичні особи — підприємці</h3>
                <p>Бухгалтерський супровід ФОП на єдиному податку, з найманими працівниками та без них.</p>
            </div>
        </div>

        <div class="audience-tags reveal">
            <h4>Наші основні напрями роботи:</h4>
            <div class="tag-list">
                <span class="tag">Оптова торгівля</span>
                <span class="tag">Сфера послуг</span>
                <span class="tag">Виробництво</span>
                <span class="tag">Проєктна діяльність</span>
                <span class="tag">ІТ</span>
                <span class="tag">Громадські організації</span>
            </div>
        </div>
    </div>
</section>

<!-- ─────────────── 9. VALUES ─────────────── -->
<section class="values">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Чому обирають «ЛЕВ»</span>
            <h2>8 причин довірити бухгалтерію нашій команді</h2>
        </div>

        <div class="values-grid">
            <div class="value-card reveal">
                <span class="value-emoji" aria-hidden="true">🎓</span>
                <h3>16+ років професійного досвіду</h3>
                <p>Практичний досвід ведення бухгалтерського та податкового обліку підприємств різних напрямів діяльності.</p>
            </div>
            <div class="value-card reveal">
                <span class="value-emoji" aria-hidden="true">👥</span>
                <h3>Команда замість одного бухгалтера</h3>
                <p>Над вашим обліком працюють спеціалісти відповідно до своїх компетенцій та розподілених обов’язків.</p>
            </div>
            <div class="value-card reveal">
                <span class="value-emoji" aria-hidden="true">📊</span>
                <h3>Експертність у роботі з ПДВ</h3>
                <p>Контролюємо податковий кредит, зобов’язання, реєстрацію податкових накладних та звітність.</p>
            </div>
            <div class="value-card reveal">
                <span class="value-emoji" aria-hidden="true">🗂️</span>
                <h3>Системний підхід до обліку</h3>
                <p>Організовуємо бухгалтерські процеси, контролюємо документи, строки та правильність обліку.</p>
            </div>
            <div class="value-card reveal">
                <span class="value-emoji" aria-hidden="true">🛡️</span>
                <h3>Попередження податкових ризиків</h3>
                <p>Допомагаємо своєчасно виявляти проблеми та знаходити рішення в межах законодавства.</p>
            </div>
            <div class="value-card reveal">
                <span class="value-emoji" aria-hidden="true">💬</span>
                <h3>Зрозуміла комунікація</h3>
                <p>Пояснюємо складні бухгалтерські питання простою мовою, щоб ви могли приймати обґрунтовані рішення.</p>
            </div>
            <div class="value-card reveal">
                <span class="value-emoji" aria-hidden="true">🔒</span>
                <h3>Конфіденційність інформації</h3>
                <p>Дотримуємося правил роботи з комерційною таємницею та погоджуємо порядок доступу до ваших даних.</p>
            </div>
            <div class="value-card reveal">
                <span class="value-emoji" aria-hidden="true">💰</span>
                <h3>Прозора вартість послуг</h3>
                <p>Заздалегідь погоджуємо перелік робіт та їхню вартість. Додаткові послуги обговорюємо окремо.</p>
            </div>
        </div>
    </div>
</section>

<!-- ─────────────── 10. GUARANTEES ─────────────── -->
<section class="guarantees" id="guarantees">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">🛡 Наші гарантії</span>
            <h2>Співпраця, побудована на відповідальності та довірі</h2>
        </div>

        <div class="guarantees-grid">
            <div class="guarantee-card reveal">
                <span class="guarantee-emoji" aria-hidden="true">📝</span>
                <h3>Офіційний договір</h3>
                <p>Фіксуємо перелік послуг, вартість, права, обов’язки та відповідальність сторін.</p>
            </div>
            <div class="guarantee-card reveal">
                <span class="guarantee-emoji" aria-hidden="true">⚖️</span>
                <h3>Відповідальність за свою роботу</h3>
                <p>Несемо відповідальність за виконання погоджених зобов’язань відповідно до умов договору.</p>
            </div>
            <div class="guarantee-card reveal">
                <span class="guarantee-emoji" aria-hidden="true">📅</span>
                <h3>Контроль строків</h3>
                <p>Контролюємо календар звітності та завчасно інформуємо про необхідність сплати податків.</p>
            </div>
            <div class="guarantee-card reveal">
                <span class="guarantee-emoji" aria-hidden="true">📞</span>
                <h3>Постійна комунікація</h3>
                <p>Погоджуємо зручний канал зв’язку та порядок вирішення поточних бухгалтерських питань.</p>
            </div>
        </div>
    </div>
</section>

<!-- ─────────────── 11. REVIEWS ─────────────── -->
<section class="reviews">
    <div class="container">
        <div class="section-head reveal">
            <span class="eyebrow">Відгуки клієнтів</span>
            <h2>Нам довіряють бухгалтерію свого бізнесу</h2>
            <p>Найкраща оцінка нашої роботи — довіра клієнтів та довгострокова співпраця.</p>
        </div>

        <div class="reviews-grid">
            <article class="review-card reveal">
                <div class="review-head">
                    <div class="review-avatar review-avatar-1">А</div>
                    <div class="review-meta">
                        <strong>Анна Антикова</strong>
                        <span>Відгук на Google Maps</span>
                    </div>
                </div>
                <div class="review-stars" aria-label="5 із 5">★★★★★</div>
                <p>Бухгалтерська агенція "ЛЕВ" супроводжує нашу компанію по бухгалтерському і податковому обліку (ТОВ). Вони дійсно спеціалісти: все що має бути зроблено - робиться заздалегідь, домовленості витримуються і якщо потрібна консультація по нестандартному питанню - розбираються в темі і дають обґрунтовану відповідь або варіанти (якщо вони є). Я дуже вдячна за професіоналізм і надійність.</p>
            </article>

            <article class="review-card reveal">
                <div class="review-head">
                    <div class="review-avatar review-avatar-2">Т</div>
                    <div class="review-meta">
                        <strong>Татьяна Косенко</strong>
                        <span>Відгук на Google Maps</span>
                    </div>
                </div>
                <div class="review-stars" aria-label="5 із 5">★★★★★</div>
                <p>Працюємо з бухгалтерською агенцією «ЛЕВ» у Харкові і дуже цінуємо їх підхід. Допомогли навести порядок у бухгалтерії, структурувати документообіг та взяти під контроль податкові процеси, зокрема ПДВ. В роботі відчувається системність і відповідальність — всі процеси зрозумілі та передбачувані. Рекомендуємо як надійні бухгалтерські послуги для бізнесу.</p>
            </article>

            <article class="review-card reveal">
                <div class="review-head">
                    <div class="review-avatar review-avatar-3">Y</div>
                    <div class="review-meta">
                        <strong>YevgDay</strong>
                        <span>Відгук на Google Maps</span>
                    </div>
                </div>
                <div class="review-stars" aria-label="5 із 5">★★★★★</div>
                <p>Я дуже вдячний фірмі «Лев» за допомогу в наданні бухгалтерських послуг та професійну консультацію. Усе було зроблено професійно, зрозуміло та доступно. Окрема подяка за уважне ставлення та допомогу. Залишився дуже задоволений. Рекомендую!</p>
            </article>

            <article class="review-card reveal">
                <div class="review-head">
                    <div class="review-avatar review-avatar-1">Р</div>
                    <div class="review-meta">
                        <strong>Руслана Чедлеева</strong>
                        <span>Відгук на Google Maps</span>
                    </div>
                </div>
                <div class="review-stars" aria-label="5 із 5">★★★★★</div>
                <p>Велике дякую за швидку реакцію і поміч. Як підприємцю, мені важливо було швидко закрити питання, щоб не думати про це і ви як раз ті, які пояснили все доступно , зрозуміло і чітко. Мої нерви спокійні .</p>
            </article>
        </div>

        <p class="reviews-note reveal">📍 5.0 ★ на Google Maps (28 відгуків) — <a href="https://www.google.com/maps/place/data=!4m4!3m3!1s0x41279fa6b9d47351:0x2fb47a934820d0d8!9m1!1b1" target="_blank" rel="noopener">читати всі</a></p>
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
                <summary>Скільки коштує бухгалтерський супровід?</summary>
                <div class="faq-answer">
                    <table class="faq-prices">
                        <thead>
                            <tr><th>Категорія</th><th>На місяць</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Юридичні особи з ПДВ</td><td>від 9 000 грн</td></tr>
                            <tr><td>Юридичні особи без ПДВ</td><td>від 7 000 грн</td></tr>
                            <tr><td>Головний бухгалтер на аутсорсингу</td><td>від 6 000 грн</td></tr>
                            <tr><td>ФОП на єдиному податку</td><td>від 1 100 грн</td></tr>
                        </tbody>
                    </table>
                    Остаточна вартість залежить від специфіки діяльності, обсягу операцій, кількості працівників та переліку необхідних послуг.
                </div>
            </details>

            <details class="faq-item reveal">
                <summary>Чи потрібно змінювати нашу бухгалтерську програму?</summary>
                <div class="faq-answer">
                    Не обов’язково. Працюємо з BAS та іншими обліковими програмами за попереднім погодженням. На початку співпраці визначаємо оптимальний формат роботи з вашою бухгалтерською базою.
                </div>
            </details>

            <details class="faq-item reveal">
                <summary>Чи можна співпрацювати з вами повністю дистанційно?</summary>
                <div class="faq-answer">
                    Так. Працюємо з клієнтами по всій Україні. Організовуємо електронний документообіг, погоджуємо канали комунікації та підписуємо документи за допомогою КЕП. За потреби можливі особисті зустрічі.
                </div>
            </details>

            <details class="faq-item reveal">
                <summary>Як ви забезпечуєте конфіденційність інформації?</summary>
                <div class="faq-answer">
                    Умови конфіденційності закріплюємо в договорі. Погоджуємо порядок доступу до бухгалтерської інформації та дотримуємося правил роботи з персональними даними й комерційною таємницею.
                </div>
            </details>

            <details class="faq-item reveal">
                <summary>Як перейти до вас від іншого бухгалтера?</summary>
                <div class="faq-answer">
                    Допомагаємо організувати передачу справ, визначаємо перелік необхідних документів та доступів, оцінюємо стан обліку. За потреби погоджуємо окремий план відновлення бухгалтерії. Після цього розпочинаємо постійний супровід.
                </div>
            </details>

            <details class="faq-item reveal">
                <summary>У нас є бухгалтер. Чи можемо ми передати вам лише частину роботи?</summary>
                <div class="faq-answer">
                    Так. Пропонуємо послугу головного бухгалтера на аутсорсингу. Ваш працівник може продовжувати працювати з первинними документами та поточними операціями, а ми забезпечимо погоджений обсяг контролю обліку, податкового супроводу, закриття періодів та звітності.
                </div>
            </details>

            <details class="faq-item reveal">
                <summary>Чи допомагаєте ви оптимізувати податкове навантаження?</summary>
                <div class="faq-answer">
                    Аналізуємо систему оподаткування та можливості законного зменшення податкового навантаження з урахуванням специфіки вашого бізнесу. Працюємо виключно в межах чинного законодавства.
                </div>
            </details>
        </div>
    </div>
</section>

<!-- ─────────────── 13. CTA + FORM ─────────────── -->
<section class="cta-section" id="contact">
    <div class="container cta-wrap">
        <div class="cta-left">

            <span class="eyebrow">Перший крок до порядку в бухгалтерії</span>
            <h2>Давайте обговоримо бухгалтерію вашого бізнесу</h2>
            <p>Залиште заявку на безкоштовну зустріч-знайомство. Ми зв’яжемося з вами та обговоримо можливості співпраці.</p>
            <ul class="cta-bullets">
                <li>Познайомимося з вашим бізнесом та його потребами</li>
                <li>Визначимо, які бухгалтерські послуги вам необхідні</li>
                <li>Запропонуємо оптимальний формат співпраці</li>
                <li>Обговоримо орієнтовну вартість та наступні кроки</li>
            </ul>
            <p class="cta-note">Зустріч-знайомство безкоштовна та не зобов’язує вас до співпраці.</p>

            <div class="cta-or">
                <span class="cta-or-label">Або зв'яжіться напряму:</span>
                <div class="cta-direct">
                    <a href="tel:+380986073304" class="btn btn-white">📞 +38 (098) 607-33-04</a>
                    <a href="https://t.me/lev_buh" class="btn btn-outline-white" target="_blank" rel="noopener">Telegram</a>
                </div>
            </div>
        </div>

        <form class="form-card" id="form" novalidate>
            <h3>Обговорити співпрацю</h3>

            <input type="text" name="website" class="form-honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">

            <div class="form-row">
                <label for="fName">Ваше ім’я *</label>
                <input type="text" id="fName" name="name" required autocomplete="name">
            </div>

            <div class="form-row">
                <label for="fPhone">Номер телефону *</label>
                <input type="tel" id="fPhone" name="phone" required placeholder="+38 (0__) ___-__-__" autocomplete="tel">
            </div>

            <div class="form-row">
                <label for="fService">Яка послуга вас цікавить?</label>
                <select id="fService" name="service">
                    <option value="">— Оберіть напрям —</option>
                    <option value="Бухгалтерський супровід ТОВ">Бухгалтерський супровід ТОВ</option>
                    <option value="Головний бухгалтер на аутсорсингу">Головний бухгалтер на аутсорсингу</option>
                    <option value="Бухгалтерський супровід ФОП">Бухгалтерський супровід ФОП</option>
                    <option value="Відновлення обліку">Відновлення обліку</option>
                    <option value="Разова послуга або консультація">Разова послуга або консультація</option>
                </select>
            </div>

            <div class="form-row">
                <label for="fMessage">Кілька слів про ваш бізнес (необов’язково)</label>
                <textarea id="fMessage" name="message" rows="3" placeholder="Сфера діяльності, система оподаткування, ваші потреби…"></textarea>
            </div>

            <input type="hidden" name="package" id="fPackage" value="">
            <input type="hidden" name="formToken" value="<?= Yii::$container->get(ConsultingFormToken::class)->issue() ?>">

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
                    <img src="<?= $accountingAsset->baseUrl ?>/images/icon-round.webp" alt="ЛЕВ">
                    <strong>Бухгалтерська агенція «ЛЕВ»</strong>
                </div>
                <p class="footer-tagline">Порядок та відповідальність — основа стабільного бізнесу</p>
                <p class="footer-values">Лад • Експертність • Відповідальність</p>
            </div>

            <div>
                <h4>Послуги</h4>
                <ul>
                    <li><a href="#services">Бухгалтерський супровід ТОВ</a></li>
                    <li><a href="#services">Головний бухгалтер на аутсорсингу</a></li>
                    <li><a href="#services">Бухгалтерський супровід ФОП</a></li>
                    <li><a href="#services">Консультації та разові послуги</a></li>
                </ul>
            </div>

            <div>
                <h4>Контакти</h4>
                <ul>
                    <li><a href="tel:+380986073304">+38 (098) 607-33-04</a></li>
                    <li><a href="mailto:lev.buh.agency@gmail.com">lev.buh.agency@gmail.com</a></li>
                    <li>Харків та вся Україна</li>
                    <li>Пн–Пт 9:00–18:00</li>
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
                © <span id="footerYear">2026</span> Бухгалтерська агенція «ЛЕВ».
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
