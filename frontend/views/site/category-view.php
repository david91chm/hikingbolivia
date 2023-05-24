<div class="card mt-3 box-card-item" style="width: ;">
  <div class="card-body pb-1 pt-1">
    <div class="media">
    	
      <img src="<?= $item->getImgBanner($item->id) ?>" class="align-self-center mr-3" alt="...">
      <div class="media-body">
        <h5 class="mt-0"><?= $item->title ?></h5>
        <p class="mb-0"><?= $item->description ?></p>
        <a href="<?= yii\helpers\Url::to(['site/category', 'url'=>$item->url]) ?>" class="btn btn-danger float-right">Ver más</a>
      </div>
    </div>
  </div>
</div>