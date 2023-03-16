<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\CmsTranslationsText */

$this->title = 'Create Cms Translations Text';
$this->params['breadcrumbs'][] = ['label' => 'Cms Translations Texts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cms-translations-text-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
