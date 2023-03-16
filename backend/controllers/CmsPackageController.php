<?php

namespace backend\controllers;

use Yii;
use backend\models\CmsPackage;
use backend\models\search\CmsPackageSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use backend\models\CmsPackageContent;
use backend\models\CmsConfigWebsite;
use yii\web\UploadedFile;
use backend\models\UploadFile;
use backend\models\CmsPackageGallery;
/**
 * CmsPackageController implements the CRUD actions for CmsPackage model.
 */
class CmsPackageController extends Controller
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
					[
						'allow' => true, //todos los usuarios
						//'actions' => ['create', 'error'],
						'roles' => ['@'],
					],
					/*[
					'allow' => true,
						//'actions' => ['index', 'create', 'update', 'view', 'delete', 'deletegroup', 'order', 'excel'],
						'roles' => ['@'],
						'matchCallback' => function ($rule, $action){
							return \backend\modules\user\models\Typeuser::getAccessPermission($this->module->id, $this->id, $action->id);
						}
					],*/
				],
			],
		];
	}

	/**
	* Lists all CmsPackage models.
	* @return mixed
	*/
	public function actionIndex(){
		$searchModel = new CmsPackageSearch();
		$dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->andWhere('packageId IS NULL');
		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);
	}

	/**
	* Displays a single CmsPackage model.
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
	* Creates a new CmsPackage model.
	* If creation is successful, the browser will be redirected to the 'view' page.
	* @return mixed
	*/
	public function actionCreate(){
		$model = new CmsPackage();
		$model->language = 'es';
		$model->createAt = date("Y-m-d H:i:s");

		if ($model->load(Yii::$app->request->post())) {
		    print '<pre>';
		    print_r($_POST["sections"]); exit();
		    if($model->save()){
		        $sections = isset($_POST["sections"])?$_POST["sections"]:[];
		        foreach ($sections["id"] as $key=>$contentId) {
		            $content = new CmsPackageContent();
		            $content->title = $sections["title"][$key];
		            $content->content = $sections["content"][$key];
	                $content->language = $model->language;
	                $content->packageId = $model->id;
	                $content->save();
		        }
		        
		        $prefix = date("YmdHis");
		        $galleryImages = UploadedFile::getInstancesByName("galleryImages");
		        foreach ($galleryImages as $itemFile) {
		            /*if($this->imageFile){
		            
		            }*/
		            $gallery = new CmsPackageGallery();
		            $gallery->packageId = $model->id;
		            $gallery->fileName = $prefix."_".$itemFile->baseName . '.' . $itemFile->extension;
		            $pathFile = Yii::getAlias('@media').'/uploads/';
		            $itemFile->saveAs($pathFile . $gallery->fileName);
		            if(strpos($itemFile->type, "image")!==false){
		                $uploadFile = new UploadFile();
		                $uploadFile->setResizeImage($pathFile, $gallery->fileName, "m");
		                $uploadFile->setResizeImage($pathFile, $gallery->fileName, "s");
		                $uploadFile->setResizeImage($pathFile, $gallery->fileName, "xl");
		                $uploadFile->setResizeImage($pathFile, $gallery->fileName, "l");
		            }
		            $gallery->save();
		            //print_r($gallery->getErrors()); exit();
		        }
		        return $this->redirect(['update', 'id'=>$model->id]);
		    }
			//print_r($model->getErrors());
        }
        $config = CmsConfigWebsite::findOne(['active'=>1]);
        return $this->render('_form', [
			'model' => $model,
            'config' => $config
		]);
	}

	/**
	* Updates an existing CmsPackage model.
	* If update is successful, the browser will be redirected to the 'view' page.
	* @param integer $id
	* @return mixed
	* @throws NotFoundHttpException if the model cannot be found
	*/
	public function actionUpdate($id){
		$model = $this->findModel($id);

		if ($model->load(Yii::$app->request->post())) {
		    
		    //print '<pre>';
		    //print_r($model->galleryImages); exit();
		    if($model->save()){
		        $sql = "UPDATE cms_package SET url=:url, publish=:publish WHERE packageId=:packageId";
		        Yii::$app->db->createCommand($sql, [':url'=>$model->url, ':publish'=>$model->publish, ':packageId'=>$model->id])->execute();
		        $deleteItems = [];
		        $sections = isset($_POST["sections"])?$_POST["sections"]:[];
				//print_r($sections); exit();
		        foreach ($sections["id"] as $key=>$contentId) {
		            $content = new CmsPackageContent();
		            if($contentId){
		                $content = $content->findOne($contentId);
		            }
		            else{
		                $content->language = $model->language;
		            }
		            $content->title = $sections["title"][$key];
		            $content->content = $sections["content"][$key];
		            $content->typeContent = $sections["typeContent"][$key];
		            $content->packageId = $model->id;
		            if($content->save())
		                array_push($deleteItems, $content->id);
		        }
		        $delIdItems = implode(",", $deleteItems);
		        $sql = "DELETE FROM cms_package_content WHERE packageId = ".$model->id." AND id NOT IN (".$delIdItems.")";
		        Yii::$app->db->createCommand($sql)->execute();
		        
		        $prefix = date("YmdHis");
		        $galleryImages = UploadedFile::getInstancesByName("galleryImages");
		        foreach ($galleryImages as $itemFile) {
		            /*if($this->imageFile){
		                
		            }*/
		            $gallery = new CmsPackageGallery();
		            $gallery->packageId = $model->id;
		            $gallery->fileName = $prefix."_".$itemFile->baseName . '.' . $itemFile->extension;
		            $pathFile = Yii::getAlias('@media').'/uploads/';
		            $itemFile->saveAs($pathFile . $gallery->fileName);
		            if(strpos($itemFile->type, "image")!==false){
		                $uploadFile = new UploadFile();
		                $uploadFile->setResizeImage($pathFile, $gallery->fileName, "m");
		                $uploadFile->setResizeImage($pathFile, $gallery->fileName, "s");
		                $uploadFile->setResizeImage($pathFile, $gallery->fileName, "xl");
		                $uploadFile->setResizeImage($pathFile, $gallery->fileName, "l");
		            }
		            $gallery->save();
		            //print_r($gallery->getErrors()); exit();
		        }
		         
		        return $this->redirect(['update', 'id'=>$model->id]);
		    }
		    //print_r($model->getErrors());
		}
		
		$config = CmsConfigWebsite::findOne(['active'=>1]);

		return $this->render('_form', [
			'model' => $model,
		    'config' => $config
		]);
	}
	
	public function actionLanguage($id, $lang){
	    $model = new CmsPackage();
	    //$content = new CmsPackageContent();
	    if($langModel = $model->findOne(['packageId' => $id, 'language'=>$lang])){
	        $model = $langModel;
	    }
	    else{
	        $model = $model->findOne($id);
	        $contents = $model->contents;
	        $model->id = null;
	        $model->isNewRecord = true;
	        $model->packageId = $id;
	        $model->language = $lang;
	        $model->save();
	        foreach ($contents as $item) {
	            $item->id = null;
	            $item->isNewRecord = true;
	            $item->packageId = $model->id;
	            $item->language = $lang;
	            $item->save();
	        }
	    }
	    
	    
	    if ($model->load(Yii::$app->request->post())) {
	        if($model->save()){
	            $deleteItems = [];
	            $sections = isset($_POST["sections"])?$_POST["sections"]:[];
	            foreach ($sections["id"] as $key=>$contentId) {
	                $content = new CmsPackageContent();
	                if($contentId){
	                    $content = $content->findOne($contentId);
	                }
	                else{
	                    $content->language = $model->language;
	                }
	                $content->title = $sections["title"][$key];
	                $content->content = $sections["content"][$key];
	                $content->packageId = $model->id;
	                $content->save();
	                array_push($deleteItems, $content->id);
	            }
	            $delIdItems = implode(",", $deleteItems);
	            $sql = "DELETE FROM cms_package_content WHERE packageId = ".$model->id." AND id NOT IN (".$delIdItems.")";
	            Yii::$app->db->createCommand($sql)->execute();
	            
	            return $this->redirect(['update', 'id'=>$model->id]);
	        }
	    }
	    
	    $config = CmsConfigWebsite::findOne(['active'=>1]);
	    
	    return $this->render('_form-language', [
	        'model' => $model,
	        'config' => $config
	    ]);
	}
	
	/*public function actionLanguage($id, $lang){
	    $model = new CmsPackage();
	    //$content = new CmsPackageContent();
	    if($langModel = $model->findOne(['packageId' => $id, 'language'=>$lang])){
	        $model = $langModel;
	    }
	    else{
	        $model = $model->findOne($id);
	        $contents = $model->contents;
	        $model->id = null;
	        $model->isNewRecord = true;
	        $model->packageId = $id;
	        $model->language = $lang;
	        $model->save();
	        foreach ($contents as $item) {
	            $item->id = null;
	            $item->isNewRecord = true;
	            $item->packageId = $model->id;
	            $item->language = $lang;
	            $item->save();
	        }
	    }
	    
	    return $this->redirect(['update', 'id'=> $model->id]);
	}*/

	/**
	* Deletes an existing CmsPackage model.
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
		$del=CmsPackage::deleteGroup($ids);
		return $del;
	}
	
	public function actionDeleteGallery($id){
	    $gallery = \backend\models\CmsPackageGallery::findOne($id);
	    if($gallery->delete()){
	        return 0;
	    }
	    return null;
	}
	
	public function actionFormatter($id){
	    $model = $this->findModel($id);
	    $content = $model->days[0];
	    print \yii\helpers\Html::a('Siguiente >', ['formatter', 'id'=>$content->packageId+1], ['class' => 'btn btn-primary']);
	    //$content = str_replace("<br>", "", $content);
	    //print $content;
	    
	    $doc = new \DOMDocument();
	    $doc->loadHTML('<?xml encoding="UTF-8">' . $content->content);
	    $titles = $doc->getElementsByTagName('strong');
	    $contents = $doc->getElementsByTagName('em');
	    
	    $items = $doc->getElementsByTagName('p');
	    $links = [];
	    foreach ($items as $key=>$item) {
	        $newItem = $doc->saveHTML($item);
	        $ditem = new \DOMDocument();
	        $ditem->loadHTML('<?xml encoding="UTF-8">' . $newItem);
	        $titles = $ditem->getElementsByTagName('strong');
	        $contents = $ditem->getElementsByTagName('em');
	        
	        $title = isset($titles[0])?$titles[0]->nodeValue:'';
	        $cnt = $ditem->saveHTML($contents[0]);
	        
	        if(strpos($title, 'INCLU') === false ){
	            $tpc = 0;
	        }
	        else{
	            $tpc = 1;
	        }
	        if($key==0){
	            //print "Update: ".$model->days[0]->id;
	            $sql = "UPDATE cms_package_content SET title='$title', content='$cnt' WHERE id=".$content->id;
	        }
	        else{
	            $sql = "INSERT INTO cms_package_content(title, content, typeContent, language, packageId) VALUES ('$title','$cnt','$tpc','".$model->days[0]->language."',".$model->days[0]->packageId.")";
	            //print "insert: ".$sql."<br>";
	        }
	        Yii::$app->db->createCommand($sql)->execute();
	        
	        print '<pre>';
	        print_r($title);
	        print '<br>';
	        print_r($cnt);
	        print '<br>'.$sql;
	        print '</pre>';	
	    }
	    /*foreach ($titles as $key=>$tag) {
	        $title = $tag->nodeValue;
	        $cnt = $doc->saveHTML($contents[$key]);
	        
	        if(strpos($title, 'INCLU') === false ){
	            $tpc = 0;
	        }
	        else{
	            $tpc = 1;
	        }
	        if($key==0){
	            print "Update: ".$model->days[0]->id;
	        }
	        else{
	            $sql = "INSERT INTO cms_package_content(title, content, typeContent, language, packageId) VALUES ('$title','$cnt','$tpc','".$model->days[0]->language."',".$model->days[0]->packageId.")";
	            print "insert: ".$sql."<br>";
	        }
	        print '********************************************************************'.($key+1).'<br>';
	        print '<pre>';
	        $text = $tag->nextSibling;
	        print '<p>'.$contents[$key]->nodeValue.'</p>';
	        print_r($doc->saveHTML($contents[$key]));
	        print '</pre>';	        
	    }*/
	    
	   /* foreach ($model->days as $item) {
	        print '********************************************************************<br>';
	        
	    }*/
	    exit();
	}
	
	public function actionImport1() {
	    $listSql = [
	        "SELECT * FROM hik2_posts WHERE post_name IN ('climbing-pequeno-alpamayo-5-370-m-17-613-ft-escalada-3-dias', 'sajama-6-542-m-21-457-ft-escalada-4-dias', 'piramide-blanca-5-230-m-17-159-ft-escalada-2-dias', 'parinacota-6-330-m-20-767-ft-y-pomarape-6-220-m-20-401-ft-escalada-5-dias', 'mullu-apacheta-5-368m-y-janqu-uyu-5-512m-3-dias', 'illimani-6-492-m-21-195-ft-escalada-4-dias', 'illampu-6-328-m-20-755-ft-escalada-6-dias', 'huayna-potosi-6-088m-ruta-francesa', 'huayna-potosi-6-088m-2-dias', 'huayna-potosi-6-088m-3-dias', 'hiking-charquini-5-392m-full-day', 'chachakumani-6-074m-6-dias', 'ancohuma-6-427-m-21-080-ft-escalada-6-dias', 'ala-izquierda-5-532-m-18-149-ft-3-dias', 'acotango-6-050m-2-dias', 'cabeza-de-condor-5-648-m-18-0696-ft-escalada-3-dias')  ORDER BY id DESC",
            "SELECT * FROM hik2_posts WHERE post_name IN ('yunga-cruz-4-dias', 'takesi-3-dias', 'sorata-laguna-chilata-laguna-glaciar-4-dias', 'kotia-quta-thiya-a-huayna-potosi-6-dias', 'huayna-potosi-coroico-4-dias', 'el-choro-3-dias', 'cordillera-real-sorata-a-coroico-18-dias', 'cordillera-real-sorata-a-condoriri-13-dias', 'cordillera-real-laguna-kacha-a-kotia-cara-oeste-6-dias', 'cordillera-real-laguna-kacha-a-condoriri-10-dias', 'cordillera-real-laguna-kacha-a-kotia-6-dias', 'cordillera-real-circuito-illampu-7-dias', 'cordillera-apolobamba-pelechuco-curva-charazani-trekking-7-dias', 'cord-occidental-sajama-3-dias', 'condoriri-a-laguna-milluni-4-dias', 'condoriri-a-huayna-potosi-3-dias')  ORDER BY id DESC",
            "SELECT * FROM hik2_posts WHERE post_name IN ('titikaka-tiwanaku-uyuni-potosi-y-sucre-13-dias', 'sorata-a-condoriri-y-pequeno-alpamayo-5-370m-13-dias', 'condoriri-to-huayna-potosi-6-088m-6-dias', 'condoriri-a-huayna-potosi-6-088m-4-dias', 'condoriri-10-dias', 'condoriri-y-huayna-potosi-15-dias') ORDER BY id DESC",
            "SELECT * FROM hik2_posts WHERE post_name IN ('salar-de-uyuni-3-dias', 'salar-de-uyuni-2-dias', 'salar-de-uyuni-1-dia', 'salar-de-uyuni-sur-lipez-licancabur-5-950-m-tour-5-days', 'hiking-tunupa-5-490m-y-uturunco-6-008m-6-dias') ORDER BY id DESC",
            "SELECT * FROM hik2_posts WHERE post_name IN ('coroico-full-day') ORDER BY id DESC",
            "SELECT * FROM hik2_posts WHERE post_name IN ('tiwanaku-1-dia', 'la-paz-city-tour-night-3-horas', 'la-paz-city-tour-3-horas', 'copacabana-isla-del-sol-3-dias', 'copacabana-isla-del-sol-2-dias', 'chacaltaya-y-valle-de-la-luna-1-dia')  ORDER BY id DESC"
	    ];
	    $sql = "SELECT * FROM hik2_posts WHERE post_name IN ('climbing-pequeno-alpamayo-5-370-m-17-613-ft-escalada-3-dias', 'sajama-6-542-m-21-457-ft-escalada-4-dias', 'piramide-blanca-5-230-m-17-159-ft-escalada-2-dias', 'parinacota-6-330-m-20-767-ft-y-pomarape-6-220-m-20-401-ft-escalada-5-dias', 'mullu-apacheta-5-368m-y-janqu-uyu-5-512m-3-dias', 'illimani-6-492-m-21-195-ft-escalada-4-dias', 'illampu-6-328-m-20-755-ft-escalada-6-dias', 'huayna-potosi-6-088m-ruta-francesa', 'huayna-potosi-6-088m-2-dias', 'huayna-potosi-6-088m-3-dias', 'hiking-charquini-5-392m-full-day', 'chachakumani-6-074m-6-dias', 'ancohuma-6-427-m-21-080-ft-escalada-6-dias', 'ala-izquierda-5-532-m-18-149-ft-3-dias', 'acotango-6-050m-2-dias', 'cabeza-de-condor-5-648-m-18-0696-ft-escalada-3-dias') ORDER BY id DESC";
	    $categoryId = 6;
	    $data = Yii::$app->db->createCommand($listSql[($categoryId-1)])->queryAll();
	    foreach ($data as $item) {
	        $title = $item["post_title"];
	        $titleEn = $title;
	        $titleEs = $title;
	        
	        $pos = strpos($title, '[:en]');
	        if ($pos !== false) {
	            $titleEs = substr($title, 5, ($pos-5));
	            $titleEn = substr($title, ($pos+5));
	            //print "#".$pos." - ";
	        }
	        
	        $content = $item["post_content"];
	        $contentEn = $content;
	        $contentEs = $content;
	        $pos = strpos($content, '[:en]');
	        if ($pos !== false) {
	            $contentEs = substr($content, 5, ($pos-5));
	            $contentEn = substr($content, ($pos+5));
	            //print "#".$pos." - ";
	            //$contentEn = substr($content, $pos, )
	        }
	        $titleUrl = $this->stringUrl($titleEs);
	        
	        $inSql = "INSERT INTO cms_package(title, url, description, keywords, robots, language, author, publish, createAt, updateAt, price, categoryId, sorterAt, promotions, gps, packageId) VALUES ('".$titleEs."','".$titleUrl."','$titleEs','$titleEs','robot','es','1','1','".date('Y-m-d H:i:s')."','".date('Y-m-d H:i:s')."',null,'$categoryId','','','', null)";
	        Yii::$app->db->createCommand($inSql)->execute();
	        $packageId = Yii::$app->db->getLastInsertID();
	        $sqlContent = "INSERT INTO cms_package_content(content, language, packageId) VALUES ('$contentEs','es',$packageId)";
	        Yii::$app->db->createCommand($sqlContent)->execute();
	        
	        $inSqlEn = "INSERT INTO cms_package(title, url, description, keywords, robots, language, author, publish, createAt, updateAt, price, categoryId, sorterAt, promotions, gps, packageId) VALUES ('".$titleEn."','".$titleUrl."','$titleEn','$titleEn','robot','en','1','1','".date('Y-m-d H:i:s')."','".date('Y-m-d H:i:s')."',null,'$categoryId','','','',$packageId)";
	        Yii::$app->db->createCommand($inSqlEn)->execute();
	        $packageIdEn = Yii::$app->db->getLastInsertID();
	        $sqlContentEn = "INSERT INTO cms_package_content(content, language, packageId) VALUES ('$contentEn','en',$packageIdEn)";
	        Yii::$app->db->createCommand($sqlContentEn)->execute();
	        
	        
	        print $title."<br>";
	        print $titleEs." + ".$titleEn."<br>";
	        print "<hr>";
	    }
	    
	    /*$html ="";
	    $html = '';
	    $doc = new \DOMDocument();
	    $doc->loadHTML($html);
	    $tags = $doc->getElementsByTagName('a');
	    $links = [];
	    foreach ($tags as $key=>$tag) {
	        if($key%2==0){
	            echo $tag->getAttribute('href')."\n<br/>";
	            $link = str_replace("https://hikingbolivia.com/", "", $tag->getAttribute('href'));
	            $link = substr($link, 0, -1);
	            array_push($links, $link);
	        }
	        
	    }
	    print_r($links);
	    print '<br>';
	    print implode("', '", $links);*/
	    
	    exit();
	}
	
	public function stringUrl($str, $replace = array(), $delimiter = '-'){
	    if(!empty($replace))
	    {
	        $str = str_replace((array) $replace, ' ', $str);
	    }
	    
	    $clean=$this->replace_accent($str);
	    $clean = iconv('UTF-8', 'ASCII//TRANSLIT', $clean);
	    $clean = preg_replace("/[^a-zA-Z0-9\/_|+ -]/", '', $clean);
	    $clean = strtolower(trim($clean, '-'));
	    $clean = preg_replace("/[\/_|+ -]+/", $delimiter, $clean);
	    
	    return $clean;
	}
	public function replace_accent($str){
	    $a = array('Ã€', 'Ã�', 'Ã‚', 'Ãƒ', 'Ã„', 'Ã…', 'Ã†', 'Ã‡', 'Ãˆ', 'Ã‰', 'ÃŠ', 'Ã‹', 'ÃŒ', 'Ã�', 'ÃŽ', 'Ã�', 'Ã�', 'Ã‘', 'Ã’', 'Ã“', 'Ã”', 'Ã•', 'Ã–', 'Ã˜', 'Ã™', 'Ãš', 'Ã›', 'Ãœ', 'Ã�', 'ÃŸ', 'Ã ', 'Ã¡', 'Ã¢', 'Ã£', 'Ã¤', 'Ã¥', 'Ã¦', 'Ã§', 'Ã¨', 'Ã©', 'Ãª', 'Ã«', 'Ã¬', 'Ã­', 'Ã®', 'Ã¯', 'Ã±', 'Ã²', 'Ã³', 'Ã´', 'Ãµ', 'Ã¶', 'Ã¸', 'Ã¹', 'Ãº', 'Ã»', 'Ã¼', 'Ã½', 'Ã¿', 'Ä€', 'Ä�', 'Ä‚', 'Äƒ', 'Ä„', 'Ä…', 'Ä†', 'Ä‡', 'Äˆ', 'Ä‰', 'ÄŠ', 'Ä‹', 'ÄŒ', 'Ä�', 'ÄŽ', 'Ä�', 'Ä�', 'Ä‘', 'Ä’', 'Ä“', 'Ä”', 'Ä•', 'Ä–', 'Ä—', 'Ä˜', 'Ä™', 'Äš', 'Ä›', 'Äœ', 'Ä�', 'Äž', 'ÄŸ', 'Ä ', 'Ä¡', 'Ä¢', 'Ä£', 'Ä¤', 'Ä¥', 'Ä¦', 'Ä§', 'Ä¨', 'Ä©', 'Äª', 'Ä«', 'Ä¬', 'Ä­', 'Ä®', 'Ä¯', 'Ä°', 'Ä±', 'Ä²', 'Ä³', 'Ä´', 'Äµ', 'Ä¶', 'Ä·', 'Ä¹', 'Äº', 'Ä»', 'Ä¼', 'Ä½', 'Ä¾', 'Ä¿', 'Å€', 'Å�', 'Å‚', 'Åƒ', 'Å„', 'Å…', 'Å†', 'Å‡', 'Åˆ', 'Å‰', 'ÅŒ', 'Å�', 'ÅŽ', 'Å�', 'Å�', 'Å‘', 'Å’', 'Å“', 'Å”', 'Å•', 'Å–', 'Å—', 'Å˜', 'Å™', 'Åš', 'Å›', 'Åœ', 'Å�', 'Åž', 'ÅŸ', 'Å ', 'Å¡', 'Å¢', 'Å£', 'Å¤', 'Å¥', 'Å¦', 'Å§', 'Å¨', 'Å©', 'Åª', 'Å«', 'Å¬', 'Å­', 'Å®', 'Å¯', 'Å°', 'Å±', 'Å²', 'Å³', 'Å´', 'Åµ', 'Å¶', 'Å·', 'Å¸', 'Å¹', 'Åº', 'Å»', 'Å¼', 'Å½', 'Å¾', 'Å¿', 'Æ’', 'Æ ', 'Æ¡', 'Æ¯', 'Æ°', 'Ç�', 'ÇŽ', 'Ç�', 'Ç�', 'Ç‘', 'Ç’', 'Ç“', 'Ç”', 'Ç•', 'Ç–', 'Ç—', 'Ç˜', 'Ç™', 'Çš', 'Ç›', 'Çœ', 'Çº', 'Ç»', 'Ç¼', 'Ç½', 'Ç¾', 'Ç¿');
	    $b = array('A', 'A', 'A', 'A', 'A', 'A', 'AE', 'C', 'E', 'E', 'E', 'E', 'I', 'I', 'I', 'I', 'D', 'N', 'O', 'O', 'O', 'O', 'O', 'O', 'U', 'U', 'U', 'U', 'Y', 's', 'a', 'a', 'a', 'a', 'a', 'a', 'ae', 'c', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'n', 'o', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'y', 'y', 'A', 'a', 'A', 'a', 'A', 'a', 'C', 'c', 'C', 'c', 'C', 'c', 'C', 'c', 'D', 'd', 'D', 'd', 'E', 'e', 'E', 'e', 'E', 'e', 'E', 'e', 'E', 'e', 'G', 'g', 'G', 'g', 'G', 'g', 'G', 'g', 'H', 'h', 'H', 'h', 'I', 'i', 'I', 'i', 'I', 'i', 'I', 'i', 'I', 'i', 'IJ', 'ij', 'J', 'j', 'K', 'k', 'L', 'l', 'L', 'l', 'L', 'l', 'L', 'l', 'l', 'l', 'N', 'n', 'N', 'n', 'N', 'n', 'n', 'O', 'o', 'O', 'o', 'O', 'o', 'OE', 'oe', 'R', 'r', 'R', 'r', 'R', 'r', 'S', 's', 'S', 's', 'S', 's', 'S', 's', 'T', 't', 'T', 't', 'T', 't', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'W', 'w', 'Y', 'y', 'Y', 'Z', 'z', 'Z', 'z', 'Z', 'z', 's', 'f', 'O', 'o', 'U', 'u', 'A', 'a', 'I', 'i', 'O', 'o', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'U', 'u', 'A', 'a', 'AE', 'ae', 'O', 'o');
	    return str_replace($a, $b, $str);
	}

    /**
     * Finds the CmsPackage model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return CmsPackage the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
	protected function findModel($id){
		if (($model = CmsPackage::findOne($id)) !== null){
			return $model;
		}

		throw new NotFoundHttpException('The requested page does not exist.');
	}
}
