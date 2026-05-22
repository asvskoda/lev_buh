<?php

declare(strict_types=1);

namespace frontend\modules\main\assets;

use yii\web\AssetBundle;

final class LendingAsset extends AssetBundle
{
    public $sourcePath = '@frontend/modules/main/web/lending';

    public $css = [
        'css/lending.css',
    ];

    public $js = [
        'js/lending.js',
    ];

    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap\BootstrapAsset',
        'yii\bootstrap\BootstrapPluginAsset',
    ];

    public $publishOptions = ['forceCopy' => true];
}
