<?php
// Database configuration
// Adjust these for Hostinger environment or local development
return [
    'db_host' => getenv('DB_HOST') ?: 'localhost',
    'db_name' => getenv('DB_NAME') ?: 'construction_erp',
    'db_user' => getenv('DB_USER') ?: 'root',
    'db_pass' => getenv('DB_PASS') ?: '',
    'session_name' => 'onsite_sess',
    'app_name' => 'Onsite Lite',
    'upload_dir' => __DIR__ . '/../uploads',
    'base_url' => rtrim((
        (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') .
        '://' . ($_SERVER['HTTP_HOST'] ?? '') .
        rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\')
    ), '/')
];
