<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
///* @var $searchModel backend\models\search\UsersSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/crud/Users.js",['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Usuarios';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="users-index gridViewList">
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

    <?php Pjax::begin(['id'=>'gridAjaxUsers']); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
		'dataProvider' => $dataProvider,
        //'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],

			//'id',
			'username',
			//'auth_key',
			//'password_hash',
			//'password_reset_token',
			'email:email',
			[
			    'attribute'=>'status',
		        'value'=>function($model){
		              return $model->status==1?'Activo':'';
		        }
		    ],
			//'created_at',
			//'updated_at',
			//'verification_token',
			//'access_token',
			[
			    'attribute'=>'profileId',
			    'value'=>function($model){
			        return $model->profile->profile;
			    }
			],
			//'loginData',

			//['class' => 'common\widgets\MyActionColumn'],
			[
			    'class' => 'common\widgets\MyActionColumn',
			    'template' => '{view} {update} {delete}',  // the default buttons + your custom button
			    'buttons' => [
			        'update' => function($url, $model, $key) {     // render your custom button
    			        return Html::a("<i class=\"fa fa-edit\" title=\"Actualizar\"></i>", ["update", "id"=>$model->id], ['class'=>'link_update']);
    			    },
    			    'delete' => function($url, $model, $key) use ($searchModel) {     // render your custom button
    			        //$url = Html::a("<i class=\"fa fa-edit\" title=\"Actualizar\"></i>", , ['class'=>'link_update']);
						if($model->id!=1){
							if($searchModel->status<0){
								$url = \yii\helpers\Url::to(["delete", "id"=>$model->id, 'del'=>1]);
								//return 'Si';
							}
							return Html::a('<i class="fa fa-trash" title="Eliminar"></i>', $url, ['class' => 'link_delete']);
							//return '-';
						}
    			    }
			    ]
		    ],
		],
	]); ?>

    <?php Pjax::end(); ?>

</div>
<div id="myModalForm" class="modal fade" id="staticBackdrop" data-backdrop="static" data-keyboard="false" tabindex="-1" role="dialog" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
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