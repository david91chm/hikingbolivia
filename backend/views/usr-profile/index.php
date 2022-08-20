<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
///* @var $searchModel backend\models\search\ProfileSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/crud/UsrProfile.js",['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Perfiles';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="profile-index gridViewList">
	<div class="row">
		<div class="col-md-7">
			<h1><?= Html::encode($this->title) ?></h1>
		</div>
		<div class="col-md-5 text-right">
			<br/>
			<?= Html::a('<i class="fa fa-plus"></i> Nuevo', ['create'], ['class' => 'btn btn-success', 'id'=>'openModal', 'title'=>'Crear nuevo']) ?>
						<div class="btn-group">
				<button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<i class="fa fa-search"></i> Buscar <span class="caret"></span>
				</button>
				<div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton" style="padding: 5px 8px; min-width: 270px;">
					<?= $this->render('_search', [ 'model' => $searchModel ]) ?>
				</div>
			</div>
		</div>
	</div>

    <?php Pjax::begin(['id'=>'gridAjaxUsrProfile']); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
		'dataProvider' => $dataProvider,
        //'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],

			//'id',
			'profileName',
			'description',
			//'orden',

			//['class' => 'common\widgets\MyActionColumn'],
		    [
		        'class' => 'common\widgets\MyActionColumn',
		        'template'=> '{view} {update} {delete} {config}',
		        'buttons'=> [
                'view'=>function($url,$model,$key) {
                      return $model->id!==1?Html::a('<span class="fa fa-eye"></span>', $url, ['title'=>'Detalle', 'class'=>'link_view']):'';
                },
                'update'=>function($url,$model,$key) {
                      return $model->id!==1?Html::a('<span class="fa fa-edit"></span>', $url, ['title'=>'Modifical', 'class'=>'link_update']):'';
                },
                'delete'=>function($url,$model,$key) {
                      return $model->id!==1?Html::a('<span class="fa fa-trash"></span>', $url, ['title'=>'Eliminar', 'class'=>'link_delete']):'';
                },

		            'config'=>function($url,$model,$key) {
		                  return $model->id!==1?Html::a('<span class="fa fa-cog"></span>', ['config-access', 'id' => $model->id], ['title'=>'Configuraci�n de accesos']):'';
		            },
		        ]
		    ],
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