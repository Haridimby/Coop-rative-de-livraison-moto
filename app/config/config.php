<?php
return [
    'tournee_db_dsn' => getenv('TOURNEE_DB_DSN') ?: 'mysql:host=127.0.0.1;dbname=tp_livraison_moto;charset=utf8mb4',
    'tournee_db_user' => getenv('TOURNEE_DB_USER') ?: 'root',
    'tournee_db_password' => getenv('TOURNEE_DB_PASSWORD') ?: '',
    'views_path' => __DIR__ . '/../views',
];
