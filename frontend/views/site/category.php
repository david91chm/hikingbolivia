<?php
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var backend\models\CmsCategory $model */
$this->title = $model->title;
?>
<div class="myContent">
<h1><?= $model->title ?></h1>
<pre><?php //print_r($packages) ?></pre>
<div class="row">

<?php
foreach ($packages as $item) {
    $item = (object) $item; ?>
    <div class="col-6">
    <div class="card mt-2 bg-transparent" style="width: ;">
  <div class="card-body">
    <div class="media">
    	
      <img src="<?= Yii::$app->urlMedia->baseUrl."/uploads/s/".$item->banner ?>" class="align-self-center mr-3" alt="..." width="150">
      <div class="media-body">
        <h5 class="mt-0"><?= $item->title ?></h5>
        <p><?= $item->description ?></p>
      </div>
    </div>
	<a href="<?= Url::to(['site/package', 'url'=>$item->url]) ?>" class="btn btn-danger float-right">Ver mas</a>
  </div>
</div>
</div>
<?php }
?>
</div>
</div>