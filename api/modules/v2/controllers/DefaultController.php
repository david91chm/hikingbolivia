<?php

namespace api\modules\v2\controllers;

/**
 * Default controller for the `v1` module
 */
class DefaultController extends \yii\rest\ActiveController{
    /**
     * Renders the index view for the module
     * @return string
     */
    public function actionIndex()
    {
        return ['Hola'];
    }
}
