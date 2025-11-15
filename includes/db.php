<?php
$config = require __DIR__ . '/config.php';

function get_db_connection(): mysqli {
    static $conn = null;
    global $config;
    if ($conn instanceof mysqli) {
        return $conn;
    }
    $conn = @new mysqli($config['db_host'], $config['db_user'], $config['db_pass'], $config['db_name']);
    if ($conn->connect_errno) {
        http_response_code(500);
        die('Database connection failed.');
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}
