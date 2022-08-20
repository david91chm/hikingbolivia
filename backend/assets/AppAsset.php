<?php

namespace backend\assets;

use yii\web\AssetBundle;

/**
 * Main backend application asset bundle.
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        //'css/site.css',
        //'css/dashboard.css',
        //'/media/fa-icons/css/fontawesome.css'
    ];
    public $js = [
    ];
    public $depends = [
        /*'yii\web\YiiAsset',
        'yii\bootstrap4\BootstrapAsset',
		'yii\bootstrap4\BootstrapPluginAsset'*/
        'yii\web\YiiAsset',
        'media\AdminLTEAsset',
    ];
}
