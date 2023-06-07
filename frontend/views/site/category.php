<?php
use yii\widgets\Pjax;
use yii\widgets\ListView;

/** @var yii\web\View $this */
/** @var backend\models\CmsCategory $model */
$this->title = $model->title;
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/aos.js",['depends' => [\yii\web\JqueryAsset::className()]]);
?>
<div class="container-fluid page-header py-5 pb-0 mb-5 mt-7" style="background-image: url('<?= Yii::$app->urlMedia->baseUrl."/uploads/m/".$model->banner ?>')">
        <div class="container py-5">
        <br><br>
            <h1 class=" mb-3"><strong><?= $model->title ?></strong></h1>
            <!--nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a class="text-white" href="#">Home</a></li>
                    <li class="breadcrumb-item"><a class="text-white" href="#">Pages</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Services</li>
                </ol>
            </nav-->
        </div>
    </div>
<div class="container">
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