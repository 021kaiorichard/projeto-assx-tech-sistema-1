<?php

/**
 * Lista de perfis de acesso (roles).
 *
 * @var list<array<string, mixed>> $roles
 */
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title">Perfis de acesso</h1>
        <p class="page-subtitle">Perfis que definem as permissões de cada usuário no sistema.</p>
    </div>
    <a href="/admin/roles/create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Novo perfil
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h5 class="panel-title">Perfis cadastrados</h5>
            <p class="panel-subtitle"><?= count($roles) ?> perfil(is)</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 180px;">Perfil</th>
                    <th>Descrição</th>
                    <th style="width: 140px;">Usuários</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($roles === []): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Nenhum perfil encontrado.</td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($roles as $role): ?>
                    <tr>
                        <td>
                            <span class="badge-status <?= $role['name'] === 'admin' ? '' : 'badge-success' ?>">
                                <i class="bi bi-shield-fill me-1"></i><?= e(ucfirst((string) $role['name'])) ?>
                            </span>
                        </td>
                        <td class="text-muted"><?= e($role['description'] ?? '—') ?></td>
                        <td>
                            <span class="badge-status"><?= (int) $role['users_count'] ?> usuário(s)</span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                <a href="/admin/roles/<?= (int) $role['id'] ?>/edit" class="btn btn-sm btn-outline-secondary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form
                                    method="post"
                                    action="/admin/roles/<?= (int) $role['id'] ?>/delete"
                                    onsubmit="return confirm('Excluir o perfil &quot;<?= e($role['name']) ?>&quot;?');"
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
