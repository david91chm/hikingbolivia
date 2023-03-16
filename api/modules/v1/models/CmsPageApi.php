<?php

namespace api\modules\v1\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\CmsPage;

/**
 * CmsPageSearch represents the model behind the search form of `backend\models\CmsPage`.
 */
class CmsPageApi extends CmsPage{
	/**
	* {@inheritdoc}
	*/
    public function rules(){
		return [
			[['id', 'author', 'publish', 'updateAt', 'pageId', 'sorterAt'], 'integer'],
            [['title', 'url', 'description', 'keywords', 'robots', 'layoutPage', 'language', 'createAt'], 'safe'],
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
		$query = CmsPage::find();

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
            'author' => $this->author,
            'publish' => $this->publish,
            'createAt' => $this->createAt,
            'updateAt' => $this->updateAt,
            'pageId' => $this->pageId,
            'sorterAt' => $this->sorterAt,
        ]);

			$query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'url', $this->url])
            ->andFilterWhere(['like', 'description', $this->description])
            ->andFilterWhere(['like', 'keywords', $this->keywords])
            ->andFilterWhere(['like', 'robots', $this->robots])
            ->andFilterWhere(['like', 'layoutPage', $this->layoutPage])
            ->andFilterWhere(['like', 'language', $this->language]);

		return $dataProvider;
	}
	
	public function fields(){
	    $fields=parent::fields();
	    $fields['contents'] = function($model){
	        return $model->contents;
	    };
	    return $fields;
	}
}