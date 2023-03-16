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
                Traducciones:
                <div class="dropdown">
                  <button class="btn btn-outline-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                    <img src="<?= Yii::$app->urlMedia->baseUrl."/images/".$translations[$model->language]["icon"] ?>" width="20"> <?= $translations[$model->language]["name"] ?>
                  </button>
                  <div class="dropdown-menu">
                  <a href="<?= Url::to(['update', 'id'=>$model->package->id]) ?>" class="dropdown-item"><img src="<?= Yii::$app->urlMedia->baseUrl."/images/lang-es.png" ?>" width="20"> Español</a>
                    <?php foreach ($translations as $code=>$lang) {
                        if($code!=$model->language){ ?>
                  	<a href="<?= Url::to(['language', 'id'=>$model->id, 'lang'=>$code]) ?>" class="dropdown-item"><img src="<?= Yii::$app->urlMedia->baseUrl."/images/".$lang["icon"] ?>" width="20"> <?= $lang["name"] ?></a>
                  <?php }
                    } ?>
                  </div>
                </div>
            </div>
		</div>
		<div class="col-md-7">
			 <?= $form->field($model, 'title', ['options'=>['class'=>'col-md-121 pr-0']])->textInput(['maxlength' => true]) ?>
			 <?= $form->field($model, 'description', ['options'=>['class'=>'col-md-52 pr-42']])->textarea(['rows' => 2]) ?>
    
        	<?= $form->field($model, 'keywords', ['options'=>['class'=>'col-md-52 pr-42']])->textarea(['rows' => 2, 'placeholder'=>'hiking bolivia, turismo, huayna potosí']) ?>
		</div>
    </div>

    <?php //$form->field($model, 'promotions')->textarea(['rows' => 1]) ?>
    <!--br/>
    <div class="card">
	  <div class="card-header">
        <h3 class="card-title">
        	<b>Galería</b> 
        </h3>
      </div>
      <div class="card-body" id="galleryContent">
			<div class="row">
        <?php if($model->package->galleries){ ?>
        	
            <?php foreach ($model->package->galleries as $item) { ?>
            <div class="col-md-3">
            
            	<div class="card" style="width: 100%;">
                	<img src="<?= Yii::$app->urlMedia->baseUrl."/uploads/m/".$item->fileName ?>" class="card-img-top mx-auto d-block" alt="..." style="max-height: 100px; min-height: 100px;">
                </div>
                            	
            </div>
            <?php } ?>
        <?php }
        else { ?>
        <h5 class="card-title">No hay fotos en la galería</h5>
        <?php } ?>
        </div>
      </div>
</div-->
    
    <br>
    <div class="card">
	  <div class="card-header">
        <h3 class="card-title">
        	<b>Contenido</b> 
        </h3>
      </div>
      <div class="card-body" id="pageContent">     
        <?php
        foreach ($model->days as $item) { ?>
        <div class="section sectionPages" data-section='' data-id="<?= $item->id ?>">
            <input type="hidden" class="form-control" name="sections[id][]" value="<?= $item->id ?>">
            <input type="text" class="form-control itemTitle" name="sections[title][]" value="<?= $item->title ?>" placeholder="Título">
            <input type="hidden" class="form-control" name="sections[content][]" value="<?= htmlspecialchars($item->content) ?>">
            <button class="btn btn-light deleteItem <?= isset($model->package)?'d-none':'d-block' ?>" type="button"><i class="fas fa-trash-alt text-danger"></i></button>
            <div class="contentSection" contenteditable="true" oninput="getContent(event)">
            	<?= $item->content ?> 
            </div>
        </div>
        <?php } ?>
        
      </div>
</div>

	<div class="card">
	  <div class="card-header">
        <h3 class="card-title">
        	<b>Indicaciones</b> 
        </h3>
      </div>
      <div class="card-body" id="pageIndications">
        <?php if($model->indications){ ?>
        	<div class="row">
                <?php foreach ($model->indications as $item) { ?>
                <div class="section sectionPages col-6" data-section='' data-id="<?= $item->id ?>">
                    <input type="hidden" class="form-control" name="sections[id][]" value="<?= $item->id ?>">
                    <input type="hidden" class="form-control" name="sections[typeContent][]" value="<?= $item->typeContent ?>" placeholder="typeContent">
                    <input type="text" class="form-control itemTitle" name="sections[title][]" value="<?= $item->title ?>" placeholder="Título" style="font-weight: bold">
                    <input type="hidden" class="form-control" name="sections[content][]" value="<?= htmlspecialchars($item->content) ?>">
                    <button class="btn btn-light deleteItem <?= isset($model->package)?'d-none':'d-block' ?>" type="button"><i class="fas fa-trash-alt text-danger"></i></button>
                    <div class="contentSection" contenteditable="true" oninput="getContent(event)">
                    	<?= $item->content ?> 
                    </div>
                </div>
                <?php } ?>
            </div>
        <?php }
        else { ?>
        <div class="row">
        <div class="section sectionPages col-6" data-section='{"id":"", "title":"", "content":""}'>
            <input type="hidden" placeholder="id" class="form-control" name="sections[id][]">
			<input type="hidden" class="form-control" name="sections[typeContent][]" value="1" placeholder="typeContent">
            <input type="text" placeholder="Título" class="form-control itemTitle" name="sections[title][]" value="INCLUYE">
            <input type="hidden" placeholder="content" class="form-control" name="sections[content][]" value="<?= '<p>Nuevo Contenido</p>' ?>">
            <input type="text" class="form-control" name="sections[typeContent][]" value="1" placeholder="typeContent">
            <div class="contentSection" contenteditable="true" oninput="getContent(event)">
            	<ul>
            		<li>Lista 1</li>
            	</ul> 
            </div>
        </div>
        <div class="section sectionPages col-6" data-section='{"id":"", "title":"", "content":""}'>
            <input type="hidden" placeholder="id" class="form-control" name="sections[id][]">
			<input type="hidden" class="form-control" name="sections[typeContent][]" value="0" placeholder="typeContent">
            <input type="text" placeholder="Título" class="form-control itemTitle" name="sections[title][]" value="NO INCLUYE">
            <input type="hidden" placeholder="content" class="form-control" name="sections[content][]" value="<?= '<p>Nuevo Contenido</p>' ?>">
            <input type="text" class="form-control" name="sections[typeContent][]" value="1" placeholder="typeContent">
            <div class="contentSection" contenteditable="true" oninput="getContent(event)">
            	<ul>
            		<li>Lista 1</li>
            	</ul> 
            </div>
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
        	<i class="fas fa-info-circle"></i> ��Est��s seguro de eliminar?
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-danger deleteItemAccept">Eliminar</button>
      </div>
    </div>
  </div>
</div>
