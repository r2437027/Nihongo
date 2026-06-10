<?php
require_once 'db/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $japanese = trim($_POST['japanese']);
    $reading = trim($_POST['reading']);
    $meaning = trim($_POST['meaning']);
    $example_jp = trim($_POST['example_jp']);
    $example_vi = trim($_POST['example_vi']);
    $memo = trim($_POST['memo']);

    $stmt = $pdo->prepare("
        INSERT INTO vocabulary
        (
            japanese,
            reading,
            meaning,
            example_jp,
            example_vi,
            memo
        )
        VALUES
        (?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $japanese,
        $reading,
        $meaning,
        $example_jp,
        $example_vi,
        $memo
    ]);

    header("Location: vocabulary.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>単語追加</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <h1 class="title">単語追加</h1>

    <form method="post">

        <label>単語</label>
        <input type="text" name="japanese" required>

        <label>読み方</label>
        <input type="text" name="reading">

        <label>意味</label>
        <input type="text" name="meaning">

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