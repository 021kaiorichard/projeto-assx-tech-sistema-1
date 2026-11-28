<?php

/**
 * Lista de usuarios do sistema.
 *
 * @var list<array<string, mixed>> $users
 * @var string $search
 */

use LibraryManager\Core\Session;
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title">Usuários</h1>
        <p class="page-subtitle">Contas de acesso ao sistema e seus perfis de permissão.</p>
    </div>
    <a href="/admin/users/create" class="btn btn-primary">
        <i class="bi bi-person-plus-fill me-1"></i> Novo usuário
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h5 class="panel-title">Todos os usuários</h5>
            <p class="panel-subtitle"><?= count($users) ?> registro(s)</p>
        </div>

        <form method="get" action="/admin/users" class="d-flex gap-2" role="search">
            <input
                type="search"
                class="form-control form-control-sm"
                name="q"
                placeholder="Buscar por nome ou e-mail..."
                value="<?= e($search) ?>"
                aria-label="Buscar usuarios"
                style="min-width: 240px;"
            >
            <button type="submit" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-search"></i>
            </button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Usuário</th>
                    <th>Perfil</th>
                    <th>Status</th>
                    <th>Último acesso</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($users === []): ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Nenhum usuário encontrado.
                        </td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($users as $user): ?>
                    <?php
                    $isActive = (bool) $user['is_active'];
                    $initial = mb_strtoupper(mb_substr((string) $user['name'], 0, 1));
                    ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="user-avatar"><?= e($initial) ?></span>
                                <div>
                                    <strong><?= e($user['name']) ?></strong>
                                    <div class="text-muted" style="font-size: 0.8rem;"><?= e($user['email']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge-status <?= $user['role_name'] === 'admin' ? '' : 'badge-success' ?>">
                                <?= e(ucfirst((string) $user['role_name'])) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($isActive): ?>
                                <span class="badge-status badge-success">Ativo</span>
                            <?php else: ?>
                                <span class="badge-status" style="color: var(--red); background-color: rgba(220,38,38,.12);">Inativo</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted">
                            <?= $user['last_login_at'] !== null
                                ? e(date('d/m/Y H:i', strtotime((string) $user['last_login_at'])))
                                : 'Nunca acessou' ?>
                        </td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                <a href="/admin/users/<?= (int) $user['id'] ?>/edit" class="btn btn-sm btn-outline-secondary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form
                                    method="post"
                                    action="/admin/users/<?= (int) $user['id'] ?>/delete"
                                    onsubmit="return confirm('Excluir o usuário &quot;<?= e($user['name']) ?>&quot;?');"
                                    class="d-inline"
                                >
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
