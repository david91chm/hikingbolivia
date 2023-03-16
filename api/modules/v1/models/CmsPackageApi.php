<?php

namespace api\modules\v1\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\CmsPackage;
use backend\models\CmsGallery;
use backend\models\CmsPackageGallery;

/**
 * CmsPackageSearch represents the model behind the search form of `backend\models\CmsPackage`.
 */
class CmsPackageApi extends CmsPackage{
	/**
	* {@inheritdoc}
	*/
    public function rules(){
		return [
			[['id', 'author', 'publish', 'categoryId', 'sorterAt'], 'integer'],
            [['title', 'url', 'description', 'keywords', 'robots', 'language', 'createAt', 'updateAt', 'promotions', 'gps'], 'safe'],
            [['price'], 'number'],
		];
	}
	public function formName() {
	    return '';
	}

	/**
	* {@inheritdoc}
	*/
	public function scenarios(){
		// bypass scenarios() implementation in the parent class
		return Model::scenarios();
	}

	/**
	* Creates data provider instance with search query applied
	*
	* @param array $params
	*
	* @return ActiveDataProvider
	*/
    public function search($params){
        $model = new static;
        $model->attributes = $params;
        $query = static::find();
        
		//$query = CmsPackage::find();

		// add conditions that should always apply here

		$dataProvider = new ActiveDataProvider([
			'query' => $query,
		]);
		$query->andWhere('packageId IS NULL');

		// grid filtering conditions
		$query->andFilterWhere([
            'publish' => 1,
		    'categoryId' => $model->categoryId
        ]);

		return $dataProvider;
	}
	public function fields(){
	    $fields=parent::fields();
	    $fields['banner'] = function($model){
	        //return $model->galleries->one()->fileName;
	        //$sql = "SELECT fileName FROM cms_package_gallery WHERE packageId=:id ORDER BY sorterAt ASC, id DESC";
	        $sql = "SELECT bannerPackage(:id)";
	        $a = \Yii::$app->db->createCommand($sql, [":id"=>$model->language=="es"?$model->id:$model->categoryId])->queryScalar();
	        return $a?$a:'';
	        //return "ss";
	    };
	    /*$fields['translationss'] = function($model){
	        $sqlLang = "SELECT translate_text(id, :lang, textName) textName, componentName FROM cms_translations_text WHERE componentName='home'";
	        $translations = Yii::$app->db->createCommand($sqlLang, [":lang"=>$lang])->queryAll();
	        return "";
	    }*/
	    /*$fields['contents'] = function($model){
	        return $model->contents;
	        //return "ss";
	    };*/
	    $fields['translations'] = function($model){
	        $sqlLang = "SELECT translate_text(id, :lang, textName) textName, componentName FROM cms_translations_text WHERE componentName='package' AND translationId IS NULL";
	        $translations = \Yii::$app->db->createCommand($sqlLang, [":lang"=>$model->language])->queryAll();
	        return $translations;
	    };
	    return $fields;
	}
	
	public function extraFields() {
	    return [
	        'days',
	        'indications',
            'galleries' => function($model){
    	        $query = CmsPackageGallery::find();
    	        $query->andWhere(['packageId'=>$this->language=="es"?$this->id:$this->packageId]);
    	        return $query->all();
    	        /*if($this->language=="es"){
    	            $query->andWhere(['packageId'=>$this->language=="es"?$this->id:$this->packageId]);
    	        }
    	        else{
    	            $query->andWhere(['categoryId'=>$this->categoryId, 'publish'=>1, 'language'=>$this->language]);
    	        }*/
	        },
	        'others'=>function($model){
	            $sql = "SELECT * FROM `cms_package` WHERE `categoryId`=$model->categoryId AND language='$model->language' AND id!=$model->id LIMIT 5";
	            $data = \Yii::$app->db->createCommand($sql)->queryAll();
	            return $data;
	        },
	        'category'
	   ];
    }
    
    public function registerVisit($id)
    {
        $session = \Yii::$app->session;
        //$session = uniqid("usr_");
        // check if a session is already open
        if (! $session->isActive) {
            $session->open();
        }
        // $session->close();
        // $session->destroy();
        //print_r($_SERVER); exit();
        $serverInfo = [
            "REMOTE_ADDR" => $_SERVER["REMOTE_ADDR"],
            "UNIQUE_ID" => isset($_SERVER["UNIQUE_ID"]) ? $_SERVER["UNIQUE_ID"] : null,
            "REDIRECT_UNIQUE_ID" => isset($_SERVER["REDIRECT_UNIQUE_ID"]) ? $_SERVER["REDIRECT_UNIQUE_ID"] : null,
            "TZ" => isset($_SERVER["TZ"]) ? $_SERVER["TZ"] : null
        ];
        $sessionId = \Yii::$app->session->getId();
        $sqlf = "SELECT id, ncount FROM cms_package_visits WHERE ip=:ip AND CAST(dateReg AS DATE) = '" . date("Y-m-d") . "' AND id=:id";
        $find = \Yii::$app->db->createCommand($sqlf, [":ip"=>$serverInfo["REMOTE_ADDR"], ":id"=>$id])->queryOne();
        if ($find) {
            $sqlu = "UPDATE cms_package_visits SET dateReg='" . date("Y-m-d H:i:s") . "', ncount= " . ($find["ncount"] + 1) . " WHERE id='" . $find["id"]. "'";
            \Yii::$app->db->createCommand($sqlu)->execute();
        } else {
            $sql = "INSERT INTO cms_package_visits(dateReg, ip, packageId, ncount, sessionId, serverInfo) VALUES ('" . date("Y-m-d H:i:s") . "', :ip, :packageId, 1, :sessionId, :serverInfo)";
            \Yii::$app->db->createCommand($sql, [
                ":ip"=>$serverInfo["REMOTE_ADDR"],
                ":packageId" => $id,
                ":sessionId" => $sessionId,
                ":serverInfo" => json_encode($serverInfo)
            ])->execute();
        }
    }
}