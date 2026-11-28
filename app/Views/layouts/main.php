<?php

/**
 * Layout principal do LibraryManager.
 *
 * @var string $content HTML ja renderizado da pagina
 * @var string $pageTitle titulo da pagina
 */

use LibraryManager\Core\View;
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($pageTitle ?? 'Dashboard') ?> · LibraryManager</title>
    <script>
        // Aplica o tema salvo antes da renderizacao (evita "flash" de tema).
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
<body>
<div class="app-shell">
    <?php require BASE_PATH . '/app/Views/partials/sidebar.php'; ?>

    <div class="app-main">
        <?php require BASE_PATH . '/app/Views/partials/topbar.php'; ?>

        <main class="app-content">
            <?= $content ?>
        </main>

        <footer class="app-footer">
            <span>LibraryManager &copy; <?= date('Y') ?></span>
            <span class="footer-sep">·</span>
            <span>Sistema de gerenciamento de bibliotecas</span>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/app.js"></script>
</body>
</html>
