<?php

return [
    'timezone' => 'Asia/Colombo',

    'initial_admin' => [
        'name' => env('CMS_ADMIN_NAME'),
        'email' => env('CMS_ADMIN_EMAIL'),
        'password' => env('CMS_ADMIN_PASSWORD'),
    ],

    'enable_csp_in_local' => (bool) env('CMS_ENABLE_CSP_LOCAL', false),
];
