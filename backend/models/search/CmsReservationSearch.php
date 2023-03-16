<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\CmsReservation;

/**
 * CmsReservationSearch represents the model behind the search form of `backend\models\CmsReservation`.
 */
class CmsReservationSearch extends CmsReservation{
	/**
	* {@inheritdoc}
	*/
    public function rules(){
		return [
			[['id', 'travelers', 'personId', 'packageId', 'status'], 'integer'],
            [['dateTo', 'message', 'dateIn', 'serverInfo'], 'safe'],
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
		$query = CmsReservation::find();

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
            'dateTo' => $this->dateTo,
            'travelers' => $this->travelers,
            'dateIn' => $this->dateIn,
            'personId' => $this->personId,
            'packageId' => $this->packageId,
            'status' => $this->status,
        ]);

			$query->andFilterWhere(['like', 'message', $this->message])
            ->andFilterWhere(['like', 'serverInfo', $this->serverInfo]);

		return $dataProvider;
	}
}