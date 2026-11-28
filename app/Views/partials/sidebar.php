<?php

/**
 * Barra lateral (sidebar) do painel administrativo.
 */

use LibraryManager\Core\Session;

$currentPath = '/' . trim((string) (parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'), '/');
$userRole = (string) Session::get('user_role', '');

/** @var list<array{0: string, 1: list<array{0: string, 1: string, 2: string, 3?: string}>}> $groups */
$groups = [
    ['Principal', [
        ['/', 'bi-speedometer2', 'Dashboard'],
    ]],
    ['Acervo', [
        ['/livros', 'bi-journal-bookmark-fill', 'Livros'],
        ['/autores', 'bi-person-pen-fill', 'Autores'],
        ['/categorias', 'bi-tags-fill', 'Categorias'],
        ['/editoras', 'bi-building-fill', 'Editoras'],
        ['/exemplares', 'bi-collection-fill', 'Exemplares'],
    ]],
    ['Pessoas', [
        ['/leitores', 'bi-person-badge-fill', 'Leitores'],
        ['/emprestimos', 'bi-arrow-left-right-fill', 'Empréstimos'],
        ['/devolucoes', 'bi-arrow-return-left-fill', 'Devoluções'],
    ]],
    ['Administração', [
        ['/admin/users', 'bi-people-fill', 'Usuários', 'admin'],
        ['/admin/roles', 'bi-shield-fill', 'Perfis de acesso', 'admin'],
        ['/relatorios', 'bi-graph-up-arrow', 'Relatórios'],
    ]],
];

$isActive = static function (string $href) use ($currentPath): bool {
    if ($href === '/') {
        return $currentPath === '/';
    }

    return $currentPath === $href || str_starts_with($currentPath, $href . '/');
};
?>
<aside class="sidebar offcanvas-lg offcanvas-start" id="appSidebar" tabindex="-1" aria-label="Menu principal">
    <div class="sidebar-brand">
        <span class="brand-icon"><i class="bi bi-book-half"></i></span>
        <span class="brand-name">Library<span class="brand-accent">Manager</span></span>
    </div>

    <nav class="sidebar-nav">
        <?php foreach ($groups as [$heading, $items]): ?>
            <?php
            $visibleItems = array_filter(
                $items,
                static fn (array $item): bool => !isset($item[3]) || $item[3] === $userRole
            );

            if ($visibleItems === []) {
                continue;
            }
            ?>
            <p class="sidebar-heading"><?= e($heading) ?></p>

            <?php foreach ($visibleItems as [$href, $icon, $label]): ?>
                <a
                    class="nav-item <?= $isActive($href) ? 'active' : '' ?>"
                    href="<?= e($href) ?>"
                >
                    <i class="bi <?= e($icon) ?>"></i>
                    <span><?= e($label) ?></span>
                </a>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </nav>

    <div class="sidebar-footer">
        <span class="status-dot"></span>
        <span>Sistema ativo</span>
    </div>
</aside>
