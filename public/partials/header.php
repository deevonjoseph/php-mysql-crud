<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/helpers.php';
require_once __DIR__ . '/../../src/Student.php';

// Start the session before a single byte is written, so CSRF tokens and flash
// messages persist across requests (starting it after output fails).
session_start_once();

$config    = app_config();
$pageTitle = $pageTitle ?? 'Students';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?> &middot; <?= h($config['app']['name']) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="index.php">
            <span class="brand-mark">SR</span>
            <?= h($config['app']['name']) ?>
        </a>
        <nav class="site-nav">
            <a href="index.php">Students</a>
            <a class="btn btn-primary btn-sm" href="create.php">+ New Student</a>
        </nav>
    </div>
</header>
<main class="container">
    <?php foreach (take_flashes() as $flash): ?>
        <div class="alert alert-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
    <?php endforeach; ?>
