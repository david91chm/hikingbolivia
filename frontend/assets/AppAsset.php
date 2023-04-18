<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';
    public $css = [
        //'css/site.css',
        //'fonts/icomoon/style.css',
        //'css/jquery.fancybox.min.css',
        'css/aos.css',
        //'fonts/icomoon/style.css',
        //'fonts/flaticon/font/flaticon.css',
        'css/style.css'
    ];
    //public $jsOptions = ['position' => \yii\web\View::POS_HEAD];
    public $js = [
        //'js/jquery-3.3.1.min.js',
        //'js/popper.min.js',
        //'js/bootstrap.min.js',
        //'js/owl.carousel.min.js',
        //'js/jquery.sticky.js',
        //'js/jquery.waypoints.min.js',
        //'js/jquery.animateNumber.min.js',
        //'js/jquery.fancybox.min.js',
        //'js/jquery.easing.1.3.js',
        //['js/aos.js', 'position' => \yii\web\View::POS_END, 'depends' => ['\yii\bootstrap4\BootstrapPluginAsset']],
        //'js/main.js',
    ];
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap4\BootstrapPluginAsset',
    ];
}
