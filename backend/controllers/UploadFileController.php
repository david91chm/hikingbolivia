<?php

namespace backend\controllers;

use Yii;
use backend\models\UploadFile;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
/**
 * AppFilesController implements the CRUD actions for AppFiles model.
 */
class UploadFileController extends Controller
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
						/*'matchCallback' => function ($rule, $action){
							return \backend\models\UsrProfile::getAccessPermission($this->module->id, $this->id, $action->id);
						}*/
					],
				],
			],
		];
	}
	
	public function beforeAction($action){
		$actions = ['upload-nic-editor', 'create'];
		if(in_array($action->id, $actions)){
			$this->enableCsrfValidation = false;
			return true;
		}
		return parent::beforeAction($action);
	}

	/**
	* Lists all AppFiles models.
	* @return mixed
	*/
	
	public function actionCreate($type = 'Images', $folder='pageFiles') {
		Yii::$app->controller->enableCsrfValidation = false;
		header('Content-type: application/json; charset=utf-8');
	    \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
		/*$file = \yii\web\UploadedFile::getInstancesByName('upload');
		return $file;*/
		$model = new UploadFile();
		$model->folder = $folder;
		if($model->upload()){
			return [
				'label'=>$model->fileName,
				'path'=>$model->path,
				'fileName'=>$model->fileName,
				'url'=>$model->url,
				'uploaded'=>1,
				'error'=>[
					'number'=>201,
					'message'=>'Se cambió el nombre del archivo cargado a "'.$model->fileName.'"',
				],
			];
			//return $model;
		}
		$errors = $model->getErrors(); 
		return [
			'error'=>[
				'number'=>201,
				'message'=>isset($errors["file"][0])?$errors["file"][0]:'Ocurrió un error',
			]
		];
		//return $model->getErrors();
	}
	public function actionUploadImage($type = 'Images') {
		Yii::$app->controller->enableCsrfValidation = false;
		header('Content-type: application/json; charset=utf-8');
	    \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
		/*$file = \yii\web\UploadedFile::getInstancesByName('upload');
		return $file;*/
		$model = new UploadFile();
		$model->folder = 'templateBanner';
		if($model->upload('fileImage')){
			return [
				'label'=>$model->fileName,
				'fileName'=>$model->fileName,
				'uploaded'=>1,
				'url'=>$model->url,
			];
			//return $model;
		}
		$errors = $model->getErrors(); 
		return [
			'error'=>[
				'code'=>201,
				'message'=>isset($errors["file"][0])?$errors["file"][0]:'Ocurrió un error',
			]
		];
		//return $model->getErrors();
	}
	
	public function actionUploadNicEditor($type = 'Images') {
		Yii::$app->controller->enableCsrfValidation = false;
		header('Content-type: application/json; charset=utf-8');
	    \Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
		/*$file = \yii\web\UploadedFile::getInstancesByName('upload');
		return $file;*/
		$model = new UploadFile();
		$model->folder = 'blockImages';
		if($model->upload('image')){
			//print_r(\Yii::$app->request->hostInfo); exit();
			$fileImage = getimagesize(Yii::$app->request->hostInfo.$model->url);
			//print_r($fileImage); exit();
			return [
				'data' => 
				  array (
					'id' => uniqid(),
					'title' => NULL,
					'description' => NULL,
					'datetime' => date("U"),
					'type' => $model->imageFile->type,
					'animated' => false,
					//'width' => 500,
					'width' => $fileImage[0],
					'height' => $fileImage[1],
					'size' => $model->imageFile->size,
					'views' => 0,
					'bandwidth' => 0,
					'vote' => NULL,
					'favorite' => false,
					'nsfw' => NULL,
					'section' => NULL,
					'account_url' => NULL,
					'account_id' => 0,
					'is_ad' => false,
					'in_most_viral' => false,
					'has_sound' => false,
					'tags' => 
					array (
					),
					'ad_type' => 0,
					'ad_url' => '',
					'edited' => '0',
					'in_gallery' => false,
					'deletehash' => uniqid(),
					'name' => '',
					'link' => $model->url,
				  ),
			  'success' => true,
			  'status' => 200,
			];
			//return $model;
		}
		$errors = $model->getErrors(); 
		return [
			'error'=>[
				'number'=>201,
				'message'=>isset($errors["file"][0])?$errors["file"][0]:'Ocurrió un error',
			]
		];
		//return $model->getErrors();
	}
}
