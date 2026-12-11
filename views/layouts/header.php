<?php // views/layouts/header.php ?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titol ?? 'Gestió de Tasques') ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/style.css">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">
    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="<?= BASE_PATH ?>/"><i class="bi bi-card-checklist"></i> Gestió de Tasques</a>
            <a class="nav-link text-light" href="<?= BASE_PATH ?>/tasques"><i class="bi bi-list-ul"></i> Tasques</a>
        </div>
    </nav>
    <main class="container flex-grow-1 py-4 fade-in"> <!-- es tanca a footer.php -->
        <?= FlashMessages::render() ?>
