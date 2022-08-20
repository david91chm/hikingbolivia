<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "place_states".
 *
 * @property int $id
 * @property string $name
 * @property int $countryId
 * @property string|null $position
 * @property string|null $coords
 * @property string|null $abrev
 * @property int|null $flag
 *
 * @property PlaceCities[] $placeCities
 * @property PlaceCountries $country
*/
class PlaceStates extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
	public static function tableName(){
		return 'place_states';
	}

	/**
	* {@inheritdoc}
	*/
	public function rules(){
		return [
			[['name', 'countryId'], 'required'],
            [['countryId', 'flag'], 'integer'],
            [['coords'], 'string'],
            [['name', 'position'], 'string', 'max' => 255],
            [['abrev'], 'string', 'max' => 3],
            [['countryId'], 'exist', 'skipOnError' => true, 'targetClass' => PlaceCountries::className(), 'targetAttribute' => ['countryId' => 'id']],
        ];
	}

	/**
	* {@inheritdoc}
	*/
	public function attributeLabels(){
		return [
			'id' => 'ID',
			'name' => 'Name',
			'countryId' => 'Country ID',
			'position' => 'Position',
			'coords' => 'Coords',
			'abrev' => 'Abrev',
			'flag' => 'Flag',
		];
	}

	/**
	* Gets query for [[PlaceCities]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getPlaceCities(){
		return $this->hasMany(PlaceCities::className(), ['stateId' => 'id']);
	}

	/**
	* Gets query for [[Country]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getCountry(){
		return $this->hasOne(PlaceCountries::className(), ['id' => 'countryId']);
	}
	/*
	* Sorted Items PlaceStates
	*/
	public function saveSorted($listItem){
		$sql="UPDATE place_states SET sort = :odr WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($listItem as $id=>$sort){
			$del->bindParam(":odr", $sort);
			$del->bindParam(":id", $id);
			$del->execute();
		}
		return true;
	}
	
	/*
	* Delete Group PlaceStates
	*/
	public static function deleteGroup($ids_array){
		$sql="DELETE FROM place_states WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($ids_array as $v){
			$del->bindParam(":id", $v);
			$del->execute();
		}
		return 1;
	}
}
