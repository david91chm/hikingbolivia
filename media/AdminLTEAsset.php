<?php
namespace media;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class AdminLTEAsset extends AssetBundle
{
    public $sourcePath = '@media/plugins/adminLTE';
    //public $baseUrl = '@media/plugins/adminLTE';
    public $css = [
        //'css/site.css',
        'dist/css/adminlte.css'
    ];
    public $js = [
        'plugins/bootstrap/js/bootstrap.bundle.min.js',
        'dist/js/adminlte.js'
    ];
    public $depends = [
        '\yii\web\JqueryAsset'
    ];
}