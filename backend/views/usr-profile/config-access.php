<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\bootstrap4\ActiveForm;
/* @var $this yii\web\View */
//* @var $searchModel backend\models\search\ProfileSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->registerJsFile(Yii::$app->request->BaseUrl."/js/crud/Profile.js",['depends' => [\yii\web\JqueryAsset::className()]]);

$this->title = 'Perfile';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="profile-index gridViewList">
	<?php $form = ActiveForm::begin(); ?>
	<div class="row">
		<div class="col-md-5">
			<h1><?= Html::encode($this->title) ?></h1>
			<?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                    //'id',
                    'profileName',
                    'description',
                    //'orden',
                ],
            ]) ?>
            <button class="btn btn-primary">Guardar</button>
		</div>
		<div class="col-md-7">
			<h1>Procesos y permisos</h1>
			<div class="card" style="width: ;">
                <div class="card-header">
                	Procesos	
                </div>
                <ul class="list-group list-group-flush">
                	<?php foreach ($dataPermissions as $item) {
                	    $data = (object) $item;
                	    $checked = 'checked';
                	    $disabled = 'disabled';
                	    if($data->typeAccess==2){
                	        $disabled = '';
                	        if($data->processId){
                	            $checked = 'checked';
                	        }
                	        else{
                	            $checked = '';
                	        }
                	    }
                	    ?>
                	    <li class="list-group-item">
                	    	<label for="checkPcs<?= $data->pcsId ?>"><?= $data->description?$data->description:$data->route ?></label>
                	    	<div class="form-check" style="display: inline; float: right;">
                            	<input class="form-check-input position-static" type="checkbox" id="checkPcs<?= $data->pcsId ?>" name="dataPermission[<?= $data->pcsId ?>]" value="<?= $data->pcsId ?>" readonly <?= $checked. ' ' . $disabled ?> />
                            </div>
                	    </li>
                	<?php } ?>
                    
                    <li class="list-group-item">Dapibus ac facilisis in</li>
                    <li class="list-group-item">Vestibulum at eros</li>
                </ul>
			</div>
		</div>
	</div>    
	<?php ActiveForm::end(); ?>
</div>