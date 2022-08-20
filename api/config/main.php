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
		'v1' => [
            'class' => 'api\modules\v2\ApiV2',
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
                    'controller' => 'actionfiltro',
                    'pluralize' => false
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'filtrodata',
                    'pluralize' => false
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'v1/business',
                    'pluralize' => false,
                    'tokens' => [
                        '{id}' => '<id:[a-zA-Z0-9\\-]+>'
                    ]
                ],
				[
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'v1/business',
                    'pluralize' => false,
                    'tokens' => [
                        '{id}' => '<id:[a-zA-Z0-9\\-]+>'
                    ]
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'v1/promo',
                    'pluralize' => false
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'v1/product',
                    'pluralize' => false
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'v1/category',
                    'pluralize' => false
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'v1/order',
                    'pluralize' => false
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'v1/notification',
                    'pluralize' => false,
					'extraPatterns' => [
                        'POST suscription' => 'suscription'
                    ]
                ],
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'v1/account',
                    'pluralize' => false,
                    'extraPatterns' => [
                        'POST fb-login' => 'fb-login'
                    ]
                ],
                
                
                [
                    'class' => 'yii\rest\UrlRule',
                    'controller' => 'v1/usr-profile',
                    'pluralize' => false
                ],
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
