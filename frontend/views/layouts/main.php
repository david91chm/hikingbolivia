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
    <nav id="w0" class="navbar navbar-expand-md navbar-dark fixed-top navbar">
        <div class="container-fluid">
        <button type="button" id="sidebarCollapse" class="btn">
                <i class="fas fa-bars fa-3x text-white"></i> 
            </button>
            <!--button type="button" class="navbar-toggler1" data-toggle="collapse" data-target="#w0-collapse" aria-controls="w0-collapse" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button-->
            <a class="navbar-brand1 float-right" href="<?= Url::home() ?>">
            	<img src="<?= Yii::$app->urlMedia->baseUrl ?>/images/logo-hiking.png" width="120">
            </a>
            <!--button type="button" class="navbar-toggler1" ><span class="navbar-toggler-icon"></span></button-->
            <a class="navbar-brand1 float-right" href="/">
            	Language <img src="<?= Yii::$app->urlMedia->baseUrl ?>/images/lang-us.png" width="30">
            </a>
            
            <!--div id="w0-collapse" class="collapse navbar-collapse">
                <ul id="w1" class="navbar-nav me-auto mb-2 mb-md-0 nav">
                    <li class="nav-item">
                    	<a class="nav-link active" href="/hikingbolivia/site/index">Home</a>
                    </li>
                	<li class="nav-item">
                		<a class="nav-link" href="/hikingbolivia/site/login">Login</a>
                	</li>
                </ul>
                <div class="d-flex">
                	<a class="btn btn-link login text-decoration-none" href="/hikingbolivia/site/login">Login</a>
            	</div>
            </div-->
        </div>
	</nav>
</header>
<div id="sidebar" class="sidenav active">
  <a class="closebtn">&times;</a>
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
    <div class="container-fluid111">
        <?= Breadcrumbs::widget([
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
        ]) ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<style>
footer{
	background:#ff0000;
	padding-top:50px;
	padding-bottom:50px;
}
.my-aut{
	margin-top: auto;
    margin-bottom: auto;
}
.social-btns a{
	color:#000000;
	font-size:20px;
}
.icon{
	font-size:40px;
}

</style>
<footer class="">
    <div class="container">
        
			<div class="row justify-content-center">
				<div class="col-3 my-aut text-center">
				  <div class="social-btns text-center">
				   <a type="button" class=" btn-lg"><i class="icon fab fa-instagram "></i></a>
				   <a type="button" class=" btn-lg"><i class="icon fab fa-facebook-f"></i></a>
				   <a type="button" class=" btn-lg"><i class="icon fab fa-whatsapp"></i></a>
				  </div>
				</div>
				<div class="col-3 my-aut text-center">
				  <img src="<?= Yii::$app->urlMedia->baseUrl ?>/images/icon.png" width="120">
				</div>
				<div class="col-3 my-aut text-center">
				  <img src="<?= Yii::$app->urlMedia->baseUrl ?>/images/icon-2.png" width="120">
				</div>
			
			</div>
        
    </div>
	<p class="text-center pt-3">© 2022. Todos los derechos reservados por Hiking Bolivia. Desarrollado por <a href="#">MegApp</a></p>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage();
