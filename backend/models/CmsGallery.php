<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "cms_slider".
 *
 * @property int $id
 * @property string|null $title
 * @property string $fileName
 * @property string|null $caption
 * @property string|null $linkUrl
 * @property string|null $translations
 * @property string $typeContent paquete, page
 * @property int $contentId
 * @property int|null $sorterAt
*/
class CmsGallery extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
    public $imageFile;
	public static function tableName(){
		return 'cms_gallery';
	}

	/**
	* {@inheritdoc}
	*/
	public function rules(){
		return [
			[['fileName'], 'required'],
            [['caption'], 'string'],
            [['contentId', 'sorterAt'], 'integer'],
            [['title', 'fileName'], 'string', 'max' => 100],
            [['linkUrl'], 'string', 'max' => 200],
            [['typeContent'], 'string', 'max' => 20],
		    ['language', 'string', 'max'=>2],
		    [['imageFile'], 'file', 'skipOnEmpty' => $this->isNewRecord?false:true, 'extensions' => 'png, jpg, jpeg'],
        ];
	}

	/**
	* {@inheritdoc}
	*/
	public function attributeLabels(){
		return [
			'id' => 'ID',
			'title' => 'Título (opcional)',
			'fileName' => 'Archivo',
			'caption' => 'Descripción (opcional)',
			'linkUrl' => 'Enlace (opcional)',
			'language' => 'Idioma',
			'typeContent' => 'Tipo Contenido',
			'contentId' => 'Referencia Contenido',
			'sorterAt' => 'Ordenar',
		];
	}
	
	public function uploadSave(){
	    $prefix = date("YmdHis");
	    if($this->imageFile){
	        $this->fileName = $prefix."_".$this->imageFile->baseName . '.' . $this->imageFile->extension;
	    }
	    if ($this->save()) {
	        if($this->imageFile){
	            $pathFile = Yii::getAlias('@media').'/uploads/';
	            $this->imageFile->saveAs($pathFile . $this->fileName);
	            if(strpos($this->imageFile->type, "image")!==false){
	                $uploadFile = new UploadFile();
	                $uploadFile->setResizeImage($pathFile, $this->fileName, "m");
	                $uploadFile->setResizeImage($pathFile, $this->fileName, "s");
	                $uploadFile->setResizeImage($pathFile, $this->fileName, "xl");
	                $uploadFile->setResizeImage($pathFile, $this->fileName, "l");
	            }
	        }
	        return $this;
	    } else {
	        //print_r($this->getErrors());
	        return false;
	    }
	}
	/*
	* Sorted Items CmsSlider
	*/
	public function saveSorted($listItem){
		$sql="UPDATE cms_slider SET sort = :odr WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($listItem as $id=>$sort){
			$del->bindParam(":odr", $sort);
			$del->bindParam(":id", $id);
			$del->execute();
		}
		return true;
	}
	
	/*
	* Delete Group CmsSlider
	*/
	public static function deleteGroup($ids_array){
		$sql="DELETE FROM cms_slider WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($ids_array as $v){
			$del->bindParam(":id", $v);
			$del->execute();
		}
		return 1;
	}
	
	public $listTypeContent = [
	    'homePage' => 'Página inicio',
	    'package' => 'Paquete',
	    //'page' => 'Página',
	];
}
