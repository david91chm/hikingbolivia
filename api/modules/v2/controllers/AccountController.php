<?php

namespace api\modules\v2\controllers;

use api\modules\v2\models\Account;
use Yii;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;
use api\models\FacebookLogin;
/**
 * Site controller
 */
class AccountController extends \yii\rest\ActiveController {
	public $modelClass = 'api\modules\v2\models\Account';
	public $serializer = [
		'class' => 'yii\rest\Serializer',
		'collectionEnvelope' => 'items',
	];
	protected function verbs() {
		return [ 
			'index' => ['GET','HEAD'],
			'list' => ['GET', 'HEAD'],
			'view' => ['GET', 'HEAD'],
			'create' => ['POST'],
			'update' => ['POST'],
			'delete' => ['DELETE']
		];
	}
	public function behaviors() {
		return [ 
			'authenticator' => [ 
				'class' => CompositeAuth::className (),
				'authMethods' => [ 
					HttpBasicAuth::className (),
					HttpBearerAuth::className (),
					QueryParamAuth::className ()
				],
				'except'=>['index', 'view', 'create', 'options', 'fb-login']
			],
			'access' => [ 
				'class' => \yii\filters\AccessControl::className (),
				'rules' => [
					[
					    'actions' => ['index', 'view', 'create', 'options', 'fb-login'],
						'allow' => true,
					],
					[ 
						'allow' => true,
						'roles' => [ 
							'@'
						]
					]
				],

				'denyCallback' => function ($rule, $action) {
					throw new \yii\web\ForbiddenHttpException ( 'No tienes permiso para acceder a esta página' );
				}
			],
			'corsFilter' => [ 
				'class' => \yii\filters\Cors::className (),
				'cors' => [
					// restrict access to domains:
					'Origin' => self::allowedDomains(),
					'Access-Control-Request-Headers' => ['*'],
					'Access-Control-Request-Method' => [ 'POST' ],
					'Access-Control-Allow-Credentials' => true,
					'Access-Control-Max-Age' => 3600, // Cache (seconds)
					'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'HEAD', 'OPTIONS'],
					'Access-Control-Request-Headers' => [ '*' ],
					'Access-Control-Allow-Origin' => self::allowedDomains(),
					//'Access-Control-Allow-Headers' => ['Origin', 'X-Requested-With', 'Content-Type', 'accept', 'Authorization'],
					'Access-Control-Allow-Headers' => ['Origin', 'X-Requested-With', 'Content-Type', 'Accept'],
				]
			]
		];
	}
	
	public static function allowedDomains() {
		return ['http://localhost', 'http://localhost:8100', 'https://localhost', 'https://test.megapp10.com'];
	}
	
	public function actions() {
		$actions = parent::actions ();
		unset ( $actions ['create'] );
		unset ( $actions ['view'] );
		unset ( $actions ['delete'] );
		return $actions;
	}
	
	public function actionIndex() {
		$data = Yii::$app->request->get();
		//return $data;
	}
	
	public function actionCreate(){
	    //exit();
	    //return "ok";
	    $data = Yii::$app->request->post();
	    $model = new Account();
	    $model->username = $data["user"]["id"];
	    $model->firstName = $data["user"]["first_name"];
	    $model->lastName = $data["user"]["last_name"];
	    $model->email = $data["user"]["email"];
	    $model->profileId = 2;
	    if($model->save()){
	        //return $errorsCart;
	        return $model->id;
	    }
	    return $model;
	}
	
	public function actionFbLogin(){
	    //exit();
	    //return "ok";
	    $data = Yii::$app->request->post();
	    $model = new Account();
	    $model->facebookAuth = json_encode($data["facebookAuth"]);
	    $model->username = $data["user"]["id"];
	    $model->firstName = $data["user"]["first_name"];
	    $model->lastName = $data["user"]["last_name"];
	    $model->email = $data["user"]["email"];
	    $model->profileId = 2;
	    if($fbModel=$model->findOne(["username"=>$data["user"]["id"]])){
	        $model = $fbModel;
	        $fbLogin = new FacebookLogin();
	        $fbLogin->username = $model->username;
	        $fbLogin->facebookAuth = $model->loginData;
	        if($fbLogin->login()){
	           return 1; 
	        }
	        return $fbLogin;
	    }
	    else if($model->createFb()){
	        $fbLogin = new FacebookLogin();
	        $fbLogin->username = $model->username;
	        $fbLogin->facebookAuth = $model->loginData;
	        if($fbLogin->login()){
	            return 1;
	        }
	        //return $errorsCart;
	        return $model;
	    }
	    return $model;
	}

	public function actionView($id) {
		//return [$id];
	}
	
}