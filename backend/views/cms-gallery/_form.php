<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\CmsGallery */
/* @var $form yii\widgets\ActiveForm */
$imagePath = Yii::$app->urlMedia->baseUrl."/images/".$model->fileName;
if($model->id){
    $imagePath = Yii::$app->urlMedia->baseUrl."/uploads/m/".$model->fileName;
}
?>

<div class="cms-slider-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
    <img id="imageView" src="<?= $imagePath ?>" class="rounded mx-auto d-block" alt="..." style="max-width:75%; max-height: 350px">
	
	<div class="row justify-content-center">
		<div class="col-md-6">
			<?= $form->field($model, 'imageFile', ['options'=>['class'=>'custom-file']])->fileInput(['class'=>'custom-file-input', 'accept'=>'.png, .jpg, .jpeg'])->label($model->fileName, ['class'=>'custom-file-label']) ?>
		</div>
		
	</div><br>
	
	<div class="row">
		<div class="col-md-3">
			<?= $form->field($model, 'typeContent')->dropDownList($model->listTypeContent, ['maxlength' => true]) ?>
		</div>
		<div class="col-md-4">
			<?= $form->field($model, 'contentId')->textInput() ?>
		</div>
		<div class="col-md-5">
			<?= $form->field($model, 'linkUrl')->textInput(['maxlength' => true, 'placeholder'=>'https://ejemplo.com/questions/' ]) ?>
		</div>
	</div>
	
	<div class="row">
		<div class="col-md-5">
			<?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
		</div>
		<div class="col-md-7">
			<?= $form->field($model, 'caption')->textInput(['rows' => 1]) ?>
		</div>
	</div>
    <!--div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div-->

    <?php ActiveForm::end(); ?>

</div>
