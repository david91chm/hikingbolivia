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
 * @property string|null $langDefault
 * @property string|null $description
 * @property string|null $keywords
 * @property string|null $watermark
 * @property string|null $translations
 * @property int|null $active
*/
class CmsConfigWebsite extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
    public $languages = [ 'es' => [ 'icon'=>'lang-es.png', 'name' => 'Español', 'value' => true ], 'en' => [ 'icon'=>'lang-us.png', 'name' => 'English', 'value' => false], 'de' => [ 'icon'=>'lang-de.png', 'name' => 'Deutsch', 'value' => false], 'fr'=>[ 'icon'=>'lang-fr.png', 'name'=>'Français', 'value'=>false], 'pt' => [ 'icon'=>'lang-br.png', 'name' => 'Português', 'value' => true ], 'ru' => [ 'icon'=>'lang-ru.png', 'name' => 'Русский', 'value' => true ], 'cn' => [ 'icon'=>'lang-cn.png', 'name' => '普通話', 'value' => true ]];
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
            [['langDefault', 'translations'], 'string'],
            [['active'], 'integer'],
            [['name', 'logo', 'favicon', 'watermark'], 'string', 'max' => 100],
            [['description', 'keywords'], 'string', 'max' => 250],
		    //[['keywords'], 'string', 'max' => 30],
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
			'name' => 'Nombre Sitio Web',
			'logo' => 'Logo',
			'favicon' => 'Favicon',
			'langDefault' => 'Idioma por defecto',
			'description' => 'Descripción (SEO)',
			'keywords' => 'Palabras claves (SEO)',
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
