<?php

$db = "db.sqlite";

$conn = new PDO("sqlite:" . __DIR__ . "/" . $db);

try {
    $pdo = new PDO("sqlite:" . __DIR__ . "/" . $db);

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

