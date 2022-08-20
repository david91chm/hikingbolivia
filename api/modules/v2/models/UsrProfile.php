<?php

namespace api\modules\v2\models;

use Yii;

/**
 * This is the model class for table "usr_profile".
 *
 * @property int $id
 * @property string $profile
 * @property string $description
 * @property int|null $orden
*/
class UsrProfile extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
	public static function tableName(){
		return 'usr_profile';
	}

	/**
	* {@inheritdoc}
	*/
	public function rules(){
		return [
			[['profileName', 'description'], 'required'],
            [['orden'], 'integer'],
            [['profileName'], 'unique'],
            [['profileName'], 'string', 'max' => 50],
            [['description'], 'string', 'max' => 150],
        ];
	}

	/**
	* {@inheritdoc}
	*/
	public function attributeLabels(){
		return [
			'id' => 'ID',
			'profileName' => 'Perfil',
			'description' => 'Descripción',
			'orden' => 'Orden',
		];
	}
	/*
	* Sorted Items UsrProfile
	*/
	public function saveSorted($listItem){
		$sql="UPDATE usr_profile SET sort = :odr WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($listItem as $id=>$sort){
			$del->bindParam(":odr", $sort);
			$del->bindParam(":id", $id);
			$del->execute();
		}
		return true;
	}
	
	/*
	* Delete Group UsrProfile
	*/
	public static function deleteGroup($ids_array){
		$sql="DELETE FROM usr_profile WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($ids_array as $v){
			$del->bindParam(":id", $v);
			$del->execute();
		}
		return 1;
	}

	public static function getAccessPermission($moduleId, $controllerId, $actionId){
	    if(isset(Yii::$app->user->identity)){
	        $profileId = Yii::$app->user->identity->profileId;
	        if ( $profileId == 1){
	            return true;
	        }
	        else {
	            $sql = "SELECT pcs.* FROM usr_process pcs WHERE pcs.route=:route";
	            $route = '/'.$controllerId.'/'.$actionId;
	            $permision = Yii::$app->db->createCommand($sql, [":route"=>$route])->queryOne();
	            if ($permision && $permision["typeAccess"]==2) {
	                //$sql = "SELECT pcs.* FROM usr_permission prm INNER JOIN usr_process pcs ON pcs.id = prm.processId WHERE prm.profileId=:profileId AND pcs.controller=:controller AND pcs.action = :action";
	                $sql = "SELECT prm.id FROM usr_permission prm WHERE prm.profileId=:profileId AND prm.processId=:processId";
	                $permisionEstrict = Yii::$app->db->createCommand($sql, [":profileId"=>$profileId, ":processId"=>$permision["id"]])->queryOne();
	                if($permisionEstrict){
	                    return true;
	                }
	                return false;
	            }
	            return true; //Restringe por defecto todos los procesos
	        }
	    }
	    else{
	        $sql = "SELECT pcs.* FROM usr_process pcs WHERE pcs.route='/".$controllerId."/".$actionId."' AND typeAccess=0";
	        $d = Yii::$app->db->createCommand($sql);
	        //$d->bindParam(":route", $route);
	        $permision = $d->queryOne();
	        if ($permision) {
	            return true;
	        }
	        return false;
	    }
	}
}
