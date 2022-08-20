<?php

namespace backend\models;

use Yii;
use yii\web\UploadedFile;
/**
 * This is the model class for table "cbn_app_files".
 *
 * @property int $id
 * @property string $fileName
 * @property string $pathFile
 * @property string $fileLabel
 * @property string $typeFile
 *
 * @property CbnBussinesGallery[] $cbnBussinesGalleries
 * @property CbnProductGallery[] $cbnProductGalleries
*/
//class UploadFile extends \yii\db\ActiveRecord{
class UploadFile extends \yii\base\Model{
	/**
	* {@inheritdoc}
	*/
	public $skipOnEmpty = false;
	public $modelClass, $attributeModel;
	public $imageFile, $fileName, $label, $url, $path, $typeFile, $folder='files', $extensions='jpg, png';

	/**
	* {@inheritdoc}
	*/
	public function rules(){
		return [
			//[['fileName', 'label', 'url'], 'required'],
            [['fileName', 'label', 'url', 'folder', 'path', 'typeFile'], 'string', 'max' => 200],
			[['imageFile'], 'file', 'skipOnEmpty' => $this->skipOnEmpty, 'extensions' => $this->extensions, 'maxSize' => 1024 * 1024 * 2],
			[['modelClass'], 'safe']
        ];
	}

	public function upload($fileData='upload', $sizeList = ['xs', 's', 'm', 'l']){
	    $file = UploadedFile::getInstancesByName($fileData);
    	//$file->extensions = 'png, jpg';
    	$this->imageFile = isset($file[0])?$file[0]:null;
		//print_r($this->imageFile); exit();
    	if($this->imageFile){
    		//$this->fileLabel = $this->fileLabel?$this->fileLabel:$this->imageFile->baseName;
    		$this->typeFile = $this->imageFile->type;
    		$this->label = $this->imageFile->baseName;
    		$this->fileName = $this->imageFile->extension."_".time().".".$this->imageFile->extension;
    		//$this->url = Yii::$app->urlMedia->createAbsoluteUrl('')."media/pageFiles/".$this->fileName;
    		$this->url = Yii::$app->urlMedia->createUrl('')."appFiles/".$this->folder."/".$this->fileName;
    		$this->path = Yii::$app->urlMedia->createUrl('')."appFiles/".$this->folder."/";
    		//print_r($this->file->type);
    		//$file->extension;
    		//$this->validate();
    		//return false;
    	}
    	/*else{
    		return false;
    	}*/
		if ($this->validate()) {
    		//print_r($this->imageFile);
    		//$this->imageFile->saveAs('pageFiles/' . $this->fileName);
			$pathFile = Yii::getAlias('@media').'/appFiles/'.$this->folder.'/';
			if($this->imageFile){
    			$this->imageFile->saveAs($pathFile.$this->fileName);
				if(strpos($this->imageFile->type, "image")!==false){
				    $this->setResizeImage($pathFile, $this->fileName, "m");
					$this->setResizeImage($pathFile, $this->fileName, "s");
					$this->setResizeImage($pathFile, $this->fileName, "xs");
					$this->setResizeImage($pathFile, $this->fileName, "l");
				}
			}
			
    		return $this;
    	}
    	/*else {
    		$error = $this->getErrors();
    		print_r($error);// exit();
    		//return false;
    	}*/
    }
	
	public static function setResizeImage($srcImage, $fileName, $size, $prop='70'){
		$sizeList = ['xs'=>68, 's'=>320, 'm'=>480, 'l'=>720, 'xl'=>1024];
		$image_name =  $srcImage.$fileName;
		$image1 = getimagesize($image_name);
		$width0 = $image1[0];
		$height0 = $image1[1];
		/*if($width0>$height0){
			$width = $sizeList[$size];
			$p = $sizeList[$size]/$width0;
			$height=$p*$height0;			
		}
		else{
			$height = $sizeList[$size];
			$p = $sizeList[$size]/$height0;
			$width=$p*$width0;
		}*/
		/******tamaño de imagen tomando en cuenta alto******/
		$height = $sizeList[$size];
		$p = $sizeList[$size]/$height0;
		$width=$p*$width0;
		/******find codigo nuevo******/
		
		if($image1["mime"]=="image/jpeg"){
			$image = imagecreatefromjpeg($image_name); // For JPEG
			$imgResized = imagescale($image, round($width,0), round($height, 0));
			imagejpeg($imgResized, $srcImage.$size."/".$fileName); //for jpeg
		}
		else if($image1["mime"]=="image/png"){
			$image = imagecreatefrompng($image_name);   // For PNG

			$newImg = imagecreatetruecolor(round($width,0), round($height, 0));
			imagealphablending($newImg, false);
			imagesavealpha($newImg,true);
			$transparent = imagecolorallocatealpha($newImg, 255, 255, 255, 127);
			imagefilledrectangle($newImg, 0, 0, round($width,0), round($height, 0), $transparent);
			imagecopyresampled($newImg, $image, 0, 0, 0, 0, round($width,0), round($height, 0), $width0, $height0);

			//$imgResized = imagescale($image, round($width,0), round($height, 0));
			imagepng($newImg, $srcImage.$size."/".$fileName); //for png
		}
		else if($image1["mime"]=="image/gif"){			
			$image = imagecreatefromgif($image_name);   // For GIF
			$imgResized = imagescale($image, round($width,0), round($height, 0));
			imagegif($imgResized, $srcImage.$fileName); //for png
		}
		
	}
}
