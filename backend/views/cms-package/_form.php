<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use backend\models\CmsCategory;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model backend\models\CmsPackage */
/* @var $form yii\widgets\ActiveForm */
$this->title = ($model->isNewRecord?"Crear Paquete":"Modificar:".$model->title)." ";
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/crud/CmsPackageForm.js",['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile(Yii::$app->urlMedia->BaseUrl."/plugins/ckeditor/ckeditor.js");
$this->registerJsFile("https://maps.googleapis.com/maps/api/js?key=AIzaSyCQsnS0vRgc_bJnBGPVkD5NDayNU2x36N8&libraries=&v=weekly",['depends' => [yii\bootstrap4\BootstrapAsset::className()]]);
$this->registerJs(
    '
let map, marker, position;
$("#getPosition").click(function(){
    position = { "lat": -16.489086897463974, "lng": -68.13014690279135 };
	initMap(position);
	$("#myModalMap").modal("show");
});
    
function initMap(ubi) {
	fenway = ubi;
    map = new google.maps.Map(document.getElementById("googleMap"), {
      center: fenway,
      zoom: 17
    });
	map.addListener("click", (mapsMouseEvent) => {
        if(marker){
            marker.setMap(null);
        }
		position = mapsMouseEvent.latLng.toJSON();
		console.log(mapsMouseEvent.latLng.toJSON());
    
        map.setCenter(position);
        marker = new google.maps.Marker({
            position: position,
            map,
            title: "Hello World!",
        });
		//$("#myModalMap").modal("hide");
		//mapsMouseEvent.latLng,
	});
}
$("#btnSetPosition").click(function(){
    console.log(JSON.stringify(position));
    $("#cmspackage-gps").val(JSON.stringify(position));
    $("#myModalMap").modal("hide");
});
    
    ',
    \yii\web\View::POS_READY
    );
$categoryItems = CmsCategory::find()->andWhere('categoryId IS NULL')->all();
$optionsCategory = \yii\helpers\ArrayHelper::map($categoryItems, "id", "title");
$translations = json_decode($config->translations, true);
unset($translations["es"]);
?>

<div class="cms-package-form jumbotron pt-2">

    <?php $form = ActiveForm::begin(['options'=>['class'=>'card-body1', 'enctype' => 'multipart/form-data']]); ?>
	<div class="row">
		<div class="col-md-12">
			Traducciones:
            <div class="dropdown">
              <button class="btn btn-outline-primary dropdown-toggle <?= $model->isNewRecord?'disabled':'' ?>" type="button" data-toggle="dropdown" aria-expanded="false">
                <img src="<?= Yii::$app->urlMedia->baseUrl."/images/lang-es.png" ?>" width="20"> Español
              </button>
              <div class="dropdown-menu">
                <?php foreach ($translations as $code=>$lang) { ?>
              	<a href="<?= Url::to(['language', 'id'=>$model->id, 'lang'=>$code]) ?>" class="dropdown-item"><img src="<?= Yii::$app->urlMedia->baseUrl."/images/".$lang["icon"] ?>" width="20"> <?= $lang["name"] ?></a>
              	<?php } ?>
              </div>
            </div>
		</div>
		<div class="col-md-6">
			<h3>Datos del paquete</h3>
			 <?= $form->field($model, 'title', ['options'=>['class'=>'col-md-121 pr-0']])->textInput(['maxlength' => true, 'placeholder'=>'Título del paquete']) ?>
			 
			 <?= $form->field($model, 'url', ['options'=>['class'=>'col-md-52 pr-42']])->textInput(['maxlength' => true, 'placeholder'=>'Enlace url para mostrar en el navegador']) ?>
			
        	<?= $form->field($model, 'description', ['options'=>['class'=>'col-md-52 pr-42']])->textarea(['rows' => 1, 'placeholder'=>'Descripcion breve']) ?>
    
        	<?= $form->field($model, 'keywords', ['options'=>['class'=>'col-md-52 pr-42']])->textarea(['rows' => 1, 'placeholder'=>'hiking bolivia, turismo, huayna potosí']) ?>
			 
		</div>
		
		<div class="col-md-6">
			<h3>&nbsp;</h3>
			<?php //!$model->packageId?$form->field($model, 'url', ['options'=>['class'=>'col-md-52 pr-42']])->textInput(['maxlength' => true]):'<label>Enlace</label><p class="form-control '.($model->packageId?'disabled':'').'" style="display: flex;white-space: nowrap;overflow: hidden;" >'.$model->package->url.'</p>' ?>
			<?= $form->field($model, 'categoryId', ['options'=>['class'=>'col-md-51 pr-40']])->dropDownList($optionsCategory, ['class'=>'form-control col-md-8', 'prompt'=>'Categoría']) ?>
			 
			 <div class="row">
			 	<?= $form->field($model, 'price', ['options'=>['class'=>'col-md-4']])->textInput(['maxlength' => true]) ?>
			 	<div class="form-group col-md-4">
                  <label for="days" class="form-label">Días</label>
                  <input type="number" class="form-control" id="days" placeholder="3" min="0">
                </div>
			 </div>
			 <div class="row">
			 	<?= $form->field($model, 'publish', ['options'=>['class'=>'col-md-4', 'style'=>'padding-top: 30px;']])->checkbox([]) ?>
			 	<?= $form->field($model, 'gps', ['options'=>['class'=>'col-md-8'], 'template'=>"{label} &nbsp;&nbsp;<button class=\"btn btn-outline-primary\" id=\"getPosition\" type=\"button\"><i class=\"fas fa-map-marker-alt\"></i></button><br/>{input} {error}"])->textInput(['class'=>'form-control col-md-12 mt-2', 'readonly'=>true ]) ?>
			 </div>
			 <br/>
			 
			 <?php //$form->field($model, 'gps', ['options'=>['class'=>'col-md-55 pr-4 ']])->textarea(['rows' => 1]) ?>
		</div>
    </div>

    <?php //$form->field($model, 'promotions')->textarea(['rows' => 1]) ?>
    <br/>
    <div class="card">
	  <div class="card-header">
        <h3 class="card-title">
        	<b>Galería</b> 
        </h3>
        <!--a href="<?= Url::to(['add-gallery']) ?>" class="btn btn-success float-right" id="addItemGallery"><i class="fas fa-plus-circle"></i> Agregar foto</a--><br>
        <label for="addFilesImages"  class="btn btn-success float-right">
        	<i class="fas fa-plus-circle"></i> Agregar foto
        	<input type="file" class="custom-file-input d-none" id="addFilesImages" name="galleryImages[]" multiple="multiple" accept=".png, .jpg, .jpeg" aria-describedby="">
        </label>
      </div>
      <div class="card-body" id="galleryContent">
			<div class="row">
        <?php if($model->galleries){ ?>        	
            <?php foreach ($model->galleries as $item) { ?>
            <div class="col-md-3  galleryItem galleryid_<?= $item->id ?>" data-id="<?= $item->id ?>">
            	<div class="card" style="width: 100%;">
                	<img src="<?= Yii::$app->urlMedia->baseUrl."/uploads/m/".$item->fileName ?>" class="card-img-top mx-auto d-block" alt="..." style="width: auto; max-height: 100px; min-height: 100px;">
                    <div class="card-body" style="padding: 0.5rem;">
                        <p class="card-text text-right">
                            <a class="link_view" href="<?= \yii\helpers\Url::to(['view', 'id'=>$item->id]) ?>" title="Ver Detalle" aria-label="Ver Detalle" data-pjax="0"><span class="fa fa-eye"></span></a>
                            <!--a class="link_update" href="<?= \yii\helpers\Url::to(['update', 'id'=>$item->id]) ?>" title="Actualizar" aria-label="Actualizar" data-pjax="0"><span class="fa fa-edit"></span></a-->
                            <a class="link_delete" href="<?= \yii\helpers\Url::to(['delete-gallery', 'id'=>$item->id]) ?>" title="Eliminar" aria-label="Eliminar" data-pjax="0"><span class="fa fa-trash"></span></a>
                        </p>
                        <!--a href="#" class="btn btn-danger card-link"></a-->
                    </div>
                </div>
                            	
            </div>
            <?php } ?>
        <?php }
        else { ?>
        <h5 class="card-title">No hay fotos en la galería</h5>
        <?php } ?>
        </div>
      </div>
</div>
    
    <br>
    <div class="card">
	  <div class="card-header">
        <h3 class="card-title">
        	<b>Contenido</b> 
        </h3>
        <button type="button" class="btn btn-success float-right" id="addItemSection"><i class="fas fa-plus-circle"></i> Agregar bloque</button>
      </div>
      <div class="card-body" id="pageContent">     
        <?php if($model->days){
            foreach ($model->days as $item) { ?>
            <div class="section sectionPages" data-section='' data-id="<?= $item->id ?>">
                <input type="hidden" class="form-control" name="sections[id][]" value="<?= $item->id ?>">
				<input type="hidden" class="form-control" name="sections[typeContent][]" value="<?= $item->typeContent ?>" placeholder="typeContent">
                <input type="text" class="form-control itemTitle" name="sections[title][]" value="<?= $item->title ?>" placeholder="Título" style="font-weight: bold">
                <input type="hidden" class="form-control" name="sections[content][]" value="<?= htmlspecialchars($item->content) ?>">
                <button class="btn btn-light deleteItem <?= isset($model->package)?'d-none':'d-block' ?>" type="button"><i class="fas fa-trash-alt text-danger"></i></button>
                <div class="contentSection" contenteditable="true" oninput="getContent(event)">
                	<?= $item->content ?> 
                </div>
            </div>
            <?php }
        }
        else { ?>
        <div class="section sectionPages" data-section='{"id":"", "title":"", "content":""}'>
            <input type="hidden" placeholder="id" class="form-control" name="sections[id][]">
			<input type="hidden" class="form-control" name="sections[typeContent][]" value="" placeholder="typeContent">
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

	<div class="card">
	  <div class="card-header">
        <h3 class="card-title">
        	<b>Indicaciones</b> 
        </h3>
      </div>
      <div class="card-body" id="pageIndications">
        <?php
        $nitem = count($model->indications); ?>
        <div class="row">
            <?php foreach ($model->indications as $item) { ?>
            <div class="section sectionPages col-6" data-section='' data-id="<?= $item->id ?>">
                <input type="hidden" class="form-control" name="sections[id][]" value="<?= $item->id ?>">
                <input type="text" class="form-control itemTitle" name="sections[title][]" value="<?= $item->title ?>" placeholder="INCLUYE" style="font-weight: bold">
                <input type="hidden" class="form-control" name="sections[content][]" value="<?= htmlspecialchars($item->content) ?>">
				<input type="hidden" class="form-control" name="sections[typeContent][]" value="<?= $item->typeContent ?>" placeholder="typeContent">
                <!--button class="btn btn-light deleteItem <?= isset($model->package)?'d-none':'d-block' ?>" type="button"><i class="fas fa-trash-alt text-danger"></i></button-->
                <div class="contentSection" contenteditable="true" oninput="getContent(event)">
                	<?= $item->content ?> 
                </div>
            </div>
            <?php } ?>
            <?php for ($c = 0; $c<2-$nitem; $c++) { ?>
                <div class="section sectionPages col-6" data-section='{"id":"", "title":"", "content":""}'>
                    <input type="hidden" class="form-control" name="sections[id][]">
                    <input type="text" placeholder="INCLUYE" class="form-control itemTitle" name="sections[title][]">
                    <input type="hidden" placeholder="content" class="form-control" name="sections[content][]" value="<?= '' ?>">
                    <input type="hidden" class="form-control" name="sections[typeContent][]" value="1">
                    <div class="contentSection" contenteditable="true" oninput="getContent(event)">
                    	
                    </div>
                </div>
            <?php } ?>
        </div>
        
      </div>
	</div>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
		 
		<?= Html::a('Siguiente', ['', 'id'=>$model->id+1], ['class' => 'btn btn-secondary']) ?>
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

<div id="modalDeleteGallery" class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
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
        <button type="button" class="btn btn-danger delete">Eliminar</button>
      </div>
    </div>
  </div>
</div>

<div id="modalViewGallery" class="modal fade" id="staticBackdrop" data-backdrop="true" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <!--div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Eliminar elemento</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div-->
      <div class="modal-body">
      	
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<div id="myModalMap" class="modal fade" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Ubicación GPS</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      	<div id="googleMap" style="width: 100%; height: 400px;"></div>
      </div>
      <div class="modal-footer">
      	<button type="button" class="btn btn-primary" id="btnSetPosition">Aceptar</button>
      </div>
    </div>
  </div>
</div>
