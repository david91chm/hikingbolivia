<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\CmsConfigWebsite */
/* @var $form yii\widgets\ActiveForm */
$this->title = $model->isNewRecord?'Crear':'Modificar';
$selectLanguages = json_decode($model->translations, true);
/*$this->registerJs('
$("input.form-check-input").change(function() {
    //count only checked checkbox
    var lang = $("#cmsconfigwebsite-langdefault").val();
    var t = $(".form-check-input:checked").length;
    $("#cmsconfigwebsite-langdefault").find("option").remove();
    $(".form-check-input:checked").each(function(ind, elm){
        $("#cmsconfigwebsite-langdefault").append("<option value="+$(this).val()+" "+($(this).val()==lang?"selected":"")+">"+$(elm).next().text()+"</option>");
    });
    //alert(lang+" - "+t);
});
');
$listLang = [];
foreach ($selectLanguages as $key => $item) {
    $listLang[$key] = $item["name"];
}*/
?>
<div class="cms-config-website-form pr-5 pl-5">
	<h1>Configuración de la Página</h1>
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data', 'class'=>'']]); ?>
    <div class="row">
    	<div class="col-md-5">
        <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'keywords')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-md-7">
        	<?= $form->field($model, 'description')->textarea(['maxlength' => true, 'rows'=>4]) ?>
        </div>
    </div>
    
    <div class="row">
    	<div class="col-md-4">
    		<h5>Logo de cabecera</h5>
			<small>Aparecerá en la página principal. Tamaño recomendado para es de: alto 200px y ancho 200px.</small>
    		<img src="<?= Yii::$app->urlMedia->baseUrl."/images/".$model->logo ?>" class="rounded mx-auto d-block" alt="..." width="120">
        	<br>
        	<?= $form->field($model, 'imageLogo', ['options'=>['class'=>'custom-file']])->fileInput(['class'=>'custom-file-input'])->label($model->logo, ['class'=>'custom-file-label']) ?>
        </div>
        <div class="col-md-4">
			<h5>Favicon</h5>
			<small>Este es el pequeño icono que aparece en las pestañas del navegador, al lado del título.</small>
        	<br/>&nbsp;<br/>&nbsp;<br/>&nbsp;<br/>
        	<img src="<?= Yii::$app->urlMedia->baseUrl."/images/".$model->favicon ?>" class="rounded mx-auto d-block" alt="..." width="40">
        	&nbsp;<br/>
        	<?= $form->field($model, 'imageFavicon', ['options'=>['class'=>'custom-file']])->fileInput(['class'=>'custom-file-input', 'accept'=>'.ico'])->label($model->favicon, ['class'=>'custom-file-label']) ?>
        </div>
        <div class="col-md-4">
        	<h5>Marca de agua</h5>
        	<small>Imagen para insertar marca de agua en las imágenes subidas.</small>
        	<img src="<?= Yii::$app->urlMedia->baseUrl."/images/".$model->watermark ?>" class="rounded mx-auto d-block" alt="..." width="120">
        	<br>
        	<?= $form->field($model, 'imageWatermark', ['options'=>['class'=>'custom-file']])->fileInput(['class'=>'custom-file-input'])->label($model->watermark, ['class'=>'custom-file-label']) ?>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
        	<?= $form->field($model, 'translations', ['options'=>['class'=>'mt-3 mb-0']])->hiddenInput() ?>
        	<input class="form-check-input" type=hidden id="lang1" name="CmsConfigWebsite[translations][]" value="es">
        	<?php foreach ($model->languages as $key=>$item) {
        	    $checked = $key=='es'?'checked':'';
        	    $checked = isset($selectLanguages[$key])?'checked':'';
        	    $disabled = $key=='es'?'disabled':'';
        	    ?>
        	    <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" id="lang_<?= $key ?>" <?= $checked." ".$disabled ?> name="CmsConfigWebsite[translations][]" value="<?= $key ?>">
                  <label class="form-check-label" for="lang_<?= $key ?>">
                  	<img src="<?= Yii::$app->urlMedia->baseUrl."/images/".$item["icon"] ?>" width="25">
                  	<?= $item['name'] ?>
                  	</label>
                </div>
        	<?php } ?>
        	
        	
        </div>
        <div class="col-md-4">
        	<?php //$form->field($model, 'active')->checkbox() ?>
        	<?php //$form->field($model, 'langDefault')->dropDownList($listLang) ?>
        </div>
    </div>

    

    

    

    

    <div class="form-group"><br>
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
