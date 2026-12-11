<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | DAILYNEWS</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
<header>
    <h1>DAILYNEWS - Admin Dashboard</h1>
    <p>Welcome, <?= esc(session()->get('name')) ?></p>
</header>
<div class="container">
    <div class="panel">
        <h2>Dashboard</h2>
        <p>Total Articles: <?= esc($totalArticles) ?></p>
        <a class="button" href="<?= base_url('admin/articles') ?>">Manage Articles</a>
        <a class="button" href="<?= base_url('admin/articles/new') ?>">Add Article</a>
        <a class="button" href="<?= base_url('/') ?>">View Website</a>
        <a class="button" href="<?= base_url('logout') ?>">Logout</a>
    </div>
    <div class="panel">
        <h2>Latest Articles</h2>
        <?php if (!empty($latestArticles)): ?>
            <ul>
                <?php foreach ($latestArticles as $article): ?>
                    <li><?= esc($article['title']) ?> - <?= esc($article['category']) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No articles available.</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
