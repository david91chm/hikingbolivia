<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
$profiles = \backend\models\UsrProfile::find()->andWhere(['!=', 'id', 1])->all();
$optionProfiles = \yii\helpers\ArrayHelper::map($profiles, 'id', 'profile');
/* @var $this yii\web\View */
///* @var $model backend\models\search\UsersSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="users-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

    <?= $form->field($model, 'username') ?>

    <?= $form->field($model, 'email') ?>

    <div class="row">
    <?= $form->field($model, 'status', ['options'=>['class'=>'col-md-6']])->dropDownList($model->getStatusList(), ['prompt'=>'...']) ?>
	
    <?= $form->field($model, 'profileId', ['options'=>['class'=>'col-md-6']])->dropDownList($optionProfiles, ['prompt'=>'...']) ?>
	</div>
	<br/>
    <?php // echo $form->field($model, 'loginData') ?>

    <div class="form-group">
        <?= Html::submitButton('Buscar', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
