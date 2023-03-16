<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "cms_package_content".
 *
 * @property int $id
 * @property string $title
 * @property string $content
 * @property string|null $typeContent
 * @property string|null $language
 * @property int|null $packageId
 * @property int|null $sorterAt
*/
class CmsPackageContent extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
	public static function tableName(){
		return 'cms_package_content';
	}

	/**
	* {@inheritdoc}
	*/
	public function rules(){
		return [
			[['content'], 'required'],
            [['content'], 'string'],
            [['packageId', 'sorterAt', 'typeContent'], 'integer'],
            [['title'], 'string', 'max' => 200],
            [['language'], 'string', 'max' => 2],
        ];
	}

	/**
	* {@inheritdoc}
	*/
	public function attributeLabels(){
		return [
			'id' => 'ID',
			'title' => 'Title',
			'content' => 'Content',
			'typeContent' => 'Tipo Contenido',
			'language' => 'Idioma',
			'packageId' => 'Paquete ID',
			'sorterAt' => 'Ordenar',
		];
	}
	/*
	* Sorted Items CmsPackageContent
	*/
	public function saveSorted($listItem){
		$sql="UPDATE cms_package_content SET sort = :odr WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($listItem as $id=>$sort){
			$del->bindParam(":odr", $sort);
			$del->bindParam(":id", $id);
			$del->execute();
		}
		return true;
	}
	
	/*
	* Delete Group CmsPackageContent
	*/
	public static function deleteGroup($ids_array){
		$sql="DELETE FROM cms_package_content WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($ids_array as $v){
			$del->bindParam(":id", $v);
			$del->execute();
		}
		return 1;
	}
}
