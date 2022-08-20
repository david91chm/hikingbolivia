<?php

namespace backend\controllers;

use Yii;
//use backend\models\Users;
//use backend\models\search\UsersSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use backend\models\UsrUsers;
/**
 * UsersController implements the CRUD actions for Users model.
 */
class UsrUsersController extends Controller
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
	* Lists all Users models.
	* @return mixed
	*/
	public function actionIndex(){
		/*$searchModel = new UsrUsersSearch();
		$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
		if(!$searchModel->status){
		    $dataProvider->query->andWhere(['>=', 'status', 0]);
		}
		//print $searchModel->status;

		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);*/
	}

	/**
	* Displays a single Users model.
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
	* Creates a new Users model.
	* If creation is successful, the browser will be redirected to the 'view' page.
	* @return mixed
	*/
	public function actionCreate(){
		$model = new UsrUsers();
		$model->created_at = date("U");
        $model->status = 0;
		if ($model->load(Yii::$app->request->post())) {
		    $user = new \common\models\User();
		    $user->username = $model->username;
		    $user->email = $model->email;
		    $user->profileId = $model->profileId;
		    $user->setPassword($model->password_hash);
		    $user->generateAuthKey();
		    $user->generateEmailVerificationToken();
		    if($model->validate() && $user->save()){
		        //$model = $user;
		        $model->sendEmail($user);
		        return $user->id;
		    }
			else{
			    //print_r($model->getErrors());
			}
        }

        return $this->renderPartial('_form', [
			'model' => $model,
		]);
	}

	/**
	* Updates an existing Users model.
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
	* Deletes an existing Users model.
	* If deletion is successful, the browser will be redirected to the 'index' page.
	* @param integer $id
	* @return mixed
	* @throws NotFoundHttpException if the model cannot be found
	*/
	public function actionDelete($id, $del=null){
		$model = $this->findModel($id);
		if($del){
			$model->delete();
			return 1;
		}
		else{
			$model->status = '-1';
			if($model->save())
			  return 1;
			else
			  print_r($model->getErrors());
		}
    }
		
	/***************delete Group Model ****************/
	public function actionDeletegroup(){
        $ids = $_POST["keys"];
		$del = UsrUsers::deleteGroup($ids);
		return $del;
	}

    /**
     * Finds the Users model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return UsrUsers the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
	protected function findModel($id){
	    if (($model = UsrUsers::findOne($id)) !== null){
			return $model;
		}

		throw new NotFoundHttpException('The requested page does not exist.');
	}
}
