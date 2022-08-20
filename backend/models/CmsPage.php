<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "cms_page".
 *
 * @property int $id
 * @property string $title
 * @property string|null $url
 * @property string $description
 * @property string|null $keywords
 * @property string|null $robots
 * @property string|null $layoutPage
 * @property string|null $language
 * @property int|null $author
 * @property int|null $publish
 * @property string $createAt
 * @property int|null $updateAt
 * @property int|null $pageId
 * @property int|null $sorterAt
 *
 * @property CmsPage $page
 * @property CmsPage[] $cmsPages
 * @property CmsPageContent[] $cmsPageContents
*/
class CmsPage extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
	public static function tableName(){
		return 'cms_page';
	}

	/**
	* {@inheritdoc}
	*/
	public function rules(){
		return [
			[['title', 'description', 'createAt'], 'required'],
            [['description', 'keywords', 'language'], 'string'],
            [['author', 'publish', 'updateAt', 'pageId', 'sorterAt'], 'integer'],
            [['createAt'], 'safe'],
            [['title'], 'string', 'max' => 200],
            [['url'], 'string', 'max' => 250],
            [['robots', 'layoutPage'], 'string', 'max' => 50],
            [['pageId'], 'exist', 'skipOnError' => true, 'targetClass' => CmsPage::className(), 'targetAttribute' => ['pageId' => 'id']],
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
		    'description' => 'Descripción',
		    'keywords' => 'Palabras claves',
		    'robots' => 'Robots',
		    'layoutPage' => 'Layout Page',
		    'language' => 'Idiona',
		    'author' => 'Author',
		    'publish' => 'Publicar',
		    'createAt' => 'Creado',
		    'updateAt' => 'Modificado',
		    'pageId' => 'Página',
		    'sorterAt' => 'Ordernar',
		];
	}

	/**
	* Gets query for [[Page]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getPage(){
		return $this->hasOne(CmsPage::className(), ['id' => 'pageId']);
	}

	/**
	* Gets query for [[CmsPages]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getPages(){
		return $this->hasMany(CmsPage::className(), ['pageId' => 'id']);
	}

	/**
	* Gets query for [[CmsPageContents]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getContents(){
		return $this->hasMany(CmsPageContent::className(), ['pageId' => 'id']);
	}
	/*
	* Sorted Items CmsPage
	*/
	public function saveSorted($listItem){
		$sql="UPDATE cms_page SET sort = :odr WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($listItem as $id=>$sort){
			$del->bindParam(":odr", $sort);
			$del->bindParam(":id", $id);
			$del->execute();
		}
		return true;
	}
	
	/*
	* Delete Group CmsPage
	*/
	public static function deleteGroup($ids_array){
		$sql="DELETE FROM cms_page WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($ids_array as $v){
			$del->bindParam(":id", $v);
			$del->execute();
		}
		return 1;
	}
}
