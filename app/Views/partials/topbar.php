<?php

/**
 * Barra superior (topbar) do painel administrativo.
 */

use LibraryManager\Core\Session;

$userName = (string) Session::get('user_name', 'Visitante');
$userRole = (string) Session::get('user_role', 'Sem autenticação');
$initial = mb_strtoupper(mb_substr($userName, 0, 1));
?>
<header class="topbar">
    <button
        class="btn btn-topbar-toggle d-lg-none"
        type="button"
        data-bs-toggle="offcanvas"
        data-bs-target="#appSidebar"
        aria-controls="appSidebar"
        aria-label="Abrir menu de navegacao"
    >
        <i class="bi bi-list"></i>
    </button>

    <div class="topbar-title"><?= e($pageTitle ?? 'Dashboard') ?></div>

    <div class="topbar-actions">
        <button class="btn btn-icon" id="themeToggle" type="button" aria-label="Alternar entre modo claro e escuro">
            <i class="bi bi-moon-stars"></i>
        </button>

        <div class="user-chip">
            <span class="user-avatar"><?= e($initial) ?></span>
            <span class="user-info d-none d-md-flex flex-column">
                <strong><?= e($userName) ?></strong>
                <small><?= e(ucfirst($userRole)) ?></small>
            </span>
        </div>

        <form method="post" action="/logout" class="mb-0">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-icon" title="Sair do sistema" aria-label="Sair do sistema">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </form>
    </div>
</header>
