<?php

namespace api\modules\v2\models;

use Yii;
use yii\base\Model;
use common\models\User;
use backend\models\UsrPerson;
use backend\models\UsrProfile;

class Account extends \yii\db\ActiveRecord{
    public $password, $password2, $facebookAuth;
	/*public $id, $username, $status;
	public $email;
	
	public $profileId;
	public $firstName;
	public $lastName;
	public $cellPhone;
	public $picture;
	public $docId;
	public $address;
	public $city;
	public $gender, $permissions, $userRole;*/
	public static function primaryKey(){
		return ["id"];
	}
	
	public static function tableName(){
		return 'usr_account';
	}
	
	public static function findId($id) {
		/*$user = Users::findOne($id);
		$person = Person::findOne(["userId"=>$id]);
		$model = new self();
		$model->attributes = $user->attributes;
		$model->attributes = $person->attributes;*/
		/*self::setAttributes($user->attributes, false);
		self::setAttributes($person->attributes, false);*/
		$model = $this->findOne($id);
		return $model;
	}
	
	public function rules(){
		return [
				['username', 'trim'],
				['username', 'unique'],
				//['username', 'exist', 'targetClass' => '\common\models\User', 'message' => 'Este nombre de usuario ya ha sido tomado.'],
				['username', 'string', 'min' => 4, 'max' => 20],
				
				['email', 'trim'],
				['email', 'email'],
				[['email'], 'string', 'max' => 70],
				//['email', 'unique', 'targetClass' => '\common\models\User', 'message' => 'Esta dirección de correo electrónico ya ha sido tomada.'],
				['email', 'unique'],
				[['facebookAuth'], 'string'],
				//[['businessList'], 'mySucursal', 'on'=>'addUserbusiness'],
				[['status'], 'number'],
				//[['password', 'password2'], 'required', 'on'=>['resetpassword']],
				//[['password', 'password2'], 'string', 'min' => 6, 'max'=>30],
				//['password2', 'compare', 'compareAttribute'=>'password', 'message'=>'Las contraseñas no coinciden'],
				
				[['firstName', 'lastName', 'address'], 'trim'],
				[['firstName', 'lastName', 'email', 'profileId', 'username'], 'required'],
				[['firstName', 'lastName', 'address', 'picture', 'gender'], 'string'],
				[['profileId', 'city'], 'integer'],
				[['cellPhone'], 'match', 'pattern' => '/^\d{8}$/', 'message' => 'Field must contain exactly 8 digits.'],
		];
	}
	
	public function mySucursal($attribute){
		if(isset($this->businessList[0]) && $this->businessList[0]==0){
			$this->addError('businessList', 'Debes seleccionar al menos un sucural');
		}
	}
	
	public static function getAccount($id = null) {
		$userLogin = Yii::$app->user->identity;
		if($id){
			if($id==$userLogin->id){
				$sql = "SELECT * FROM ins_account WHERE id= :uid AND status = 1";
				$user = Yii::$app->db->createCommand($sql, [":uid"=>$id])->queryOne();
			}
			else{
				$sql = "SELECT * FROM ins_account WHERE id= :uid";
				$user = Yii::$app->db->createCommand($sql, [":uid"=>$id])->queryOne();
				if($user){
					unset($user["access_token"]);
				}
			}
		}
		else {
			$id = $userLogin->id;
			$sql = "SELECT * FROM ins_account WHERE id= :uid AND status = 1";
			$user = Yii::$app->db->createCommand($sql, [":uid"=>$id])->queryOne();
		}
		
		//$sql="SELECT u.id, u.username, u.email, u.status, u.uid, u.providerId, u.created_at createdAt, u.updated_at updatedAt, u.access_token, u.profileId, u.uid, u.providerId, u.permissions, u.userRole, p.name, p.firstName, p.lastName, p.cellPhone, p.picture, p.docId, p.address, p.city, p.gender FROM usr_users u INNER JOIN usr_person p ON p.userId=u.id WHERE u.id=:uid and u.status=1";
		//$user = Yii::$app->db->createCommand($sql, [":uid"=>$id])->queryOne();
		if($user && $user["picture"]=="")
			$user["picture"] = Yii::$app->urlMedia->createAbsoluteUrl('/') . "user.png";
		return $user;
	}
	
	public function createFb(){
		//$us = new Users();
		$user = new User();
        $user->username = $this->username;
        $user->email = $this->email;
        $user->profileId = $this->profileId?$this->profileId:5;
        $user->loginData = $this->facebookAuth;
        $user->status = 1;
		//$password = $this->generatePassword();
		//print $this->password; exit();
        //$user->setPassword($password);
        //$user->generateAuthKey();
        //$user->generateEmailVerificationToken();
		$user->save();
		//print_r($user->getErrors());
		//print $user->id." ".$this->id."-------------"; exit();
		//$user->permissions = $this->permissions?$this->permissions:$user->permissions;
		//$user->userRole = $this->userRole?$this->userRole:$user->userRole;
		//print $this->picture." ".$id; exit();
		$person = new UsrPerson();
		//$person = UsrPerson::findOne(["userId"=>$user->id]);
		$person->name = $this->firstName." ".$this->lastName;
		$person->firstName = $this->firstName;
		$person->lastName = $this->lastName;
		$person->email = $this->email;
		$person->address = $this->address;
		$person->cellPhone = $this->cellPhone;
		$person->picture = $this->picture;
		$person->city = $this->city;
		$person->userId = $user->id;
		$person->save();
		/*$content = Yii::$app->controller->renderPartial('@common/mail/emailVerify-html', ['user'=>$user, 'password'=>$password, 'dataAccess'=>true]);
		Yii::$app->mailer->compose()
		->setFrom(['soporte@megapp10.com'=>'Soporte MegApp'])
		->setTo($user->email)
		->setSubject('Activacion Cuenta')
		//->setTextBody('Plain text content. YII2 Application')
		->setHtmlBody($content)
		//->setHtmlBody('<b>HTML content <i>Ram Pukar</i></b>')
		->send();*/
        $this->id = $user->id;
        return true;
	}
	
	public function updated(){
		//$us = new Users();
		$user = \backend\models\UsrUsers::findOne($this->id);
		$user->username = $this->username?$this->username:$user->username;
		$user->email = $this->email?$this->email:$user->email;
		$user->status = $this->status;
		$user->save();
		//$user->permissions = $this->permissions?$this->permissions:$user->permissions;
		//$user->userRole = $this->userRole?$this->userRole:$user->userRole;
		//print $this->picture." ".$id; exit();
		$person = new UsrPerson;
		if($this->idp)
			$person = UsrPerson::findOne($this->idp);
		//$person = UsrPerson::findOne(["userId"=>$user->id]);
		$person->name = $this->firstName." ".$this->lastName;
		$person->firstName = $this->firstName;
		$person->lastName = $this->lastName;
		$person->email = $this->email;
		$person->address = $this->address;
		$person->cellPhone = $this->cellPhone;
		$person->picture = $this->picture;
		$person->city = $this->city;
		$person->gender = $this->gender;
		$person->userId = $user->id;
		$person->save();
		$this->id = $user->id;
		/*print_r($person->getErrors());
		print $person->id."* ".$this->id."-------------"; exit();*/
		return $this;
	}

	public function registerBusiness(){
		//$us = new Users();
		$user = new User();
        $user->username = $this->username;
        $user->email = $this->email;
        $user->profileId = $this->profileId?$this->profileId:5;
		$password = $this->password;
		//print $this->password; exit();
        $user->setPassword($password);
        $user->generateAuthKey();
        $user->generateEmailVerificationToken();
		$user->save();
		//print_r($user->getErrors());
		//print $user->id." ".$this->id."-------------"; exit();
		//$user->permissions = $this->permissions?$this->permissions:$user->permissions;
		//$user->userRole = $this->userRole?$this->userRole:$user->userRole;
		//print $this->picture." ".$id; exit();
		$person = new UsrPerson;
		//$person = UsrPerson::findOne(["userId"=>$user->id]);
		$person->name = $this->firstName." ".$this->lastName;
		$person->firstName = $this->firstName;
		$person->lastName = $this->lastName;
		$person->email = $this->email;
		$person->address = $this->address;
		$person->cellPhone = $this->cellPhone;
		$person->picture = $this->picture;
		$person->city = $this->city;
		$person->userId = $user->id;
		$person->save();
		$content = Yii::$app->controller->renderPartial('@common/mail/emailVerify-html', ['user'=>$user, 'password'=>$password]);
		Yii::$app->mailer->compose()
		->setFrom(['soporte@megapp10.com'=>'Soporte MegApp'])
		->setTo($user->email)
		->setSubject('Activacion Cuenta')
		//->setTextBody('Plain text content. YII2 Application')
		->setHtmlBody($content)
		//->setHtmlBody('<b>HTML content <i>Ram Pukar</i></b>')
		->send();
        $this->id = $user->id;
        return true;
	}
	
	public function changePassword(){
		//$us = new Users();
		$user = \backend\models\UsrUsers::findOne($this->id);
		$user->password_hash = Yii::$app->security->generatePasswordHash($this->password);
		$user->save();
		//exit();
		return $this;
	}
	public function attributeLabels(){
		return [
			'name'=>'Nombres',
			'firstName'=>'Nombres',
			'lastName'=>'Apellidos',
			'username'=>'Usuario',
			'profileId'=>'Perfil',
			'email'=>'Correo electrónico',
			'cellPhone'=>'Celular',
			'status'=>'Activo',
			'createdAt'=>'Creado',
			'address'=>'Dirección',
			'city'=>'Ciudad',
			'gender'=>'Género'
		];
	}
	public function generatePassword($len = 8){
		$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
		$password = substr( str_shuffle( $chars ), 0, $len );
		return $password;
	}

	public function getProfile(){
	    return $this->hasOne(UsrProfile::className(), ['id' => 'profileId']);
	}
}