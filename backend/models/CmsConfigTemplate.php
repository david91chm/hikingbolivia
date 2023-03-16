<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "cms_config_template".
 *
 * @property int $id
 * @property string $templateId
 * @property string $sectionName
 * @property string|null $sectionTitle
 * @property string $typeContent
 * @property string|null $contentHtml
 * @property string $translations
 * @property string|null $configStyle
 * @property int|null $lengthData
*/
class CmsConfigTemplate extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
	public static function tableName(){
		return 'cms_config_template';
	}

	/**
	* {@inheritdoc}
	*/
	public function rules(){
		return [
			[['templateId', 'sectionName', 'typeContent'], 'required'],
            [['contentHtml', 'configStyle'], 'string'],
            [['templateId', 'sectionName', 'typeContent', 'lengthData'], 'string', 'max' => 30],
        ];
	}

	/**
	* {@inheritdoc}
	*/
	public function attributeLabels(){
		return [
			'id' => 'ID',
			'templateId' => 'ID Plantilla',
			'sectionName' => 'Nombre de sección',
			'typeContent' => 'Tipo Contenido',
			'contentHtml' => 'Contenido Html',
			'translations' => 'Traducción de textos',
			'configStyle' => 'Estilos',
			'lengthData' => 'Límite de datos',
		];
	}
	
	public function getTypeContent(){
	    return [
	        //'html' => 'Contenido Html',
	        'block' => 'Bloques',
	        'gallery' => 'Carrousel de imágenes',
	        'category' => 'categorías',
	        'package' => 'paquetes',
	        'page' => 'Páginas',
	        'sql' => 'Avanzado'
	        //'html' => 'Contenido HTML'
	    ];
	}
	
	public function getTemplates(){
	    return [
	        'home' => 'Inicio',
	        //'category' => 'Lista de Categoría',
	        'categoryView' => 'Página Categoría',
	        //'package' => 'Lista de Paquetes',
	        'packageView' => 'Página Paquete',
	        //'page' => 'Lista de página',
	        'contacts' => 'Página Contactos',
	        'pageView' => 'Otras Páginas',
	        //'gallery' => 'Galería'
	    ];
	}
	
	public function getLengthData(){
	    return [
	        'simple' => 'Dato único',
	        //'category' => 'Lista de Categoría',
	        'multiple' => 'Múltiples datos'
	        //'gallery' => 'Galería'
	    ];
	}
	/*
	* Sorted Items CmsConfigTemplate
	*/
	public function saveSorted($listItem){
		$sql="UPDATE cms_config_template SET sort = :odr WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($listItem as $id=>$sort){
			$del->bindParam(":odr", $sort);
			$del->bindParam(":id", $id);
			$del->execute();
		}
		return true;
	}
	
	/*
	* Delete Group CmsConfigTemplate
	*/
	public static function deleteGroup($ids_array){
		$sql="DELETE FROM cms_config_template WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($ids_array as $v){
			$del->bindParam(":id", $v);
			$del->execute();
		}
		return 1;
	}
}
