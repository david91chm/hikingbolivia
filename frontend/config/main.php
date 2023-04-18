<?php
$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-frontend',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'frontend\controllers',
	'homeUrl'=>'/hikingbolivia',
    'language'=>'es',
    //'layout' => 'main-web',
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-frontend',
			'baseUrl'=>'/hikingbolivia',
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-frontend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the frontend
            'name' => 'advanced-frontend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'urlManager' => [
            /*'enablePrettyUrl' => true,
            'showScriptName' => false,*/
			//'urlFormat'=>'path',
			'enablePrettyUrl'     => true,
			'showScriptName'      => false,
			'enableStrictParsing' => false,
			//'suffix' => '.html',
            'rules' => [
				//'/<url>' => 'site/page',
                //'/<name>' => 'site/business',
                'page/<url:[\w-]+>' => 'site/page',
                'category/<url:[\w-]+>' => 'site/category',
                'package/<url:[\w-]+>' => 'site/package',
				'<controller:\w+>/<action:\w+>/<url:\w+>' => 'site/page',
				'<controller:\w+>/<id:\d+>'=>'<controller>/view',
				'<controller:\w+>/<action:\w+>/<id:\d+>'=>'<controller>/<action>',
				'<controller:\w+>/<action:\w+>'=>'<controller>/<action>',
            ],
        ],
    ],
    'params' => $params,
];
/*
 class UrlManager extends \yii\web\UrlManager {

    public function createUrl($params) {
        if (empty($params['lang'])) {
            $params['lang'] = 'en';
        }

        return parent::createUrl($params);
    }
}
 * */