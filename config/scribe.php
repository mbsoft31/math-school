<?php

// config/scribe.php
return [
    'openapi' => [
        'enabled' => true,
        // optional niceties:
        'overrides' => [
            'info' => ['title' => config('app.name').' API', 'version' => '1.0.0'],
            'servers' => [['url' => env('APP_URL').'/api']],
        ],
    ],
];
