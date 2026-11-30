<?php

declare(strict_types=1);

namespace frontend\modules\lending\assets;

use yii\web\AssetBundle;

final class AccountingAsset extends AssetBundle
{
    public $sourcePath = '@frontend/modules/lending/web/accounting';

    public $css = [
        'css/accounting.css',
    ];

    public $js = [
        'js/accounting.js',
    ];

    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap\BootstrapAsset',
        'yii\bootstrap\BootstrapPluginAsset',
    ];

    public $publishOptions = ['forceCopy' => true];
}
