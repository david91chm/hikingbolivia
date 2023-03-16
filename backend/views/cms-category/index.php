<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\CmsCategorySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
//\yii\jui\JuiAsset::register($this);
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/crud/CmsCategory.js",['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Categorías';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cms-category-index gridViewList">
	<div class="row">
		<div class="col-md-7">
			<h1><?= Html::encode($this->title) ?></h1>
		</div>
		<div class="col-md-5 text-right">
			<br/>
			<?= Html::a('<i class="fa fa-plus"></i> Nuevo', ['create'], ['class' => 'btn btn-success', 'id'=>'openModal', 'title'=>'Crear nuevo']) ?>
			<?php //Html::a('<i class="fas fa-sort-alt"></i> Ordenar', ['organize'], ['class' => 'btn btn-primary', 'title'=>'Ordenar']) ?>
			<!--div class="btn-group">
				<button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<i class="fa fa-search"></i> Buscar <span class="caret"></span>
				</button>
				<div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton" style="padding: 5px 8px; min-width: 270px;">
					<?= $this->render('_search', [ 'model' => $searchModel ]) ?>
				</div>
			</div-->
		</div>
	</div>

    <?php Pjax::begin(['id'=>'gridAjaxCmsCategory']); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
		'dataProvider' => $dataProvider,
        //'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],
		    [
		        'attribute'=>'banner',
		        'value'=>function($model) {
		            return \yii\helpers\Html::img(Yii::$app->urlMedia->baseUrl."/uploads/m/".$model->banner, ['width'=>70]);
		        },
		        'format'=>'raw',
		    ],
			'title',
			//'url:url',
		    'description',
			[
			    'attribute'=>'language',
			    'value'=>function($model) {
			         return $model->language;
			    }
			],
			//'categoryId',
			//'sorterAt',
			[
				'attribute'=>'visible',
				'value' => function($model){
					return $model->visible==1?'<i class="fas fa-check-circle">':'';
				},
				'format'=>'raw'
			],

			[
			    'class' => 'common\widgets\MyActionColumn',
			    'template' => '{update} {delete}'
			],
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

    <?php Pjax::end(); ?>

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