<?php

use yii\helpers\Html;

/* @var $item backend\models\CmsCategory */

//yii\jui\JuiAsset::register($this);
$this->title = 'Ordenar CmsCategory';
$this->params['breadcrumbs'][] = $this->title;

$this->registerJs('
var orderList = {};
	$( "#sortCmsCategory" ).sortable({
		//placeholder: "ui-state-highlight",
		update: function( event, ui ) {
			//var orderList = {};
			$("#sortCmsCategory > div").each(function(ind, elm){
				orderList[$(elm).data("key")]=(ind+1);
			});
			$(".btn-primary").prop("disabled", false);
			console.log(orderList);
		}
	});
	$(".btn-primary").click(function(){
		$.post($(this).data("link"), {"'.Yii::$app->request->csrfParam.'":"'.Yii::$app->request->getCsrfToken().'", orderList:orderList}, function(resp){
			if(resp==1){
				location.reload();
			}
			else
				alert("Ocurrió un error");
		});
	});
	$( "#sortCmsCategory" ).disableSelection();
    ', yii\web\View::POS_READY,
    'my-button-handler'
);
$this->registerCss("
	#sortCmsCategory { list-style-type: none; margin: 0; padding: 0; width: 450px; }
	#sortCmsCategory > div { margin: 3px 3px 3px 0; padding: 1px; float: left; width: 100px; height: 35px; font-size: 1em; text-align: center; }
");
?>
<div class="user-index">
	<div class="row">
		<div class="col-md-6">
			<h1><?= Html::encode($this->title) ?></h1>
		</div>
		<div class="col-md-6 text-right">
			<br/>
			<?= Html::a('Atrás', ['index'], ['class' => 'btn btn-warning']) ?>
			<?= Html::Button('Guardar', ['class' => 'btn btn-primary', 'disabled'=>true, 'data-link'=>yii\helpers\Url::to(['sorted'])]) ?>
		</div>
	</div>
	
	<table class="table table-hover" id="myTable">
			  <thead>
				<tr>
				  <th scope="col" class="text-center"><i class="fas fa-grip-vertical"></i></th>
				  <th scope="col">Banner</th>
				  <th scope="col">Título</th>
				  <th scope="col">Visible</th>
				</tr>
			  </thead>
			  <tbody>
			  <?php foreach($listItem as $key=>$item){ ?>
				<tr id="1" >
				  <td class="index"><i class="fas fa-grip-vertical"></i></td>
				  <td><?= Html::img(Yii::$app->urlMedia->baseUrl."/uploads/m/".$item->banner, ['width'=>70]) ?></td>
				  <td><?= $item->title ?></td>
				  <td><?= $item->visible==1?'<i class="fas fa-check-circle">':'' ?></td>
				</tr>
			<?php  } ?>
			  </tbody>
			</table>

	<div id="sortCmsCategory">
		<?php foreach($listItem as $key=>$item){ ?>
		<div class="ui-state-default" data-key="<?=  $item->id ?>">
			<?= $item->title ?>
		</div>
		<?php  } ?>
	</div>

</div>