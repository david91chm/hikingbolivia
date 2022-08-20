<?php

namespace api\modules\v2\controllers;

use yii;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;

use api\modules\v2\models\ApiCategory;
use backend\models\AppOrder;
use backend\models\AppNotificacionSuscription;
use backend\models\AppNotificacionData;
use backend\models\NotificationUserSuscription;
use backend\models\NotificationUserSend;
/**
 * Site controller
 */
class NotificationController extends \yii\rest\ActiveController {
	public $modelClass = 'api\modules\v2\models\ApiNotificacionData';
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
				'except'=>['index', 'view', 'create', 'suscription', 'options']
			],
			'access' => [ 
				'class' => \yii\filters\AccessControl::className (),
				'rules' => [
					[
					    'actions' => ['index', 'view', 'create', 'suscription', 'options'],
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
		return ['http://localhost', 'http://localhost:8100'];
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
		$findModel = new ApiCategory;
		return $findModel->search($data);
	}
	
	/*public function actionCreate(){
	    //exit();
	    $data = Yii::$app->request->post();
	    //return $data["items"];
	    $model = new AppNotificacionData();
	    $model->dateReg = date("Y-m-d H:i:s");
	    $model->attributes = $data;
	    
	    if($model->save()){
	        //$tokenId = "dLBXjRfBRM6xyMgtqr9t6y:APA91bEjiDsXaOoNSDg6YySLm5rk5EJ4rSwpW8ycK3T1AfV3HU8q4Ew3JeLXjYWUuePTFdiRAA1qbVXBy8C816hhv1g4VSzTmyXtYGy4Kdy-qm1etKhzNGny4PhSdEKtmYKsUTPOv2Nz";
	        $notification = $model->notify($model->getTokens());
	        return $notification;
	    }
	    return $model;
	}*/
	
	public function actionCreate(){
	    //exit();
	    $data = Yii::$app->request->post();
	    //return $data["items"];
	    $model = new NotificationUserSend();
	    $model->dateReg = date("Y-m-d H:i:s");
	    $model->attributes = $data;
	    
	    if($model->save()){
	        //$tokenId = "dLBXjRfBRM6xyMgtqr9t6y:APA91bEjiDsXaOoNSDg6YySLm5rk5EJ4rSwpW8ycK3T1AfV3HU8q4Ew3JeLXjYWUuePTFdiRAA1qbVXBy8C816hhv1g4VSzTmyXtYGy4Kdy-qm1etKhzNGny4PhSdEKtmYKsUTPOv2Nz";
	        $notification = $model->notify($model->getTokens());
	        return $notification;
	    }
	    return $model;
	}

	/*public function actionSuscription() {
	    $data = Yii::$app->request->post();
	    //return $data["items"];
	    $model = new AppNotificacionSuscription();
	    $model->tokenDevice = $data["tokenDevice"];
	    if($register = $model->findOne(["tokenDevice"=>$data["tokenDevice"]])){
	        $model = $register;
	    }
	    if($model->save()){
	        return $model;
	    }
	    return $model;
	}*/
	
	public function actionSuscription() {
	    $data = Yii::$app->request->post();
	    //return $data["items"];
	    $model = new NotificationUserSuscription();
	    $model->tokenDevice = $data["tokenDevice"];
	    if($register = $model->findOne(["tokenDevice"=>$data["tokenDevice"]])){
	        $model = $register;
	    }
	    if($model->save()){
	        return $model;
	    }
	    return $model;
	}
	
}