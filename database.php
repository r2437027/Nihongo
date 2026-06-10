<?php
// db/database.php

$dbPath = __DIR__ . '/japanese_note.db';

try {
    $pdo = new PDO("sqlite:$dbPath");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS vocabulary (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            japanese TEXT NOT NULL,
            reading TEXT,
            meaning TEXT,
            example_jp TEXT,
            example_vi TEXT,
            memo TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS grammar (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            pattern TEXT NOT NULL,
            meaning TEXT,
            structure TEXT,
            usage TEXT,
            example_jp TEXT,
            example_vi TEXT,
            memo TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");

} catch (PDOException $e) {
    die("Database Error: " . $e->getMessage());
}
?>