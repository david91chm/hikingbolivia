<?php
namespace common\models;
use yii\web\UrlManager;
class LangUrlManager extends UrlManager {
    public $default_lang = "en";
    public $queryParam = "lang";
    public function init()
    {
        parent::init();
        $this->default_lang = \Yii::$app->language;
        
    }
}