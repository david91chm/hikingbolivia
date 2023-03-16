<?php

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php'
);

return [
    'id' => 'app-api',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'api\controllers',
    'bootstrap' => ['log'],
    //'modules' => [],
	'modules' => [
        /*'v1' => [
            'class' => 'api\modules\V1',
        ],*/
		/*'v1' => [
            'class' => 'api\modules\v2\ApiV2',
        ],*/
	    'v1' => [
	        'class' => 'api\modules\v1\Cms',
	    ],
    ],
    'homeUrl' => '/hikingbolivia/api',
    'language' => 'es',
    'components' => [
        'request' => [
            // 'csrfParam' => '_csrf-backend',
            'baseUrl' => '/hikingbolivia/api',
            'parsers' => [
                'application/json' => 'yii\web\JsonParser'
            ],
            'enableCookieValidation' => false,
            'enableCsrfValidation' => false,
        ],
		'response' => [
			'format' => yii\web\Response::FORMAT_JSON,
            'charset' => 'UTF-8',
		],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-api', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the backend
            'name' => 'advanced-api',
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
            'enablePrettyUrl' => true,
            'enableStrictParsing' => true,
            'showScriptName' => false,
            'rules' => [
				[
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'business',
                    'pluralize' => false,
                    /*'extraPatterns' => [
                        'GET,HEAD view/<id:[a-zA-Z0-9\\-]+>' => 'business/view'
                    ],*/
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'v1/web-site',
                    'pluralize' => false,
                    'extraPatterns'=>[
                        'GET home'=>'home',
                        'GET contact'=>'contact',
                        'POST contact-form'=>'contact-form'
                    ]
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'v1/category',
                    'pluralize' => false,
                    'tokens' => [
                        '{id}' => '<id:[a-zA-Z0-9\\-]+>'
                    ],
                    'extraPatterns'=>[
                        'GET list'=>'list'
                    ]
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'v1/package',
                    'pluralize' => false,
                    'tokens' => [
                        '{id}' => '<id:[a-zA-Z0-9\\-]+>'
                    ],
                    'extraPatterns'=>[
                        'GET list'=>'list'
                    ]
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'v1/page',
                    'pluralize' => false,
                    'tokens' => [
                        '{id}' => '<id:[a-zA-Z0-9\\-]+>'
                    ],
                    'extraPatterns'=>[
                        'GET list'=>'list'
                    ]
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'v1/gallery',
                    'pluralize' => false,
                    'extraPatterns'=>[
                        'GET list'=>'list'
                    ]
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'v1/reservation',
                    'pluralize' => false
                ],
                /*[
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'v1/web-site',
                    'pluralize' => false,
                    'tokens' => [
                        '{id}' => '<id:[a-zA-Z0-9\\-]+>'
                    ]
                ],*/
            ],
        ],
        /*
          'urlManager' => [
          'enablePrettyUrl' => true,
          'showScriptName' => false,
          'rules' => [
          ],
          ],
         */
    ],
    'params' => $params,
];
