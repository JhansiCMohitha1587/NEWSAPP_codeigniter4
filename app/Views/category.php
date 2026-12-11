<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($category) ?> News | DAILYNEWS</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
<header><h1>DAILYNEWS</h1><p><?= esc($category) ?> News</p></header>
<div class="container">
    <p><a href="<?= base_url('/') ?>">Back to Home</a></p>
    <div class="articles">
        <?php if (!empty($articles)): ?>
            <?php foreach ($articles as $article): ?>
                <a class="article" href="<?= base_url('article/' . $article['id']) ?>">
                    <p class="category"><?= esc($article['category']) ?></p>
                    <h2><?= esc($article['title']) ?></h2>
                    <p><?= esc(substr(strip_tags($article['content']), 0, 120)) ?>...</p>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No articles found in this category.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
