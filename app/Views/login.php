<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | DAILYNEWS</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
<header><h1>DAILYNEWS</h1><p>Your Daily News, Your Daily Update</p></header>
    <h2>Login</h2>
    <?php if ($error = session()->getFlashdata('error')): ?>
        <p class="error"><?= esc($error) ?></p>
    <?php endif; ?>
    <?php if ($success = session()->getFlashdata('success')): ?>
        <p class="success"><?= esc($success) ?></p>
    <?php endif; ?>
    <form action="<?= base_url('login') ?>" method="post">
        <?= csrf_field() ?>
       <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="<?= base_url('signup') ?>">Signup</a></p>
    <a href="<?= base_url('/') ?>">Back to Home</a>
</body>
</html>
