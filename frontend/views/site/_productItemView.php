<div class="card" style="width: 100%;">
    <?= \yii\helpers\Html::img(Yii::$app->urlMedia->baseUrl."/images/no_bg500x500.png", ["class"=>"card-img-top imageProdItem", "style"=>"background-image: url('".$model->getImage()."')"]) ?>
    <div class="card-body">
        <h6 class="card-title"><?= $model->name ?></h6>
        <!--p class="card-text"><?= $model->description ?></p-->
        <a href="<?= \yii\helpers\Url::to(['detail', 'id'=>$model->id]) ?>" class="card-link float-left">
            <i class="fas fa-cart-plus"></i>
        </a>
        <a href="<?= \yii\helpers\Url::to(['product-view', 'id'=>$model->id]) ?>" class="card-link float-right itemProduct">
            <i class="fas fa-plus-circle"></i>
        </a>
        <!--a href="#" class="btn btn-danger card-link"></a-->
    </div>
</div>