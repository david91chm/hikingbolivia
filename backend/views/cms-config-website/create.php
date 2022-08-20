<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\CmsConfigWebsite */

$this->title = 'Create Cms Config Website';
$this->params['breadcrumbs'][] = ['label' => 'Cms Config Websites', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cms-config-website-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
