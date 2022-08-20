<?php

/* @var $this yii\web\View */

use yii\helpers\Html;

$this->title = $model->title;
$this->registerCssFile(Yii::$app->urlFront->BaseUrl."/css/site.css", [
    'depends' => [\yii\bootstrap4\BootstrapAsset::class]
]);
//$this->params['breadcrumbs'][] = $this->title;
?>
<?php
foreach($sections as $key=>$item){
?>
<?= $item->content ?>
<?php } ?>
