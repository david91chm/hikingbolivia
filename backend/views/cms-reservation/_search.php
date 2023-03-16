<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\search\CmsReservationSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="cms-reservation-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'dateTo') ?>

    <?= $form->field($model, 'travelers') ?>

    <?= $form->field($model, 'message') ?>

    <?= $form->field($model, 'dateIn') ?>

    <?php // echo $form->field($model, 'personId') ?>

    <?php // echo $form->field($model, 'packageId') ?>

    <?php // echo $form->field($model, 'status') ?>

    <?php // echo $form->field($model, 'serverInfo') ?>

    <div class="form-group">
        <?= Html::submitButton('Buscar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
