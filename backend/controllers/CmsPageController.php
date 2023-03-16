<?php

namespace backend\controllers;

use Yii;
use backend\models\CmsPage;
use backend\models\search\CmsPageSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use backend\models\CmsConfigWebsite;
use backend\models\CmsPageContent;
/**
 * CmsPageController implements the CRUD actions for CmsPage model.
 */
class CmsPageController extends Controller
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
	* Lists all CmsPage models.
	* @return mixed
	*/
	public function actionIndex(){
		$searchModel = new CmsPageSearch();
		$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
		$dataProvider->query->andWhere('pageId IS NULL');

		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);
	}

	/**
	* Displays a single CmsPage model.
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
	* Creates a new CmsPage model.
	* If creation is successful, the browser will be redirected to the 'view' page.
	* @return mixed
	*/
	public function actionCreate(){
		$model = new CmsPage();
		$model->publish = 1;
		$model->createAt = date("Y-m-d H:i:s");
		$model->language = 'es';

		if ($model->load(Yii::$app->request->post())) {
		    if($model->save()){
		        $sections = isset($_POST["sections"])?$_POST["sections"]:[];
		        foreach ($sections["id"] as $key=>$contentId) {
		            $content = new CmsPageContent();
		            $content->title = $sections["title"][$key];
		            $content->content = $sections["content"][$key];
		            $content->language = $model->language;
		            $content->pageId = $model->id;
		            $content->save();
		        }
		        return $this->redirect(['update', 'id'=>$model->id]);
		    }
		    print_r($model->getErrors());
        }

        $config = CmsConfigWebsite::findOne(['active'=>1]);
        return $this->render('_form', [
			'model' => $model,
            'config' => $config
		]);
	}

	/**
	* Updates an existing CmsPage model.
	* If update is successful, the browser will be redirected to the 'view' page.
	* @param integer $id
	* @return mixed
	* @throws NotFoundHttpException if the model cannot be found
	*/
	public function actionUpdate($id){
		$model = $this->findModel($id);

		if ($model->load(Yii::$app->request->post())) {
		    if($model->save()){
		        $sql = "UPDATE cms_page SET url=:url, publish=:publish WHERE pageId=:pageId";
		        Yii::$app->db->createCommand($sql, [':url'=>$model->url, ':publish'=>$model->publish, ':pageId'=>$model->id])->execute();
		        $deleteItems = [];
		        $sections = isset($_POST["sections"])?$_POST["sections"]:[];
		        //print_r($sections); exit();
		        foreach ($sections["id"] as $key=>$contentId) {
		            $content = new CmsPageContent();
		            if($contentId){
		                $content = $content->findOne($contentId);
		            }
		            else{
		                $content->language = $model->language;
		            }
		            $content->title = $sections["title"][$key];
		            $content->content = $sections["content"][$key];
		            $content->pageId = $model->id;
		            $content->save();
		            array_push($deleteItems, $content->id);
		        }
		        if(count($deleteItems)>0){
		            //print_r($deleteItems); exit();
		            $delIdItems = implode(",", $deleteItems);
    		        $sql = "DELETE FROM cms_page_content WHERE pageId = ".$model->id." AND id NOT IN (".$delIdItems.")";
    		        Yii::$app->db->createCommand($sql)->execute();
		        }		        
		        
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
	    $model = new CmsPage();
	    //$content = new CmsPackageContent();
	    if($langModel = $model->findOne(['pageId' => $id, 'language'=>$lang])){
	        $model = $langModel;
	    }
	    else{
	        $model = $model->findOne($id);
	        $contents = $model->contents;
	        $model->id = null;
	        $model->isNewRecord = true;
	        $model->pageId = $id;
	        $model->language = $lang;
	        $model->save();
	        foreach ($contents as $item) {
	            $item->id = null;
	            $item->isNewRecord = true;
	            $item->pageId = $model->id;
	            $item->language = $lang;
	            $item->save();
	        }
	    }
	    
	    
	    if ($model->load(Yii::$app->request->post())) {
	        if($model->save()){
	            $deleteItems = [];
	            $sections = isset($_POST["sections"])?$_POST["sections"]:[];
	            foreach ($sections["id"] as $key=>$contentId) {
	                $content = new CmsPageContent();
	                if($contentId){
	                    $content = $content->findOne($contentId);
	                }
	                else{
	                    $content->language = $model->language;
	                }
	                $content->title = $sections["title"][$key];
	                $content->content = $sections["content"][$key];
	                $content->pageId = $model->id;
	                $content->save();
	                array_push($deleteItems, $content->id);
	            }
	            $delIdItems = implode(",", $deleteItems);
	            $sql = "DELETE FROM cms_page_content WHERE pageId = ".$model->id." AND id NOT IN (".$delIdItems.")";
	            Yii::$app->db->createCommand($sql)->execute();
	            
	            return $this->redirect(['language', 'id'=>$model->pageId, 'lang'=>$model->language]);
	        }
	    }
	    
	    $config = CmsConfigWebsite::findOne(['active'=>1]);
	    
	    return $this->render('_form-language', [
	        'model' => $model,
	        'config' => $config
	    ]);
	}
	
	public function actionLanguage1($id, $lang){
	    $model = new CmsPage();
	    //$content = new CmsPackageContent();
	    if($langModel = $model->findOne(['pageId' => $id, 'language'=>$lang])){
	        $model = $langModel;
	    }
	    else{
	        $model = $model->findOne($id);
	        $contents = $model->contents;
	        $model->id = null;
	        $model->isNewRecord = true;
	        $model->pageId = $id;
	        $model->language = $lang;
	        $model->save();
	        foreach ($contents as $item) {
	            $item->id = null;
	            $item->isNewRecord = true;
	            $item->pageId = $model->id;
	            $item->language = $lang;
	            $item->save();
	        }
	    }
	    
	    return $this->redirect(['update', 'id'=> $model->id]);
	}

	/**
	* Deletes an existing CmsPage model.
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
		$del=CmsPage::deleteGroup($ids);
		return $del;
	}

    /**
     * Finds the CmsPage model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return CmsPage the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
	protected function findModel($id){
		if (($model = CmsPage::findOne($id)) !== null){
			return $model;
		}

		throw new NotFoundHttpException('The requested page does not exist.');
	}
}
