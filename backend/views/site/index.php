<?php

/* @var $this yii\web\View */

$this->title = 'Bienvenidos al Sistema';
?>
<div class="site-index">

    <div class="body-content">

        <div class="jumbotron">
                  <h1><?= $this->title ?></h1>
                  <p class="lead">Sistema de gestión de empresas restaurantes.</p>
                  <hr class="my-4">
                  <!--p>It uses utility classes for typography and spacing to space content out within the larger container.</p-->
                  <a class="btn btn-primary btn-lg" href="<?= Yii::$app->urlFront->createAbsoluteUrl(['/']) ?>" role="button" target="_blank">Ir a página</a>
                </div>

    </div>
</div>
