<?php

namespace app\assets;

use yii\web\AssetBundle;

/**
 * Flat Able Template Asset Bundle
 * Load CSS and JS from dist folder (same level as backend)
 */
class FlatAbleAsset extends AssetBundle
{
    // Point to the actual dist folder location
    public $sourcePath = '@app/../dist/assets';

    public $css = [
        'fonts/tabler-icons.min.css',
        'fonts/feather.css',
        'fonts/fontawesome.css',
        'fonts/material.css',
        'css/style.css',
        'css/style-preset.css',
    ];

    public $js = [
        'js/plugins/popper.min.js',
        'js/plugins/simplebar.min.js',
        'js/plugins/bootstrap.min.js',
        'js/fonts/custom-font.js',
        'js/pcoded.js',
        'js/plugins/feather.min.js',
    ];

    public $depends = [
        'yii\web\YiiAsset',
    ];
}
