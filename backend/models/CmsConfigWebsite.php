<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "cms_config_website".
 *
 * @property int $id
 * @property string $name
 * @property string $logo
 * @property string $favicon
 * @property string|null $extraAttr
 * @property string|null $domain
 * @property string|null $pathFiles
 * @property string|null $watermark
 * @property string|null $translations
 * @property int|null $active
*/
class CmsConfigWebsite extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
    public $languages = [ 'es' => [ 'code'=>'es', 'name' => 'Español', 'value' => true ], 'en' => [ 'code'=>'es', 'name' => 'English', 'value' => false], 'de' => [ 'code'=>'de', 'name' => 'Deucht', 'value' => false], 'fr'=>[ 'code'=>'fr', 'name'=>'Français', 'value'=>false]];
	public static function tableName(){
		return 'cms_config_website';
	}

	/**
	* {@inheritdoc}
	*/
	public $imageLogo, $imageWatermark, $imageFavicon;
	public function rules(){
		return [
			[['name', 'logo', 'favicon'], 'required'],
            [['extraAttr', 'translations'], 'string'],
            [['active'], 'integer'],
            [['name', 'logo', 'favicon', 'watermark'], 'string', 'max' => 100],
            [['domain'], 'string', 'max' => 150],
            [['pathFiles'], 'string', 'max' => 30],
		    [['imageLogo', 'imageWatermark'], 'file', 'skipOnEmpty' => $this->isNewRecord?false:true, 'extensions' => 'png, jpg, jpeg'],
		    [['imageFavicon'], 'file', 'skipOnEmpty' => $this->isNewRecord?false:true],
        ];
	}
	
	public function uploadSave(){
	    $prefix = date("YmdHis");
	    if($this->imageLogo){
	        $this->logo = $prefix."_".$this->imageLogo->baseName . '.' . $this->imageLogo->extension;
	    }
	    if($this->imageFavicon){
	        //print $this->imageFavicon->extension; exit();
	        $this->favicon = $prefix."_".$this->imageFavicon->baseName . '.' . $this->imageFavicon->extension;
	    }
	    if($this->imageWatermark){
	        $this->watermark = $prefix."_".$this->imageWatermark->baseName . '.' . $this->imageWatermark->extension;
	    }
	    if ($this->save()) {
	        if($this->imageLogo){
	            $this->imageLogo->saveAs('@media/images/' . $this->logo);
	        }
	        if($this->imageFavicon){
	            $this->imageFavicon->saveAs('@media/images/' . $this->favicon);
	        }
	        if($this->imageWatermark){
	            $this->imageWatermark->saveAs('@media/images/' . $this->watermark);
	        }
	        return $this;
	    } else {
	        //print_r($this->getErrors());
	        return false;
	    }
	}

	/**
	* {@inheritdoc}
	*/
	public function attributeLabels(){
		return [
			'id' => 'ID',
			'name' => 'Nombre',
			'logo' => 'Logo',
			'favicon' => 'Favicon',
			'extraAttr' => 'Extra Attributos',
			'domain' => 'Dominio',
			'pathFiles' => 'Dir. de archivos',
			'watermark' => 'Marca de agua',
			'translations' => 'Traducciones',
			'active' => 'Activo',
		];
	}
	/*
	* Sorted Items CmsConfigWebsite
	*/
	public function saveSorted($listItem){
		$sql="UPDATE cms_config_website SET sort = :odr WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($listItem as $id=>$sort){
			$del->bindParam(":odr", $sort);
			$del->bindParam(":id", $id);
			$del->execute();
		}
		return true;
	}
	
	/*
	* Delete Group CmsConfigWebsite
	*/
	public static function deleteGroup($ids_array){
		$sql="DELETE FROM cms_config_website WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($ids_array as $v){
			$del->bindParam(":id", $v);
			$del->execute();
		}
		return 1;
	}
}
