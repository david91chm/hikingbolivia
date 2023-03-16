<?php

namespace backend\controllers;

use Yii;
use backend\models\CmsTranslationsText;
use backend\models\search\CmsTranslationsTextSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
/**
 * CmsTranslationsTextController implements the CRUD actions for CmsTranslationsText model.
 */
class CmsTranslationsTextController extends Controller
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
	* Lists all CmsTranslationsText models.
	* @return mixed
	*/
	public function actionIndex($template = null){
		$searchModel = new CmsTranslationsTextSearch();
		$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
		$dataProvider->query->andWhere("translationId IS NULL");
		if($template)
		  $dataProvider->query->andWhere(['componentName' => $template]);

		$config = \backend\models\CmsConfigWebsite::findOne(['active'=>1]);
		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		    'config' => $config
		]);
	}

	/**
	* Displays a single CmsTranslationsText model.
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
	* Creates a new CmsTranslationsText model.
	* If creation is successful, the browser will be redirected to the 'view' page.
	* @return mixed
	*/
	public function actionCreate(){
		$model = new CmsTranslationsText();
        $model->language = 'es';
		if ($model->load(Yii::$app->request->post())) {
		    $translations = isset($_POST["translations"])?$_POST["translations"]:[];
		    if($model->save()){
		        foreach ($translations["language"] as $key=>$lang) {
		            $text = $translations["text"][$key];
		            if($text!=""){
		                if($translations["id"][$key]==""){
		                    $sql = "INSERT INTO cms_translations_text (language, textName, componentName, translationId) VALUE (:lang, :text, :component, :translateId)";
		                    Yii::$app->db->createCommand($sql, [":lang"=>$lang, ":text"=>$text, ":component"=>$model->componentName, ":translateId"=>$model->id])->execute();
		                    
		                }
		                else{
		                    $sql = "UPDATE cms_translations_text SET textName=:text WHERE language=:lang AND translationId=:translateId";
		                    Yii::$app->db->createCommand($sql, [":lang"=>$lang, ":text"=>$text, ":translateId"=>$model->id])->execute();
		                }
		            }
		        }
		        return $model->id;
		    }
        }

        $config = \backend\models\CmsConfigWebsite::findOne(['active'=>1]);
        return $this->renderPartial('_form', [
			'model' => $model,
            'config' => $config
		]);
	}

	/**
	* Updates an existing CmsTranslationsText model.
	* If update is successful, the browser will be redirected to the 'view' page.
	* @param integer $id
	* @return mixed
	* @throws NotFoundHttpException if the model cannot be found
	*/
	public function actionUpdate($id){
		$model = $this->findModel($id);

		if ($model->load(Yii::$app->request->post())) {
		    $translations = isset($_POST["translations"])?$_POST["translations"]:[];
		    //print '<pre>';
		    //print_r($translations); exit();
		    if($model->save()){
		        foreach ($translations["language"] as $key=>$lang) {
		            $text = $translations["text"][$key];
		            if($text!=""){
		                if($translations["id"][$key]==""){
		                    $sql = "INSERT INTO cms_translations_text (language, textName, componentName, translationId) VALUE (:lang, :text, :component, :translateId)";
		                    Yii::$app->db->createCommand($sql, [":lang"=>$lang, ":text"=>$text, ":component"=>$model->componentName, ":translateId"=>$model->id])->execute();
		                    
		                }
		                else{
		                    $sql = "UPDATE cms_translations_text SET textName=:text WHERE language=:lang AND translationId=:translateId";
		                    Yii::$app->db->createCommand($sql, [":lang"=>$lang, ":text"=>$text, ":translateId"=>$model->id])->execute();
		                }
		            }
		        }
		        return $model->id;
		    }
		}

		$config = \backend\models\CmsConfigWebsite::findOne(['active'=>1]);
		return $this->renderPartial('_form', [
			'model' => $model,
		    'config' => $config
		]);
	}

	/**
	* Deletes an existing CmsTranslationsText model.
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
		$del=CmsTranslationsText::deleteGroup($ids);
		return $del;
	}

    /**
     * Finds the CmsTranslationsText model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return CmsTranslationsText the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
	protected function findModel($id){
		if (($model = CmsTranslationsText::findOne($id)) !== null){
			return $model;
		}

		throw new NotFoundHttpException('The requested page does not exist.');
	}
}
