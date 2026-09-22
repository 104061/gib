<?php

$db = "db.sqlite";

try {
    $conn = new PDO("sqlite:" . __DIR__ . "/" . $db);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->exec('PRAGMA foreign_keys = ON');

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
