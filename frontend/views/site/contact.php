<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap\ActiveForm $form */
/** @var \frontend\models\ContactForm $model */

use yii\bootstrap\Html;
use yii\bootstrap\ActiveForm;
use yii\captcha\Captcha;

$this->title = 'Contáctanos';
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/aos.js",['depends' => [\yii\web\JqueryAsset::className()]]);
//$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container mt-7">
<hr>
<div class="site-contact">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        If you have business inquiries or other questions, please fill out the following form to contact us. Thank you.
    </p>

    <div class="row">
        <div class="col-lg-5">
            <?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>

                <?= $form->field($model, 'name')->textInput(['autofocus' => true]) ?>

                <?= $form->field($model, 'email') ?>

                <?= $form->field($model, 'subject') ?>

                <?= $form->field($model, 'body')->textarea(['rows' => 6]) ?>

                <?= $form->field($model, 'verifyCode')->widget(Captcha::class, [
                    'template' => '<div class="row"><div class="col-lg-3">{image}</div><div class="col-lg-6">{input}</div></div>',
                ]) ?>

                <div class="form-group text-right">
                    <?= Html::submitButton('Enviar', ['class' => 'btn btn-danger', 'name' => 'contact-button']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
        <div class="col-lg-7">
        	<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d239.09719240062842!2d-68.1389957!3d-16.4980515!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x915edf8b05315b2f%3A0xc0f67d2028889d6c!2sHIKING%20BOLIVIA%20TOURS!5e0!3m2!1ses!2sbo!4v1686176832946!5m2!1ses!2sbo" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        	<div class="social-btns text-center">
						<h4><strong>Dirección</strong></h4>
                        <div><strong>Calle:</strong> Sagarnaga #383 Z. Rosario</div>
                        <div><strong>Telf.:</strong> (+591) 2-2458018 Cel.: (+591) 71516336, (+591) 71508169</div>
                        <div><strong>E-mails:</strong> info@hikingbolivia.com; hikingbolivia@gmail.com</div>
				   </div>
        </div>
    </div>

</div>
</div>
