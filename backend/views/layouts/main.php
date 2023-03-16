<?php

/* @var $this \yii\web\View */
/* @var $content string */

use backend\assets\AppAsset;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap4\Breadcrumbs;
use common\widgets\Alert;

AppAsset::register($this);
$btnLogout = Html::beginForm(['/site/logout'], 'post')
. Html::submitButton(
    '<i class="fas fa-sign-out-alt"></i> Cerrar Sesi��n',
    ['class' => 'dropdown-item list-group-item-danger logout']
    )
    . Html::endForm();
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
    <link href="<?= Yii::$app->urlMedia->BaseUrl ?>/css/dashboard.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.css">
</head>
<body class="hold-transition sidebar-mini">
<?php $this->beginBody() ?>
<div class="wrapper">
	<!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="<?= Url::to(['/site/index']) ?>" class="nav-link">Inicio</a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="#" class="nav-link">Contact</a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <!-- Navbar Search -->
      <li class="nav-item">
        <a class="nav-link" data-widget="navbar-search" href="#" role="button">
          <i class="fas fa-search"></i>
        </a>
        <div class="navbar-search-block">
          <form class="form-inline">
            <div class="input-group input-group-sm">
              <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
              <div class="input-group-append">
                <button class="btn btn-navbar" type="submit">
                  <i class="fas fa-search"></i>
                </button>
                <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                  <i class="fas fa-times"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </li>

      <!-- Messages Dropdown Menu -->
      
      <!-- Notifications Dropdown Menu -->
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-bell"></i>
          <span class="badge badge-warning navbar-badge">15</span>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
          <span class="dropdown-item dropdown-header">15 Notifications</span>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-envelope mr-2"></i> 4 new messages
            <span class="float-right text-muted text-sm">3 mins</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-users mr-2"></i> 8 friend requests
            <span class="float-right text-muted text-sm">12 hours</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item">
            <i class="fas fa-file mr-2"></i> 3 new reports
            <span class="float-right text-muted text-sm">2 days</span>
          </a>
          <div class="dropdown-divider"></div>
          <a href="#" class="dropdown-item dropdown-footer">See All Notifications</a>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link" data-toggle="dropdown" href="#">
          <i class="far fa-user"></i>
          User
          <i class="fas fa-angle-down"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
        	<a class="dropdown-item" href="<?= Url::to(['/user/index']) ?>">
        		<i class="fa fa-address-card"></i>
        		Mi perfil
        	</a>
        	<div class="dropdown-divider"></div>
            <a class="dropdown-item" href="<?= Url::to(['/user/change-password']) ?>">
            	<i class="fa fa-key"></i>
				      Cambiar Contraseña
            </a>
            <div class="dropdown-divider"></div>
            <!--a class="dropdown-item" href="#">
            	<i class="fas fa-sign-out-alt"></i>
            	Cerrar sesi��n
            </a-->
            <?= $btnLogout ?>
          <a href="#" class="dropdown-item dropdown-footer">See All Messages</a>
        </div>
      </li>
    </ul>
  </nav>
  
  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
      <img src="<?= Yii::$app->urlMedia->baseUrl."/images/logo-hiking.png" ?>" class="brand-image" alt="AdminLTE Logo" style="max-width: 40px; max-height: 40px">
      <span class="brand-text font-weight-light"><b>Hiking Bolivia</b></span>
    </a>
    <!--a href="#" class="brand-link">
      <img src="<?= Yii::$app->urlMedia->baseUrl."/images/logo-w.png" ?>" alt="Megapp" style="width: auto; height:auto; max-width: 130px; max-height: 100px">
    </a-->

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user (optional) -->
      <!--div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="../../dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">Alexander Pierce</a>
        </div>
      </div-->

      <!-- SidebarSearch Form -->
      <!--div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div-->

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class with font-awesome or any other icon font library -->
          <li class="nav-header">CONTENIDO</li>
          <li class="nav-item">
            <a href="<?= Url::to(['/cms-category']) ?>" class="nav-link">
              <i class="nav-icon fas fa-th"></i>
              <p>Categorías</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= Url::to(['/cms-package']) ?>" class="nav-link">
              <i class="nav-icon fas fa-box"></i> 
              <p>Paquetes/Destinos</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= Url::to(['/cms-page']) ?>" class="nav-link">
              <i class=" nav-icon fas fa-pager"></i>
              <p>Páginas</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= Url::to(['/cms-gallery', 'typeContent'=>'homePage']) ?>" class="nav-link">
              <i class=" nav-icon fas fa-pager"></i>
              <p>Galería</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= Url::to(['/cms-block']) ?>" class="nav-link">
              <i class="nav-icon fas fa-cubes"></i>
              <p>Bloques</p>
            </a>
          </li>
          <!--li class="nav-item">
            <a href="#" class="nav-link">
              <i class="nav-icon far fa-images"></i>
              <p>
                Galería
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview" style="display: none;">
              <li class="nav-item">
                <a href="<?= Url::to(['/cms-gallery', 'typeContent'=>'homePage']) ?>" class="nav-link">
                  <i class="far fa-image nav-icon"></i>
                  <p>Página inicio</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= Url::to(['/cms-gallery', 'typeContent'=>'package']) ?>" class="nav-link">
                  <i class="far fa-image nav-icon"></i>
                  <p>Paquete/destino</p>
                </a>
              </li>
            </ul>
          </li-->
          
          <li class="nav-header">CONFIGURACIONES</li>
          <li class="nav-item">
            <a href="<?= Url::to(['/cms-config-website/update', 'id'=>1]) ?>" class="nav-link">
              <i class="nav-icon fas fa-cog"></i>
              <p>Sitio Web</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= Url::to(['/cms-menu']) ?>" class="nav-link">
              <i class="nav-icon fas fa-bars"></i>
              <p>Menú</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= Url::to(['/cms-config-template']) ?>" class="nav-link">
              <i class="nav-icon fas fa-bars"></i>
              <p>Plantilla Inicio</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= Url::to(['/cms-translations-text']) ?>" class="nav-link">
              <i class="nav-icon fas fa-globe"></i>
              <p>Traducciones</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="https://adminlte.io/docs/3.1/" class="nav-link">
              <i class="nav-icon fas fa-file"></i>
              <p>Documentation</p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
  
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <!--section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Blank Page</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Blank Page</li>
            </ol>
          </div>
        </div>
      </div>
    </section-->

    <!-- Main content -->
    <section class="content">

      <!-- Default box -->
      <?= $content ?>

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  
  <footer class="main-footer">
    <div class="float-right d-none d-sm-block">
      <b>Version</b> 1.1.0
    </div>
    <strong>Copyright &copy; 2022 <a href="#">MegApp</a>.</strong> Todos los derechos reservados.
  </footer>

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  
</div>
<?php $this->endBody() ?>
<script src="https://cdn.jsdelivr.net/gh/bbbootstrap/libraries@main/choices.min.js"></script>
<div id="loadingBox">
  <div class="spinner"></div>
</div>
<div class="toastMessage" style="display: <?= Yii::$app->session->getFlash('success')?'block':'none' ?>;">
  <?= Alert::widget() ?>
</div>
<div id="toastMessage" class="ml-3 alert" style="width: 350px; display: none;">
  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">��</button>
  <span></span>
</div>
</body>
</html>
<?php $this->endPage() ?>
