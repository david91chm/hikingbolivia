<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model backend\models\CmsMenu */
/* @var $form yii\widgets\ActiveForm */
$menuParentsOptions = \yii\helpers\ArrayHelper::map($menuParents, "id", "title");

?>

<div class="cms-menu-form">

    <?php $form = ActiveForm::begin(); ?>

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
		<div class="col-md-5">
			<?= $form->field($model, 'typeLink')->dropDownList($model->listTypeContent, ['prompt' => '...', 'disabled'=>$model->id==1?true:false]) ?>
		</div>
		<div class="col-md-7">
			  <div id="item-page" class="form-group itemLink <?= $model->typeLink=='page'?'d-block':'d-none' ?>" data-url="<?= Url::to(['pages']) ?>">
                <label for="">Pagína</label>
                <?= Html::dropDownList('contentId', null, ['page'=>'Página1'], ['class'=>'form-control']) ?>
                <small id="emailHelp" class="form-text text-muted"></small>
              </div>
              <div id="item-category" class="form-group itemLink <?= $model->typeLink=='category'?'d-block':'d-none' ?>" data-url="<?= Url::to(['categories']) ?>">
                <label for="">Categoría</label>
                <?= Html::dropDownList('contentId', null, ['page'=>'Página1'], ['class'=>'form-control']) ?>
                <small id="emailHelp" class="form-text text-muted"></small>
              </div>
              <div id="item-package" class="form-group itemLink <?= $model->typeLink=='package'?'d-block':'d-none' ?>" data-url="<?= Url::to(['packages']) ?>">
                <label for="">Paquete</label>
                <?= Html::dropDownList('contentId', null, ['page'=>'Página1'], ['class'=>'form-control']) ?>
                <small id="emailHelp" class="form-text text-muted"></small>
              </div>
              <?php /*Html::dropDownList('category', 1, ['opcion1', 'opcion 2', 'opcion 3', 'opcion 4', 'opcion 5'], [
                   'options' => [
                        ['class' => 'yourClass', 'style'=> 'yourStyle'],
                        ['class' => 'url-dsfdsf', 'label' => 'value 2'],
                    ]
                ])*/ ?>
              
		</div>
	</div>
	
	<div class="row">
		<div class="col-md-6">
			<?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
		</div>
		<div class="col-md-6">
			<?= $form->field($model, 'linkUrl')->textInput(['maxlength' => true, 'disabled'=>$model->id==1?true:false]) ?>
		</div>
	</div>
	
	<div class="row">
		<div class="col-md-5">
			<?= $form->field($model, 'target')->dropDownList($model->listTarget) ?>
		</div>
		<div class="col-md-5">
			<?= $form->field($model, 'menuId')->dropDownList($menuParentsOptions, ['prompt'=>count($menuParentsOptions)>0?null:'Menú principal']) ?>
		</div>
		<div class="col-md-2">
			<label>&nbsp;</label>
			<?= $form->field($model, 'visible')->checkbox() ?>
		</div>
	</div>
    <!--div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div-->

    <?php ActiveForm::end(); ?>

</div>
