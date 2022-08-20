<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "usr_users".
 *
 * @property int $id
 * @property string $username
 * @property string $auth_key
 * @property string $password_hash
 * @property string|null $password_reset_token
 * @property string $email
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 * @property string|null $verification_token
 * @property string|null $access_token
 * @property int $profileId
 * @property string|null $loginData
 *
 * @property AppBusinessUsers[] $appBusinessUsers
 * @property UsrPerson[] $usrPeople
 * @property UsrProfile $profile
*/
class UsrUsers extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
	
	public static function tableName(){
		return 'usr_users';
	}

	/**
	* {@inheritdoc}
	*/
	public function rules(){
		return [
			[['username', 'auth_key', 'password_hash', 'email', 'created_at', 'updated_at', 'profileId'], 'required'],
            [['status', 'created_at', 'updated_at', 'profileId'], 'integer'],
            [['username', 'password_hash', 'password_reset_token', 'email', 'verification_token'], 'string', 'max' => 255],
            [['auth_key'], 'string', 'max' => 32],
            [['access_token'], 'string', 'max' => 150],
            [['loginData'], 'string', 'max' => 50],
            [['profileId'], 'exist', 'skipOnError' => true, 'targetClass' => UsrProfile::className(), 'targetAttribute' => ['profileId' => 'id']],
        ];
	}

	/**
	* {@inheritdoc}
	*/
	public function attributeLabels(){
		return [
			'id' => 'ID',
			'username' => 'Username',
			'auth_key' => 'Auth Key',
			'password_hash' => 'Password Hash',
			'password_reset_token' => 'Password Reset Token',
			'email' => 'Email',
			'status' => 'Status',
			'created_at' => 'Created At',
			'updated_at' => 'Updated At',
			'verification_token' => 'Verification Token',
			'access_token' => 'Access Token',
			'profileId' => 'Profile ID',
			'loginData' => 'Login Data',
		];
	}

	/**
	* Gets query for [[UsrPeople]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getUsrPeople(){
		return $this->hasMany(UsrPerson::className(), ['userId' => 'id']);
	}

	/**
	* Gets query for [[Profile]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getProfile(){
		return $this->hasOne(UsrProfile::className(), ['id' => 'profileId']);
	}
	/*
	* Sorted Items UsrUsers
	*/
	public function saveSorted($listItem){
		$sql="UPDATE usr_users SET sort = :odr WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($listItem as $id=>$sort){
			$del->bindParam(":odr", $sort);
			$del->bindParam(":id", $id);
			$del->execute();
		}
		return true;
	}
	
	/*
	* Delete Group UsrUsers
	*/
	public static function deleteGroup($ids_array){
		$sql="DELETE FROM usr_users WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($ids_array as $v){
			$del->bindParam(":id", $v);
			$del->execute();
		}
		return 1;
	}
}
