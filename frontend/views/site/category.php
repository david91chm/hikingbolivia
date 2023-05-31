<?php
use yii\widgets\Pjax;
use yii\widgets\ListView;

/** @var yii\web\View $this */
/** @var backend\models\CmsCategory $model */
$this->title = $model->title;
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/aos.js",['depends' => [\yii\web\JqueryAsset::className()]]);
?>
<div class="myContent">
<h1><?= $model->title ?></h1>
<pre><?php //print_r($packages) ?></pre>
<div class="row">
<?php Pjax::begin(['id' => 'producto-grid']); ?>
				
		<?= ListView::widget([
				'id'=>'portfolio-grid',
				'options'=>['class'=>'list-view row thumbnails'],
				'layout'=>'{items} <div class="col-md-12 mt-3">{pager}</div>',
		    'dataProvider' => $providerPackages,
				'itemOptions' => ['class' => 'col-12 col-md-6 ', "data-aos"=>"fade-up"],
				/*'itemView' => function ($model, $key, $index, $widget) {
					return Yii::$app->controller->renderPartial('_itemView', ['prod'=>$model]);
				},*/
				'itemView'=> function($model) {
					return $this->render('category-view', ['item'=>$model]);
				},
				'pager' => [
				    'maxButtonCount' => 5,
				    'options' => [
				        //'tag' => 'ul',
				        'class' => 'pagination',
				    ],
				    'linkContainerOptions' => ['class' => 'page-item'],
				    'linkOptions' => ['class' => 'page-link'],
				    //'linkLastOptions' => 'mydisable',
				    //'lastPageLabel' => 'last',
				    //'nextPageCssClass' => 'next-1',
				    //'lastPageLabelOptions'=>['class'=>'dsdd']
				],
			]) ?>
		<?php Pjax::end(); ?>
</div>
</div>