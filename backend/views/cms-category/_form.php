<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\CmsCategory */
/* @var $form yii\widgets\ActiveForm */
$translations = json_decode($model->translations, true);
?>

<div class="cms-category-form">

    <?php $form = ActiveForm::begin(); ?>
	<div class="row">
		<?= $form->field($model, 'title', ['options'=>['class'=>'col-md-6']])->textInput(['maxlength' => true, 'placeholder'=>'Título de la categoría']) ?>
		<div class="col-md-6">
    		<label>Traducciones</label>
    		<?php $languages = json_decode($config->translations); unset($languages->es);?>
    		<?php foreach ($languages as $key=>$name) { ?>
    		      <div class="form-group row">
                    <label for="translate_<?= $key ?>" class="col-sm-3 col-form-label"><?= $name ?></label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control" id="translate_<?= $key ?>" name="CmsCategory[translations][<?= $key ?>]" placeholder="" required="required" value="<?= isset($translations[$key])?$translations[$key]:'' ?>">
                    </div>
                  </div>
    		<?php } ?>		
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
