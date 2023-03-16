<?php

//namespace api\controllers;
namespace api\modules\v1\controllers;

use yii;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;
use api\modules\v1\models\CmsPackageApi;
use api\modules\v1\models\Reservation;

/**
 * Site controller
 */
class ReservationController extends \yii\rest\ActiveController {
	public $modelClass = 'api\modules\v1\models\CmsPackageApi';
	public $serializer = [
		'class' => 'yii\rest\Serializer',
		'collectionEnvelope' => 'items',
	];
	protected function verbs() {
		return [ 
			'index' => ['GET','HEAD'],
			'home' => ['GET', 'HEAD'],
			'view' => ['GET', 'HEAD'],
			'create' => ['POST'],
			'update' => ['POST'],
			'delete' => ['DELETE']
		];
	}
	public function behaviors() {
	    Yii::$app->language = Yii::$app->request->get("lang", "es");
		return [ 
			'authenticator' => [ 
				'class' => CompositeAuth::className (),
				'authMethods' => [ 
					HttpBasicAuth::className (),
					HttpBearerAuth::className (),
					QueryParamAuth::className ()
				],
				'except'=>['index', 'create', 'options']
			],
			'access' => [ 
				'class' => \yii\filters\AccessControl::className (),
				'rules' => [
					[
					    'actions' => ['index', 'create', 'options'],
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
					throw new \yii\web\ForbiddenHttpException ( 'No tienes permiso para acceder a esta p��gina' );
				}
			],
			'corsFilter' => [ 
				'class' => \yii\filters\Cors::className (),
				'cors' => [
					// restrict access to domains:
					'Origin' => PackageController::allowedDomains(),
					'Access-Control-Request-Headers' => ['*'],
					'Access-Control-Request-Method' => [ 'POST' ],
					'Access-Control-Allow-Credentials' => true,
					'Access-Control-Max-Age' => 3600, // Cache (seconds)
					'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'HEAD', 'OPTIONS'],
					'Access-Control-Request-Headers' => [ '*' ],
					'Access-Control-Allow-Origin' => PackageController::allowedDomains(),
					//'Access-Control-Allow-Headers' => ['Origin', 'X-Requested-With', 'Content-Type', 'accept', 'Authorization'],
					'Access-Control-Allow-Headers' => ['Origin', 'X-Requested-With', 'Content-Type', 'Accept'],
				]
			]
		];
	}
	
	public static function allowedDomains() {
	    return ['http://localhost', 'http://localhost:4200', 'http://localhost:4000'];
	}
	
	public function actions() {
		$actions = parent::actions ();
		//unset ( $actions ['index'] );
		//unset ( $actions ['view'] );
		unset ( $actions ['create'] );
		return $actions;
	}
	
	public function actionIndex($categoryId=null) {
	    //$packages = CmsPackageApi::
	    $searchModel = new CmsPackageApi();
	    $searchModel->categoryId = $categoryId;
	    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
	    return $dataProvider;
	}
	
	public function actionCreate() {
	    $data = Yii::$app->request->post();
	    $model = new Reservation();
	    //$model->dateIn = date("Y-m-d H:i:s");
	    $model->attributes = $data;
	    if($model->register()){
	        return $model;
	    }
	    return $model;
	    //return CmsPackageApi::findOne(['url'=>$id, 'publish'=>1]);
	}
}