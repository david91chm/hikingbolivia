<div class="card mt-2 bg-transparent" style="width: ;">
  <div class="card-body pb-1 pt-1">
    <div class="media">
    	
      <img src="<?= $item->getImgBanner($item->id) ?>" class="align-self-center mr-3" alt="..." width="150">
      <div class="media-body">
        <h5 class="mt-0"><?= $item->title ?></h5>
        <p><?= $item->description ?></p>
      </div>
    </div>
	<a href="<?= \yii\helpers\Url::to(['site/package', 'url'=>$item->url]) ?>" class="btn btn-danger float-right">Ver mas</a>
  </div>
</div>