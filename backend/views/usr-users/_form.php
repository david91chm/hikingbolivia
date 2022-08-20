<?php

use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\UsrUsers */
/* @var $form yii\widgets\ActiveForm */
$profiles = \backend\models\UsrProfile::find()->andWhere(['!=', 'id', 1])->all();
$optionProfiles = \yii\helpers\ArrayHelper::map($profiles, 'id', 'profile');
?>

<div class="users-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>

    <?= $model->isNewRecord?$form->field($model, 'password_hash')->passwordInput(['maxlength' => true]):'' ?>

    <?= $form->field($model, 'email')->textInput(['maxlength' => true]) ?>
	<div class="row">
    <?= $form->field($model, 'status', ['options'=>['class'=>'col-md-5']])->dropDownList($model->getStatusList()) ?>

    <?= $form->field($model, 'profileId', ['options'=>['class'=>'col-md-7']])->dropDownList($optionProfiles, ['prompt'=>'Seleccione']) ?>
	</div>
    <?php ActiveForm::end(); ?>

</div>
