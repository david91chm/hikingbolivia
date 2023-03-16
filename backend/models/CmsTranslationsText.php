<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "cms_translations_text".
 *
 * @property int $id
 * @property string $language
 * @property string $textName
 * @property string $componentName
 * @property int|null $componentId
 * @property int|null $translationId
 * @property CmsTranslationsText[] $translations
*/
class CmsTranslationsText extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
	public static function tableName(){
		return 'cms_translations_text';
	}

	/**
	* {@inheritdoc}
	*/
	public function rules(){
		return [
			[['language', 'textName', 'componentName'], 'required'],
            [['componentId', 'translationId'], 'integer'],
            [['language'], 'string', 'max' => 2],
            [['textName'], 'string', 'max' => 250],
            [['componentName'], 'string', 'max' => 30],
        ];
	}

	/**
	* {@inheritdoc}
	*/
	public function attributeLabels(){
		return [
			'id' => 'ID',
			'language' => 'Idioma',
			'textName' => 'Texto',
			'componentName' => 'Plantilla',
			'componentId' => 'Componente ID',
			'translationId' => 'Traducción ID',
		];
	}
	
	public function getTranslations(){
	    return $this->hasMany(CmsTranslationsText::className(), ['translationId' => 'id'])->select(['language', 'textName', 'componentName']);
	}
	
	public function getTemplates(){
	    return [
	        'home' => 'Inicio',
	        'category' => 'Categoría',
	        'categoryView' => 'Detalle Categoría',
	        'package' => 'Paquete',
	        'packageView' => 'Detalle Paquete',
	        'contacts' => 'Contactos',
	        //'gallery' => 'Galería'
	    ];
	}
	public function getTemplateId($id){
	    $list = $this->getTemplates();
	    return isset($list[$id])?$list[$id]:'Inicio';
	}
	
	public function getTranslateModel($id, $lang){
	    $sql = "SELECT id, language, textName, componentName, componentId, translationId FROM cms_translations_text WHERE translationId = :id AND language = :lang";
	    $data = Yii::$app->db->createCommand($sql, [":id"=>$id, "lang"=>$lang])->queryOne();
	    return $data;
	}
	/*
	* Sorted Items CmsTranslationsText
	*/
	public function saveSorted($listItem){
		$sql="UPDATE cms_translations_text SET sort = :odr WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($listItem as $id=>$sort){
			$del->bindParam(":odr", $sort);
			$del->bindParam(":id", $id);
			$del->execute();
		}
		return true;
	}
	
	/*
	* Delete Group CmsTranslationsText
	*/
	public static function deleteGroup($ids_array){
		$sql="DELETE FROM cms_translations_text WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($ids_array as $v){
			$del->bindParam(":id", $v);
			$del->execute();
		}
		return 1;
	}
}
