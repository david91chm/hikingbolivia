<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\CmsPackageContent */

$this->title = 'Create Cms Package Content';
$this->params['breadcrumbs'][] = ['label' => 'Cms Package Contents', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cms-package-content-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
