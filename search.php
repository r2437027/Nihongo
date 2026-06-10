<?php
require_once 'db/database.php';

$q = trim($_GET['q'] ?? '');

$vocabulary = [];
$grammar = [];

if ($q !== '') {

    $stmt = $pdo->prepare("
        SELECT *
        FROM vocabulary
        WHERE japanese LIKE ?
    ");

    $stmt->execute(["%$q%"]);

    $vocabulary = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmt = $pdo->prepare("
        SELECT *
        FROM grammar
        WHERE pattern LIKE ?
    ");

    $stmt->execute(["%$q%"]);

    $grammar = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="ja">

<head>
<meta charset="UTF-8">
<title>検索</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h1 class="title">検索</h1>

<form>

<input
type="text"
name="q"
placeholder="検索..."
value="<?= htmlspecialchars($q) ?>">

<button class="btn">
検索
</button>

</form>

<br>

<?php if($q): ?>

<h2>単語</h2>

<?php foreach($vocabulary as $item): ?>

<div class="list-item">

<a href="vocabulary_detail.php?id=<?=$item['id']?>">

<?= htmlspecialchars($item['japanese']) ?>

</a>

</div>

<?php endforeach; ?>

<br>

<h2>文法</h2>

<?php foreach($grammar as $item): ?>

<div class="list-item">

<a href="grammar_detail.php?id=<?=$item['id']?>">

<?= htmlspecialchars($item['pattern']) ?>

</a>

</div>

<?php endforeach; ?>

<?php endif; ?>

</div>

</body>
</html>