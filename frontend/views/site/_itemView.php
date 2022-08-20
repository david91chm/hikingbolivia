<div class="card" style="width: 100%;">
    <img src="<?= Yii::$app->urlMedia->baseUrl."/appFiles/logos/".$model->imageLogo ?>" class="card-img-top mx-auto d-block" alt="...">
    <div class="card-body">
        <h5 class="card-title"><?= $model->name ?></h5>
        <!--p class="card-text">Some quick example text to build on the card title and make up bulk of the card's.</p-->
        <a href="<?= \yii\helpers\Url::to(['/site/business', 'business'=>$model->nameUrl]) ?>" class="link_delete btn btn-outline-primary card-link float-right">Ver más</a>
        <!--a href="#" class="btn btn-danger card-link"></a-->
    </div>
</div>