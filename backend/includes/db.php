<?php

function db()
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $configPath = dirname(__DIR__) . "/config.php";
    if (!is_file($configPath)) {
        throw new RuntimeException("Missing config.php");
    }

    $config = require $configPath;
    foreach (["host", "dbname", "username", "password"] as $key) {
        if (!is_array($config) || !array_key_exists($key, $config)) {
            throw new RuntimeException("Database configuration is incomplete.");
        }
    }
    if ($config["host"] === "" || $config["dbname"] === "" || $config["username"] === "") {
        throw new RuntimeException("Database configuration is incomplete.");
    }

    $port = isset($config["port"]) ? (int) $config["port"] : 3306;
    $dsn = "mysql:host=" . $config["host"] . ";port=" . $port . ";dbname=" . $config["dbname"] . ";charset=utf8mb4";
    $pdo = new PDO($dsn, $config["username"], $config["password"], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}
