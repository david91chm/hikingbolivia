<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "cms_page_content".
 *
 * @property int $id
 * @property string $title
 * @property string $content
 * @property string|null $attrData
 * @property string|null $language
 * @property int $pageId
 * @property int|null $sorterAt
 *
 * @property CmsPage $page
*/
class CmsPageContent extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
	public static function tableName(){
		return 'cms_page_content';
	}

	/**
	* {@inheritdoc}
	*/
	public function rules(){
		return [
			[['content', 'pageId'], 'required'],
            [['content', 'attrData'], 'string'],
            [['pageId', 'sorterAt'], 'integer'],
            [['title'], 'string', 'max' => 200],
            [['language'], 'string', 'max' => 2],
            [['pageId'], 'exist', 'skipOnError' => true, 'targetClass' => CmsPage::className(), 'targetAttribute' => ['pageId' => 'id']],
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
			'attrData' => 'Attr Data',
			'language' => 'Language',
			'pageId' => 'Page ID',
			'sorterAt' => 'Sorter At',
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
	/*
	* Sorted Items CmsPageContent
	*/
	public function saveSorted($listItem){
		$sql="UPDATE cms_page_content SET sort = :odr WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($listItem as $id=>$sort){
			$del->bindParam(":odr", $sort);
			$del->bindParam(":id", $id);
			$del->execute();
		}
		return true;
	}
	
	/*
	* Delete Group CmsPageContent
	*/
	public static function deleteGroup($ids_array){
		$sql="DELETE FROM cms_page_content WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($ids_array as $v){
			$del->bindParam(":id", $v);
			$del->execute();
		}
		return 1;
	}
}
