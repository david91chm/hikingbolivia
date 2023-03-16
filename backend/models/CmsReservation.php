<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "cms_reservation".
 *
 * @property int $id
 * @property string $dateTo
 * @property int $travelers
 * @property string $message
 * @property string $dateIn
 * @property int $personId
 * @property int $packageId
 * @property int|null $status
 * @property string|null $serverInfo
 *
 * @property CmsPackage $package
 * @property UsrPerson $person
*/
class CmsReservation extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
	public static function tableName(){
		return 'cms_reservation';
	}

	/**
	* {@inheritdoc}
	*/
	public function rules(){
		return [
			[['dateTo', 'travelers', 'message', 'dateIn', 'personId', 'packageId'], 'required'],
            [['dateTo', 'dateIn'], 'safe'],
            [['travelers', 'personId', 'packageId', 'status'], 'integer'],
            [['message', 'serverInfo'], 'string'],
            [['packageId'], 'exist', 'skipOnError' => true, 'targetClass' => CmsPackage::className(), 'targetAttribute' => ['packageId' => 'id']],
            [['personId'], 'exist', 'skipOnError' => true, 'targetClass' => UsrPerson::className(), 'targetAttribute' => ['personId' => 'id']],
        ];
	}

	/**
	* {@inheritdoc}
	*/
	public function attributeLabels(){
		return [
			'id' => 'ID',
			'dateTo' => 'Date To',
			'travelers' => 'Travelers',
			'message' => 'Message',
			'dateIn' => 'Date In',
			'personId' => 'Person ID',
			'packageId' => 'Package ID',
			'status' => 'Status',
			'serverInfo' => 'Server Info',
		];
	}

	/**
	* Gets query for [[Package]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getPackage(){
		return $this->hasOne(CmsPackage::className(), ['id' => 'packageId']);
	}

	/**
	* Gets query for [[Person]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getPerson(){
		return $this->hasOne(UsrPerson::className(), ['id' => 'personId']);
	}
	/*
	* Sorted Items CmsReservation
	*/
	public function saveSorted($listItem){
		$sql="UPDATE cms_reservation SET sort = :odr WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($listItem as $id=>$sort){
			$del->bindParam(":odr", $sort);
			$del->bindParam(":id", $id);
			$del->execute();
		}
		return true;
	}
	
	/*
	* Delete Group CmsReservation
	*/
	public static function deleteGroup($ids_array){
		$sql="DELETE FROM cms_reservation WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($ids_array as $v){
			$del->bindParam(":id", $v);
			$del->execute();
		}
		return 1;
	}
}
