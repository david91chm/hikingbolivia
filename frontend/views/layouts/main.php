<?php

/* @var $this \yii\web\View */
/* @var $content string */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;
use yii\bootstrap4\Breadcrumbs;
use frontend\assets\AppAsset;
use common\widgets\Alert;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php $this->registerCsrfMetaTags() ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <link href="<?= Yii::$app->urlMedia->BaseUrl ?>/fa-icons/css/all.css" rel="stylesheet">
</head>
<body>
<?php $this->beginBody() ?>

<div class="wrap">
    <?php
	$listMenu = \backend\models\CmsCategory::getMenuList();
	$homeMenu = \backend\models\CmsMenu::findOne(1);
    ?>
	<nav class="navbar navbar-expand-md navbar-dark bg-dark fixed-top">
	<div class="container">
		<a class="navbar-brand" href="#">Navbar</a>
		<button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button>
		<div class="collapse navbar-collapse" id="navbarsExampleDefault">
			<ul class="navbar-nav mr-auto">
				<li class="nav-item active">
					<a class="nav-link" href="<?= $homeMenu->url ?>">Home <span class="sr-only">(current)</span></a>
				</li>
				<?php
				foreach($listMenu as $key=>$item){
					$url = "#";
					if($item["typeLink"]==1){
						//$url = Yii::$app->urlFront->createUrl(['/site/page', 'url'=>$item["page_id"]]);
						$url = $item["page_id"]?\yii\helpers\Url::to(['site/page', 'url'=>$item["page_id"]]):'#';
					}
					if($item["typeLink"]==2){
						$url = $item["url"];
					}
					/*array_push($menuItems, [
						'label' => $item["title"],
						'url' => $url,
						'options' => ['class' => 'special'],
						'linkOptions' => ['target' => $item["openMenu"]]  ,
						//'template' => '<a href="{url}" target="'.$item["openMenu"].'">+{label}</a>'
					]);*/ ?>
					<li class="nav-item">
						<a class="nav-link" href="<?= $url ?>" target="<?= $item["openMenu"] ?>"><?= $item["title"] ?></a>
					</li>
				<?php }
				?>
				<!--li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" id="dropdown01" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Dropdown</a>
					<div class="dropdown-menu" aria-labelledby="dropdown01">
						<a class="dropdown-item" href="#">Action</a>
						<a class="dropdown-item" href="#">Another action</a>
						<a class="dropdown-item" href="#">Something else here</a>
					</div>
				</li-->
				<?php
				if (Yii::$app->user->isGuest) { ?>
					<li class="nav-item">
						<a class="nav-link" href="<?= Url::to(['/site/signup']) ?>">Reg��strate</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="<?= Url::to(['/site/login']) ?>" target="<?= $item["openMenu"] ?>">Iniciar Sesi��n</a>
					</li>
					<?php
				}
				else {
					echo '<li>'
						. Html::beginForm(['/site/logout'], 'post')
						. Html::submitButton(
							'Logout (' . Yii::$app->user->identity->username . ')',
							['class' => 'btn btn-link logout']
						)
						. Html::endForm()
						. '+</li>';
				}
				?>
			</ul>
			<form class="form-inline my-2 my-lg-0">
				<input class="form-control mr-sm-2" type="text" placeholder="Search" aria-label="Search" />
				<button class="btn btn-secondary my-2 my-sm-0" type="submit">Search</button>
			</form>
		</div>
		</div>
	</nav>


    <?= Breadcrumbs::widget([
		'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
	]) ?>
	<?= Alert::widget() ?>
	<?= $content ?>
</div>

<footer class="footer">
<?php
?>
    <div class="container">
		<div class="row">
			<div class="col-md-3">
			</div>
			<div class="col-md-3">
			</div>
			<div class="col-md-3">
			</div>
			<div class="col-md-3">
				
			</div>
		</div>
        <p class="pull-left">&copy; <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?></p>

        <p class="pull-right"><?= Yii::powered() ?></p>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
