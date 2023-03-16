<?php

namespace backend\controllers;

use Yii;
use backend\models\CmsConfigTemplate;
use backend\models\search\CmsConfigTemplateSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
/**
 * CmsConfigTemplateController implements the CRUD actions for CmsConfigTemplate model.
 */
class CmsConfigTemplateController extends Controller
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
	* Lists all CmsConfigTemplate models.
	* @return mixed
	*/
	public function actionIndex(){
		$searchModel = new CmsConfigTemplateSearch();
		$dataProvider = $searchModel->search(Yii::$app->request->queryParams);

		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);
	}

	/**
	* Displays a single CmsConfigTemplate model.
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
	* Creates a new CmsConfigTemplate model.
	* If creation is successful, the browser will be redirected to the 'view' page.
	* @return mixed
	*/
	public function actionCreate(){
		$model = new CmsConfigTemplate();
		$model->typeContent = 'html';

		if ($model->load(Yii::$app->request->post())) {
			if($model->save())
				return $this->redirect(['update', 'id' => $model->id ]);
        }

        return $this->render('create', [
			'model' => $model,
		]);
	}

	/**
	* Updates an existing CmsConfigTemplate model.
	* If update is successful, the browser will be redirected to the 'view' page.
	* @param integer $id
	* @return mixed
	* @throws NotFoundHttpException if the model cannot be found
	*/
	public function actionUpdate($id){
		$model = $this->findModel($id);

		if ($model->load(Yii::$app->request->post())) {
			if($model->save())
			    return $this->redirect(['update', 'id' => $model->id ]);
		}

		return $this->render('update', [
			'model' => $model,
		]);
	}

	/**
	* Deletes an existing CmsConfigTemplate model.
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
		$del=CmsConfigTemplate::deleteGroup($ids);
		return $del;
	}
	
	public function actionFindData() {
	    \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
	    $lang = Yii::$app->language;
	    $data = [];
	    if(isset($_POST['type'])){
	        $sql = "SELECT * FROM cms_".$_POST['type']." WHERE language = :lang ORDER BY id ASC LIMIT 4";
	        $data = \Yii::$app->db->createCommand($sql, [':lang' => $lang])->queryAll();
	    }
	    elseif (isset($_POST["sqlText"])){
	        $sqlText = $_POST["sqlText"];
	        $data = Yii::$app->db->createCommand($sqlText, [':lang' => $lang])->queryAll();
	    }
	    return $data;
	    //return CmsPackageApi::find()->andWhere(['language'=>'es'])->limit(6)->orderBy(['sorterAt'=>SORT_ASC, 'ids'=>SORT_ASC])->all();
	}
	
	public function actionFindData1() {
	    \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
	    $lang = Yii::$app->language;
	    $data = [];
	    if(isset($_POST['type'])){
	        $sql = "SELECT * FROM cms_".$_POST['type']." WHERE language = :lang ORDER BY id ASC";
	        $data = \Yii::$app->db->createCommand($sql, [':lang' => $lang])->queryAll();
	    }
	    elseif (isset($_POST["sqlText"])){
	        $sqlText = $_POST["sqlText"];
	        $data = Yii::$app->db->createCommand($sqlText, [':lang' => $lang])->queryAll();
	    }
	    return $data;
	    //return CmsPackageApi::find()->andWhere(['language'=>'es'])->limit(6)->orderBy(['sorterAt'=>SORT_ASC, 'ids'=>SORT_ASC])->all();
	}

    /**
     * Finds the CmsConfigTemplate model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return CmsConfigTemplate the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
	protected function findModel($id){
		if (($model = CmsConfigTemplate::findOne($id)) !== null){
			return $model;
		}

		throw new NotFoundHttpException('The requested page does not exist.');
	}
}
