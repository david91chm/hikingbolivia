<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\CmsReservation */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="cms-reservation-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'dateTo')->textInput() ?>

    <?= $form->field($model, 'travelers')->textInput() ?>

    <?= $form->field($model, 'message')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'dateIn')->textInput() ?>

    <?= $form->field($model, 'personId')->textInput() ?>

    <?= $form->field($model, 'packageId')->textInput() ?>

    <?= $form->field($model, 'status')->textInput() ?>

    <?= $form->field($model, 'serverInfo')->textarea(['rows' => 6]) ?>

    <!--div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div-->

    <?php ActiveForm::end(); ?>

</div>
