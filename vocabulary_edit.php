<?php
require_once 'db/database.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("
SELECT *
FROM vocabulary
WHERE id = ?
");

$stmt->execute([$id]);

$word = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$word){
    die("データが見つかりません");
}

if($_SERVER['REQUEST_METHOD']==='POST'){

    $stmt = $pdo->prepare("
    UPDATE vocabulary
    SET
        japanese=?,
        reading=?,
        meaning=?,
        example_jp=?,
        example_vi=?,
        memo=?
    WHERE id=?
    ");

    $stmt->execute([
        $_POST['japanese'],
        $_POST['reading'],
        $_POST['meaning'],
        $_POST['example_jp'],
        $_POST['example_vi'],
        $_POST['memo'],
        $id
    ]);

    header("Location: vocabulary_detail.php?id=".$id);
    exit;
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>編集</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h1 class="title">単語編集</h1>

<form method="post">

<label>単語</label>
<input
type="text"
name="japanese"
value="<?= htmlspecialchars($word['japanese']) ?>">

<label>読み方</label>
<input
type="text"
name="reading"
value="<?= htmlspecialchars($word['reading']) ?>">

<label>意味</label>
<input
type="text"
name="meaning"
value="<?= htmlspecialchars($word['meaning']) ?>">

<label>例文</label>
<textarea name="example_jp"><?= htmlspecialchars($word['example_jp']) ?></textarea>

<label>例文の意味</label>
<textarea name="example_vi"><?= htmlspecialchars($word['example_vi']) ?></textarea>

<label>メモ</label>
<textarea name="memo"><?= htmlspecialchars($word['memo']) ?></textarea>

<button class="btn">
更新
</button>

</form>

</div>

</body>
</html>