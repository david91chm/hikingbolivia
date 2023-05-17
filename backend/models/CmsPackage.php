<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "cms_package".
 *
 * @property int $id
 * @property string $title
 * @property string|null $url
 * @property string $description
 * @property string|null $keywords
 * @property string|null $robots
 * @property string|null $language
 * @property int|null $author
 * @property int|null $publish
 * @property string $createAt
 * @property string|null $updateAt
 * @property float|null $price
 * @property int $categoryId
 * @property int|null $sorterAt
 * @property string|null $promotions
 * @property string|null $gps
 * @property int|null $packageId
 *
 * @property CmsCategory $category
 * @property CmsPackage $package
 * @property CmsPackage[] $packages
 * @property CmsPackageContent[] $days
 * @property CmsPackageContent[] $indications
 * @property CmsPackageContent[] $aditionals
 * @property CmsGallery[] $galleries
*/
class CmsPackage extends \yii\db\ActiveRecord{
	/**
	* {@inheritdoc}
	*/
    public $galleryImages;
	public static function tableName(){
		return 'cms_package';
	}

	/**
	* {@inheritdoc}
	*/
	public function rules(){
		return [
			[['title', 'description', 'createAt', 'categoryId'], 'required'],
            [['description', 'keywords', 'promotions', 'gps'], 'string'],
            [['author', 'publish', 'categoryId', 'sorterAt', 'packageId'], 'integer'],
            [['createAt', 'updateAt', 'galleryImages'], 'safe'],
            [['price'], 'number'],
            [['title'], 'string', 'max' => 200],
            [['url'], 'string', 'max' => 250],
            [['robots'], 'string', 'max' => 50],
            [['language'], 'string', 'max' => 2],
            [['categoryId'], 'exist', 'skipOnError' => true, 'targetClass' => CmsCategory::className(), 'targetAttribute' => ['categoryId' => 'id']],
            [['packageId'], 'exist', 'skipOnError' => true, 'targetClass' => CmsPackage::className(), 'targetAttribute' => ['packageId' => 'id']],
		    //[['galleryImages'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg'],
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
		    'keywords' => 'Palabra claves',
		    'robots' => 'Robots',
		    'language' => 'Idioma',
		    'author' => 'Author',
		    'publish' => 'Publicar',
		    'createAt' => 'Creado',
		    'updateAt' => 'Modificado',
		    'price' => 'Precio',
		    'categoryId' => 'Categoría',
		    'sorterAt' => 'Ordenar',
		    'promotions' => 'Promociones',
		    'gps' => 'Ubicación GPS',
		];
	}

	/**
	* Gets query for [[Category]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getCategory(){
		return $this->hasOne(CmsCategory::className(), ['id' => 'categoryId']);
	}

	/**
	* Gets query for [[Package]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getPackage(){
		return $this->hasOne(CmsPackage::className(), ['id' => 'packageId']);
	}

	/**
	* Gets query for [[CmsPackages]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getPackages(){
		return $this->hasMany(CmsPackage::className(), ['packageId' => 'id']);
	}

	/**
	* Gets query for [[CmsPackageContents]].
	*
	* @return \yii\db\ActiveQuery
	*/
	public function getDays(){
		return $this->hasMany(CmsPackageContent::className(), ['packageId' => 'id'])->andWhere(['typeContent'=>0]);
	}
	public function getIndications(){
	    return $this->hasMany(CmsPackageContent::className(), ['packageId' => 'id'])->andWhere(['typeContent'=>1]);
	}
	public function getAditionals(){
	    return $this->hasMany(CmsPackageContent::className(), ['packageId' => 'id'])->andWhere(['typeContent'=>2]);
	}
	
	public function getGalleries(){
	    return $this->hasMany(CmsPackageGallery::className(), ['packageId' => 'id']);
	}
	
	public function getImgBanner($id, $size = "m") {
	    $sql = "SELECT `bannerPackage`(:idpkg)";
	    $img = Yii::$app->db->createCommand($sql, [':idpkg'=>$id])->queryScalar();
	    if($img){
	        return Yii::$app->urlMedia->baseUrl."/uploads/".$size."/".$img;
	    }
	    return Yii::$app->urlMedia->baseUrl."/images/blank-img.jpg";
	}
	/*
	* Sorted Items CmsPackage
	*/
	public function saveSorted($listItem){
		$sql="UPDATE cms_package SET sort = :odr WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($listItem as $id=>$sort){
			$del->bindParam(":odr", $sort);
			$del->bindParam(":id", $id);
			$del->execute();
		}
		return true;
	}
	
	/*
	* Delete Group CmsPackage
	*/
	public static function deleteGroup($ids_array){
		$sql="DELETE FROM cms_package WHERE id =:id";
		$del=Yii::$app->db->createCommand($sql);
		foreach($ids_array as $v){
			$del->bindParam(":id", $v);
			$del->execute();
		}
		return 1;
	}
}
