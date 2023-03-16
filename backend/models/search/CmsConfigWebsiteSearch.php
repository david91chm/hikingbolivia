<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\CmsConfigWebsite;

/**
 * CmsConfigWebsiteSearch represents the model behind the search form of `backend\models\CmsConfigWebsite`.
 */
class CmsConfigWebsiteSearch extends CmsConfigWebsite{
	/**
	* {@inheritdoc}
	*/
    public function rules(){
		return [
			[['id', 'active'], 'integer'],
            [['name', 'logo', 'favicon', 'extraAttr', 'description', 'keywords', 'watermark', 'translations'], 'safe'],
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
		$query = CmsConfigWebsite::find();

		// add conditions that should always apply here

		$dataProvider = new ActiveDataProvider([
			'query' => $query,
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
            'active' => $this->active,
        ]);

			$query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'logo', $this->logo])
            ->andFilterWhere(['like', 'favicon', $this->favicon])
            ->andFilterWhere(['like', 'extraAttr', $this->extraAttr])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'keywords', $this->keywords])
            ->andFilterWhere(['like', 'watermark', $this->watermark])
            ->andFilterWhere(['like', 'translations', $this->translations]);

		return $dataProvider;
	}
}