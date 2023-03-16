<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model backend\models\CmsConfigTemplate */
/* @var $form yii\widgets\ActiveForm */
$this->registerJsFile(Yii::$app->urlMedia->BaseUrl."/plugins/ckeditor/ckeditor.js");
$this->registerJsFile(Yii::$app->urlMedia->BaseUrl."/plugins/edit_area/edit_area_full.js");
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/crud/CmsConfigTemplateForm.js",['depends' => [\yii\web\JqueryAsset::className()]]);
$dblock = '';
$dhtml = '';
$listData = [];
if($model->typeContent!="html"){
    $dhtml = 'd-none';
    if($model->typeContent=='sql'){
        $listData = Yii::$app->db->createCommand($model->contentHtml, [':lang' => Yii::$app->language])->queryAll();
    }
    else{
        $sql = "SELECT * FROM cms_".$model->typeContent." WHERE language = :lang AND id IN (".$model->contentHtml.") ORDER BY id ASC";
        $listData = \Yii::$app->db->createCommand($sql, [':lang' => Yii::$app->language])->queryAll();
    }
    //$listData = json_decode($model->contentHtml, true);
    
}
else{
    //$dblock = 'd-none';
    $dblock = 'd-none';
}
?>

<div class="cms-config-template-form">
<!--div id="ww_bbfd9159e12e5" v='1.3' loc='id' a='{"t":"horizontal","lang":"es","ids":["wl12201"],"font":"Arial","sl_ics":"one_a","sl_sot":"celsius","cl_bkg":"#512DA8","cl_font":"#FFFFFF","cl_cloud":"#FFFFFF","cl_persp":"#81D4FA","cl_sun":"#FFC107","cl_moon":"#FFC107","cl_thund":"#FF5722","el_whr":3}'>Weather for the Following Location: <a href="https://2ua.org/bol/la_paz_department/map/" id="ww_bbfd9159e12e5_u" target="_blank">La Paz Department map, Bolivia</a></div><script async src="https://app1.weatherwidget.org/js/?id=ww_bbfd9159e12e5"></script>
<div id="TT_yCTkE1kkkUBczceU7AVzDzzjj7lUazzjjzjjD">El tiempo - Tutiempo.net</div>
<script type="text/javascript" src="https://www.tutiempo.net/s-widget/l_yCTkE1kkkUBczceU7AVzDzzjj7lUazzjjzjjD"></script-->
    <?php $form = ActiveForm::begin(); ?>
<div class="row">
    <?= $form->field($model, 'templateId', ['options'=>['class'=>'col-md-4']])->dropDownList($model->getTemplates(), ['maxlength' => true]) ?>

    <?= $form->field($model, 'sectionName', ['options'=>['class'=>'col-md-4']])->textInput(['maxlength' => true]) ?>

</div>
<div class="row">
    <div class="col-md-5">
		<?= $form->field($model, 'typeContent', ['options'=>['class'=>'']])->dropDownList($model->getTypeContent(), ['data-url'=>Url::to(['find-data']), 'data-path'=>Yii::$app->urlMedia->baseUrl."/uploads"]) ?>
		<div class="input-group mb-3 <?= $model->typeContent!='sql'?'d-none':'' ?>" id="advSql">
          <input type="text" class="form-control" placeholder="Escriba consulta SQL" aria-label="Recipient's username" aria-describedby="button-addon2" id="sqlText" value="<?= $model->contentHtml ?>">
          <button class="btn btn-secondary" type="button" id="sendSQL" data-url="<?= Url::to(['find-data']) ?>"><i class="fas fa-play"></i></button>
        </div>
		
	</div>
	
	<?= $form->field($model, 'lengthData', ['options'=>['class'=>'col-md-2']])->dropDownList($model->getLengthData(), ['min'=>1, 'max'=>10]) ?>
	
	<div class="col-md-3">
		<label>&nbsp;</label><br>
		<button class="btn btn-secondary" type="button" id="sendQuery" data-url="<?= Url::to(['find-data1']) ?>"><i class="fas fa-play"></i> Consultar</button>
	</div>
</div>
<br/>
<div class="row1" id="contentHtml">
    <?= $form->field($model, 'contentHtml')->hiddenInput(['rows' => 6, 'style'=>'display:none']) ?>
    <div id="cmsconfigtemplate_contenthtml" class="<?= $dhtml ?>"><?= $model->contentHtml ?></div>
    <div id="contentData" class="<?= $dblock ?>">
    <div class="<?= $model->typeContent!="gallery"?'list-group':'' ?> ">
    <?php foreach ($listData as $item) {
        if($model->typeContent=="gallery"){
            print '<img src="'.Yii::$app->urlMedia->baseUrl.'/uploads/m/'.$item["fileName"].'" width="130" class="img-thumbnail inline-block m-1">';
        }
        if($model->typeContent=="block"){
            print $item["name"];
        }
        else{
            print '<div class="list-group-item">'.$item["title"].' <span class="badge bg-success rounded-pill float-right">Seleccionar</span></div>';
        }
    } ?>
    </div>
    </div>
</div>
    <?php //$form->field($model, 'translations')->textarea(['rows' => 6]) ?>

    <?php //$form->field($model, 'configStyle')->textarea(['rows' => 6]) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
