<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "place_cities".
 *
 * @property int $id
 * @property string $name
 * @property int $stateId
 * @property int $countryId
 * @property int $flag
 * @property string|null $position
 * @property string|null $coords
 *
 * @property AppBusiness[] $appBusinesses
 * @property AppOrder[] $appOrders
 * @property PlaceCountries $country
 * @property PlaceStates $state
*/
class PlaceCities extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
	public static function tableName(){
		return 'place_cities';
	}

	/**
	* {@inheritdoc}
	*/
	public function rules(){
		return [
			[['name', 'stateId', 'countryId'], 'required'],
            [['stateId', 'countryId', 'flag'], 'integer'],
            [['coords'], 'string'],
            [['name', 'position'], 'string', 'max' => 255],
            [['countryId'], 'exist', 'skipOnError' => true, 'targetClass' => PlaceCities::className(), 'targetAttribute' => ['countryId' => 'id']],
            [['stateId'], 'exist', 'skipOnError' => true, 'targetClass' => PlaceStates::className(), 'targetAttribute' => ['stateId' => 'id']],
        ];
	}

	/**
	* {@inheritdoc}
	*/
	public function attributeLabels(){
		return [
			'id' => 'ID',
			'name' => 'Name',
			'stateId' => 'State ID',
			'countryId' => 'Country ID',
			'flag' => 'Flag',
			'position' => 'Position',
			'coords' => 'Coords',
		];
	}

	/**
	* Gets query for [[Country]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getCountry(){
		return $this->hasOne(PlaceCountries::className(), ['id' => 'countryId']);
	}

	/**
	* Gets query for [[State]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getState(){
		return $this->hasOne(PlaceStates::className(), ['id' => 'stateId']);
	}
	/*
	* Sorted Items PlaceCities
	*/
	public function saveSorted($listItem){
		$sql="UPDATE place_cities SET sort = :odr WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($listItem as $id=>$sort){
			$del->bindParam(":odr", $sort);
			$del->bindParam(":id", $id);
			$del->execute();
		}
		return true;
	}
	
	/*
	* Delete Group PlaceCities
	*/
	public static function deleteGroup($ids_array){
		$sql="DELETE FROM place_cities WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($ids_array as $v){
			$del->bindParam(":id", $v);
			$del->execute();
		}
		return 1;
	}
}
