<?php

namespace backend\controllers;

use Yii;
use backend\models\UsrProfile;
use backend\models\search\UsrProfileSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
/**
 * ProfileController implements the CRUD actions for Profile model.
 */
class UsrProfileController extends Controller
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
    				/*[
    				 'allow' => true, //todos los usuarios
    				 //'actions' => ['create', 'error'],
    				 'roles' => ['@'],
    				 ],*/
				    [
				        'allow' => true,
				        //'actions' => ['index', 'create', 'update', 'view', 'delete', 'deletegroup', 'order', 'excel'],
				        'roles' => ['@'],
				        'matchCallback' => function ($rule, $action){
				            return \backend\models\UsrProfile::getAccessPermission($this->module->id, $this->id, $action->id);
				        }
				    ],
				],
			],
		];
	}

	/**
	* Lists all Profile models.
	* @return mixed
	*/
	public function actionIndex(){
		$searchModel = new UsrProfileSearch();
		$dataProvider = $searchModel->search(Yii::$app->request->queryParams);

		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);
	}
	
	public function actionConfigAccess($id){
	    $model = UsrProfile::findOne($id);
	    $sql = "SELECT pcs.id pcsId, pcs.route, pcs.description, pcs.typeAccess, prm.id, prm.processId, prm.profileId FROM usr_process pcs LEFT JOIN usr_permission prm ON prm.processId=pcs.id WHERE prm.profileId=:profileId OR prm.profileId IS NULL ORDER BY pcs.route ASC";
	    $dataPermissions = Yii::$app->db->createCommand($sql, [':profileId'=>$model->id])->queryAll();
	    //$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
	    
	    $data = Yii::$app->request->post();
	    if(isset($data['dataPermission'])){
	        $dataPermission = $data['dataPermission'];
	        $sql1 ="SELECT processId FROM usr_permission WHERE profileId = :profileId";
	        $processIdsIn = Yii::$app->db->createCommand($sql1, [':profileId'=>$model->id])->queryColumn();
	        
	        //$arr = array("rojo", "amarillo", "verde", "red", "yellow", "green");
	        //print_r($dataPermission);
	        
	        // Remove the elements who's values are yellow or red
	        $idsInsertNews = array_diff($dataPermission, $processIdsIn);
	        //print_r($idsInsertNews);
	        
	        $idsDeleteOlds = array_diff($processIdsIn, $dataPermission);
	        //print_r($idsDeleteOlds);
	        
	        //print '<br/>-----------------------------------<br>';
	        $profileId = $model->id;
	        $sqlIn = "INSERT INTO usr_permission(profileId, processId) VALUES (:profileId, :processId)";
	        $insertPermission = Yii::$app->db->createCommand($sqlIn);
	        foreach ($idsInsertNews as $idPrm) {
	            $insertPermission->bindValue(":profileId", $profileId);
	            $insertPermission->bindValue(":processId", $idPrm);
	            $insertPermission->execute();
	        }
	        if($idsDeleteOlds){
	            $dataDeleteIds = implode(', ', $idsDeleteOlds);
	            $sqlDel = "DELETE FROM usr_permission WHERE profileId=:profileId AND processId = :processId";
	            $insertPermission = Yii::$app->db->createCommand($sqlDel, [':profileId'=>$profileId, ':processId'=>$dataDeleteIds])->execute();
	            //print "DATA: ".$dataDeleteIds;
	        }
	        $this->redirect(['config-access', 'id'=>$model->id]);
	        
	        //exit();
	    }
	    //print_r($data);
	    
	    return $this->render('config-access', [
	        'model' => $model,
	        'dataPermissions' => $dataPermissions,
	    ]);
	}

	/**
	* Displays a single Profile model.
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
	* Creates a new UsrProfile model.
	* If creation is successful, the browser will be redirected to the 'view' page.
	* @return mixed
	*/
	public function actionCreate(){
		$model = new UsrProfile();

		if ($model->load(Yii::$app->request->post())) {
			if($model->save())
				return $model->id;
        }

        return $this->renderPartial('_form', [
			'model' => $model,
		]);
	}

	/**
	* Updates an existing UsrProfile model.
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

		return $this->renderPartial('_form', [
			'model' => $model,
		]);
	}

	/**
	* Deletes an existing UsrProfile model.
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
		$del=UsrProfile::deleteGroup($ids);
		return $del;
	}

    /**
     * Finds the UsrProfile model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return UsrProfile the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
	protected function findModel($id){
		if (($model = UsrProfile::findOne($id)) !== null){
			return $model;
		}

		throw new NotFoundHttpException('The requested page does not exist.');
	}
}
