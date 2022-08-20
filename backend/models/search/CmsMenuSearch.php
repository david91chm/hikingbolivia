<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\CmsMenu;

/**
 * CmsMenuSearch represents the model behind the search form of `backend\models\CmsMenu`.
 */
class CmsMenuSearch extends CmsMenu{
	/**
	* {@inheritdoc}
	*/
    public function rules(){
		return [
			[['id', 'menuId', 'sorterAt', 'visible'], 'integer'],
            [['title', 'typeLink', 'linkUrl', 'target', 'translations', 'extraAttr'], 'safe'],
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
		$query = CmsMenu::find();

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
            'menuId' => $this->menuId,
            'sorterAt' => $this->sorterAt,
            'visible' => $this->visible,
        ]);

			$query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'typeLink', $this->typeLink])
            ->andFilterWhere(['like', 'linkUrl', $this->linkUrl])
            ->andFilterWhere(['like', 'target', $this->target])
            ->andFilterWhere(['like', 'translations', $this->translations])
            ->andFilterWhere(['like', 'extraAttr', $this->extraAttr]);

		return $dataProvider;
	}
}