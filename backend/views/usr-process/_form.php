<?php

use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* //@var $model backend\models\UsrProces */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="usr-process-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'module')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'route')->textInput(['maxlength' => true, 'readonly'=>true]) ?>

    <?= $form->field($model, 'description')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'typeAccess')->dropDownList($model->getAccessList()) ?>

    <?php ActiveForm::end(); ?>

</div>
