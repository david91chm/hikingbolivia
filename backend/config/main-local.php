<?php

$config = [
    'components' => [
        'request' => [
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => 'IQEXCS90MHl4ROty-bOUpPL59bWwXyq9',
        ],
    ],
];

if (!YII_ENV_TEST) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        'generators'=>[
            'crud' => [ // generator name
                'class' => 'media\generators\crud\Generator', // generator class
                'templates' => [ //setting for out templates
                    'myCrud Dmc' => '@media/generators/crud/default', // template name => path to template
                ]
            ],
            'model' => [ // generator name
                'class' => 'media\generators\model\Generator', // generator class
                'templates' => [ //setting for out templates
                    'Model Dmc' => '@media/generators/model/default', // template name => path to template
                ]
            ]
        ]
    ];
}

return $config;
