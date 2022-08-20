<?php

namespace backend\controllers;

use Yii;
use backend\models\CmsPackage;
use backend\models\search\CmsPackageSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use backend\models\CmsPackageContent;
use backend\models\CmsConfigWebsite;
/**
 * CmsPackageController implements the CRUD actions for CmsPackage model.
 */
class CmsPackageController extends Controller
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
	* Lists all CmsPackage models.
	* @return mixed
	*/
	public function actionIndex(){
		$searchModel = new CmsPackageSearch();
		$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere('packageId IS NULL');
		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);
	}

	/**
	* Displays a single CmsPackage model.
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
	* Creates a new CmsPackage model.
	* If creation is successful, the browser will be redirected to the 'view' page.
	* @return mixed
	*/
	public function actionCreate(){
		$model = new CmsPackage();
		$model->language = 'es';
		$model->createAt = date("Y-m-d H:i:s");

		if ($model->load(Yii::$app->request->post())) {
		    //print '<pre>';
		    //print_r($model->sections); exit();
		    if($model->save()){
		        $sections = isset($_POST["sections"])?$_POST["sections"]:[];
		        foreach ($sections["id"] as $key=>$contentId) {
		            $content = new CmsPackageContent();
		            $content->title = $sections["title"][$key];
		            $content->content = $sections["content"][$key];
	                $content->language = $model->language;
	                $content->packageId = $model->id;
	                $content->save();
		        }
		        return $this->redirect(['update', 'id'=>$model->id]);
		    }
			//print_r($model->getErrors());
        }
        $config = CmsConfigWebsite::findOne(['active'=>1]);
        return $this->render('_form', [
			'model' => $model,
            'config' => $config
		]);
	}

	/**
	* Updates an existing CmsPackage model.
	* If update is successful, the browser will be redirected to the 'view' page.
	* @param integer $id
	* @return mixed
	* @throws NotFoundHttpException if the model cannot be found
	*/
	public function actionUpdate($id){
		$model = $this->findModel($id);

		if ($model->load(Yii::$app->request->post())) {
		    if($model->save()){
		        $deleteItems = [];
		        $sections = isset($_POST["sections"])?$_POST["sections"]:[];
		        foreach ($sections["id"] as $key=>$contentId) {
		            $content = new CmsPackageContent();
		            if($contentId){
		                $content = $content->findOne($contentId);
		            }
		            else{
		                $content->language = $model->language;
		            }
		            $content->title = $sections["title"][$key];
		            $content->content = $sections["content"][$key];
		            $content->packageId = $model->id;
		            $content->save();
		            array_push($deleteItems, $content->id);
		        }
		        $delIdItems = implode(",", $deleteItems);
		        $sql = "DELETE FROM cms_package_content WHERE packageId = ".$model->id." AND id NOT IN (".$delIdItems.")";
		        Yii::$app->db->createCommand($sql)->execute();
		         
		        return $this->redirect(['update', 'id'=>$model->id]);
		    }
		}
		
		$config = CmsConfigWebsite::findOne(['active'=>1]);

		return $this->render('_form', [
			'model' => $model,
		    'config' => $config
		]);
	}
	
	public function actionLanguage($id, $lang){
	    $model = new CmsPackage();
	    //$content = new CmsPackageContent();
	    if($langModel = $model->findOne(['packageId' => $id, 'language'=>$lang])){
	        $model = $langModel;
	    }
	    else{
	        $model = $model->findOne($id);
	        $contents = $model->contents;
	        $model->id = null;
	        $model->isNewRecord = true;
	        $model->packageId = $id;
	        $model->language = $lang;
	        $model->save();
	        foreach ($contents as $item) {
	            $item->id = null;
	            $item->isNewRecord = true;
	            $item->packageId = $model->id;
	            $item->language = $lang;
	            $item->save();
	        }
	    }
	    
	    return $this->redirect(['update', 'id'=> $model->id]);
	}

	/**
	* Deletes an existing CmsPackage model.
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
		$del=CmsPackage::deleteGroup($ids);
		return $del;
	}

    /**
     * Finds the CmsPackage model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return CmsPackage the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
	protected function findModel($id){
		if (($model = CmsPackage::findOne($id)) !== null){
			return $model;
		}

		throw new NotFoundHttpException('The requested page does not exist.');
	}
}
