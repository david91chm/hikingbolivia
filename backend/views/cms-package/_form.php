<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use backend\models\CmsCategory;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model backend\models\CmsPackage */
/* @var $form yii\widgets\ActiveForm */
$this->title = ($model->isNewRecord?"Crear":"Modificar")." Paquete";
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/crud/CmsPackageForm.js",['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile(Yii::$app->urlMedia->BaseUrl."/plugins/ckeditor/ckeditor.js");
$categoryItems = CmsCategory::find()->all();
$optionsCategory = \yii\helpers\ArrayHelper::map($categoryItems, "id", "title");
$translations = json_decode($config->translations, true);
unset($translations["es"]);
?>

<div class="cms-package-form jumbotron pt-2">

    <?php $form = ActiveForm::begin(['options'=>['class'=>'card-body1']]); ?>
	<div class="row">
		<div class="col-md-12">
			<div class="col-md-12">
            <?php if(isset($model->package)){ ?>
            <div class="btn-group" role="group" aria-label="Basic example">
            	<a href="<?= Url::to(['update', 'id'=>$model->packageId]) ?>" class="btn btn-outline-primary">Español</a>
              <?php foreach ($translations as $code=>$name) { ?>
              <a href="<?= Url::to(['language', 'id'=>$model->packageId, 'lang'=>$code]) ?>" class="btn btn-outline-primary <?= $model->language==$code?'active':'' ?>"><?= $name ?></a>
              <?php } ?>
            </div>
            <?php }
            else{ ?>
            <div class="btn-group" role="group" aria-label="Basic example">
            	<a type="button" class="btn btn-outline-primary active">Español</a>
              <?php foreach ($translations as $code=>$name) { ?>
              <a href="<?= Url::to(['language', 'id'=>$model->id, 'lang'=>$code]) ?>" class="btn btn-outline-primary"><?= $name ?></a>
              <?php } ?>
            </div>
            <?php } ?>
        </div>
		</div>
		<div class="col-md-5">
			<h3>Datos del paquete</h3>
			 <?= $form->field($model, 'title', ['options'=>['class'=>'col-md-121 pr-0']])->textInput(['maxlength' => true]) ?>
			 
			 <?= $form->field($model, 'categoryId', ['options'=>['class'=>'col-md-51 pr-40']])->dropDownList($optionsCategory, ['prompt'=>'Category', 'disabled'=>$model->packageId?true:false]) ?>
			 
			 <?= $form->field($model, 'price', ['options'=>['class'=>'col-md-22']])->textInput(['maxlength' => true, 'disabled'=>$model->packageId?true:false, 'value' => $model->packageId?$model->package->price:$model->price]) ?>
			 
			 <?= $form->field($model, 'publish', ['options'=>['class'=>'col-md-2', 'style'=>'padding-top: 30px;']])->checkbox(['disabled'=>$model->packageId?true:false]) ?>
			 
			 <?= $form->field($model, 'gps', ['options'=>['class'=>'col-md-55 pr-4 ']])->textarea(['rows' => 1, 'disabled'=>$model->packageId?true:false]) ?>
		</div>
		<div class="col-md-2">
		
		</div>
		<div class="col-md-5">
			<h3>Posicionamiento SEO</h3>
			<?php //!$model->packageId?$form->field($model, 'url', ['options'=>['class'=>'col-md-52 pr-42']])->textInput(['maxlength' => true]):'<label>Enlace</label><p class="form-control '.($model->packageId?'disabled':'').'" style="display: flex;white-space: nowrap;overflow: hidden;" >'.$model->package->url.'</p>' ?>
			<?= $form->field($model, 'url', ['options'=>['class'=>'col-md-52 pr-42']])->textInput(['id'=>$model->packageId?'cmspackage-url-'.$model->language:'cmspackage-url', 'maxlength' => true, 'disabled'=>$model->packageId?true:false]) ?>
			
        	<?= $form->field($model, 'description', ['options'=>['class'=>'col-md-52 pr-42']])->textarea(['rows' => 2, 'disabled'=>$model->packageId?true:false, 'value' => $model->packageId?$model->package->description:$model->description]) ?>
    
        	<?= $form->field($model, 'keywords', ['options'=>['class'=>'col-md-52 pr-42']])->textarea(['rows' => 2, 'placeholder'=>'hiking bolivia, turismo, huayna potosí', 'disabled'=>$model->packageId?true:false, 'value' => $model->packageId?$model->package->keywords:$model->keywords]) ?>
		</div>
    </div>

    <?php //$form->field($model, 'promotions')->textarea(['rows' => 1]) ?>
    <br/>
    <div class="card">
	  <div class="card-header">
        <h3 class="card-title">
        	<b>Contenido</b> 
        </h3><button type="button" class="btn btn-success float-right" id="addItemSection"><i class="fas fa-plus-circle"></i> Agregar bloque</button>
      </div>
      <div class="card-body" id="pageContent">     
        <?php if($model->contents){
            foreach ($model->contents as $item) { ?>
            <div class="section sectionPages" data-section='' data-id="<?= $item->id ?>">
                <input type="hidden" class="form-control" name="sections[id][]" value="<?= $item->id ?>">
                <input type="text" class="form-control itemTitle" name="sections[title][]" value="<?= $item->title ?>" placeholder="Título">
                <input type="hidden" class="form-control" name="sections[content][]" value="<?= htmlspecialchars($item->content) ?>">
                <button class="btn btn-light deleteItem" type="button"><i class="fas fa-trash-alt text-danger"></i></button>
                <div class="contentSection" contenteditable="true" oninput="getContent(event)">
                	<?= $item->content ?> 
                </div>
            </div>
            <?php }
        }
        else { ?>
        <div class="section sectionPages" data-section='{"id":"", "title":"", "content":""}'>
            <input type="hidden" placeholder="id" class="form-control" name="sections[id][]">
            <input type="text" placeholder="Título" class="form-control itemTitle" name="sections[title][]">
            <input type="hidden" placeholder="content" class="form-control" name="sections[content][]" value="<?= '<p>Nuevo Contenido</p>' ?>">
            <button class="btn btn-light deleteItem" type="button" ><i class="fas fa-trash-alt text-danger"></i></button>
            <div class="contentSection" contenteditable="true" oninput="getContent(event)">
            	Nuevo Contenido 
            </div>
        </div>
        <?php } ?>
        
      </div>
</div>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<div id="myModalDel" class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Eliminar elemento</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      	<div class="alert alert-danger" role="alert">
        	<i class="fas fa-info-circle"></i> ¿Estás seguro de eliminar?
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-danger deleteItemAccept">Eliminar</button>
      </div>
    </div>
  </div>
</div>
