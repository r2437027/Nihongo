<?php
require_once 'db/database.php';

$id = $_GET['id'] ?? 0;

if ($id > 0) {

    $stmt = $pdo->prepare("
        DELETE FROM grammar
        WHERE id = ?
    ");

    $stmt->execute([$id]);
}

header("Location: grammar.php");
exit;