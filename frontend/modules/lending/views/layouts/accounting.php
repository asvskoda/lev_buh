<?php

use frontend\modules\lending\assets\AccountingAsset;
use yii\bootstrap\Html;
use yii\helpers\Url;
use yii\web\View;

/** @var View $this */
/** @var string $content */

$accountingAsset = AccountingAsset::register($this);

$this->registerLinkTag(['rel' => 'canonical', 'href' => Url::canonical()]);
$this->registerLinkTag(['rel' => 'preconnect', 'href' => 'https://fonts.googleapis.com']);
$this->registerLinkTag(['rel' => 'preconnect', 'href' => 'https://fonts.gstatic.com', 'crossorigin' => true]);
$this->registerLinkTag([
    'rel' => 'stylesheet',
    'href' => 'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap',
]);
$this->registerLinkTag([
    'rel' => 'icon',
    'type' => 'image/webp',
    'href' => $accountingAsset->baseUrl . '/images/icon-round.webp',
]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="no-js">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <script>document.documentElement.classList.remove('no-js');</script>
</head>
<body>
<?php $this->beginBody() ?>
<?= $content ?>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
