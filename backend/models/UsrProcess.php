<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "usr_process".
 *
 * @property int $id
 * @property string|null $route
 * @property string|null $description
 * @property string|null $module
 * @property string $controller
 * @property string $action
 * @property int $typeAccess
 * @property int|null $public
 * @property int|null $sort
 *
 * @property UsrPermission[] $usrPermissions
 */
class UsrProcess extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'usr_process';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['controller', 'action', 'typeAccess'], 'required'],
            [['typeAccess', 'public', 'sort'], 'integer'],
            [['route', 'module', 'action'], 'string', 'max' => 30],
            [['description', 'controller'], 'string', 'max' => 250],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'route' => 'Route',
            'description' => 'Description',
            'module' => 'Module',
            'controller' => 'Controller',
            'action' => 'Action',
            'typeAccess' => 'Type Access',
            'public' => 'Public',
            'sort' => 'Sort',
        ];
    }

    /**
     * Gets query for [[UsrPermissions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsrPermissions(){
        //return $this->hasMany(UsrPermission::className(), ['processId' => 'id']);
    }
}
