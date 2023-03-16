<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\CmsTranslationsTextSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/crud/CmsTranslationsText.js",['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Traducción de textos de las plantillas';
$this->params['breadcrumbs'][] = $this->title;
$translations = json_decode($config->translations, true);
unset($translations["es"]);
?>
<div class="cms-translations-text-index gridViewList">
	<div class="row">
		<div class="col-md-9">
			<h1><?= Html::encode($this->title) ?></h1>
		</div>
		<div class="col-md-3 text-right">
			<br/>
			<?= Html::a('<i class="fa fa-plus"></i> Nuevo', ['create'], ['class' => 'btn btn-success', 'id'=>'openModal', 'title'=>'Crear nuevo']) ?>
			<!--div class="btn-group">
				<button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
					<i class="fa fa-search"></i> Buscar <span class="caret"></span>
				</button>
				<div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton" style="padding: 5px 8px; min-width: 270px;">
					<?= $this->render('_search', [ 'model' => $searchModel ]) ?>
				</div>
			</div-->
			Traducciones:
            <div class="dropdown">
              <button class="btn btn-outline-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-expanded="false">
                <img src="<?= Yii::$app->urlMedia->baseUrl."/images/lang-es.png" ?>" width="20"> Español
              </button>
              <div class="dropdown-menu">
                <?php foreach ($translations as $code=>$lang) { ?>
              	<a href="<?= Url::to(['language', 'id'=>1, 'lang'=>$code]) ?>" class="dropdown-item"><img src="<?= Yii::$app->urlMedia->baseUrl."/images/".$lang["icon"] ?>" width="20"> <?= $lang["name"] ?></a>
              	<?php } ?>
              </div>
            </div>
		</div>
	</div>

    <?php Pjax::begin(['id'=>'gridAjaxCmsTranslationsText']); ?>
    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
		'dataProvider' => $dataProvider,
        //'filterModel' => $searchModel,
		'columns' => [
			['class' => 'yii\grid\SerialColumn'],
			//'id',
			[
			    'attribute' => 'language',
			    'value' => function($model) use ($translations){
			        $languages = array_keys($translations);
			        return $model->language."/".implode('/', $languages);
			    }
			],
			[
			    'attribute' => 'textName',
			    'value' => function($model) {
			        $languages = array_column($model->translations, 'textName');
			        //$translations = ;
			        
			        return $model->textName."/".implode($languages, "es");
			    }
			],
			[
			    'attribute'=>'componentName',
			    'value'=>function($model){
			         return $model->getTemplateId($model->componentName);
			    }
			],
			//'componentId',
			//'translationId',

			[
			    'class' => 'common\widgets\MyActionColumn',
			    'template' => '{update}'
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
  <div class="modal-dialog modal-lg1">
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