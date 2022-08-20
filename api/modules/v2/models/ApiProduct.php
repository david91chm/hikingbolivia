<?php

namespace api\modules\v2\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\AppProduct;

/**
 * AppProductSearch represents the model behind the search form of `backend\models\AppProduct`.
 */
class ApiProduct extends AppProduct{
	/**
	* {@inheritdoc}
	*/
    public $pageLimit = 12;
    //public $image;
    public static function tableName(){
        return 'view_product';
    }
    public function rules(){
		return [
			[['distinguish', 'classificationId', 'businessId'], 'integer'],
		    [['name', 'description'], 'safe'],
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
    	$model = new self;
		$query = static::find();
    	$model->attributes = $params;
    	//$query->alias('p');
    	//$query->select("p.id, p.name, p.url, p.code, p.description, p.otros, p.status, p.price, p.distinguish, p.classificationId")->addSelect(['image1' => 'imageProduct(id)']);
    	//$query->addSelect(['image'=>'imageProduct(id)']);

		// add conditions that should always apply here

		$dataProvider = new ActiveDataProvider([
			'query' => $query,
		    'sort' => [
		        'defaultOrder' => [
		            'classificationId'=>SORT_ASC,
		            'name' => SORT_ASC
		        ]
		    ],
		    'pagination' => ['pageSize' => $this->pageLimit],
		]);

		$model->load($params);

		if (!$model->validate()) {
			// uncomment the following line if you do not want to return any records when validation fails
			// $query->where('0=1');
			return $dataProvider;
		}
    	//return $model->attributes;

		// grid filtering conditions
		$query->andFilterWhere([
            'distinguish' => $model->distinguish,
            'classificationId' => $model->classificationId,
            'businessId' => $model->businessId,
            'status' => 1
            //'promoId' => $model->promoId,
        ]);

		$query->andFilterWhere(['like', 'name', $model->name]);

		return $dataProvider;
	}

	public function fields()
    {
    	$fields=parent::fields();
    	unset($fields['price'], $fields['createdAt'], $fields['sort'], $fields['promoId'], $fields['updatedAt']);
    	/*$fields['image'] = function($model){
    		return $model->getImage();
    	};*/
    	$fields['promo'] = function($model){
    	    return $model->getPromo();
    	};
    	/*$fields['classification'] = function($model){
    	    return $model->classification;
    	};*/
    	$fields['listPrices'] = function($model){
    	   if($model->productPrices)
    	       return $model->productPrices;
    	   return [
    	       [
    		      "id"=> null,
    		      "name"=> null,
    		      "price"=> "0.00",
    		      "typeMoney"=> null,
    		      "productId"=> null,
    		      "attributeId"=> null,
    		      "sort"=> null
    		  ]
            ];
    	};
    	return $fields;
    }

    public function extraFields() {
    	return [
    	    'classification',
    	    'business',
    	    'galleries'=>function($model){
    	       //return $model->productGalleries;
    	       if($model->productGalleries){
    	           return $model->productGalleries;
    	       }
    	    }
    	];
    }
}