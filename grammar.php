<?php
require_once 'db/database.php';

$stmt = $pdo->query("
    SELECT id, pattern
    FROM grammar
    ORDER BY id DESC
");

$grammars = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>文法一覧</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h1 class="title">文法一覧</h1>

    <p style="margin-bottom:20px;">
        <a href="grammar_add.php" class="btn">
            ＋ 文法追加
        </a>
    </p>

    <?php foreach ($grammars as $grammar): ?>
        <div class="list-item">

            <a href="grammar_detail.php?id=<?=$grammar['id']?>">

                <?= htmlspecialchars($grammar['pattern']) ?>

            </a>

        </div>
    <?php endforeach; ?>

</div>

</body>
</html>