<?php
return [
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'components' => [
		'urlFront' => [
			'class' => 'yii\web\UrlManager',
			//'baseUrl' => '/admin',
			'baseUrl' => '/hikingbolivia',
			'enablePrettyUrl' => true,
			'showScriptName' => false,
		],
		'urlAccount' => [
			'class' => 'yii\web\UrlManager',
			'baseUrl' => '/hikingbolivia/account',
			'enablePrettyUrl' => true,
			'showScriptName' => false,
		],
		'urlAdmin' => [
			'class' => 'yii\web\UrlManager',
			//'baseUrl' => '/admin',
			'baseUrl' => '/hikingbolivia/admin',
			'enablePrettyUrl' => true,
			'showScriptName' => false,
		],
		'urlMedia' => [
			'class' => 'yii\web\UrlManager',
			//'baseUrl' => '/admin',
			'baseUrl' => '/hikingbolivia/media',
			'enablePrettyUrl' => true,
			'showScriptName' => false,
		],
        'urlWebapp' => [
            'class' => 'yii\web\UrlManager',
            //'baseUrl' => '/admin',
            'baseUrl' => '/hikingbolivia/webapp',
            'enablePrettyUrl' => true,
            'showScriptName' => false,
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
    ],
];
