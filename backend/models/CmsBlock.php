<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "cms_block".
 *
 * @property int $id
 * @property string $name
 * @property string $content
 * @property string $language
 * @property int|null $blockId
*/
class CmsBlock extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
	public static function tableName(){
		return 'cms_block';
	}

	/**
	* {@inheritdoc}
	*/
	public function rules(){
		return [
			[['name', 'content', 'language'], 'required'],
            [['name'], 'unique'],
		    [['content'], 'string'],
            [['blockId'], 'integer'],
            [['name'], 'string', 'max' => 30],
            [['language'], 'string', 'max' => 2],
        ];
	}

	/**
	* {@inheritdoc}
	*/
	public function attributeLabels(){
		return [
			'id' => 'ID',
			'name' => 'Bloque ID',
			'content' => 'Contenido',
			'language' => 'Idioma',
			'blockId' => 'Block Translate',
		];
	}
	
	public function getTemplates(){
	    return [
	        'home' => 'Inicio',
	        'footer' => 'Pie de página',
	        'category' => 'Categoría',
	        'package' => 'Paquete',
	        'contacts' => 'Contactos',
	        //'gallery' => 'Galería'
	    ];
	}
	public function getTemplateId($id){
	    $list = $this->getTemplates();
	    return isset($list[$id])?$list[$id]:'Inicio';
	}
	/*
	* Sorted Items CmsBlock
	*/
	public function saveSorted($listItem){
		$sql="UPDATE cms_block SET sort = :odr WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($listItem as $id=>$sort){
			$del->bindParam(":odr", $sort);
			$del->bindParam(":id", $id);
			$del->execute();
		}
		return true;
	}
	
	/*
	* Delete Group CmsBlock
	*/
	public static function deleteGroup($ids_array){
		$sql="DELETE FROM cms_block WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($ids_array as $v){
			$del->bindParam(":id", $v);
			$del->execute();
		}
		return 1;
	}
}
