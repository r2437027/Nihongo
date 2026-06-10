<?php
require_once 'db/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $pattern = trim($_POST['pattern']);
    $meaning = trim($_POST['meaning']);
    $structure = trim($_POST['structure']);
    $usage = trim($_POST['usage']);
    $example_jp = trim($_POST['example_jp']);
    $example_vi = trim($_POST['example_vi']);
    $memo = trim($_POST['memo']);

    $stmt = $pdo->prepare("
        INSERT INTO grammar
        (
            pattern,
            meaning,
            structure,
            usage,
            example_jp,
            example_vi,
            memo
        )
        VALUES
        (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $pattern,
        $meaning,
        $structure,
        $usage,
        $example_jp,
        $example_vi,
        $memo
    ]);

    header("Location: grammar.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>文法追加</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<h1 class="title">文法追加</h1>

<form method="post">

<label>文法</label>
<input type="text" name="pattern" required>

<label>意味</label>
<input type="text" name="meaning">

<label>接続</label>
<textarea name="structure"></textarea>

<label>使い方</label>
<textarea name="usage"></textarea>

<label>例文</label>
<textarea name="example_jp"></textarea>

<label>例文の意味</label>
<textarea name="example_vi"></textarea>

<label>メモ</label>
<textarea name="memo"></textarea>

<button class="btn" type="submit">
保存
</button>

</form>

</div>

</body>
</html>