<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\search\CmsConfigTemplateSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="cms-config-template-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'templateId') ?>

    <?= $form->field($model, 'sectionName') ?>

    <?= $form->field($model, 'typeContent') ?>

    <?php // echo $form->field($model, 'contentHtml') ?>

    <?php // echo $form->field($model, 'translations') ?>

    <?php // echo $form->field($model, 'configStyle') ?>

    <?php // echo $form->field($model, 'lengthData') ?>

    <div class="form-group">
        <?= Html::submitButton('Buscar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
