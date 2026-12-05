<?php

use yii\bootstrap\Button;
use frontend\modules\main\forms\ContactForm;

/** @var yii\web\View $this */
/** @var ContactForm $model */

$lang = Yii::$app->language;

$this->title = Yii::t('app', 'ЛЕВ Бухгалтерська агенція');

$this->registerMetaTag([
    'name' => 'description',
    'content' => Yii::t('app_home', 'Бухгалтерські послуги в Україні. Повний супровід ФОП та ТОВ.'),
]);
?>

<div id="main-fon" class='text-white fon-title'>
    <div class="container">
        <div class='title-main'>
            <?= Yii::t('app', 'Бухгалтерська') ?><br>
            <?= Yii::t('app', 'агенція "ЛЕВ"') ?>
        </div>
        <div class='small-font title-children'>
            <?= Yii::t('app', 'Порядок та відповідальність —') ?><br>
            <?= Yii::t('app', 'основа стабільного бізнесу') ?>
        </div>
        <div class='consultation-appointment'>
            <?= Button::Widget([
                'label' => Yii::t('app', 'Запис на консультацію'),
                'options' => ['class' => 'btn btn-light modal-button-consulting', 'data-toggle' => 'modal', 'data-target' => '#myModal', 'type' => 'button'],
            ]); ?>
        </div>
    </div>
    <div class='main-fon__photo'></div>
</div>
<div class='container'>
    <div class='body-content'>
        <?= $this->render('../_modal', ['model' => $model]) ?>
        <div class='content-block lev-font-color'>
            <div class='content-block__title  lev-font-color'>
<?= Yii::t('app', 'Про нас') ?>:
            </div>
            <div class="about_us">
                <?php if ($lang === 'uk'): ?>
                    <p>«ЛЕВ» — команда професійних бухгалтерів із багаторічним досвідом у сфері бухгалтерського обліку, оподаткування та фінансів.</p>
                    <p>В основі нашої діяльності — три ключові цінності, закладені в самій назві агенції:</p>
                    <p><strong>Л — Лад.</strong> Системність та порядок у бухгалтерському обліку.</p>
                    <p><strong>Е — Експертність.</strong> Професійні знання, практичний досвід та постійний розвиток.</p>
                    <p><strong>В — Відповідальність.</strong> За якість нашої роботи, дотримання строків та взяті на себе зобов’язання.</p>
                    <p>Ми спеціалізуємося на бухгалтерському та податковому супроводі підприємств оптової торгівлі, виробництва, сфери послуг та фізичних осіб — підприємців. Маємо значний досвід роботи з платниками ПДВ.</p>
                    <p><strong>Наша місія — допомагати підприємцям та бізнесам наводити лад у бухгалтерії та звітності, щоб вони працювали в рамках закону, мали системний облік та контроль процесів.</strong></p>
                    <p>Працюємо в Харкові та дистанційно по всій Україні.</p>
                <?php else: ?>
                    <p>«ЛЕВ» — команда профессиональных бухгалтеров с многолетним опытом в сфере бухгалтерского учета, налогообложения и финансов.</p>
                    <p>Мы специализируемся на бухгалтерском и налоговом сопровождении предприятий оптовой торговли, производства, сферы услуг и физических лиц — предпринимателей. Имеем значительный опыт работы с плательщиками НДС.</p>
                    <p><strong>Наша миссия — помогать предпринимателям и бизнесу наводить порядок в бухгалтерии и отчетности, чтобы они работали в рамках закона, имели системный учет и контроль процессов.</strong></p>
                    <p>Работаем в Харькове и дистанционно по всей Украине.</p>
                <?php endif ?>
            </div>
        </div>
    </div>
</div>
<div class='content-block__bg'>
    <div class="container">
        <div class='content-block__title'><?= Yii::t('app_home', 'Нас обирають') ?>:
        </div>
        <div class='content-block choose'>
            <div class='content-block__item'>
                <p class='content-block__item-header'><?= Yii::t('app_home', 'Малий та середній бізнес (ТОВ, ФОП)'); ?></p>
                <p class='content-block__item-text'>
                    <?= Yii::t('app_home', 'Компанії та підприємці, які прагнуть оптимізувати свою діяльність, зосередитися на основних завданнях та отримати ефективне й професійне ведення обліку та кадрового управління за доступною ціною.') ?>
                </p>
            </div>
            <div class='content-block__item'>
                <p class='content-block__item-header'><?= Yii::t('app_home', 'Фрілансери та самозайняті особи'); ?></p>
                <p class='content-block__item-text'>
                    <?= Yii::t('app_home', 'Фізичні особи — підприємці, які ведуть власний бізнес і прагнуть ефективних рішень для свого обліку та оподаткування.') ?>
                </p>
            </div>
            <div class='content-block__item'>
                <p class='content-block__item-header'><?= Yii::t('app_home', 'Стартапи та нові підприємства'); ?></p>
                <p class='content-block__item-text'>
                    <?= Yii::t('app_home', 'Нові компанії, які потребують експертної допомоги в бухгалтерському та управлінському обліку, але не можуть собі дозволити великий внутрішній штат спеціалістів.') ?>
                </p>
            </div>
            <div class='content-block__item'>
                <p class='content-block__item-header'><?= Yii::t('app_home', 'Сектор некомерційних організацій'); ?></p>
                <p class='content-block__item-text'>
                    <?= Yii::t('app_home', 'Неприбуткові організації, які шукають послуги з обліку та фінансового управління.') ?>
                </p>
            </div>
        </div>

        <div class='content-block__title'>
            <?= Yii::t('app', 'Бухгалтерська агенція "ЛЕВ"') ?> - <?= Yii::t('app', 'це') ?>:
        </div>
        <div class='content-block cw'>
            <div class='content-block__item'>
                <p class='content-block__item-header'><?= Yii::t('app_home', 'Глибокий досвід та професіоналізм') ?></p>
                <p class='content-block__item-text'>
                    <?= Yii::t('app_home', 'Провідні бухгалтери агенції мають досвід роботи понад 16 років та гарантують високу експертизу й точність у веденні обліку для різних галузей.') ?>
                </p>
            </div>
            <div class='content-block__item'>
                <p class='content-block__item-header'><?= Yii::t('app_home', 'Широкий спектр послуг') ?></p>
                <p class='content-block__item-text'>
                    <?= Yii::t('app_home', 'Комплексне обслуговування з бухгалтерського, податкового, управлінського та кадрового обліку для різних видів підприємств.') ?>
                </p>
            </div>
            <div class='content-block__item'>
                <p class='content-block__item-header'><?= Yii::t('app_home', 'Онлайн-обслуговування') ?></p>
                <p class='content-block__item-text'>
                     <?= Yii::t('app_home', 'Надання послуг як в офісі, так і онлайн, що забезпечує максимальну зручність та доступність для клієнтів.') ?>
                </p>
            </div>
            <div class='content-block__item'>
                <p class='content-block__item-header'><?= Yii::t('app_home', 'Індивідуальний підхід') ?></p>
                <p class='content-block__item-text'>
                     <?= Yii::t('app_home', 'Орієнтація на потреби клієнтів різних галузей, що забезпечує персоналізовані рішення та консультації.') ?>
                </p>
            </div>
            <div class='content-block__item'>
                <p class='content-block__item-header'><?= Yii::t('app_home', 'Висока ефективність та швидкість') ?></p>
                <p class='content-block__item-text'>
                     <?= Yii::t('app_home', 'Використання передових технологій для автоматизації процесів та оперативного вирішення завдань.') ?>
                </p>
            </div>
            <div class='content-block__item'>
                <p class='content-block__item-header'><?= Yii::t('app_home', 'Різноманітні галузі обслуговування') ?></p>
                <p class='content-block__item-text'>
                    <?= Yii::t('app_home', 'Досвід роботи з підприємствами торгівлі, виробництва, надання послуг, громадського харчування, IT-сфери та неприбуткових організацій.') ?>
                </p>
            </div>
            <div class='content-block__item'>
                <p class='content-block__item-header'><?= Yii::t('app_home', 'Безпека даних') ?></p>
                <p class='content-block__item-text'>
                    <?= Yii::t('app_home', 'Гарантована безпека та конфіденційність даних клієнтів, що особливо важливо для обробки чутливої фінансової інформації.') ?>
                </p>
            </div>
            <div class='content-block__item'>
                <p class='content-block__item-header'><?= Yii::t('app_home', 'Конкурентоспроможні тарифи') ?></p>
                <p class='content-block__item-text'>
                    <?= Yii::t('app_home', 'Агенція може запропонувати конкурентоспроможні тарифи та гнучку систему оплати для своїх клієнтів.') ?>
                </p>
            </div>
        </div>
    </div>
</div>