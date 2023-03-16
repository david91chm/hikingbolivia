<?php

namespace backend\controllers;

use Yii;
use backend\models\CmsConfigWebsite;
use backend\models\search\CmsConfigWebsiteSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
/**
 * CmsConfigWebsiteController implements the CRUD actions for CmsConfigWebsite model.
 */
class CmsConfigWebsiteController extends Controller
{
	/**
	* {@inheritdoc}
	*/
	public function behaviors() {
		return [
			'verbs' => [
				'class' => VerbFilter::className(),
				'actions' => [
					'delete' => ['POST'],
				],
			],
			'access' => [
				'class' => \yii\filters\AccessControl::className(),
				//'only' => ['index', 'create'],
				'rules' => [
					[
						'allow' => true, //todos los usuarios
						//'actions' => ['create', 'error'],
						'roles' => ['@'],
					],
					/*[
					'allow' => true,
						//'actions' => ['index', 'create', 'update', 'view', 'delete', 'deletegroup', 'order', 'excel'],
						'roles' => ['@'],
						'matchCallback' => function ($rule, $action){
							return \backend\modules\user\models\Typeuser::getAccessPermission($this->module->id, $this->id, $action->id);
						}
					],*/
				],
			],
		];
	}

	/**
	* Lists all CmsConfigWebsite models.
	* @return mixed
	*/
	public function actionIndex(){
		$searchModel = new CmsConfigWebsiteSearch();
		$dataProvider = $searchModel->search(Yii::$app->request->queryParams);

		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);
	}

	/**
	* Displays a single CmsConfigWebsite model.
	* @param integer $id
	* @return mixed
	* @throws NotFoundHttpException if the model cannot be found
	*/
	public function actionView($id){
		return $this->renderPartial('view', [
			'model' => $this->findModel($id),
		]);
	}

	/**
	* Creates a new CmsConfigWebsite model.
	* If creation is successful, the browser will be redirected to the 'view' page.
	* @return mixed
	*/
	public function actionCreate(){
		$model = new CmsConfigWebsite();
		$model->logo = 'blank-img.jpg';
		$model->watermark = 'blank-img.jpg';
		$model->favicon = 'blank-img.jpg';
		$model->domain = \yii\helpers\Url::home('https');
		//$model->translations = $model->languages;
		//$model->translations = '{"es":{"name":"Espaniol","value":true},"en":{"name":"English","value":false},"de":{"name":"Deucht","value":false}}';

		if ($model->load(Yii::$app->request->post())) {
		    //print_r($model->translations); exit();
		    $model->imageLogo = UploadedFile::getInstance($model, 'imageLogo');
		    $model->imageFavicon = UploadedFile::getInstance($model, 'imageFavicon');
		    //print_r($model->imageFavicon); exit();
		    $model->imageWatermark = UploadedFile::getInstance($model, 'imageWatermark');
		    $model->translations = json_encode($model->translations);
		    $languages = [];
		    foreach ($model->translations as $lang) {
		        $languages[$lang] = $model->languages[$lang];
		    }
		    $model->translations = json_encode($languages);
		    if ($model->uploadSave()) {
		        // file is uploaded successfully
		        return $this->redirect(['update', 'id'=>$model->id]);
		    }
			/*if($model->save())
				return $model->id;*/
        }

        return $this->render('_form', [
			'model' => $model,
		]);
	}

	/**
	* Updates an existing CmsConfigWebsite model.
	* If update is successful, the browser will be redirected to the 'view' page.
	* @param integer $id
	* @return mixed
	* @throws NotFoundHttpException if the model cannot be found
	*/
	public function actionUpdate($id){
		$model = $this->findModel($id);

		if ($model->load(Yii::$app->request->post())) {
		    //print_r($model->translations); exit();
		    $languages = [];
		    foreach ($model->translations as $lang) {
		        //$languages[$lang] = $model->languages[$lang]["name"];
		        $languages[$lang] = $model->languages[$lang];
		    }
		    //print_r($languages); exit();
		    $model->translations = json_encode($languages);
		    $model->imageLogo = UploadedFile::getInstance($model, 'imageLogo');
		    $model->imageFavicon = UploadedFile::getInstance($model, 'imageFavicon');
		    //print_r($model->imageFavicon); exit();
		    $model->imageWatermark = UploadedFile::getInstance($model, 'imageWatermark');
		    //$model->translations = json_encode($model->translations);
			if($model->uploadSave())
			    return $this->redirect(['update', 'id'=>$model->id]);
				//return $model->id;
		}

		return $this->render('_form', [
			'model' => $model,
		]);
	}

	/**
	* Deletes an existing CmsConfigWebsite model.
	* If deletion is successful, the browser will be redirected to the 'index' page.
	* @param integer $id
	* @return mixed
	* @throws NotFoundHttpException if the model cannot be found
	*/
	public function actionDelete($id){
		$this->findModel($id)->delete();
		return 1;
    }
		
	/***************delete Group Model ****************/
	public function actionDeletegroup(){
        $ids=$_POST["keys"];
		$del=CmsConfigWebsite::deleteGroup($ids);
		return $del;
	}

    /**
     * Finds the CmsConfigWebsite model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return CmsConfigWebsite the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
	protected function findModel($id){
		if (($model = CmsConfigWebsite::findOne($id)) !== null){
			return $model;
		}

		throw new NotFoundHttpException('The requested page does not exist.');
	}
}
