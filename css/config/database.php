<?php
// Database Configuration
return [
    // If you're using MAMP default MySQL, it runs on port 8889 with user/pass root/root
    // and you imported the DB via MAMP phpMyAdmin, so we connect to that instance:
    'host' => '127.0.0.1:8889',
    'dbname' => 'eshtery_academy',
    'username' => 'root',
    'password' => 'root',
    'charset' => 'utf8mb4',
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
];

