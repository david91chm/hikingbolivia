<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $user common\models\User */

$verifyLink = Yii::$app->urlManager->createAbsoluteUrl(['site/verify-email', 'token' => $user->verification_token]);
if ($user->profileId>=2) {
    $verifyLink = Yii::$app->urlAccount->createAbsoluteUrl(['site/verify-email', 'token' => $user->verification_token]);
}
?>
<div class="verify-email">
    <h4>Estimado usuario</h4>
    <p style="text-align: center;">Siga el siguiente enlace para activar su cuenta:</p>
    <p style="text-align: center;">
        <a href="<?= $verifyLink ?>" style="padding: 14px 28px;
        background: #3D94F6;
   -webkit-box-shadow: 1px 1px 10px 0 #000000;
   -moz-box-shadow: 1px 1px 10px 0 #000000;
   box-shadow: 1px 1px 10px 0 #000000;
   border: solid #3582F1 1px;
   text-decoration: none;
   display: inline-block;
   cursor: pointer;
   font-size: 15px;
   -webkit-border-radius: 12px;
   -moz-border-radius: 12px;
   border-radius: 12px;
   color: #FFFFFF;
   font-weight: bold;
   text-align: center;"> Activar cuenta</a>
    </p>
    <?php if(isset($password)){ ?>
    <!--p><?= Html::a(Html::encode($verifyLink), $verifyLink) ?></p-->
    <br/>
	<h3>Datos de acceso</h3>
    <p><b>Usuario:</b> <?= Html::encode($user->email) ?>,</p>
    <p><b>Contraseña:</b> <?= Html::encode($password) ?></p>
    <?php } ?>
	
    
</div>
