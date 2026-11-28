<?php

/**
 * Layout "guest" — paginas publicas (login), sem sidebar.
 *
 * @var string $content
 * @var string $pageTitle
 */
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($pageTitle ?? 'Entrar') ?> · LibraryManager</title>
    <script>
        try {
            var savedTheme = localStorage.getItem('lm-theme');
            if (savedTheme === 'dark' || savedTheme === 'light') {
                document.documentElement.setAttribute('data-theme', savedTheme);
            }
        } catch (error) {}
    </script>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/css/app.css" rel="stylesheet">
</head>
<body class="guest-body">
<div class="guest-wrap">
    <div class="guest-card">
        <div class="guest-brand">
            <span class="brand-icon"><i class="bi bi-book-half"></i></span>
            <span class="brand-name">Library<span class="brand-accent">Manager</span></span>
        </div>

        <?= $content ?>
    </div>

    <p class="guest-foot">Biblioteca · Sistema de gerenciamento</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
