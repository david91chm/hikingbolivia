<?php

namespace api\modules\v1\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\CmsCategory;
use backend\models\CmsPackage;

/**
 * CmsCategorySearch represents the model behind the search form of `backend\models\CmsCategory`.
 */
class CmsCategoryApi extends CmsCategory{
	/**
	* {@inheritdoc}
	*/
    public function rules(){
		return [
			[['id', 'categoryId', 'sorterAt', 'visible'], 'integer'],
            [['title', 'url', 'description'], 'safe'],
		];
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
		$query = CmsCategory::find();

		// add conditions that should always apply here

		$dataProvider = new ActiveDataProvider([
			'query' => $query,
		    'pagination' => [
		        'pageSize' => 2
		    ]
		]);

		$this->load($params);

		if (!$this->validate()) {
			// uncomment the following line if you do not want to return any records when validation fails
			// $query->where('0=1');
			return $dataProvider;
		}

		// grid filtering conditions
		$query->andFilterWhere([
            'id' => $this->id,
            'categoryId' => $this->categoryId,
            'sorterAt' => $this->sorterAt,
            'visible' => $this->visible,
        ]);

			$query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'url', $this->url])
            ->andFilterWhere(['like', 'description', $this->description]);

		return $dataProvider;
	}
	
	public function fields(){
	    $fields = parent::fields();
	    /*$fields['translations'] = function($model){
	        $sqlLang = "SELECT translate_text(id, :lang, textName) textName, componentName FROM cms_translations_text WHERE componentName='home'";
	        $translations = \Yii::$app->db->createCommand($sqlLang, [":lang"=>$model->language])->queryAll();
	        return $translations;
	    }*/
	    $fields['translations'] = function($model){
	        $sqlLang = "SELECT translate_text(id, :lang, textName) textName, componentName FROM cms_translations_text WHERE componentName='category' AND translationId IS NULL";
	        $translations = \Yii::$app->db->createCommand($sqlLang, [":lang"=>$model->language])->queryAll();
	        return $translations;
	    };
	    return $fields;
	}
	
	public function extraFields() {
	    return [
	        'packages' => function($model){
	            $query = CmsPackageApi::find();
	            if($this->language=="es"){
	                $query->andWhere(['categoryId'=>$this->id, 'publish'=>1])->andWhere('packageId IS NULL');
	            }
	            else{
	                $query->andWhere(['categoryId'=>$this->categoryId, 'publish'=>1, 'language'=>$this->language]);
	            }
	            //$query->andWhere(['categoryId'=>$this->language=="es"?$model->id:$this->categoryId, 'publish'=>1])->andWhere('packageId IS NULL');
	            $pageSize = 20;
	            $page = isset($_GET["page"])?($_GET["page"]):1;
	            $dataProvider = new ActiveDataProvider([
	                'query' => $query,
	                'pagination' => [
	                    'pageSize'=>$pageSize,
	                    'page'=>$page-1
	                ]
	            ]);
	            $totalCount = $dataProvider->getTotalCount();
	            $np = $totalCount/$pageSize; //1.66
	            $n = intval($np); //1
	            $pageCount = 1;
	            if($np!=$n){
	                $pageCount = $n+1;
	                //print $pageCount."=>".$n; exit();
	            }
	            else if($n>0){
	                $pageCount = $n;
	            }
	                
	            //$pageSize = 3;
	            //print_r($dataProvider->getPagination()); exit();
	            //$data =
	            
	            return [
	                'items'=>$dataProvider->getModels(),
	                '_meta'=>[
	                    "totalCount"=> $totalCount,
	                    "pageCount"=> $pageCount,
	                    "currentPage"=> (int) $page,
	                    "perPage"=> $pageSize
	                ]
	            ];
	        },
	    ];
	}
}