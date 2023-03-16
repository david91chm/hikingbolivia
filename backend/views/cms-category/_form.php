<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\CmsCategory */
/* @var $form yii\widgets\ActiveForm */
$imagePath = Yii::$app->urlMedia->baseUrl."/images/".$model->banner;
if($model->id){
    $imagePath = Yii::$app->urlMedia->baseUrl."/uploads/m/".$model->banner;
}
?>

<div class="cms-category-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
	<div class="row">
		<div class="col-md-12">
    		<label>Traducciones: </label>
    		<?php $languages = json_decode($config->translations, true); unset($languages->es);?>
    		<div class="btn-group language">
              <?php foreach ($languages as $key=>$lang) { ?>
              <a href="<?= $key==$model->language?'#': \yii\helpers\Url::to(['language', 'id'=>$model->id, 'lang'=>$key]) ?>" class="btn <?= $key==$model->language?'btn-primary':'btn-outline-primary' ?> <?= $key==$model->isNewRecord?'disabled':'' ?> ">
              	<img src="<?= Yii::$app->urlMedia->baseUrl."/images/".$lang["icon"] ?>" width="20"> 
              	<?= $lang["name"] ?>
              </a>
    		<?php } ?>
            </div>
    	</div>
		<?= $form->field($model, 'title', ['options'=>['class'=>'col-md-6']])->textInput(['maxlength' => true, 'placeholder'=>'Título de la categoría']) ?>
		<div class="col-md-6">
    		
    		<img id="imageView" src="<?= $imagePath ?>" class="rounded mx-auto d-block" alt="..." style="max-width:75%; max-height: 350px">
			<?= $form->field($model, 'imageFile', ['options'=>['class'=>'custom-file']])->fileInput(['class'=>'custom-file-input', 'accept'=>'.png, .jpg, .jpeg'])->label($model->banner, ['class'=>'custom-file-label']) ?>
		</div>
    	<?= $form->field($model, 'url', ['options'=>['class'=>'col-md-6']])->textInput(['maxlength' => true, 'placeholder'=>'Enlace amigable para la navegación']) ?>
	</div>
	<div class="row">
		<?= $form->field($model, 'description', ['options'=>['class'=>'col-md-8']])->textarea(['rows' => 1, 'placeholder'=>'Descripción breve de la categoría'])->label('Descripción (Opcional)') ?>
		
		<?= $form->field($model, 'visible', ['options'=>['class'=>'col-md-4']])->checkbox() ?>
		<?php //$form->field($model, 'translations')->textarea(['rows' => 1]) ?>
	</div>

    <?php //$form->field($model, 'categoryId')->textInput() ?>

    

    <!--div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div-->

    <?php ActiveForm::end(); ?>

</div>
