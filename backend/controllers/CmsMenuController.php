<?php

namespace backend\controllers;

use Yii;
use backend\models\CmsMenu;
use backend\models\search\CmsMenuSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
/**
 * CmsMenuController implements the CRUD actions for CmsMenu model.
 */
class CmsMenuController extends Controller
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
	* Lists all CmsMenu models.
	* @return mixed
	*/
	public function actionIndex($menuId =  null){
		$searchModel = new CmsMenuSearch();
		$menu = null;
		//print_r($menu); exit();
		$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
		if($menuId){
		    $dataProvider->query->andWhere(['menuId'=>$menuId]);
		    $menu = $searchModel->findOne($menuId);
		}
		else{
		    $dataProvider->query->andWhere('menuId IS NULL');
		}
		$dataProvider->query->andWhere(['language' => Yii::$app->language]);

		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		    'menu' => $menu
		]);
	}

	/**
	* Displays a single CmsMenu model.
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
	* Creates a new CmsMenu model.
	* If creation is successful, the browser will be redirected to the 'view' page.
	* @return mixed
	*/
	public function actionCreate($menuId = null){
		$model = new CmsMenu();
		$model->menuId = $menuId;
		$model->language = Yii::$app->language;
		$model->visible = 1;

		if ($model->load(Yii::$app->request->post())) {
		    //print $model->menuId."----"; exit();
			if($model->save())
				return $model->id;
        }
        
        $menuParents = [];
        //$menuParents = [];
        if($model->menuId){
            $menu = $model->findOne($menuId);
            $menuParents = $model->find()->andWhere(['menuId'=>$menu->menuId])->all();
        }

        $config = \backend\models\CmsConfigWebsite::findOne(['active'=>1]);
        return $this->renderPartial('_form', [
			'model' => $model,
            'menuParents' => $menuParents,
            'config' => $config
		]);
	}

	/**
	* Updates an existing CmsMenu model.
	* If update is successful, the browser will be redirected to the 'view' page.
	* @param integer $id
	* @return mixed
	* @throws NotFoundHttpException if the model cannot be found
	*/
	public function actionUpdate($id){
		$model = $this->findModel($id);

		if ($model->load(Yii::$app->request->post())) {
			if($model->save())
				return $model->id;
		}
        $menuParents = [];
		if($model->menuId){
		    $menu = $model->findOne($model->menuId);
		    $menuParents = $model->find()->andWhere(['menuId'=>$menu->menuId])->all();
		}
		
		$config = \backend\models\CmsConfigWebsite::findOne(['active'=>1]);
		return $this->renderPartial('_form', [
			'model' => $model,
		    'menuParents' => $menuParents,
		    'config' => $config
		]);
	}
	
	public function actionLanguage($id, $lang){
	    $model = new CmsMenu();
	    //$content = new CmsPackageContent();
	    if($langModel = $model->findOne(['menuId' => $id, 'language'=>$lang])){
	        $model = $langModel;
	    }
	    else{
	        $model = $model->findOne($id);
	        $model->id = null;
	        $model->isNewRecord = true;
	        $model->menuId = $id;
	        $model->title = "Traducción(".$lang.") - ".$model->title;
	        $model->language = $lang;
	        $model->save();
	    }
	    
	    if ($model->load(Yii::$app->request->post())) {
	        if($model->save()){
	            return $model->id;
	        }
	        //print_r($model->getErrors());
	    }
	    
	    $config = \backend\models\CmsConfigWebsite::findOne(['active'=>1]);
	    
	    return $this->renderPartial('_form-language', [
	        'model' => $model,
	        'config' => $config
	    ]);
	}

	/**
	* Deletes an existing CmsMenu model.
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
		$del=CmsMenu::deleteGroup($ids);
		return $del;
	}
	
	public function actionPages() {
	    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
	    $pages = \backend\models\CmsPage::find()->andWhere('pageId IS NULL')->all();
	    return $pages;
	}
	
	public function actionCategories() {
	    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
	    $pages = \backend\models\CmsCategory::find()->andWhere('categoryId IS NULL')->all();
	    return $pages;
	}
	
	public function actionPackages() {
	    Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
	    $pages = \backend\models\CmsPackage::find()->andWhere('packageId IS NULL')->all();
	    return $pages;
	}

    /**
     * Finds the CmsMenu model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return CmsMenu the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
	protected function findModel($id){
		if (($model = CmsMenu::findOne($id)) !== null){
			return $model;
		}

		throw new NotFoundHttpException('The requested page does not exist.');
	}
}
