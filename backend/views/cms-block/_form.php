<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\CmsBlock */
/* @var $form yii\widgets\ActiveForm */
$this->title = "Editar Bloque";
$this->registerJsFile(Yii::$app->urlMedia->BaseUrl."/plugins/ckeditor/ckeditor.js");
$this->registerJs("
CKEDITOR.replace( 'cmsblock-content', {
height: 150,
extraAllowedContent: 'i(*)[*]{*};span(*)[*]{*};em(*)[*]{*}',
forcePasteAsPlainText: false,
toolbarGroups: [
		{ name: 'document', groups: [ 'mode', 'document', 'doctools' ] },
		{ name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
		{ name: 'editing', groups: [ 'find', 'selection', 'spellchecker', 'editing' ] },
		{ name: 'forms', groups: [ 'forms' ] },
		{ name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
		{ name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi', 'paragraph' ] },
		{ name: 'links', groups: [ 'links' ] },
		{ name: 'insert', groups: [ 'insert' ] },
		{ name: 'styles', groups: [ 'styles' ] },
		{ name: 'colors', groups: [ 'colors' ] },
		{ name: 'tools', groups: [ 'tools' ] },
		{ name: 'others', groups: [ 'others' ] },
		{ name: 'about', groups: [ 'about' ] }
	],
removeButtons: 'Save,NewPage,ExportPdf,Preview,Print,Templates,Cut,Copy,Paste,PasteText,PasteFromWord,SelectAll,Scayt,Find,Replace,Form,Checkbox,Radio,TextField,Textarea,Select,Button,ImageButton,HiddenField,RemoveFormat,CopyFormatting,About,Maximize,Font,Table,CreateDiv,Blockquote,HorizontalRule,Smiley,SpecialChar,PageBreak,Undo,Redo'
} );
");
?>

<div class="cms-block-form">
  <div class="row">
    <div class="col-md-7 offset-md-3">
		<h1><?= Html::encode($this->title) ?></h1>
	
        <?php $form = ActiveForm::begin(); ?>
    
        <?= $form->field($model, 'name')->textInput(['disabled' => true]) ?>
    
        <?= $form->field($model, 'content')->textarea(['rows' => 6]) ?>
    
        <?= $form->field($model, 'language')->textInput(['maxlength' => true]) ?>
        <div class="form-group text-right">
            <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
        </div>
	</div>
	
  </div>

    

    <?php ActiveForm::end(); ?>

</div>
