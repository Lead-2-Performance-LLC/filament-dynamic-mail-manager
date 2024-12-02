<?php

return [

    'models' => [
        'dynMailManagerMailer' => \Yebor974\FilamentDynMailManager\Models\DynMailManagerMailer::class
    ],

    'mailers' => [
        'smtp' => [
            'transport' => 'smtp',
            'url' => null,
            'host' => null,
            'port' => null,
            'encryption' => null,
            'username' => null,
            'password' => null,
            'timeout' => null,
            'local_domain' => null,
        ],
        'postmark' => [
            'transport' => 'postmark',
            'token' => null,
        ],
        'ses' => [
            'transport' => 'ses',
            'key' => null,
            'secret' => null,
            'region' => 'us-east-1',
        ],
        'mailgun' => [
            'transport' => 'mailgun',
            'domain' => null,
            'secret' => null,
            'endpoint' => 'api.mailgun.net',
            'scheme' => 'https',
        ],
        'mailjet' => [
            'transport' => 'mailjet',
            'key' => null,
            'secret' => null,
        ],
    ]

];
