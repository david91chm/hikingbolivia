<?php

/* @var $this \yii\web\View */
/* @var $content string */

use backend\assets\AppAsset;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap4\Breadcrumbs;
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
    <link rel="shortcut icon" href="<?= Yii::$app->urlMedia->BaseUrl ?>/images/favicon.ico">
    <?php $this->head() ?>
	<link href="<?= Yii::$app->urlMedia->BaseUrl ?>/fa-icons/css/all.css" rel="stylesheet">
</head>
<body>
<?php $this->beginBody() ?>
<nav class="navbar bg-dark flex-md-nowrap p-0 shadow">
	<div class="col-md-3 col-lg-2 mr-0 px-3"></div>
	<!--a class="navbar-brand col-md-3 col-lg-2 mr-0 px-3" href="#">CMS App</a-->
	<button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-toggle="collapse" data-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation">
		<i class="fa fa-bars" aria-hidden="true"></i>
	</button>
	<div class="w-100" style="padding: 10px 15px;">
		<h3 style="color: #fff; font-size: 20px;">Panel de Control</h3>
		<!--input class="" type="text" placeholder="Search" aria-label="Search"-->
	</div>
		<?php
	if (Yii::$app->user->isGuest) { ?>
	<ul class="navbar-nav px-3">
	<li class="nav-item text-nowrap">
	  <a class="nav-link" href="<?= Url::to(['/site/login']) ?>">login</a>
	</li>
	</ul>
	<?php }
	else { 
	$menu = Html::beginForm(['/site/logout'], 'post')
	. Html::submitButton(
	'<i class="fas fa-sign-out-alt"></i> Cerrar Sesión',
	['class' => 'dropdown-item list-group-item-danger logout']
	)
	. Html::endForm();
	?>
	<div class="d-flex px-3">
	  <div class="dropdown">
		<button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
		  <i class="fas fa-user"></i>
		</button>
		<div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton1">
		  <a class="dropdown-item" href="<?= Url::to(['/user/index']) ?>">
			<i class="fa fa-user"></i>
			Mi perfil (<?= Yii::$app->user->identity->username ?>)
		  </a>
		  <a class="dropdown-item" href="<?= Url::to(['/user/change-password']) ?>">
			<i class="fa fa-key"></i>
			Cambiar Contraseña
		  </a>
		  <a class="dropdown-item" href="#"></a>
		  <?= $menu ?>
		</div>
	  </div>
	</div>
	<?php } ?>

</nav>


<div class="container-fluid" id="containerMain">
  <div class="row">
	<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
      <div class="sidebar-sticky pt-0">
		<a class="navbar-brand d-none d-md-block d-lg-block" href="#">
            <img src="<?= Yii::$app->urlMedia->BaseUrl ?>/images/logo.png" width="220">
        </a>
        <ul class="nav flex-column">
          <!--li class="nav-item">
            <a class="nav-link active" href="#">
              <span data-feather="home"></span>
              Dashboard <span class="sr-only">(current)</span>
            </a>
          </li-->
          <li class="nav-item">
            <a class="nav-link" href="<?= Url::to(['/app-business']) ?>">
              Empresas
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= Url::to(['/app-category']) ?>">
              Categoría de Negocios
            </a>
          </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1 text-muted">
          <span>Apps</span>
          <a class="d-flex align-items-center text-muted" href="#" aria-label="Add a new report">
            <span data-feather="plus-circle"></span>
          </a>
        </h6>
        <ul class="nav flex-column mb-2">
          <li class="nav-item">
            <a class="nav-link" href="<?= Url::to(['/account']) ?>">
              <span data-feather="file-text"></span>
              Usuarios y Clientes
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">
              <span data-feather="file-text"></span>
              Social engagement
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">
              <span data-feather="file-text"></span>
              Year-end sale
            </a>
          </li>
        </ul>
      </div>
    </nav>
    <?php
    /*NavBar::begin([
        'brandLabel' => Yii::$app->name,
        'brandUrl' => Yii::$app->homeUrl,
        'options' => [
            //'class' => 'navbar-inverse navbar-fixed-top',
            'class' => 'fixed-top navbar-expand-lg navbar-dark bg-dark'
        ],
    ]);
    $menuItems = [
        ['label' => 'Home', 'url' => ['/site/index']],
    ];
    if (Yii::$app->user->isGuest) {
        $menuItems[] = ['label' => 'Login', 'url' => ['/site/login']];
    } else {
        $menuItems[] = '<li>'
            . Html::beginForm(['/site/logout'], 'post')
            . Html::submitButton(
                'Logout (' . Yii::$app->user->identity->username . ')',
                ['class' => 'btn btn-link logout']
            )
            . Html::endForm()
            . '</li>';
    }
    echo Nav::widget([
        'options' => ['class' => 'navbar-nav navbar-right'],
        'items' => $menuItems,
    ]);
    NavBar::end();*/
    ?>

    <main role="main" class="col-md-9 ml-sm-auto col-lg-10 px-md-4">
      <!--div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Dashboard</h1>
        <div class="btn-toolbar mb-2 mb-md-0">
          <div class="btn-group mr-2">
            <button type="button" class="btn btn-sm btn-outline-secondary">Share</button>
            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
          </div>
          <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle">
            <span data-feather="calendar"></span>
            This week
          </button>
        </div>
      </div-->
        <?php /*Breadcrumbs::widget([
            'links' => isset($this->params['breadcrumbs']) ? $this->params['breadcrumbs'] : [],
        ])*/ ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    </main>
	</div>
</div>
<footer class="navbar flex-md-nowrap p-0 footer">
	<div class="col-md-3 col-lg-2 mr-0 px-3"></div>
	<!--a class="navbar-brand col-md-3 col-lg-2 mr-0 px-3" href="#">CMS App</a-->
	<div class="w-100" style="padding: 10px 15px;">
		<div class="col-md-3 col-lg-2 mr-0 px-3"></div>
    <div class="container w-100">
        <p class="pull-left">&copy; Menú/Catálogo Digital <?= date('Y') ?></p>

        <p class="pull-right">Desarrollado por <img src="<?= Yii::$app->urlMedia->BaseUrl ?>/images/logo.png" width="70"></p>
    </div>
	</div>
	<div class="navbar-nav px-3">

	</div>
</footer>
<!--footer class="footer">
	<div class="col-md-3 col-lg-2 mr-0 px-3"></div>
    <div class="container w-100">
        <p class="pull-left">&copy; <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?></p>

        <p class="pull-right"><?= Yii::powered() ?></p>
    </div>
</footer-->

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
