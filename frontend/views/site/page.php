<?php
/** @var yii\web\View $this */
/** @var backend\models\CmsPage $model */
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/aos.js",['depends' => [\yii\web\JqueryAsset::className()]]);
$this->title = $model->title;

?>
<div class="myContent">
<h1><?= $model->title ?></h1>
<?php
foreach ($model->contents as $content) {
    echo $content->content;
} ?>
</div>