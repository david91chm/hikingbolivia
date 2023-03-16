<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\search\CmsGallerySearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="cms-slider-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'title') ?>

    <?= $form->field($model, 'fileName') ?>

    <?= $form->field($model, 'caption') ?>

    <?= $form->field($model, 'linkUrl') ?>

    <?php // echo $form->field($model, 'translations') ?>

    <?php // echo $form->field($model, 'typeContent') ?>

    <?php // echo $form->field($model, 'contentId') ?>

    <?php // echo $form->field($model, 'sorterAt') ?>

    <div class="form-group">
        <?= Html::submitButton('Buscar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
