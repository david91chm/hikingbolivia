<?php

use yii\helpers\Html;

/* @var $item backend\models\UsrProcess */

//yii\jui\JuiAsset::register($this);
$this->title = 'Ordenar UsrProcess';
$this->params['breadcrumbs'][] = $this->title;

$this->registerJs('
var orderList = {};
	$( "#sortUsrProcess" ).sortable({
		//placeholder: "ui-state-highlight",
		update: function( event, ui ) {
			//var orderList = {};
			$("#sortUsrProcess > div").each(function(ind, elm){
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
	$( "#sortUsrProcess" ).disableSelection();
    ', yii\web\View::POS_READY,
    'my-button-handler'
);
$this->registerCss("
	#sortUsrProcess { list-style-type: none; margin: 0; padding: 0; width: 450px; }
	#sortUsrProcess > div { margin: 3px 3px 3px 0; padding: 1px; float: left; width: 100px; height: 35px; font-size: 1em; text-align: center; }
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

	<div id="sortUsrProcess">
		<?php foreach($listItem as $key=>$item){ ?>
		<div class="ui-state-default" data-key="<?=  $item->id ?>">
			<?= $item->processId ?>
		</div>
		<?php  } ?>
	</div>

</div>