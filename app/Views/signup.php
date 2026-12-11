<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup | DAILYNEWS</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
<header><h1>DAILYNEWS</h1><p>Your Daily News, Your Daily Update</p></header>
<h2>Create Account</h2>
<?php foreach (session()->getFlashdata('errors') ?? [] as $error): ?>
    <p class="error"><?= esc($error) ?></p>
<?php endforeach; ?>
<form action="<?= base_url('signup') ?>" method="post">
    <?= csrf_field() ?>
    <label for="name">Username</label>
    <input id="name" type="text" name="name" value="<?= esc(old('name')) ?>" required>
    <label for="email">Email</label>
    <input id="email" type="email" name="email" value="<?= esc(old('email')) ?>" required>
    <label for="password">Password</label>
    <input id="password" type="password" name="password" required>
    <button type="submit">Signup</button>
</form>
<p>Already have an account? <a href="<?= base_url('login') ?>">Login</a></p>
</body>
</html>
