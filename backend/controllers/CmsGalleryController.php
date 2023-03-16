<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use backend\models\search\CmsGallerySearch;
use backend\models\CmsGallery;
/**
 * CmsSliderController implements the CRUD actions for CmsSlider model.
 */
class CmsGalleryController extends Controller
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
	* Lists all CmsSlider models.
	* @return mixed
	*/
	public function actionIndex($typeContent = "homePage"){
		$searchModel = new CmsGallerySearch();
		$searchModel->typeContent = $typeContent;
		$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
		//$dataProvider->query->andWhere(["typeContent"=>$typeContent]);

		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);
	}

	/**
	* Displays a single CmsSlider model.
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
	* Creates a new CmsSlider model.
	* If creation is successful, the browser will be redirected to the 'view' page.
	* @return mixed
	*/
	public function actionCreate(){
		$model = new CmsGallery();
		$model->fileName = "banner-img.jpg";

		if ($model->load(Yii::$app->request->post())) {
		    $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
		    if($model->uploadSave())
				return $model->id;
        }

        return $this->renderPartial('_form', [
			'model' => $model,
		]);
	}

	/**
	* Updates an existing CmsSlider model.
	* If update is successful, the browser will be redirected to the 'view' page.
	* @param integer $id
	* @return mixed
	* @throws NotFoundHttpException if the model cannot be found
	*/
	public function actionUpdate($id){
		$model = $this->findModel($id);
		//$model->fileName = Yii::$app->urlMedia->baseUrl."/uploads/m/".$model->fileName;

		if ($model->load(Yii::$app->request->post())) {
			$model->imageFile = UploadedFile::getInstance($model, 'imageFile');
			if($model->save())
				return $model->id;
		}

		return $this->renderPartial('_form', [
			'model' => $model,
		]);
	}

	/**
	* Deletes an existing CmsSlider model.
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
		$del=CmsGallery::deleteGroup($ids);
		return $del;
	}
	

    /**
     * Finds the CmsSlider model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return CmsGallery the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
	protected function findModel($id){
		if (($model = CmsGallery::findOne($id)) !== null){
			return $model;
		}

		throw new NotFoundHttpException('The requested page does not exist.');
	}
}
