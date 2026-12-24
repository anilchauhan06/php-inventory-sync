<?php
declare(strict_types=1);

function getDbConnection(): mysqli
{
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: '';
    $name = getenv('DB_NAME') ?: 'inventory_demo';

    $conn = new mysqli($host, $user, $pass, $name);
    $conn->set_charset('utf8mb4');

    return $conn;
}
