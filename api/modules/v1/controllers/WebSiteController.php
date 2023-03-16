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
use api\modules\v1\models\ContactForm;
use backend\models\CmsConfigTemplate;

/**
 * Site controller
 */
class WebSiteController extends \yii\rest\ActiveController {
	public $modelClass = 'api\modules\v1\models\CmsConfigWebsiteApi';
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
		    'contact-form' => ['POST'],
			'update' => ['POST'],
			'delete' => ['DELETE']
		];
	}
	public function behaviors() {
	    Yii::$app->language = Yii::$app->request->get("lang", "es");
	    //print $lang; exit();
		return [ 
			'authenticator' => [ 
				'class' => CompositeAuth::className (),
				'authMethods' => [ 
					HttpBasicAuth::className (),
					HttpBearerAuth::className (),
					QueryParamAuth::className ()
				],
				'except'=>['index', 'view', 'home', 'categories', 'contact','options', 'contact-form']
			],
			'access' => [ 
				'class' => \yii\filters\AccessControl::className (),
				'rules' => [
					[
					    'actions' => ['index', 'view', 'home', 'contact', 'categories', 'options', 'contact-form'],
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
		return ['http://localhost', 'http://localhost:4200', 'http://localhost:4000'];
	}
	
	public function actions() {
		$actions = parent::actions ();
		unset ( $actions ['index'] );
		unset ( $actions ['view'] );
		unset ( $actions ['delete'] );
		return $actions;
	}
	
	public function actionIndex() {
	    /*$model = CmsConfigWebsiteApi::findOne(['active'=>1]);
	    $menu = new CmsMenuApi();
	    $home = CmsMenu::findOne(1);
	    $menuItems = $menu->find()->andWhere(['visible' => 1, 'menuId' => 1])->all();
	    array_unshift($menuItems, $home);
		return [
	        'config_website' => $model,
	        'menuItems' => $menuItems
	    ];*/
	    /*$lang = Yii::$app->request->get("lang", "es");
	    return $lang;*/
	    $lang = Yii::$app->language;
	    $model = CmsConfigWebsiteApi::findOne(['active'=>1]);
	    //$model->langDefault = $lang;
	    $menu = new CmsMenuApi();
	    $menuItems = $menu->find();
	    $menuItems->alias("m");
	    $menuItems->select(["id", "m.typeLink", "m.linkUrl", "m.target", "m.menuId", "m.visible", "m.language", "translate_menu(id, '".$lang."', title) AS title"]);
	    //$home = CmsMenu::findOne(1);
	    $data = $menuItems ->andWhere('menuId IS NULL')->andWhere(['visible' => 1])->all();
	    $sql = "SELECT id, name, translate_block(id, :lang, content) AS content, language, blockId FROM cms_block WHERE name IN('footer1', 'footer2', 'footer3') AND blockId IS NULL";
	    $blockFooter = Yii::$app->db->createCommand($sql, [":lang"=>$lang])->queryAll();
	    
	    //array_unshift($menuItems, $home);
	    
	    /*$sliderHome = CmsGalleryApi::find()->andWhere(['typeContent'=>'homePage'])->all();
	    $categories = CmsCategoryApi::find();
	    $categories->alias("c");
	    $categories->select(["c.id", "url", "banner", "language", "description", "keywords", "categoryId", "sorterAt", "visible", "translate_category(c.id, '".$lang."', c.title) AS title"])->andWhere('categoryId IS NULL')->andWhere(['visible' => 1]);
	    
	    $language = Yii::$app->language;
	    if($language=="es"){
	        $sql = "SELECT id, title, url, description, language, publish, price, ndays, categoryId, countVisitPackage(id) AS ncount, bannerPackage(id) AS banner, packageId FROM cms_package WHERE language = '$language' ORDER BY ncount LIMIT 4";
	        $mostVisited = Yii::$app->db->createCommand($sql)->queryAll();
	    }
	    else{
	        $sql = "SELECT id, title, url, description, language, publish, price, ndays, categoryId, countVisitPackage(packageId) AS ncount, bannerPackage(packageId) AS banner, packageId FROM cms_package WHERE language = '$language' ORDER BY ncount LIMIT 4";
	        $mostVisited = Yii::$app->db->createCommand($sql)->queryAll();
	    }*/
	    //$data = Yii::$app->request->get();
	    //return $data;
	    //$findModel = new ApiOrder();
	    //return $findModel->search($data);
	    return [
	        'config' => $model,
	        'menuItems' => $data,
	        'blocksFooter' => $blockFooter
	        //'sliderHome' => $sliderHome,
	        //'categories' => $categories->all(),
	        //'mostVisited' => $mostVisited, //mas visitados
	        //'newDestinations' => [] //nuevos destinos
	    ];
	}
	public function actionHome() {
	    //$model = CmsConfigWebsiteApi::findOne(['active'=>1]);
	    $lang = Yii::$app->language;
	    $sql = "SELECT * FROM cms_config_template WHERE templateId = 'home'";
	    $templates = CmsConfigTemplate::find()->andWhere(['templateId'=>'home'])->all();
	    $configTemplates = [];
	    if(isset($templates[0])){
	        $configTemplates['sliderHome'] = $this->formatData($templates[0]);
	    }
	    if(isset($templates[1])){
	        $configTemplates['categories'] = $this->formatData($templates[1]);
	    }
	    if(isset($templates[2])){
	        $configTemplates['recommended'] = $this->formatData($templates[2]);
	    }
	    if(isset($templates[3])){
	        $configTemplates['testimonials'] = $this->formatData($templates[3]);
	    }
	    if(isset($templates[4])){
	        $configTemplates['populardestinations'] = $this->formatData($templates[4]);
	    }
	    $sqlLang = "SELECT translate_text(id, :lang, textName) textName, componentName FROM cms_translations_text WHERE componentName='home' AND translationId IS NULL";
	    $translations = Yii::$app->db->createCommand($sqlLang, [":lang"=>$lang])->queryAll();
	    $configTemplates['translations'] = $translations;
	    return $configTemplates;
	    
	    /*$sliderHome = CmsGalleryApi::find()->andWhere(['typeContent'=>'homePage'])->all();
	    $categories = CmsCategoryApi::find();
	    $categories->alias("c");
	    $categories->select(["c.id", "url", "banner", "language", "description", "keywords", "categoryId", "sorterAt", "visible", "translate_category(c.id, '".$lang."', c.title) AS title"])->andWhere('categoryId IS NULL')->andWhere(['visible' => 1]);
	    
	    $language = Yii::$app->language;
	    if($language=="es"){
	        $sql = "SELECT id, title, url, description, language, publish, price, ndays, categoryId, countVisitPackage(id) AS ncount, bannerPackage(id) AS banner, packageId FROM cms_package WHERE language = '$language' ORDER BY ncount DESC LIMIT 4";
	        $popularDestination = Yii::$app->db->createCommand($sql)->queryAll();
	    }
	    else{
	        $sql = "SELECT id, title, url, description, language, publish, price, ndays, categoryId, countVisitPackage(packageId) AS ncount, bannerPackage(packageId) AS banner, packageId FROM cms_package WHERE language = '$language' ORDER BY ncount DESC LIMIT 4";
	        $popularDestination = Yii::$app->db->createCommand($sql)->queryAll();
	    }
	    
	    
	    //$data = Yii::$app->request->get();
	    //return $data;
	    //$findModel = new ApiOrder();
	    //return $findModel->search($data);
	    return [
	        'sliderHome' => $sliderHome,
	        'categories' => $categories->all(),
	        'recommended' => [], //nuevos destinos,
	        'popularDestination' => $popularDestination, //mas visitados
	        'translations' => $translations
	    ];*/
	}
	
	public function formatData(CmsConfigTemplate $model) {
	    $lang = Yii::$app->language;
	    if($model->typeContent!="html"){
	        if($model->typeContent=='sql'){
	            $listData = Yii::$app->db->createCommand($model->contentHtml, [':lang' => Yii::$app->language])->queryAll();
	        }
	        else{
	            //print $model->typeContent; exit();
	            if($model->typeContent=="gallery" && $lang!="es"){
	                $lang = "es";
	            }
	            $sql = "SELECT * FROM cms_".$model->typeContent." WHERE language = :lang ORDER BY id ASC LIMIT 6";
	            $listData = \Yii::$app->db->createCommand($sql, [':lang' => $lang])->queryAll();
	        }
	        return $listData;
	    }
	    else{
	        //$dblock = 'd-none';
	        return ['contentHTML' => $model->contentHtml];
	    }
	}
	
	public function actionContact(){
	    $lang = Yii::$app->language;
	    $sqlLang = "SELECT translate_text(id, :lang, textName) textName, componentName FROM cms_translations_text WHERE componentName='contacts' AND translationId IS NULL";
	    $translations = Yii::$app->db->createCommand($sqlLang, [":lang"=>$lang])->queryAll();
	    
	    $sqlLang = "SELECT id, translate_block(id, :lang, content) content, language FROM cms_block WHERE name='contact' AND blockId IS NULL";
	    $block = Yii::$app->db->createCommand($sqlLang, [":lang"=>$lang])->queryOne();
	    return [
	        'translations' => $translations,
	        'block' => $block
	    ];
	}
	
	public function actionContactForm() {
	    $data = Yii::$app->request->post();
	    $model = new ContactForm();
	    $model->attributes = $data;
	    if($model->validate() && $model->sendEmail("david@gmail.com")){
	        return $model;
	    }
	    return $model;
	}
	
}