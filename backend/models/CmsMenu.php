<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "cms_menu".
 *
 * @property int $id
 * @property string $title
 * @property string $typeLink estatico, categoria, pagina, enlace externa
 * @property string|null $linkUrl
 * @property string $target
 * @property int|null $menuId
 * @property int|null $sorterAt
 * @property int|null $visible
 * @property string $icon
 * @property string|null $language
 * @property string|null $extraAttr
 *
 * @property CmsMenu $menu
 * @property CmsMenu[] $cmsMenus
*/
class CmsMenu extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
	public static function tableName(){
		return 'cms_menu';
	}

	/**
	* {@inheritdoc}
	*/
	public function rules(){
		return [
			[['title', 'typeLink', 'target'], 'required'],
            [['menuId', 'sorterAt', 'visible'], 'integer'],
            [['language', 'extraAttr', 'icon'], 'string'],
            [['title'], 'string', 'max' => 200],
            [['typeLink', 'target'], 'string', 'max' => 15],
            [['linkUrl'], 'string', 'max' => 100],
            [['menuId'], 'exist', 'skipOnError' => true, 'targetClass' => CmsMenu::className(), 'targetAttribute' => ['menuId' => 'id']],
        ];
	}

	/**
	* {@inheritdoc}
	*/
	public function attributeLabels(){
		return [
			'id' => 'ID',
			'title' => 'Título',
			'typeLink' => 'Referencia de contenido',
			'linkUrl' => 'Enlace',
			'target' => 'Abrir enlace',
			'menuId' => 'Menú padre',
			'sorterAt' => 'Ordenar',
			'visible' => 'Visible',
			'language' => 'Idioma',
			'extraAttr' => 'Extra Atributos',
		    'icon' => 'Ícono'
		];
	}
	
	public $listTypeContent = [
	    'page' => 'Página',
	    'category' => 'Categoría',
	    'package' => 'Paquetes',
	    'link' => 'Enlace externa',
	    'dropdown' => 'Menú desplegable',
	    'static' => 'Enlace estático'
	];
	
	public $listTarget = [
	    '_self' => 'Misma ventana',
	    '_blank' => 'Nueva pestaña',	    
	    '_parent' => 'Ventana padre',
	    '_top' => 'Ventana principal'
	];

	/**
	* Gets query for [[Menu]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getMenu(){
		return $this->hasOne(CmsMenu::className(), ['id' => 'menuId']);
	}

	/**
	* Gets query for [[CmsMenus]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getMenus(){
	    return $this->hasMany(CmsMenu::className(), ['menuId' => 'id'])->select(["id", "typeLink", "linkUrl", "target", "menuId", "visible", "language", "translate_menu(id, '".Yii::$app->language."', title) AS title"])->andWhere(['language'=>'es']);
	}
	
	public function getIcon($size = "m") {
	    //if($this->icon!=""){
	        return Yii::$app->urlMedia->baseUrl."/images/".$this->icon;
	    //}
	    return Yii::$app->urlMedia->baseUrl."/images/icon-check.png";
	}
	/*
	* Sorted Items CmsMenu
	*/
	public function saveSorted($listItem){
		$sql="UPDATE cms_menu SET sort = :odr WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($listItem as $id=>$sort){
			$del->bindParam(":odr", $sort);
			$del->bindParam(":id", $id);
			$del->execute();
		}
		return true;
	}
	
	/*
	* Delete Group CmsMenu
	*/
	public static function deleteGroup($ids_array){
		$sql="DELETE FROM cms_menu WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($ids_array as $v){
			$del->bindParam(":id", $v);
			$del->execute();
		}
		return 1;
	}
}
