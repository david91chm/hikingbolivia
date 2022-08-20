<?php

namespace api\modules\v2\controllers;

use yii;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;

use api\modules\v2\models\ApiBusiness;
/**
 * Site controller
 */
class BusinessController extends \yii\rest\ActiveController {
	public $modelClass = 'api\modules\v2\models\ApiBusiness';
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
				'except'=>['index', 'view']
			],
			'access' => [ 
				'class' => \yii\filters\AccessControl::className (),
				'rules' => [
					[
						'actions' => ['index', 'view'],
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
		unset ( $actions ['index'] );
		unset ( $actions ['view'] );
		unset ( $actions ['delete'] );
		return $actions;
	}
	
	public function actionIndex() {
	    $data = Yii::$app->request->get();
		$findModel = new ApiBusiness;
		$dataProvider = $findModel->search($data);
		return $dataProvider;
	}

	public function actionView($id="sfsdf") {
		//return [$id];
		$model = ApiBusiness::findOne(['nameUrl'=>$id, 'publish'=>1]);
		if($model)
		  $model->registerVisit($model->id);		
		return $model;
		//return $findModel->search($data);
	}
	
}