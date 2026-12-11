<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search | DAILYNEWS</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
<header><h1>DAILYNEWS</h1><p>Search News Articles</p></header>
<div class="container">
    <form action="<?= base_url('search') ?>" method="get" class="panel">
        <input type="text" name="q" placeholder="Search news..." value="<?= esc($keyword) ?>">
        <button type="submit">Search</button>
    </form>
    <p><a href="<?= base_url('/') ?>">Back to Home</a></p>
    <div class="articles">
        <?php if ($keyword === ''): ?>
            <p>Enter a keyword to search for news.</p>
        <?php elseif (!empty($articles)): ?>
            <?php foreach ($articles as $article): ?>
                <a class="article" href="<?= base_url('article/' . $article['id']) ?>">
                    <p class="category"><?= esc($article['category']) ?></p>
                    <h2><?= esc($article['title']) ?></h2>
                    <p><?= esc(substr(strip_tags($article['content']), 0, 120)) ?>...</p>
                </a>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No articles found for "<?= esc($keyword) ?>".</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
