<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($pageTitle) ?> | DAILYNEWS</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
<header><h1>DAILYNEWS - <?= esc($pageTitle) ?></h1></header>
<div class="container panel" style="max-width:700px;">
    <p><a href="<?= base_url('admin/articles') ?>">Back to Articles</a></p>
    <?php if ($error = session()->getFlashdata('error')): ?>
        <p class="error"><?= esc($error) ?></p>
    <?php endif; ?>
    <?php $errors = session()->getFlashdata('errors') ?? []; ?>
    <?php foreach ($errors as $error): ?>
        <p class="error"><?= esc($error) ?></p>
    <?php endforeach; ?>

    <form action="<?= esc($formAction) ?>" method="post">
        <?= csrf_field() ?>
        <label>Article Title</label>
        <input type="text" name="title" value="<?= esc(old('title', $article['title'] ?? '')) ?>" required>

        <label>Category</label>
        <input type="text" name="category" value="<?= esc(old('category', $article['category'] ?? '')) ?>" required>

        <label>Article Content</label>
        <textarea name="content" required><?= esc(old('content', $article['content'] ?? '')) ?></textarea>

        <button type="submit"><?= $article ? 'Update Article' : 'Publish Article' ?></button>
    </form>
</div>
</body>
</html>
