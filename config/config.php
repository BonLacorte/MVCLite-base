<?php
return [
    'default' => [
        'host' => getenv('DB_HOST') ?: 'localhost',
        'dbname' => getenv('DB_NAME') ?: 'test_db',
        'user' => getenv('DB_USER') ?: 'test_user',
        'pass' => getenv('DB_PASS') ?: ''
    ],
    'name' => [
        'host' => getenv('ALT_DB_HOST') ?: 'localhost',
        'dbname' => getenv('ALT_DB_NAME') ?: 'dbname',
        'user' => getenv('ALT_DB_USER') ?: 'root',
        'pass' => getenv('ALT_DB_PASS') ?: ''
    ]
];