<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "usr_person".
 *
 * @property int $id
 * @property string $name
 * @property string $firstName
 * @property string $lastName
 * @property string|null $email
 * @property int|null $phone
 * @property int|null $cellPhone
 * @property string|null $picture
 * @property string|null $docId
 * @property string|null $address
 * @property int|null $city
 * @property string|null $gender
 * @property string|null $birthDate
 * @property string|null $nationality
 * @property int|null $userId
 *
 * @property UsrUsers $user
*/
class UsrPerson extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
	public static function tableName(){
		return 'usr_person';
	}

	/**
	* {@inheritdoc}
	*/
	public function rules(){
		return [
			[['name', 'firstName', 'lastName'], 'required'],
            [['phone', 'cellPhone', 'city', 'userId'], 'integer'],
            [['birthDate'], 'safe'],
            [['name', 'picture', 'address'], 'string', 'max' => 250],
            [['firstName', 'lastName'], 'string', 'max' => 150],
            [['email'], 'string', 'max' => 100],
            [['docId'], 'string', 'max' => 45],
            [['gender'], 'string', 'max' => 1],
            [['nationality'], 'string', 'max' => 50],
            [['userId'], 'exist', 'skipOnError' => true, 'targetClass' => UsrUsers::className(), 'targetAttribute' => ['userId' => 'id']],
        ];
	}

	/**
	* {@inheritdoc}
	*/
	public function attributeLabels(){
		return [
			'id' => 'ID',
			'name' => 'Name',
			'firstName' => 'First Name',
			'lastName' => 'Last Name',
			'email' => 'Email',
			'phone' => 'Phone',
			'cellPhone' => 'Cell Phone',
			'picture' => 'Picture',
			'docId' => 'Doc ID',
			'address' => 'Address',
			'city' => 'City',
			'gender' => 'Gender',
			'birthDate' => 'Birth Date',
			'nationality' => 'Nationality',
			'userId' => 'User ID',
		];
	}

	/**
	* Gets query for [[User]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getUser(){
		return $this->hasOne(UsrUsers::className(), ['id' => 'userId']);
	}
	/*
	* Sorted Items UsrPerson
	*/
	public function saveSorted($listItem){
		$sql="UPDATE usr_person SET sort = :odr WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($listItem as $id=>$sort){
			$del->bindParam(":odr", $sort);
			$del->bindParam(":id", $id);
			$del->execute();
		}
		return true;
	}
	
	/*
	* Delete Group UsrPerson
	*/
	public static function deleteGroup($ids_array){
		$sql="DELETE FROM usr_person WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($ids_array as $v){
			$del->bindParam(":id", $v);
			$del->execute();
		}
		return 1;
	}
}
