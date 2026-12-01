<?php

declare(strict_types=1);

// Connect config.php file
require_once __DIR__. '/config.php';


function db(): PDO
{
    static $pdo = null;

    if ($pdo === null){
// DSN = DATA SOURCE NAME
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            DB_HOST,
            DB_NAME
        );

        $options = [

            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,

            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log('PaceLab DB connection failed: ' . $e->getMessage());
            http_response_code(500);
        exit(
                APP_ENV === 'development'
                    ? 'Database connection failed: ' . $e->getMessage()
                    : 'Database connection failed. Please try again later.'
            );

        }
    }

    return $pdo;

}