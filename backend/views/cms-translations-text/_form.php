<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\CmsTranslationsText */
/* @var $form yii\widgets\ActiveForm */
$translations = json_decode($config->translations, true);
unset($translations["es"]);
?>

<div class="cms-translations-text-form">

    <?php $form = ActiveForm::begin(); ?>
<div class="row">
	<?= $form->field($model, 'componentName', ['options'=>['class'=>'col-12']])->dropDownList($model->getTemplates(), ['maxlength' => true]) ?>

	<?= $form->field($model, 'textName', ['options'=>['class'=>'col-8']])->textInput(['maxlength' => true]) ?>
	
	<?= $form->field($model, 'language', ['options'=>['class'=>'col-4']])->textInput(['maxlength' => true, 'disabled' => !$model->translationId && $model->language=='es'?true:false ]) ?>

</div>

<div class="row pt-2">
<?php foreach ($translations as $key=>$item) { $data = $model->getTranslateModel($model->id, $key); ?>
	<div class="col-8">
      <input type="text" class="form-control" name="translations[text][]" placeholder="Texto" value="<?= $data?$data["textName"]:"" ?>">
    </div>
    <div class="col-4">
      <input type="hidden" readonly class="form-control" name="translations[id][]" value="<?= $data?$data["id"]:null ?>">
      <input type="text" readonly class="form-control" name="translations[language][]" value="<?= $key ?>">
    </div>
<?php } ?>
</div>
    

    


    <!--div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div-->

    <?php ActiveForm::end(); ?>

</div>
