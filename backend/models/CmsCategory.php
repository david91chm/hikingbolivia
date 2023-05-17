<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "cms_category".
 *
 * @property int $id
 * @property string $title
 * @property string $url
 * @property string $banner
 * @property string|null $language
 * @property string|null $description
 * @property int|null $categoryId
 * @property int|null $sorterAt
 * @property int|null $visible
 *
 * @property CmsPaquete[] $cmsPaquetes
*/
class CmsCategory extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
	public static function tableName(){
		return 'cms_category';
	}

	/**
	* {@inheritdoc}
	*/
	public $imageFile;
	public function rules(){
		return [
			[['title', 'url'], 'required'],
            [['description'], 'string'],
		    [['language'], 'string', 'max'=>2],
		    [['title'], 'unique'],
            [['categoryId', 'sorterAt', 'visible'], 'integer'],
            [['title', 'url'], 'string', 'max' => 150],
		    [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg'],
        ];
	}

	/**
	* {@inheritdoc}
	*/
	public function attributeLabels(){
		return [
			'id' => 'ID',
			'title' => 'Título',
			'url' => 'Enlace',
			'language' => 'Idioma',
			'description' => 'Descripción',
			'categoryId' => 'Categoría',
			'sorterAt' => 'Ordernar',
			'visible' => 'Visible',
		];
	}

	/**
	* Gets query for [[CmsPaquetes]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getPackages(){
		return $this->hasMany(CmsPackage::className(), ['categoryId' => 'id'])->from('category_packages');
	}
	public function getCategory(){
	    return $this->hasOne(CmsCategory::className(), ['id' => 'categoryId']);
	}
	
	public function getImgBanner($size = "m") {
	    if($this->banner){
	        return Yii::$app->urlMedia->baseUrl."/uploads/".$size."/".$this->banner;
	    }
	    return Yii::$app->urlMedia->baseUrl."/images/blank-img.jpg";
	}
	/*
	* Sorted Items CmsCategory
	*/
	public function saveSorted($listItem){
		$sql="UPDATE cms_category SET sort = :odr WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($listItem as $id=>$sort){
			$del->bindParam(":odr", $sort);
			$del->bindParam(":id", $id);
			$del->execute();
		}
		return true;
	}
	
	/*
	* Delete Group CmsCategory
	*/
	public static function deleteGroup($ids_array){
		$sql="DELETE FROM cms_category WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($ids_array as $v){
			$del->bindParam(":id", $v);
			$del->execute();
		}
		return 1;
	}
}
