<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "place_countries".
 *
 * @property int $id
 * @property string $name
 * @property string|null $iso3
 * @property string|null $iso2
 * @property int|null $countryCode
 * @property string|null $phoneCode
 * @property string|null $capital
 * @property string|null $currency
 * @property int $flag
 * @property string|null $position
 * @property string|null $coords
 * @property string|null $translations
 *
 * @property PlaceCities[] $placeCities
 * @property PlaceStates[] $placeStates
*/
class PlaceCountries extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
	public static function tableName(){
		return 'place_countries';
	}

	/**
	* {@inheritdoc}
	*/
	public function rules(){
		return [
			[['name'], 'required'],
            [['countryCode', 'flag'], 'integer'],
            [['coords', 'translations'], 'string'],
            [['name', 'capital'], 'string', 'max' => 100],
            [['iso3'], 'string', 'max' => 3],
            [['iso2'], 'string', 'max' => 2],
            [['phoneCode'], 'string', 'max' => 20],
            [['currency'], 'string', 'max' => 15],
            [['position'], 'string', 'max' => 255],
        ];
	}

	/**
	* {@inheritdoc}
	*/
	public function attributeLabels(){
		return [
			'id' => 'ID',
			'name' => 'Name',
			'iso3' => 'Iso3',
			'iso2' => 'Iso2',
			'countryCode' => 'Country Code',
			'phoneCode' => 'Phone Code',
			'capital' => 'Capital',
			'currency' => 'Currency',
			'flag' => 'Flag',
			'position' => 'Position',
			'coords' => 'Coords',
			'translations' => 'Translations',
		];
	}

	/**
	* Gets query for [[PlaceCities]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getPlaceCities(){
		return $this->hasMany(PlaceCities::className(), ['countryId' => 'id']);
	}

	/**
	* Gets query for [[PlaceStates]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getPlaceStates(){
		return $this->hasMany(PlaceStates::className(), ['countryId' => 'id']);
	}
	/*
	* Sorted Items PlaceCountries
	*/
	public function saveSorted($listItem){
		$sql="UPDATE place_countries SET sort = :odr WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($listItem as $id=>$sort){
			$del->bindParam(":odr", $sort);
			$del->bindParam(":id", $id);
			$del->execute();
		}
		return true;
	}
	
	/*
	* Delete Group PlaceCountries
	*/
	public static function deleteGroup($ids_array){
		$sql="DELETE FROM place_countries WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($ids_array as $v){
			$del->bindParam(":id", $v);
			$del->execute();
		}
		return 1;
	}
}
