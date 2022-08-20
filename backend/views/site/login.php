<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \common\models\LoginForm */

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

$this->title = 'Ingresar al Sistema';
?>
<div class="row justify-content-md-center">
        <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>
            <div class="col-md-12">
            <h1><?= Html::encode($this->title) ?></h1>
                
            <?= $form->field($model, 'username')->textInput() ?>

            <?= $form->field($model, 'password')->passwordInput() ?>

            <?= $form->field($model, 'rememberMe')->checkbox() ?>

            <div class="form-group">
                <?= Html::submitButton('<b>Ingresar</b>', ['class' => 'btn btn-primary btn-block', 'name' => 'login-button']) ?>
            </div>
            </div>

        <?php ActiveForm::end(); ?>
</div>