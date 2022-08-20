<?php

//namespace api\controllers;
namespace api\modules\v2\controllers;

use yii;
use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;

use api\modules\v2\models\ApiOrder;
use backend\models\AppOrder;
use backend\models\UsrPerson;
/**
 * Site controller
 */
class OrderController extends \yii\rest\ActiveController {
	public $modelClass = 'api\modules\v2\models\ApiOrder';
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
				'except'=>['index', 'view', 'create', 'options']
			],
			'access' => [ 
				'class' => \yii\filters\AccessControl::className (),
				'rules' => [
					[
					    'actions' => ['index', 'view', 'create', 'options'],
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
		$findModel = new ApiOrder();
		return $findModel->search($data);
	}
	
	public function actionCreate(){
	    //exit();
	    //return "ok";
	    $data = Yii::$app->request->post();
	    $model = new AppOrder();
	    $model->createdAt = date("Y-m-d H:i:s");
	    $model->status = 0;
	    $model->attributes = $data;
	    $model->code = $model->ticketOrder();
	    
	    if($data["typeOrder"]==2){
	        $person = new UsrPerson();
	        if($psn = $person->findOne(["email"=>$data["email"]])){
	           $person = $psn;
	        }
	        $person->name = $data["firstName"]. " ".$data["lastName"];
	        $person->firstName = $data["firstName"];
	        $person->lastName = $data["lastName"];
	        $person->address = $data["address"];
	        $person->cellPhone = $data["cellPhone"];
	        $person->email = $data["email"];
	        if($person->save()){
	            $model->personId = $person->id;
	        }
	        else{
	            return $person;
	        }
	    }
	    else{
	        $model->address = $data["table"];
	    }
	    //return $data; exit();
	    
	    /*$model->businessId = $data["businessId"];
	    $model->name = isset($data["name"])?$data["name"]:null;	    
	    $model->description = isset($data["description"])?$data["description"]:null;
	    $model->typeOrder = 1;*/
	    //$model->cityId = 4444;
	    
	    $errorsCart = [];
	    if($model->save()){
	        foreach ($data["items"] as $key => $item) {
	            $cart = new \backend\models\AppOrderCart();
	            $cart->orderId = $model->id;
	            $cart->productPriceId = $item["idprice"];
	            $cart->price = $item["priceUni"];
	            $cart->dscto = isset($item["dscto"])?$item["dscto"]:0;
	            $cart->qty = $item["qty"];
	            if(!$cart->save()){
	                array_push($errorsCart, $cart->getErrors());
	            }
	        }
	        
	        if($model->business->email){
	            $cartItems = \backend\models\AppOrderCart::find()->where(['orderId' => $model->id])->all();
	            $content = Yii::$app->controller->renderPartial('@common/mail/order-cart-html', ['model'=>$model, 'cartItems'=>$cartItems]);
	            Yii::$app->mailer->compose()
	            ->setFrom(['pedidosmegapp@megapp10.com'=>'Pedidos MegApp'])
	            ->setTo($model->business->email)
	            ->setSubject('Pedido Nro: '.$model->code)
	            //->setTextBody('Plain text content. YII2 Application')
	            ->setHtmlBody($content)
	            //->setHtmlBody('<b>HTML content <i>Ram Pukar</i></b>')
	            ->send();
	            //print "Enviado"; exit();
	        }	        
	        
	        //return $model;
	        $model = $this->modelClass::findOne($model->id);
	        /*if($model->typeOrder==2){
	            $model->email = $person->email;
	            $model->firstName = $person->firstName;
	            $model->lastName = $person->lastName;
	            $model->name = $person->name;
	            $model->cellPhone = $person->cellPhone;
	        }*/
	        
	        return $model;
	    }
	    return $model;
	}

	public function actionView($id) {
		//return [$id];
		return ApiOrder::findOne(['id'=>$id]);
		//return $findModel->search($data);
	}
	
}