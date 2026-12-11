<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Articles | DAILYNEWS</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
<header><h1>DAILYNEWS - Manage Articles</h1></header>
<div class="container panel">
    <p>Welcome, <?= esc(session()->get('name')) ?></p>
    <?php if ($message = session()->getFlashdata('success')): ?>
        <p class="success"><?= esc($message) ?></p>
    <?php endif; ?>
    <p>
        <a class="button" href="<?= base_url('admin/articles/new') ?>">Add Article</a>
        <a class="button" href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
        <a class="button" href="<?= base_url('logout') ?>">Logout</a>
    </p>
    <?php if (!empty($articles)): ?>
        <table>
            <tr><th>ID</th><th>Title</th><th>Category</th><th>Published</th><th>Actions</th></tr>
            <?php foreach ($articles as $article): ?>
                <tr>
                    <td><?= esc($article['id']) ?></td>
                    <td><?= esc($article['title']) ?></td>
                    <td><?= esc($article['category']) ?></td>
                    <td><?= esc($article['created_at']) ?></td>
                    <td>
                        <a href="<?= base_url('admin/articles/edit/' . $article['id']) ?>">Edit</a>
                        <form action="<?= base_url('admin/articles/delete/' . $article['id']) ?>" method="post">
                            <?= csrf_field() ?>
                            <button type="submit" onclick="return confirm('Delete this article?')">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No articles found.</p>
    <?php endif; ?>
</div>
</body>
</html>
