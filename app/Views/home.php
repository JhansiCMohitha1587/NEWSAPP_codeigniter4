<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DAILYNEWS</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
<header>
    <h1>DAILYNEWS</h1>
    <p>Your Daily News, Your Daily Update</p>
</header>

<nav>
    <a href="<?= base_url('/') ?>">Home</a>
    <?php $categories = array_unique(array_column($articles, 'category')); ?>
    <?php foreach ($categories as $category): ?>
        <a href="<?= base_url('category/' . rawurlencode($category)) ?>"><?= esc($category) ?></a>
    <?php endforeach; ?>
    <a href="<?= base_url('search') ?>">Search</a>

    <?php if (session()->get('logged_in')): ?>
        Welcome, <?= esc(session()->get('name')) ?>
        <?php if (session()->get('role') === 'admin'): ?>
            <a href="<?= base_url('admin/dashboard') ?>">Admin Dashboard</a>
        <?php endif; ?>
        <a href="<?= base_url('logout') ?>">Logout</a>
    <?php else: ?>
        <a href="<?= base_url('login') ?>">Login</a>
    <?php endif; ?>
</nav>

<div class="container articles">
    <?php if (!empty($articles)): ?>
        <?php foreach ($articles as $article): ?>
            <a class="article" href="<?= base_url('article/' . $article['id']) ?>">
                <p class="category"><?= esc($article['category']) ?></p>
                <h2><?= esc($article['title']) ?></h2>
                <p><?= esc(substr(strip_tags($article['content']), 0, 120)) ?>...</p>
            </a>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No articles available.</p>
    <?php endif; ?>
</div>
</body>
</html>
