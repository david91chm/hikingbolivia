<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\CmsConfigWebsite */
/* @var $form yii\widgets\ActiveForm */
$this->title = $model->isNewRecord?'Crear':'Modificar';
$selectLanguages = json_decode($model->translations, true);
?>
<div class="cms-config-website-form">
	<h1>Configuración de la Página</h1>
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>
    <div class="row">
    	<div class="col-md-6">
        <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-6">
        <?= $form->field($model, 'domain')->textInput(['maxlength' => true]) ?>
        </div>
    </div>
    
    <div class="row">
    	<div class="col-md-4">
    		<h5>Logo de cabecera</h5>
			<p style="font-size: 0.9rem;">Aparecerá en la página principal. Tamaño recomendado para es de: alto 200px y ancho 200px.</p>
    		<img src="<?= Yii::$app->urlMedia->baseUrl."/images/".$model->logo ?>" class="rounded mx-auto d-block" alt="..." width="120">
        	<br>
        	<?= $form->field($model, 'imageLogo', ['options'=>['class'=>'custom-file']])->fileInput(['class'=>'custom-file-input'])->label($model->logo, ['class'=>'custom-file-label']) ?>
        </div>
        <div class="col-md-4">
			<h5>Favicon</h5>
			<p>Este es el pequeño icono que aparece en las pestañas del navegador, al lado del título.</p>
        	<br/>&nbsp;<br/>&nbsp;<br/>
        	<img src="<?= Yii::$app->urlMedia->baseUrl."/images/".$model->favicon ?>" class="rounded mx-auto d-block" alt="..." width="40">
        	&nbsp;<br/>
        	<?= $form->field($model, 'imageFavicon', ['options'=>['class'=>'custom-file']])->fileInput(['class'=>'custom-file-input', 'accept'=>'.ico'])->label($model->favicon, ['class'=>'custom-file-label']) ?>
        </div>
        <div class="col-md-4">
        	<h5>Marca de agua</h5>
        	<p>Imagen para insertar marca de agua en las imágnes subidas.</p>
        	<img src="<?= Yii::$app->urlMedia->baseUrl."/images/".$model->watermark ?>" class="rounded mx-auto d-block" alt="..." width="120">
        	<br>
        	<?= $form->field($model, 'imageWatermark', ['options'=>['class'=>'custom-file']])->fileInput(['class'=>'custom-file-input'])->label($model->watermark, ['class'=>'custom-file-label']) ?>
        </div>
    </div>
    
    <div class="row">
    	
        <div class="col-md-4">
        	<?= $form->field($model, 'pathFiles')->textInput(['maxlength' => true])->label('Directorio de archivos') ?>
        </div>
        <div class="col-md-6">
        	<?= $form->field($model, 'translations')->hiddenInput() ?>
        	<input class="form-check-input" type=hidden id="lang1" name="CmsConfigWebsite[translations][]" value="es">
        	<?php foreach ($model->languages as $key=>$item) {
        	    $checked = $key=='es'?'checked':'';
        	    $checked = isset($selectLanguages[$key])?'checked':'';
        	    $disabled = $key=='es'?'disabled':'';
        	    ?>
        	    <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" id="lang_<?= $key ?>" <?= $checked." ".$disabled ?> name="CmsConfigWebsite[translations][]" value="<?= $key ?>">
                  <label class="form-check-label" for="lang_<?= $key ?>"><?= $item['name'] ?></label>
                </div>
        	<?php } ?>
        	
        	
        </div>
        <div class="col-md-4">
        	<br/>
        	<?php //$form->field($model, 'active')->checkbox() ?>
        </div>
    </div>

    

    

    

    

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
