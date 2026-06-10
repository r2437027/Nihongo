<?php
require_once 'db/database.php';

$id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("
    SELECT *
    FROM grammar
    WHERE id = ?
");

$stmt->execute([$id]);

$grammar = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$grammar) {
    die("データが見つかりません");
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($grammar['pattern']) ?></title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h1 class="title">
<?= htmlspecialchars($grammar['pattern']) ?>
</h1>

<div class="list-item">

<p><strong>意味</strong></p>
<p><?= nl2br(htmlspecialchars($grammar['meaning'])) ?></p>

<br>

<p><strong>接続</strong></p>
<p><?= nl2br(htmlspecialchars($grammar['structure'])) ?></p>

<br>

<p><strong>使い方</strong></p>
<p><?= nl2br(htmlspecialchars($grammar['usage'])) ?></p>

<br>

<p><strong>例文</strong></p>
<p><?= nl2br(htmlspecialchars($grammar['example_jp'])) ?></p>

<br>

<p><strong>例文の意味</strong></p>
<p><?= nl2br(htmlspecialchars($grammar['example_vi'])) ?></p>

<br>

<p><strong>メモ</strong></p>
<p><?= nl2br(htmlspecialchars($grammar['memo'])) ?></p>

</div>

<br>

<a href="grammar_edit.php?id=<?=$grammar['id']?>" class="btn">
編集
</a>

<a href="grammar.php" class="btn">
戻る
</a>

</div>

</body>
</html>