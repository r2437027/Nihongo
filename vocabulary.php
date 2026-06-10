<?php
require_once 'db/database.php';

$stmt = $pdo->query("
    SELECT id, japanese
    FROM vocabulary
    ORDER BY id DESC
");

$words = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>単語一覧</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h1 class="title">単語一覧</h1>

    <p style="margin-bottom:20px;">
        <a href="vocabulary_add.php" class="btn">
            ＋ 単語追加
        </a>
    </p>

    <?php foreach ($words as $word): ?>
        <div class="list-item">
            <a href="vocabulary_detail.php?id=<?=$word['id']?>">
                <?= htmlspecialchars($word['japanese']) ?>
            </a>
        </div>
    <?php endforeach; ?>

</div>

</body>
</html>