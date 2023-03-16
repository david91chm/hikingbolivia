<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model backend\models\CmsMenu */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="cms-menu-form">

    <?php $form = ActiveForm::begin(); ?>

	<div class="row">
		<div class="col-md-12">
    		<label>Traducciones: </label>
    		<?php $languages = json_decode($config->translations, true); unset($languages->es);?>
    		<div class="btn-group language">
              <?php foreach ($languages as $key=>$lang) { ?>
              <a href="<?= \yii\helpers\Url::to([$key=="es"?'update':'language', 'id'=>$model->menuId, 'lang'=>$key]) ?>" class="btn <?= $key==$model->language?'btn-primary disabled':'btn-outline-primary' ?>">
              	<img src="<?= Yii::$app->urlMedia->baseUrl."/images/".$lang["icon"] ?>" width="20"> 
              	<?= $lang["name"] ?>
              </a>
    		<?php } ?>
            </div>
    	</div>
	</div>
	
	<div class="row">
		<div class="col-md-6">
			<?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
		</div>
		<div class="col-md-6">
			<?= $form->field($model, 'linkUrl')->textInput(['maxlength' => true, 'id'=>'none', 'disabled'=>true]) ?>
		</div>
	</div>
	
	<div class="row">
		<div class="col-md-2">
			<label>&nbsp;</label>
			<?= $form->field($model, 'visible')->checkbox(['disabled'=>true]) ?>
		</div>
	</div>
    <!--div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div-->

    <?php ActiveForm::end(); ?>

</div>
