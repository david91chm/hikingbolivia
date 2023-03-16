<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\CmsConfigTemplate */

$this->title = 'Create Cms Config Template';
$this->params['breadcrumbs'][] = ['label' => 'Cms Config Templates', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cms-config-template-create pl-5 pr-5">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
