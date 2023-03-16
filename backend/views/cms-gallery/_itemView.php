<?php
/* @var $model backend\models\CmsGallery */
?>
<div class="card" style="width: 100%;">
	<!--h3><?= $model->listTypeContent[$model->typeContent] ?></h3-->
    <img src="<?= Yii::$app->urlMedia->baseUrl."/uploads/m/".$model->fileName ?>" class="card-img-top mx-auto d-block" alt="..." style="max-height: 200px; min-height: 200px;">
    <div class="card-body">
        <p class="card-text">
        	<b>Título:</b> <?= $model->title ?><br>
        	<b>Descripción:</b> <?= $model->caption ?><br>
        	<!-- b>Contenido:</b> <?= $model->listTypeContent[$model->typeContent] ?><br>
        	<b>Referencia:</b> <?= $model->contentId ?> -->
        </p>
        <!--p class="card-text">Some quick example text to build on the card title and make up bulk of the card's.</p-->
        <p class="card-text text-left">
        	
        </p>
        <p class="card-text text-right">
            <a class="link_view" href="<?= \yii\helpers\Url::to(['view', 'id'=>$model->id]) ?>" title="Ver Detalle" aria-label="Ver Detalle" data-pjax="0"><span class="fa fa-eye"></span></a>
            <a class="link_update" href="<?= \yii\helpers\Url::to(['update', 'id'=>$model->id]) ?>" title="Actualizar" aria-label="Actualizar" data-pjax="0"><span class="fa fa-edit"></span></a>
            <a class="link_delete" href="<?= \yii\helpers\Url::to(['delete', 'id'=>$model->id]) ?>" title="Eliminar" aria-label="Eliminar" data-pjax="0"><span class="fa fa-trash"></span></a>
        </p>
        <!--a href="#" class="btn btn-danger card-link"></a-->
    </div>
</div>