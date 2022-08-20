<?php
use yii\helpers\Html;

/* @var $this \yii\web\View view component instance */
/* @var $message \yii\mail\MessageInterface the message being composed */
/* @var $content string main view render result */
?>
<?php $this->beginPage() ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=<?= Yii::$app->charset ?>" />
    <title><?= Html::encode($this->title) ?></title>
    <link rel="shortcut icon" href="<?= Yii::$app->urlMedia->createAbsoluteUrl('') ?>images/favicon.ico">
    <?php $this->head() ?>
</head>
<body style="padding: 40px 20px; background-color: #eee; font-size: 15px;">
    <?php $this->beginBody() ?>
        
    <p style="text-align: center">
        <img src="<?= Yii::$app->urlMedia->createAbsoluteUrl('') ?>images/logo.png" width="250">
    </p>
    <div style="border-radius: 30px; background-color: #fff; padding: 10px 15px;">
    <?= $content ?>
    </div>
    <br>
    <p style="text-align: center;">
        &copy; MegApp <?= date('Y') ?>. Todos los derechos reservados.
    </p>

    <?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
