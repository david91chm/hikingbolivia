<?php

use yii\helpers\Inflector;
use yii\helpers\StringHelper;

$class = $generator->modelClass;
$pks = $class::primaryKey();
$urlParams = $generator->generateUrlParams();
$actionParams = $generator->generateActionParams();
$nameAttribute = $generator->getNameAttribute();
$pkColumn='id';
if (count($pks) === 1) {
    $condition = '$id';
    $pkColumn = 'id';
} else {
    $condition = [];
    foreach ($pks as $pk) {
        $condition[] = "'$pk' => \$$pk";
		$pkColumn = $pk;
    }
    $condition = '[' . implode(', ', $condition) . ']';
}

echo "<?php\n";
?>

use yii\helpers\Html;

/* @var $item backend\models\ */

yii\jui\JuiAsset::register($this);
$this->title = 'Ordenar <?= StringHelper::basename($generator->modelClass) ?>';
$this->params['breadcrumbs'][] = $this->title;

$this->registerJs('
var orderList = {};
	$( "#sort<?= StringHelper::basename($generator->modelClass) ?>" ).sortable({
		//placeholder: "ui-state-highlight",
		update: function( event, ui ) {
			//var orderList = {};
			$("#sort<?= StringHelper::basename($generator->modelClass) ?> > div").each(function(ind, elm){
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
	$( "#sort<?= StringHelper::basename($generator->modelClass) ?>" ).disableSelection();
    ', yii\web\View::POS_READY,
    'my-button-handler'
);
$this->registerCss("
	#sort<?= StringHelper::basename($generator->modelClass) ?> { list-style-type: none; margin: 0; padding: 0; width: 450px; }
	#sort<?= StringHelper::basename($generator->modelClass) ?> > div { margin: 3px 3px 3px 0; padding: 1px; float: left; width: 100px; height: 35px; font-size: 1em; text-align: center; }
");
?>
<div class="user-index">
	<div class="row">
		<div class="col-md-6">
			<h1><?= "<?= " ?>Html::encode($this->title) ?></h1>
		</div>
		<div class="col-md-6 text-right">
			<br/>
			<?= "<?= " ?>Html::a('Atrás', ['index'], ['class' => 'btn btn-warning']) ?>
			<?= "<?= " ?>Html::Button('Guardar', ['class' => 'btn btn-primary', 'disabled'=>true, 'data-link'=>yii\helpers\Url::to(['sorted'])]) ?>
		</div>
	</div>

	<div id="sort<?= StringHelper::basename($generator->modelClass) ?>">
		<?= "<?php " ?>foreach($listItem as $key=>$item){ ?>
		<div class="ui-state-default" data-key="<?= "<?= " ?> $item-><?= $pkColumn ?> ?>">
			<?php
			$colName = $generator->getColumnNames();
			?><?= "<?= " ?>$item-><?= $colName[1] ?> ?>
		</div>
		<?= "<?php " ?> } ?>
	</div>

</div>