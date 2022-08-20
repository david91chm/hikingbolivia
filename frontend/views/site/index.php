<?php
use yii\helpers\Html;
use yii\widgets\ListView;
use yii\widgets\Pjax;
/* @var $this yii\web\View */

$this->title = 'MegApp';
?>
<div class="site-index">

    <div class="body-content">

        <?php Pjax::begin(['id'=>'gridAjaxAppBusinessGallery']); ?>
    <?= ListView::widget([
        'dataProvider' => $dataProvider,
    'options' => ['class' => 'list-view row'],
        'itemOptions' => ['class' => 'item col-sm-6 col-lg-3'],
    'summaryOptions' => ['class' => 'summary col-md-12'],
    //'summary'=>'<div class="col-md-12">{summary}</div>',
        /*'itemView' => function ($model, $key, $index, $widget) {
            return Html::a(Html::encode($model->id), ['view', 'id' => $model->id]);
        },*/
    'layout' => "{summary}\n{items}\n<br/>&nbsp;<div class=\"col-md-12\">{pager}</div>",
    'itemView' => '_itemView',
        'pager' => [
            'options'=>['class'=>'pagination'],
            'linkContainerOptions' => ['class' => ['page-item']],
            'linkOptions' => ['class' => ['page-link']],
            'nextPageLabel' => "<span aria-hidden=\"true\">&raquo;</span>\n<span class=\"sr-only\">Next</span>",
            'prevPageLabel' => "<span aria-hidden=\"true\">&laquo;</span>\n<span class=\"sr-only\">Previous</span>",
            'disabledPageCssClass' => 'disabled',
            'disabledListItemSubTagOptions' => ['class' => 'page-link']
        ],
    ]) ?>

    <?php Pjax::end(); ?>

    </div>
</div>
