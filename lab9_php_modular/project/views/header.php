<?php
$currentRoute = $route ?? 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Web Modular</title>
    <link rel="stylesheet" href="<?= baseUrl('assets/css/style.css'); ?>">
</head>
<body>
<div class="container">
    <nav class="navbar">
        <a href="<?= baseUrl('home'); ?>" class="<?= setActive(['', 'home'], $currentRoute); ?>">Home</a>
        <a href="<?= baseUrl('about'); ?>" class="<?= setActive('about', $currentRoute); ?>">About</a>
        <a href="<?= baseUrl('kontak'); ?>" class="<?= setActive('kontak', $currentRoute); ?>">Kontak</a>

        <?php if (!empty($_SESSION['is_login'])): ?>
            <a href="<?= baseUrl('dashboard'); ?>" class="<?= setActive('dashboard', $currentRoute); ?>">Dashboard</a>
            <a href="<?= baseUrl('user/list'); ?>" class="<?= setActive(['user/list', 'user/add', 'user/edit'], $currentRoute); ?>">Data User</a>
            <a href="<?= baseUrl('auth/logout'); ?>" class="nav-right">Logout (<?= htmlspecialchars($_SESSION['username']); ?>)</a>
        <?php else: ?>
            <a href="<?= baseUrl('auth/login'); ?>" class="nav-right <?= setActive('auth/login', $currentRoute); ?>">Login</a>
        <?php endif; ?>
    </nav>

    <!-- Area pesan sukses / gagal operasi CRUD & autentikasi -->
    <?php showFlash(); ?>