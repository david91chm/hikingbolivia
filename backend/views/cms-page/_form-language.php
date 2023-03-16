<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use backend\models\CmsCategory;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model backend\models\CmsPage */
/* @var $form yii\widgets\ActiveForm */
$this->title = ($model->isNewRecord?"Crear":"Modificar")." Página";
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/crud/CmsPageForm.js",['depends' => [\yii\web\JqueryAsset::className()]]);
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
                  <a href="<?= Url::to(['update', 'id'=>$model->page->id]) ?>" class="dropdown-item"><img src="<?= Yii::$app->urlMedia->baseUrl."/images/lang-es.png" ?>" width="20"> Español</a>
                    <?php foreach ($translations as $code=>$lang) {
                        if($code!=$model->language){ ?>
                  	<a href="<?= Url::to(['language', 'id'=>$model->id, 'lang'=>$code]) ?>" class="dropdown-item"><img src="<?= Yii::$app->urlMedia->baseUrl."/images/".$lang["icon"] ?>" width="20"><?= $lang["name"] ?></a>
                  <?php }
                    } ?>
                  </div>
                </div>
        	</div>
		</div>
		<div class="col-md-12">
			<h3>Datos de la página</h3>
		</div>
		<div class="col-md-5">
			 <?= $form->field($model, 'title', ['options'=>['class'=>'col-md-121 pr-0']])->textInput(['maxlength' => true]) ?>
		</div>
		<div class="col-md-5">
			<?= $form->field($model, 'publish', ['options'=>['class'=>'col-md-2', 'style'=>'padding-top: 30px;']])->checkbox(['disabled'=>$model->pageId?true:false]) ?>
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
