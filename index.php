<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>日本語ノート</title>

    <link
        rel="stylesheet"
        href="css/style.css">


<link rel="manifest" href="manifest.json">
<meta name="theme-color" content="#A8D5BA">



</head>

<body>

<div class="container">

    <div class="title">
        日本語ノート
    </div>

    <a
        href="vocabulary.php"
        class="card">

        単語
    </a>

    <a
        href="grammar.php"
        class="card">

        文法
    </a>

</div>



<script>
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('service-worker.js');
}
</script>

</body>
</html>