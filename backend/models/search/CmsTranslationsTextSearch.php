<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\CmsTranslationsText;

/**
 * CmsTranslationsTextSearch represents the model behind the search form of `backend\models\CmsTranslationsText`.
 */
class CmsTranslationsTextSearch extends CmsTranslationsText{
	/**
	* {@inheritdoc}
	*/
    public function rules(){
		return [
			[['id', 'componentId', 'translationId'], 'integer'],
            [['language', 'textName', 'componentName'], 'safe'],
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
		$query = CmsTranslationsText::find();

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
            'componentId' => $this->componentId,
            'translationId' => $this->translationId,
        ]);

			$query->andFilterWhere(['like', 'language', $this->language])
            ->andFilterWhere(['like', 'textName', $this->textName])
            ->andFilterWhere(['like', 'componentName', $this->componentName]);

		return $dataProvider;
	}
}