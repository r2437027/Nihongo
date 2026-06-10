<?php
require_once 'db/database.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("
SELECT *
FROM grammar
WHERE id=?
");

$stmt->execute([$id]);

$item = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$item){
    die("データが見つかりません");
}

if($_SERVER['REQUEST_METHOD']==='POST'){

    $stmt = $pdo->prepare("
    UPDATE grammar
    SET
        pattern=?,
        meaning=?,
        structure=?,
        usage=?,
        example_jp=?,
        example_vi=?,
        memo=?
    WHERE id=?
    ");

    $stmt->execute([
        $_POST['pattern'],
        $_POST['meaning'],
        $_POST['structure'],
        $_POST['usage'],
        $_POST['example_jp'],
        $_POST['example_vi'],
        $_POST['memo'],
        $id
    ]);

    header("Location: grammar_detail.php?id=".$id);
    exit;
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>文法編集</title>
<link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container">

<h1 class="title">文法編集</h1>

<form method="post">

<label>文法</label>
<input
type="text"
name="pattern"
value="<?= htmlspecialchars($item['pattern']) ?>">

<label>意味</label>
<input
type="text"
name="meaning"
value="<?= htmlspecialchars($item['meaning']) ?>">

<label>接続</label>
<textarea name="structure"><?= htmlspecialchars($item['structure']) ?></textarea>

<label>使い方</label>
<textarea name="usage"><?= htmlspecialchars($item['usage']) ?></textarea>

<label>例文</label>
<textarea name="example_jp"><?= htmlspecialchars($item['example_jp']) ?></textarea>

<label>例文の意味</label>
<textarea name="example_vi"><?= htmlspecialchars($item['example_vi']) ?></textarea>

<label>メモ</label>
<textarea name="memo"><?= htmlspecialchars($item['memo']) ?></textarea>

<button class="btn">
更新
</button>

</form>

</div>

</body>
</html>