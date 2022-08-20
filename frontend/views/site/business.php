<?php
$this->title = $model->name;
use yii\helpers\Html;
use yii\widgets\ListView;
use yii\widgets\Pjax;

$this->registerJsFile(Yii::$app->request->BaseUrl."/js/itemProducts.js",['depends' => [\yii\web\JqueryAsset::className()]]);

$categories = [];
foreach ($model->businessCategories as $key => $cat) {
  $categories[] = $cat->category->name;
}
?>
 <div class="container">
<div id="myCarousel" class="carousel slide" data-ride="carousel">
  <?php
if(count($model->businessGalleries)>0){
  ?>
    <ol class="carousel-indicators">
      <?php foreach ($model->businessGalleries as $key => $gallery) { ?>
      <li data-target="#myCarousel" data-slide-to="<?= $key ?>" class="<?= $key==0?'active':'' ?>"></li>
    <?php } ?>
    </ol>
    <div class="carousel-inner">
      <?php
      //print_r($model->businessGalleries);
      foreach ($model->businessGalleries as $key => $gallery) { ?>
      <div class="carousel-item <?= $key==0?'active':'' ?>">
        <img class="bd-placeholder-img" width="100%" height="300" src="<?= Yii::$app->urlMedia->baseUrl."/appFiles/business-gallery/".$gallery->fileName ?>">

        <!--div class="container">
          <div class="carousel-caption text-left">
            <h1>Example headline.</h1>
            <p>Some representative placeholder content for the first slide of the carousel.</p>
          </div>
        </div-->
      </div>
      <?php } ?>
    </div>
    <a class="carousel-control-prev" href="#myCarousel" role="button" data-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#myCarousel" role="button" data-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="sr-only">Next</span>
    </a>
  <?php }
  else{ ?>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img class="bd-placeholder-img" width="100%" height="300" src="<?= Yii::$app->urlMedia->baseUrl."/images/banner-img.jpg" ?>">

        <!--div class="container">
          <div class="carousel-caption text-left">
            <h1>Example headline.</h1>
            <p>Some representative placeholder content for the first slide of the carousel.</p>
          </div>
        </div-->
      </div>
    </div>
  <?php } ?>
  </div>

    <div class="row headerBusiness">
      <div class="col-lg-3">
        <img src="<?= Yii::$app->urlMedia->baseUrl."/appFiles/logos/".$model->imageLogo ?>" class="imageBusiness mx-auto d-block" alt="...">
        <div class="rrssButtonList text-center">
          <?php
          //print_r($model->businessGalleries);
          foreach ($model->businessRrss as $key => $rrss) { ?>
          <a href="#">
            <i class="fab fa-<?= $rrss->name ?>"></i>
          </a>
          <?php } ?>
          <a href="#">
            <i class="fas fa-map-marker-alt"></i>
          </a>
        </div>
      </div>
      <div class="col-lg-9">
        <h3 style="padding-top: 145px;"><?= $model->name ?>/<span style="color: #ccc;">(<?= implode('/', $categories) ?>)</span></h3>
      </div>
    </div>
    <!-- Three columns of text below the carousel -->
    <div class="row">
      <div class="col-lg-3">
        <div class="infoBusiness">
          <ul class="list-group">
            <li class="list-group-item list-group-item-action">
              <div class="d-flex w-100 justify-content-between">
                <h6 class="mb-1">Dirección</h6>
                <!--small>3 days ago</small-->
              </div>
              <p class="mb-1"><?= $model->address ?></p>
            </li>
            <li class="list-group-item list-group-item-action">
              <div class="d-flex w-100 justify-content-between">
                <h6 class="mb-1">Ciudad</h6>
                <!--small>3 days ago</small-->
              </div>
              <p class="mb-1"><?= $model->city->name ?></p>
            </li>
            <?php if ($model->phone) { ?>
              <li class="list-group-item list-group-item-action">
              <div class="d-flex w-100 justify-content-between">
                <h6 class="mb-1">Teléfono</h6>
                <!--small>3 days ago</small-->
              </div>
              <p class="mb-1"><?= $model->phone ?></p>
            </li>
            <?php } ?>
          </ul>
        </div>
        <div class="scheduleList">
          <h5>Horarios de  Atención</h5>
          <ul class="list-group">
            <?php
            //print_r($model->businessGalleries);
            foreach ($model->businessSchedules as $key => $bsh) { ?>
            <li class="list-group-item"><?= $bsh->dayName ?></li>
          <?php } ?>
          </ul>
        </div>
      </div>
      <div class="col-lg-9">
        <?php Pjax::begin(['id'=>'gridProductoList']); ?>
        <?= ListView::widget([
        'dataProvider' => $dataProvider,
        'options' => ['class' => 'list-view row'],
        'itemOptions' => ['class' => 'item col-md-3'],
        'summaryOptions' => ['class' => 'summary col-md-12'],
        //'summary'=>'<div class="col-md-12">{summary}</div>',
        /*'itemView' => function ($model, $key, $index, $widget) {
          return Html::a(Html::encode($model->id), ['view', 'id' => $model->id]);
        },*/
        'itemView' => '_productItemView',
        //'pagerOptions'=>['class'=>'pagination']
        //'layout' => "{summary}\n{items}\n<div class=\"col-md-12\">{pager}</div>";
        'pager' => [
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

    <!-- START THE FEATURETTES -->

    <hr class="featurette-divider">

    <!-- /END THE FEATURETTES -->

  </div>

  <div class="modal fade" id="detailProductView" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="staticBackdropLabel">Modal title</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Understood</button>
      </div>
    </div>
  </div>
</div>