<?php
require_once 'db/database.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("
    SELECT *
    FROM vocabulary
    WHERE id = ?
");

$stmt->execute([$id]);

$word = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$word) {
    die("データが見つかりません。");
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($word['japanese']) ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h1 class="title">
        <?= htmlspecialchars($word['japanese']) ?>
    </h1>

    <div class="list-item">

        <p><strong>読み方</strong></p>
        <p><?= nl2br(htmlspecialchars($word['reading'])) ?></p>

        <br>

        <p><strong>意味</strong></p>
        <p><?= nl2br(htmlspecialchars($word['meaning'])) ?></p>

        <br>

        <p><strong>例文</strong></p>
        <p><?= nl2br(htmlspecialchars($word['example_jp'])) ?></p>

        <br>

        <p><strong>例文の意味</strong></p>
        <p><?= nl2br(htmlspecialchars($word['example_vi'])) ?></p>

        <br>

        <p><strong>メモ</strong></p>
        <p><?= nl2br(htmlspecialchars($word['memo'])) ?></p>

    </div>
<br>

<a href="vocabulary_edit.php?id=<?=$word['id']?>" class="btn">
    編集
</a>

<a
    href="delete_vocabulary.php?id=<?=$word['id']?>"
    class="btn"
    onclick="return confirm('削除しますか？')">
    削除
</a>
    <br>

    <a href="vocabulary.php" class="btn">
        戻る
    </a>

</div>




/body>
</html>