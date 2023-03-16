<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\CmsMenuSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/crud/CmsMenu.js",['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Menú de página';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cms-menu-index gridViewList">
	<div class="row">
		<div class="col-md-7">
			<h1><?= Html::encode($this->title) ?></h1>
		</div>
		<div class="col-md-5 text-right">
			<!--div class="btn-group">
				<button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<i class="fa fa-search"></i> Buscar <span class="caret"></span>
				</button>
				<div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton" style="padding: 5px 8px; min-width: 270px;">
					<?= $this->render('_search', [ 'model' => $searchModel ]) ?>
				</div>
			</div--><br/>
		</div>
	</div>

    <?php Pjax::begin(['id'=>'gridAjaxCmsMenu']); ?>
    <div class="row">
		<div class="col-md-7">
			<label>Menú padre: <?= $menu?$menu->title:'Menú principal' ?></label>
		</div>
		<div class="col-md-5 text-right">
			<?= Html::a('<i class="fa fa-plus"></i> Nuevo', ['create', 'menuId'=>$menu?$menu->id:null], ['class' => 'btn btn-success', 'id'=>'openModal', 'title'=>'Crear nuevo']) ?>
			<br/>
		</div>
	</div>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
		'dataProvider' => $dataProvider,
        //'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],

			//'id',
			'title',
		    'linkUrl',
		    [
		        'attribute' => 'typeLink',
		        'value' => function($model) {
		          return $model->listTypeContent[$model->typeLink];
		        },
            ],
			[
			    'attribute' => 'target',
			    'value' => function($model) {
			     return $model->listTarget[$model->target];
			    },
			],
			[
			    'attribute' => 'menuId',
			    'value' => function($model) {
			        return $model->menu?$model->menu->title:'Menú principal';
			    }
			],
			//'sorterAt',
			[
		        'attribute' => 'visible',
		        'value' => function($model) {
		          return $model->visible==1?'<i class="fas fa-check-circle"></i>':'';
		        },
		        'format'=>'raw'
            ],
			//'translations:ntext',
			//'extraAttr:ntext',

	        [
	            'class' => 'common\widgets\MyActionColumn',
	            'template' => '{submenu} {update} {delete}',
	            'buttons'=>[
	               'delete'=>function($url, $model, $key) {     // render your custom button
	                   return $model->id!=1?Html::a('<span class="fa fa-trash"></span>', $url, ['title'=>'Eliminar', 'class'=>'link_delete']):'';
	               },
	               'submenu'=>function($url, $model, $key) {     // render your custom button
	                   return $model->typeLink=='dropdown'?Html::a('<i class="fas fa-bars"></i>', ['', 'menuId'=>$model->id], ['title'=>'Sub Menú']):'';
	               }
	            ]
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