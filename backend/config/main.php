<?php
$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-backend',
    'name'=>'hikingbolivia',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => ['log'],
	'homeUrl' => '/hikingbolivia/admin',
	'language'=>'es',
    'sourceLanguage' => 'en-US',
    'modules' => [
        'cms' => [
            'class' => 'backend\modules\cms\Cms',
        ],
    ],
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-backend',
			'baseUrl' => '/hikingbolivia/admin'
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-backend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the backend
            'name' => 'advanced-backend',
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
            'class' => 'common\models\LangUrlManager',
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => false,

            //'urlFormat'=>'path',
            //'caseSensitive'=>false,
            'queryParam' => 'lang',
            'rules' => [
				//'/<url>' => 'site/page',
				/*'<controller:\w+>/<id:\d+>' => '<controller>/view',
				'<controller:\w+>/<action:\w+>/<id:\d+>' => '<controller>/<action>',
				'<controller:\w+>/<action:\w+>' => '<controller>/<action>',*/
                '<controller:\w+>/<id:\d+>'=>'<controller>/view',
                '<controller:\w+>/<action:\w+>/<id:\d+>'=>'<controller>/<action>',
                
                '<controller:\w+>/<action:\w+>'=>'<controller>/<action>',
                'usr-profile/<action:\w+>/<id:\d+>'=>'usr-profile/<action>/<id>',
                //'defaults' => ['status' => 'a']
                /*[
                    'class' => 'yii\rest\UrlRule',
                    'controller' => '<controller:\w+>',
                    'pluralize' => false,
                    'tokens' => [
                        '{lang}' => '<id:[a-z\\-]+>'
                    ],
                    'extraPatterns'=>[
                        'GET {lang}'=>'<id:[a-z\\-]+>',
                    ]
                ],*/
                
                //'usr-profile/<id:\d+>'=>'usr-profile/view',
                //'usr-profile/update/<id:\d+>'=>'usr-profile/update',
            ],
        ],
    ],
    'params' => $params,
];
