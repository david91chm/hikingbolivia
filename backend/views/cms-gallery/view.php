<?php
/* @var $this yii\web\View */
/* @var $model backend\models\CmsGallery */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Cms Sliders', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="text-center">

    <img src="<?= Yii::$app->urlMedia->baseUrl."/uploads/m/".$model->fileName ?>" class="float-none" alt="..." style="width: 90%; min-height: 450px; max-height: 550px;">

</div>
