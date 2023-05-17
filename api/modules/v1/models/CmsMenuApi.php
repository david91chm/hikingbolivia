<?php

namespace api\modules\v1\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\CmsMenu;

/**
 * CmsMenuSearch represents the model behind the search form of `backend\models\CmsMenu`.
 */
class CmsMenuApi extends CmsMenu{
	/**
	* {@inheritdoc}
	*/
    public function rules(){
		return [
			[['id', 'menuId', 'sorterAt', 'visible'], 'integer'],
            [['title', 'typeLink', 'linkUrl', 'target', 'translations', 'extraAttr', 'icon'], 'safe'],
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
		//$query = CmsMenu::find();
		$model = new static;
		$query = static::find();

		// add conditions that should always apply here

		$dataProvider = new ActiveDataProvider([
			'query' => $query,
		]);

		$model->load($params);

		if (!$model->validate()) {
			// uncomment the following line if you do not want to return any records when validation fails
			// $query->where('0=1');
			return $dataProvider;
		}

		return $dataProvider;
	}
	
	public function fields()
	{
	    $fields=parent::fields();
	    unset($fields['sorterAt'], $fields['extraAttr']);
	    $fields['menus'] = function($model){
	       return $model->menus;
	    };
	    return $fields;
	}
	
	public function extraFields() {
	    return [
	        'menus',
	    ];
	}
}