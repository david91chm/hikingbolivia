<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\search\CmsMenuSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="cms-menu-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'title') ?>

    <?= $form->field($model, 'typeLink') ?>

    <?= $form->field($model, 'linkUrl') ?>

    <?= $form->field($model, 'target') ?>

    <?php // echo $form->field($model, 'menuId') ?>

    <?php // echo $form->field($model, 'sorterAt') ?>

    <?php // echo $form->field($model, 'visible') ?>

    <?php // echo $form->field($model, 'translations') ?>

    <?php // echo $form->field($model, 'extraAttr') ?>

    <div class="form-group">
        <?= Html::submitButton('Buscar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
