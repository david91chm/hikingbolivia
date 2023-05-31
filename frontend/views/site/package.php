<?php
/** @var yii\web\View $this */
/** @var backend\models\CmsPackage $model */
use yii\helpers\Url;

$this->title = $model->title;
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/aos.js",['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/owl.carousel.min.js",['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/home.js",['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerCssFile(Yii::$app->request->BaseUrl."/css/owl.carousel.min.css",['depends' => [\yii\web\JqueryAsset::className()]]);
$this->registerCssFile(Yii::$app->request->BaseUrl."/css/owl.theme.default.min.css",['depends' => [\yii\web\JqueryAsset::className()]]);
?>
<hr>
<div class="container p-3 mt-7" style="box-shadow: 0px 0px 49px #00000054;">
    <div class="row">
    	<div class="col-12 col-md-12">
    		
    		<h1 class="ft-1-3"><?= $this->title ?></h1>    		
    	</div>
    	<div class="col-12 col-md-12">
    		<div class="buttons-attr">
    			<div class="row text-center">
        			<div class="col-md-12">
                        <div id="TT_FCdgbxtBdKrapFsK7AV1EEkk1WnK1pplLtkdEcy5q1j" class="text-center">El tiempo - Tutiempo.net</div>
                        <script type="text/javascript" src="https://www.tutiempo.net/s-widget/l_FCdgbxtBdKrapFsK7AV1EEkk1WnK1pplLtkdEcy5q1j"></script>
                        
                    </div>
                    <div class="col-md-12 text-center">
                    	<i class="far fa-light fa-clock fa-3x text-danger"></i><br>
                    	Duración <?= $model->ndays ?> dias
                    </div>
                    <div class="col-md-12 text-center">
                    	<i class="fas fa-sharp fa-regular fa-3x fa-stopwatch text-danger"></i><br>
                    	Temporada Mayo
                    </div>
                    <div class="col-md-12">
                    </div>
        		</div>
    		</div>
    		<div class="owl-carousel slide-one-item">
    			<?php
    			if (count($galleryList)>0) {
    			    foreach ($galleryList as $gItem) { ?>
                      <div class="site-section-cover overlay img-bg-section-pkg rounded" style="background-image: url('<?= Yii::$app->urlMedia->baseUrl."/uploads/s/".$gItem->fileName ?>'); " >
                        <div class="container">
                          <div class="row align-items-center justify-content-center text-center">
                            <!--div class="col-md-12 col-lg-7">
                              <h1 data-aos="fade-up" data-aos-delay=""><b>Welcome</b><br>to this high <br>adventure</h1>  
                              <p class="mb-5" data-aos="fade-up" data-aos-delay="100"><?= $gItem->caption ?></p>
                            </div-->
                          </div>
                        </div>
                
                      </div>
                   <?php }
    			}
    			else{ ?>
    			<div class="site-section-cover overlay img-bg-section-pkg rounded" style="background-image: url('<?= Yii::$app->urlMedia->baseUrl."/images/banner-img.jpg" ?>'); " >
                        <div class="container">
                          <div class="row align-items-center justify-content-center text-center">
                            <!--div class="col-md-12 col-lg-7">
                              <h1 data-aos="fade-up" data-aos-delay=""><b>Welcome</b><br>to this high <br>adventure</h1>  
                              <p class="mb-5" data-aos="fade-up" data-aos-delay="100">-</p>
                            </div-->
                          </div>
                        </div>
                
                      </div>
    			
    			<?php } ?>
            </div>
    	</div>
    </div>
    <hr>
    <div class="row">
    	<div class="col-md-12">
    		<p><?= $model->description ?></p>
    	</div>
    	<div class="col-md-8">
    	<div class="row d-flex">
    		<?php foreach ($days as $item) { ?>
            <div class="col-12 col-md-12 mt-1">
              <div class="card bg-transparent">
                  <div class="card-header p-2" style="background-color: rgba(0,0,0,.3)">
                      <span class="text-danger font-weight-bold"><?= $item->title ?></span>
                  </div>
                <div class="card-body text-justify p-2">
                  <?= $item->content ?>
                </div>
              </div>
            </div>
            <?php } ?>
            <?php foreach ($indications as $item) { ?>
            <div class="col-12 col-md-6 mt-1">
              <div class="card bg-transparent">
                  <div class="card-header p-1" style="background-color: rgba(0,0,0,.3)">
                      <span class="text-danger font-weight-bold"><?= $item->title ?></span>
                  </div>
                <div class="card-body text-justify p-1">
                  <?= $item->content ?>
                </div>
              </div>
            </div>
            <?php } ?>
          </div>
    	
    	</div>
    	<div class="col-md-4">
    		<label class="text-center font-weight-bold d-block mb-0">Compartir</label>
                    <div class="links_rrss text-center">
                        <a target="_blank" href="https://www.facebook.com/sharer.php?u=<?= Yii::$app->urlManager->createAbsoluteUrl(['site/package', 'url'=>$model->url]) ?>"><i class="fab fa-facebook-f"></i></a>
                        <a target="_blank" href="https://api.whatsapp.com/send?text=<?= Yii::$app->urlManager->createAbsoluteUrl(['site/package', 'url'=>$model->url]) ?>"><i class="fab fa-whatsapp"></i></a>
                        <a target="_blank" href="https://twitter.com/intent/tweet?url=<?= Yii::$app->urlManager->createAbsoluteUrl(['site/package', 'url'=>$model->url]) ?>"><i class="fab fa-twitter"></i></a>
                        <a target="_blank" href="https://www.linkedin.com/shareArticle?mini=true&amp;url=<?= Yii::$app->urlManager->createAbsoluteUrl(['site/package', 'url'=>$model->url]) ?>"><i class="fab fa-linkedin-in"></i></a>
                    </div>
    	
    		<h4 class="text-center mt-3">Consultas y reservas</h4>
        <form [formGroup]="form" (ngSubmit)="sendReservation($event)">
          <div class="form-group">
            <label for="name" class="form-label">Nombre completo</label>
            <input type="text" formControlName="fullName" class="form-control" id="name" aria-describedby="emailHelp">
            <small *ngIf="form.get('fullName')?.invalid && form.get('fullName')?.errors && (form.get('fullName')?.dirty || form.get('fullName')?.touched)">
            </small>
          </div>
          <div class="form-group">
            <label for="email" class="form-label">Correo electrónico</label>
            <input type="email" formControlName="email" class="form-control" id="email">
            <small *ngIf="form.get('email')?.invalid && form.get('email')?.errors && (form.get('email')?.dirty || form.get('email')?.touched)">
            </small>
          </div>
          <div class="row">
            <div class="col-7 form-group">
              <label for="dateTo" class="form-label">Fecha</label>
              <input type="date" formControlName="dateTo" class="form-control" id="dateTo">
              <small *ngIf="form.get('dateTo')?.invalid && form.get('dateTo')?.errors && (form.get('dateTo')?.dirty || form.get('dateTo')?.touched)">
              </small>
            </div>
            <div class="col-5 form-group">
              <label for="travelers" class="form-label">No. de viajeros</label>
              <input type="number" min="1" formControlName="travelers" class="form-control" value="1" id="travelers">
              <small *ngIf="form.get('travelers')?.invalid && form.get('travelers')?.errors && (form.get('travelers')?.dirty || form.get('travelers')?.touched)">
              </small>
            </div>
          </div>
          <div class="form-group mb-2">
            <label for="message" class="form-label">Mensaje</label>
            <textarea formControlName="message" class="form-control" id="message"></textarea>
            <small *ngIf="form.get('message')?.invalid && form.get('message')?.errors && (form.get('message')?.dirty || form.get('message')?.touched)">
            </small>
          </div>
          <div class="text-right">
            <button type="submit" class="btn btn-danger" [disabled]="form.invalid">Enviar</button>
          </div>
        </form>
    	</div>
    </div>
    <hr style="border-top: 1px solid #4f4f4f">
    <div class="row">
    	<div class="col-md-12">
    	<h4>Otros paquetes</h4>
    	<?php foreach ($others as $item) { ?>
        <div class="d-flex " style="border-bottom: 1px solid #4f4f4f; margin-bottom: 10px;">
          <div class="flex-shrink-0">
            <!--img src="{{pathUrl}}/m/{{item.banner}}" width="150" alt="..."-->
            <div class="boxImage rounded-top" style="background-image: url('');"></div>
          </div>
          <div class="flex-grow-1 ms-3">
            <h5><?= $item->title ?></h5>
            <p><?= $item->description ?> <a href="<?= Url::to(['site/package', 'url'=>$item->url]) ?>" class="btn btn-danger btn-sm" style="float: right;">Ver más</a></p>
          </div>
        </div>
       	<?php } ?>
    	</div>
    </div>
</div>