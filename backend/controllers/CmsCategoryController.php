<?php

namespace backend\controllers;

use Yii;
use backend\models\CmsCategory;
use backend\models\search\CmsCategorySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use backend\models\CmsConfigWebsite;
use backend\models\UploadFile;
use GuzzleHttp\Psr7\UploadedFile;
/**
 * CmsCategoryController implements the CRUD actions for CmsCategory model.
 */
class CmsCategoryController extends Controller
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
	* Lists all CmsCategory models.
	* @return mixed
	*/
	public function actionIndex(){
		$searchModel = new CmsCategorySearch();
		$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
		$dataProvider->query->andWhere('categoryId IS NULL');

		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);
	}

	/**
	* Displays a single CmsCategory model.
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
	* Creates a new CmsCategory model.
	* If creation is successful, the browser will be redirected to the 'view' page.
	* @return mixed
	*/
	public function actionCreate(){
	   Yii::$app->language = "es";
	    //print Yii::$app->language;
		$model = new CmsCategory();
		$model->banner = "banner-img.jpg";
        $model->visible = 1;
        $model->language = Yii::$app->language;
        
        if ($model->load(Yii::$app->request->post())) {
		    $model->imageFile = \yii\web\UploadedFile::getInstance($model, 'imageFile');
		    if($model->imageFile){
		        $model->banner = "cat_".date("YmdHis")."_".$model->imageFile->baseName . '.' . $model->imageFile->extension;
		    }
		    //$model->translations = json_encode($model->translations);
		    if($model->save()){
		        if($model->imageFile){
		            $pathFile = Yii::getAlias('@media').'/uploads/';
		            $model->imageFile->saveAs($pathFile . $model->banner);
		            if(strpos($model->imageFile->type, "image")!==false){
		                $uploadFile = new UploadFile();
		                $uploadFile->setResizeImage($pathFile, $model->banner, "m");
		                $uploadFile->setResizeImage($pathFile, $model->banner, "s");
		                $uploadFile->setResizeImage($pathFile, $model->banner, "xl");
		                $uploadFile->setResizeImage($pathFile, $model->banner, "l");
		            }
		        }
		        return $model->id;
		    }
        }

        $config = CmsConfigWebsite::findOne(['active'=>1]);
        return $this->renderPartial('_form', [
			'model' => $model,
            'config' => $config
		]);
	}

	/**
	* Updates an existing CmsCategory model.
	* If update is successful, the browser will be redirected to the 'view' page.
	* @param integer $id
	* @return mixed
	* @throws NotFoundHttpException if the model cannot be found
	*/
	public function actionUpdate($id){
		$model = $this->findModel($id);

		if ($model->load(Yii::$app->request->post())) {
		    $model->imageFile = \yii\web\UploadedFile::getInstance($model, 'imageFile');
		    if($model->imageFile){
		        $model->banner = "cat_".date("YmdHis")."_".$model->imageFile->baseName . '.' . $model->imageFile->extension;
		    }
		    if($model->save()){
		        if($model->imageFile){
		            $pathFile = Yii::getAlias('@media').'/uploads/';
		            $model->imageFile->saveAs($pathFile . $model->banner);
		            if(strpos($model->imageFile->type, "image")!==false){
		                $uploadFile = new UploadFile();
		                $uploadFile->setResizeImage($pathFile, $model->banner, "m");
		                $uploadFile->setResizeImage($pathFile, $model->banner, "s");
		                $uploadFile->setResizeImage($pathFile, $model->banner, "xl");
		                $uploadFile->setResizeImage($pathFile, $model->banner, "l");
		            }
		        }
		        return $model->id;
		    }
			//print_r($model->getErrors());
		}
		
		$config = CmsConfigWebsite::findOne(['active'=>1]);

		return $this->renderPartial('_form', [
			'model' => $model,
		    'config' => $config
		]);
	}
	
	public function actionLanguage($id, $lang){
	    $model = new CmsCategory();
	    //$content = new CmsPackageContent();
	    if($langModel = $model->findOne(['categoryId' => $id, 'language'=>$lang])){
	        $model = $langModel;
	    }
	    else{
	        $model = $model->findOne($id);
	        $model->id = null;
	        $model->isNewRecord = true;
	        $model->categoryId = $id;
	        $model->title = "Traducción(".$lang.") - ".$model->title;
	        $model->language = $lang;
	        $model->save();
	    }
	    $model->url = $model->category->url;
	    if ($model->load(Yii::$app->request->post())) {
	        $model->url = $model->category->url;
	        if($model->save()){
	            return $model->id;
	        }
	        //print_r($model->getErrors());
	    }
	    
	    $config = CmsConfigWebsite::findOne(['active'=>1]);
	    
	    return $this->renderPartial('_form-language', [
	        'model' => $model,
	        'config' => $config
	    ]);
	}
	
	/**
	* Deletes an existing CmsCategory model.
	* If deletion is successful, the browser will be redirected to the 'index' page.
	* @param integer $id
	* @return mixed
	* @throws NotFoundHttpException if the model cannot be found
	*/
	public function actionOrganize(){
	    $searchModel = new CmsCategorySearch();
	    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
	    $dataProvider->pagination->pageSize=null;
	    
	    return $this->render('organize', [
	        'searchModel' => $searchModel,
	        'listItem' => $dataProvider->getModels(),
	    ]);
	}
	
	public function actionDelete($id){
		$this->findModel($id)->delete();
		return 1;
    }
		
	/***************delete Group Model ****************/
	public function actionDeletegroup(){
        $ids=$_POST["keys"];
		$del=CmsCategory::deleteGroup($ids);
		return $del;
	}

    /**
     * Finds the CmsCategory model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return CmsCategory the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
	protected function findModel($id){
		if (($model = CmsCategory::findOne($id)) !== null){
			return $model;
		}

		throw new NotFoundHttpException('The requested page does not exist.');
	}
}
