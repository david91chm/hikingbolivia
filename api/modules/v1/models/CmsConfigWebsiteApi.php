<?php
namespace api\modules\v1\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\CmsConfigWebsite;

/**
 * AppOrderSearch represents the model behind the search form of `backend\models\AppOrder`.
 */
class CmsConfigWebsiteApi extends CmsConfigWebsite
{

    /**
     *
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [[ 'businessId', 'userId', 'status', 'cityId', 'code', 'nit' ], 'integer'  ],
            [[ 'address', 'address2', 'businessName', 'deliveryDate', 'positionGps' ], 'safe' ],
        ];
    }

    /**
     *
     * {@inheritdoc}
     */
    public function scenarios()
    {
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
    public function search($params)
    {
        $model = new self;
        $query = static::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query
        ]);

        $model->load($params);

        if (! $model->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            // 'id' => $this->id,
            'businessId' => $model->businessId,
            'userId' => $model->userId,
            'status' => $model->status,
            'cityId' => $model->cityId,
            'code' => $model->code,
            'createdAt' => $model->createdAt
        ]);

        $query->andFilterWhere([
            'like',
            'address',
            $model->address
        ])
            ->andFilterWhere([
            'like',
            'address2',
                $model->address2
        ])
            ->andFilterWhere([
            'like',
            'businessName',
            $model->businessName
        ]);

        return $dataProvider;
    }
    
    public function fields()
    {
        $fields=parent::fields();
        $fields["lang"] = function($model){
            return \Yii::$app->language;
        };
        /*if($this->typeOrder==2 && $this->person){//$email, $firstName, $lastName, $cellPhone
            
            $fields["person"] = function($model){
                return $this->person;
            };
        }*/
        
        return $fields;
    }

    public function extraFields(){
        return [
            'items' => function ($model) {
                /*$sql = "SELECT p.id prodId, imageProduct(p.id) image, p.name, pp.name namePrice, p.url, p.code, p.description, oc.*,pp.typeMoney FROM app_order_cart oc INNER JOIN app_product_prices pp ON oc.productPriceId=pp.id INNER JOIN app_product p ON pp.productId = p.id WHERE oc.orderId = :orderId";
                $data = \Yii::$app->db->createCommand($sql, [":orderId"=>$model->id])->queryAll();
                return $data;*/
                return $model->carts;
            },
        ];
    }
}