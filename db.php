<?php

function db()
{
    static $pdo;

    if (!$pdo) {
        $config = require __DIR__ . '/config.php';
        $db = $config['db'];

        $pdo = new PDO(
            "mysql:host={$db['host']};dbname={$db['name']}",
            $db['user'],
            $db['pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }

    return $pdo;
}
