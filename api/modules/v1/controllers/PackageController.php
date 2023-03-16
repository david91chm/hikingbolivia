<?php

//namespace api\controllers;
namespace api\modules\v1\controllers;

use yii;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;

use api\modules\v1\models\CmsMenuApi;
use api\modules\v1\models\CmsConfigWebsiteApi;
use api\modules\v1\models\CmsCategoryApi;
use api\modules\v1\models\CmsGalleryApi;
use backend\models\CmsMenu;
use backend\models\CmsCategory;
use api\modules\v1\models\CmsPackageApi;
use backend\models\CmsPackage;

/**
 * Site controller
 */
class PackageController extends \yii\rest\ActiveController {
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
			    'except'=>['index', 'list', 'view', 'options']
			],
			'access' => [ 
				'class' => \yii\filters\AccessControl::className (),
				'rules' => [
					[
					    'actions' => ['index', 'list', 'view', 'options'],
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
		unset ( $actions ['index'] );
		unset ( $actions ['view'] );
		unset ( $actions ['delete'] );
		return $actions;
	}
	
	public function actionIndex($categoryId=null) {
	    //$packages = CmsPackageApi::
	    $searchModel = new CmsPackageApi();
	    $searchModel->categoryId = $categoryId;
	    $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
	    return $dataProvider;
	}
	
	public function actionList() {
    	$lang = Yii::$app->language;
    	$sql = "SELECT * FROM `cms_package` WHERE `language` = :lang ORDER BY `sorterAt`, `id` LIMIT 6";
    	return Yii::$app->db->createCommand($sql, [':lang' => $lang])->queryAll();
	    //return CmsPackageApi::find()->andWhere(['language'=>'es'])->limit(6)->orderBy(['sorterAt'=>SORT_ASC, 'ids'=>SORT_ASC])->all();
	}
	
	public function actionView($id) {
	    $package = CmsPackageApi::findOne(['url'=>$id, 'publish'=>1]);
	    $package->registerVisit($package->id);
	    if(Yii::$app->language!="es"){
	        if($pg = CmsPackageApi::findOne(['url'=>$id, 'language'=>Yii::$app->language, 'publish'=>1])){
	            $package = $pg;
	        }
	    }
	    return $package;
	    //return CmsPackageApi::findOne(['url'=>$id, 'publish'=>1]);
	}
}