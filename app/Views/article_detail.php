<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($article['title']) ?> | DAILYNEWS</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
<header><h1>DAILYNEWS</h1></header>
<div class="container panel">
    <a href="<?= base_url('/') ?>">Back to Home</a>
    <p class="category"><?= esc($article['category']) ?></p>
    <h1><?= esc($article['title']) ?></h1>
    <div class="content"><?= esc($article['content']) ?></div>
    <p>Published: <?= esc($article['created_at']) ?></p>
</div>
</body>
</html>
