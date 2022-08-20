<?php

use yii\helpers\Inflector;
use yii\helpers\StringHelper;

/* @var $this yii\web\View */
/* @var $generator yii\gii\generators\crud\Generator */

$urlParams = $generator->generateUrlParams();
$nameAttribute = $generator->getNameAttribute();

echo "<?php\n";
?>

use yii\helpers\Html;
use <?= $generator->indexWidgetType === 'grid' ? "yii\\grid\\GridView" : "yii\\widgets\\ListView" ?>;
<?= $generator->enablePjax ? 'use yii\widgets\Pjax;' : '' ?>

/* @var $this yii\web\View */
<?= !empty($generator->searchModelClass) ? "/* @var \$searchModel " . ltrim($generator->searchModelClass, '\\') . " */\n" : '' ?>
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/crud/<?= StringHelper::basename($generator->modelClass) ?>.js",['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = <?= $generator->generateString(Inflector::pluralize(Inflector::camel2words(StringHelper::basename($generator->modelClass)))) ?>;
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="<?= Inflector::camel2id(StringHelper::basename($generator->modelClass)) ?>-index gridViewList">
	<div class="row">
		<div class="col-md-7">
			<h1><?= "<?= " ?>Html::encode($this->title) ?></h1>
		</div>
		<div class="col-md-5 text-right">
			<br/>
			<?= "<?= " ?>Html::a('<i class="fa fa-plus"></i> Nuevo', ['create'], ['class' => 'btn btn-success', 'id'=>'openModal', 'title'=>'Crear nuevo']) ?>
			<?php
	$colNames = $generator->getColumnNames();
	$cols = 0;
	if(in_array('sort', $colNames)):
	$colsNameSel = $colNames[0].", ".$colNames[1].", sort";
	?>
			<?= "<?= " ?>Html::a('<i class="fa fa-sort-numeric-down"></i> Ordenar', ['sorted'], ['class' => 'btn btn-primary','title'=>'Ordenar']) ?>
<?php endif; ?>
			<div class="btn-group">
				<button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<i class="fa fa-search"></i> Buscar <span class="caret"></span>
				</button>
				<div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton" style="padding: 5px 8px; min-width: 270px;">
					<?= "<?= " ?>$this->render('_search', [ 'model' => $searchModel ]) ?>
				</div>
			</div>
		</div>
	</div>

<?= $generator->enablePjax ? "    <?php Pjax::begin(['id'=>'gridAjax".StringHelper::basename($generator->modelClass)."']); ?>\n" : '' ?>
<?php if(!empty($generator->searchModelClass)): ?>
<?= "    <?php " . ($generator->indexWidgetType === 'grid' ? "// " : "") ?>echo $this->render('_search', ['model' => $searchModel]); ?>
<?php endif; ?>

<?php if ($generator->indexWidgetType === 'grid'): ?>
    <?= "<?= " ?>GridView::widget([
		'dataProvider' => $dataProvider,
        <?= !empty($generator->searchModelClass) ? "//'filterModel' => \$searchModel,\n\t\t'columns' => [\n" : "'columns' => [\n"; ?>
			['class' => 'yii\grid\SerialColumn'],

<?php
$count = 0;
if (($tableSchema = $generator->getTableSchema()) === false) {
    foreach ($generator->getColumnNames() as $name) {
        if (++$count < 6) {
            echo "\t\t\t'" . $name . "',\n";
        } else {
            echo "\t\t\t//'" . $name . "',\n";
        }
    }
} else {
    foreach ($tableSchema->columns as $column) {
        $format = $generator->generateColumnFormat($column);
        if (++$count < 6) {
            echo "\t\t\t'" . $column->name . ($format === 'text' ? "" : ":" . $format) . "',\n";
        } else {
            echo "\t\t\t//'" . $column->name . ($format === 'text' ? "" : ":" . $format) . "',\n";
        }
    }
}
?>

			['class' => 'common\widgets\MyActionColumn'],
		],
		'pager' => [
			'linkContainerOptions' => ['class' => ['page-item']],
			'linkOptions' => ['class' => ['page-link']],
			'nextPageLabel' => "<span aria-hidden=\"true\">&raquo;</span>\n<span class=\"sr-only\">Next</span>",
			'prevPageLabel' => "<span aria-hidden=\"true\">&laquo;</span>\n<span class=\"sr-only\">Previous</span>",
			'disabledPageCssClass' => 'disabled',
			'disabledListItemSubTagOptions' => ['class' => 'page-link']
		],
	]); ?>
<?php else: ?>
    <?= "<?= " ?>ListView::widget([
		'dataProvider' => $dataProvider,
		'itemOptions' => ['class' => 'item'],
		'itemView' => function ($model, $key, $index, $widget) {
			return Html::a(Html::encode($model-><?= $nameAttribute ?>), ['view', <?= $urlParams ?>]);
		},
		'pager' => [
			'linkContainerOptions' => ['class' => ['page-item']],
			'linkOptions' => ['class' => ['page-link']],
			'nextPageLabel' => "<span aria-hidden=\"true\">&raquo;</span>\n<span class=\"sr-only\">Next</span>",
			'prevPageLabel' => "<span aria-hidden=\"true\">&laquo;</span>\n<span class=\"sr-only\">Previous</span>",
			'disabledPageCssClass' => 'disabled',
			'disabledListItemSubTagOptions' => ['class' => 'page-link']
		],
	]) ?>
<?php endif; ?>

<?= $generator->enablePjax ? "    <?php Pjax::end(); ?>\n" : '' ?>

</div>
<div id="myModalForm" class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        <button type="button" class="btn btn-primary saveForm">Guardar</button>
      </div>
    </div>
  </div>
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
      <div class="modal-body"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-danger delItem">Eliminar</button>
      </div>
    </div>
  </div>
</div>
<div id="myModalView" class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Detalle</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body"></div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>