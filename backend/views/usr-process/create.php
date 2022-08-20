<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\UsrProcess */

$this->title = 'Create Usr Process';
$this->params['breadcrumbs'][] = ['label' => 'Usr Processes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="usr-process-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
