<?php

/** @var \yii\web\View $this */
/** @var string $content */

use frontend\assets\AppAsset;
use common\widgets\Alert;
use yii\helpers\Html;
use yii\widgets\Breadcrumbs;
use api\modules\v1\models\CmsMenuApi;
use yii\helpers\Url;

AppAsset::register($this);
$lang = Yii::$app->language;
$menu = new CmsMenuApi()    ;
$homeMenu = $menu->findOne(1);
$menuItems = $menu->find();
$menuItems->alias("m");
$menuItems->select(["id", "m.typeLink", "m.linkUrl", "m.target", "m.menuId", "m.visible", "icon", "m.language", "translate_menu(id, '".$lang."', title) AS title"]);
//$home = CmsMenu::findOne(1);
$menuItems ->andWhere(['menuId'=>$homeMenu->id, 'visible' => 1, 'language'=>'es']);
$menuItems->orderBy(['sorterAt'=>SORT_ASC])
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <?php $this->registerCsrfMetaTags() ?>
    <title>Hiking Bolivia - <?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <link href="<?= Yii::$app->urlMedia->baseUrl ?>/fa-icons/css/all.min.css" rel="stylesheet">
</head>
<body>
<?php $this->beginBody() ?>

<header>
    <!--nav id="w0" class="navbar navbar-expand-md navbar-dark fixed-top navbar">
        <div class="container-fluid">
			<button type="button" id="sidebarCollapse" class="btn">
                <i class="fas fa-bars fa-3x text-white"></i> 
            </button>
            <a class="navbar-brand " href="<?= Url::home() ?>">
            	<img src="<?= Yii::$app->urlMedia->baseUrl ?>/images/logo-hiking.png">
            </a>
            <div class="buttons-right">
    			<div class="social-btn-nav text-right">
    				<a href="https://www.youtube.com/channel/UCI7APY_VD7KgcVhPDfQamDg" target="_blank" class="btn btn-secondary"><i class="icon-nav fab fa-youtube"></i></a>
    				<a href="https://www.facebook.com/hikingboliviatours/" class="btn btn-secondary" target="_blank"><i class="icon-nav fab fa-facebook-square"></i></a>
    				<a href="https://api.whatsapp.com/send?phone=59171508169&text=Hi Hiking Bolivia" target="_blank" class="btn btn-secondary"><i class="icon-nav fab fa-whatsapp"></i></a>
    				<a href="#" class="btn btn-secondary" target="_blank"><i class="icon-nav fas fa-map"></i></a>
    				<a href="https://www.meteoblue.com/es/tiempo/semana/la-paz_bolivia_3911925" class="btn btn-secondary" target="_blank"><i class="icon-nav fas fa-cloud-sun"></i></a>
    			</div>
                <div class="btn-language text-right">
                	<div class="btn-group" role="group" aria-label="Basic example">
                      <a href="#" type="button" class="btn btn-secondary"><img src="<?= Yii::$app->urlMedia->baseUrl ?>/images/lang-us.png"></a><a href="#" type="button" class="btn btn-secondary"><img src="<?= Yii::$app->urlMedia->baseUrl ?>/images/lang-es.png"></a>
                    </div>
                </div>
			
			</div>
        </div>
	</nav-->
	<nav class="navbar navbar-expand-md fixed-top">
      <a class="navbar-brand" href="<?= Url::home() ?>">
      	<img src="<?= Yii::$app->urlMedia->baseUrl ?>/images/logo-hiking.png">
      </a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="fas fa-bars fa-2x text-white"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarCollapse">
        <ul class="navbar-nav nav mr-auto">
  <?php
                foreach($menuItems->all() as $key=>$item){
					$url = "#";
					if($item["typeLink"]=='page'){
						$url = $item["linkUrl"]?\yii\helpers\Url::to(['site/page', 'url'=>$item["linkUrl"]]):'#';
					}
					if($item["typeLink"]=='static'){
					    $url = $item["linkUrl"]?\yii\helpers\Url::to([$item["linkUrl"]]):'#';
					}
					if($item["typeLink"]=='category'){
					    $url = $item["linkUrl"]?\yii\helpers\Url::to(['site/category', 'url'=>$item["linkUrl"]]):'#';
					}
					if($item["typeLink"]=='package'){
					    $url = $item["linkUrl"]?\yii\helpers\Url::to(['site/package', 'url'=>$item["linkUrl"]]):'#';
					}
					if($item["typeLink"]=='link'){
					    $url = $item["linkUrl"]?$item["linkUrl"]:'#';
					}
					/*if($item["typeLink"]==2){
						$url = $item["linkUrl"];
					}*/
					?>
					<li class="nav-item">
						<?php
						if (count($item->menus)>0 && $item->typeLink=="dropdown") { ?>
						    <a class="nav-link" href="<?= $url ?>" data-toggle="collapse" data-target="#submenu<?= $item->id ?>"><?= $item["title"] ?></a>
						    <ul id="submenu<?= $item->id ?>" class="submenu collapse show">
						    	<?php foreach ($item->menus as $sitem) {
						    	    $surl = "#";
						    	    if($sitem["typeLink"]=='page'){
						    	        $surl = $sitem["linkUrl"]?\yii\helpers\Url::to(['site/page', 'url'=>$sitem["linkUrl"]]):'#';
						    	    }
						    	    if($sitem["typeLink"]=='static'){
						    	        $surl = $sitem["linkUrl"]?\yii\helpers\Url::to([$sitem["linkUrl"]]):'#';
						    	    }
						    	    if($sitem["typeLink"]=='category'){
						    	        $surl = $sitem["linkUrl"]?\yii\helpers\Url::to(['site/category', 'url'=>$sitem["linkUrl"]]):'#';
						    	    }
						    	    if($sitem["typeLink"]=='package'){
						    	        $surl = $sitem["linkUrl"]?\yii\helpers\Url::to(['site/package', 'url'=>$sitem["linkUrl"]]):'#';
						    	    }
						    	    if($sitem["typeLink"]=='link'){
						    	        $surl = $sitem["linkUrl"]?$sitem["linkUrl"]:'#';
						    	    }
						    	    ?>
						    	    <li>
						    	    	<a class="nav-link" href="<?= $surl ?>" target="<?= $sitem["target"] ?>">
						    	    		
						    	    		<?= $sitem["title"] ?>
						    	    	</a>
						    	    </li>
						    	<?php } ?>
						    </ul>
						<?php }
						else{ ?>
						<a class="nav-link text-center" href="<?= $url ?>" target="<?= $item["target"] ?>">
							<img src="<?= $item->getIcon() ?>" class="align-self-center" alt="..." width="45">
						    <br>
							<?= $item["title"] ?>
						</a>
						<?php } ?>
					</li>
				<?php }
				?>
  	<!--li class="nav-item">
  		<a href="#">Weather</a>
  	</li>
  	<li class="nav-item">
  		<a href="">Trekking</a>
  	</li>
  	<li>
  		<a href="">Clasic Tour</a>
  	</li>
  	<li class="nav-item">
  		<a href="">About Us</a>
  	</li-->
  </ul>         

			<div class="buttons-right mt-2 mt-md-0">
    			<div class="social-btn-nav text-right">
    				<a href="https://www.youtube.com/channel/UCI7APY_VD7KgcVhPDfQamDg" target="_blank" class="btn btn-secondary"><i class="icon-nav fab fa-youtube"></i></a>
    				<!--a href="#" class="btn btn-secondary"><i class="icon-nav fab fa-instagram"></i></a-->
    				<a href="https://www.facebook.com/hikingboliviatours/" class="btn btn-secondary" target="_blank"><i class="icon-nav fab fa-facebook-square"></i></a>
    				<a href="https://api.whatsapp.com/send?phone=59171508169&text=Hi Hiking Bolivia" target="_blank" class="btn btn-secondary"><i class="icon-nav fab fa-whatsapp"></i></a>
    				<a href="#" class="btn btn-secondary" target="_blank"><i class="icon-nav fas fa-map"></i></a>
    				<!--a class=" btn-lg1"><img src="<?= Yii::$app->urlMedia->baseUrl ?>/images/bo.svg" class="icon-nav map" width="20px"></a-->
    				<a href="https://www.meteoblue.com/es/tiempo/semana/la-paz_bolivia_3911925" class="btn btn-secondary" target="_blank"><i class="icon-nav fas fa-cloud-sun"></i></a>
    			</div>
                <div class="btn-language text-right">
                	<div class="btn-group" role="group" aria-label="Basic example">
                      <a href="#" type="button" class="btn btn-secondary"><img src="<?= Yii::$app->urlMedia->baseUrl ?>/images/lang-us.png"></a>
					  <a href="#" type="button" class="btn btn-secondary"><img src="<?= Yii::$app->urlMedia->baseUrl ?>/images/lang-es.png"></a>
                    </div>
                </div>
			
			</div>
        <!--form class="form-inline mt-2 mt-md-0">
          <input class="form-control mr-sm-2" type="text" placeholder="Search" aria-label="Search">
          <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
        </form-->
      </div>
    </nav>
</header>
<div id="sidebar" class="sidenav">
  <a class="closebtn"><i class="fas fa-window-close"></i></a>
  <ul class="navbar-nav nav">
  <?php
                foreach($menuItems->all() as $key=>$item){
					$url = "#";
					if($item["typeLink"]=='page'){
						$url = $item["linkUrl"]?\yii\helpers\Url::to(['site/page', 'url'=>$item["linkUrl"]]):'#';
					}
					if($item["typeLink"]=='static'){
					    $url = $item["linkUrl"]?\yii\helpers\Url::to([$item["linkUrl"]]):'#';
					}
					if($item["typeLink"]=='category'){
					    $url = $item["linkUrl"]?\yii\helpers\Url::to(['site/category', 'url'=>$item["linkUrl"]]):'#';
					}
					if($item["typeLink"]=='package'){
					    $url = $item["linkUrl"]?\yii\helpers\Url::to(['site/package', 'url'=>$item["linkUrl"]]):'#';
					}
					if($item["typeLink"]=='link'){
					    $url = $item["linkUrl"]?$item["linkUrl"]:'#';
					}
					/*if($item["typeLink"]==2){
						$url = $item["linkUrl"];
					}*/
					?>
					<li class="nav-item">
						<?php
						if (count($item->menus)>0 && $item->typeLink=="dropdown") { ?>
						    <a class="nav-link" href="<?= $url ?>" data-toggle="collapse" data-target="#submenu<?= $item->id ?>"><?= $item["title"] ?></a>
						    <ul id="submenu<?= $item->id ?>" class="submenu collapse show">
						    	<?php foreach ($item->menus as $sitem) {
						    	    $surl = "#";
						    	    if($sitem["typeLink"]=='page'){
						    	        $surl = $sitem["linkUrl"]?\yii\helpers\Url::to(['site/page', 'url'=>$sitem["linkUrl"]]):'#';
						    	    }
						    	    if($sitem["typeLink"]=='static'){
						    	        $surl = $sitem["linkUrl"]?\yii\helpers\Url::to([$sitem["linkUrl"]]):'#';
						    	    }
						    	    if($sitem["typeLink"]=='category'){
						    	        $surl = $sitem["linkUrl"]?\yii\helpers\Url::to(['site/category', 'url'=>$sitem["linkUrl"]]):'#';
						    	    }
						    	    if($sitem["typeLink"]=='package'){
						    	        $surl = $sitem["linkUrl"]?\yii\helpers\Url::to(['site/package', 'url'=>$sitem["linkUrl"]]):'#';
						    	    }
						    	    if($sitem["typeLink"]=='link'){
						    	        $surl = $sitem["linkUrl"]?$sitem["linkUrl"]:'#';
						    	    }
						    	    ?>
						    	    <li>
						    	    	<a class="nav-link" href="<?= $surl ?>" target="<?= $sitem["target"] ?>">
						    	    		
						    	    		<?= $sitem["title"] ?>
						    	    	</a>
						    	    </li>
						    	<?php } ?>
						    </ul>
						<?php }
						else{ ?>
						<a class="nav-link text-center" href="<?= $url ?>" target="<?= $item["target"] ?>">
							<img src="<?= $item->getIcon() ?>" class="align-self-center" alt="..." width="45">
						    <br>
							<?= $item["title"] ?>
						</a>
						<?php } ?>
					</li>
				<?php }
				?>
  	<!--li class="nav-item">
  		<a href="#">Weather</a>
  	</li>
  	<li class="nav-item">
  		<a href="">Trekking</a>
  	</li>
  	<li>
  		<a href="">Clasic Tour</a>
  	</li>
  	<li class="nav-item">
  		<a href="">About Us</a>
  	</li-->
  </ul>
</div>

<main role="main" class="flex-shrink-0">
    <?= Breadcrumbs::widget([
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
        ]) ?>
        <?= Alert::widget() ?>
        <?= $content ?>
</main>
<footer class="p-4">
    <div class="container">
			<div class="row justify-content-center">
				<div class="col-12 col-md-4 my-aut text-center" data-aos="fade-left">
				  <div class="social-btns text-center">
				   <div class="social-btns text-center">
						<h4><a href="https://goo.gl/maps/zx1vp5GkYvWZHcwq5" target="_blank" class=" btn-lg"><i class="icon fas fa-map-marked"></i></a> <strong>Dirección</strong></h4>
                        <div><strong>Calle:</strong> Sagarnaga #383 Z. Rosario</div>
                        <div><strong>Telf.:</strong> (+591) 2-2458018 Cel.: (+591) 71516336, (+591) 71508169</div>
                        <div><strong>E-mails:</strong> info@hikingbolivia.com; hikingbolivia@gmail.com</div>
				   </div>
				  
				   <!--<a type="button" class=" btn-lg"><i class="icon fab fa-facebook-f"></i></a>
				   <a type="button" class=" btn-lg"><i class="icon fab fa-whatsapp"></i></a>-->
				  </div>
				</div>
				<div class="col-6 col-md-4 my-aut text-center" data-aos="fade-up">
				  <a href="">
				  <img src="<?= Yii::$app->urlMedia->baseUrl ?>/images/icon-comentarios.png" width="100">
				  </a>
				</div>
				<div class="col-6 col-md-4" data-aos="fade-right">
				  <div class="social-btns text-right">
				   <a href="https://www.youtube.com/channel/UCI7APY_VD7KgcVhPDfQamDg" target="_blank" class="btn"><i class="icon fab fa-youtube fa-2x"></i></a>
				   <!--a type="button" class="btn"><i class="icon fab fa-instagram fa-2x"></i></a-->
				   <a href="https://www.facebook.com/hikingboliviatours/" target="_blank" class="btn"><i class="icon fab fa-facebook-f fa-2x"></i></a>
				   <a href="https://api.whatsapp.com/send?phone=59171508169&text=Hi Hiking Bolivia" target="_blank" class="btn"><i class="icon fab fa-whatsapp fa-2x"></i></a>
				  </div>
				  <!--img src="<?= Yii::$app->urlMedia->baseUrl ?>/images/icon-2.png" width="120"-->
				</div>
			
			</div>
        
    </div>
	<p class="text-center pt-3">© 2022. Todos los derechos reservados por Hiking Bolivia. Desarrollado por <a href="#">MegApp</a></p>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage();
