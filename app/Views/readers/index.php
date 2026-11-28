<?php

/**
 * Lista de leitores.
 *
 * @var list<array<string, mixed>> $readers
 * @var string $search
 * @var string $statusFilter
 */
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title">Leitores</h1>
        <p class="page-subtitle">Pessoas cadastradas que podem fazer empréstimos.</p>
    </div>
    <a href="/leitores/create" class="btn btn-primary">
        <i class="bi bi-person-plus-fill me-1"></i> Novo leitor
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h5 class="panel-title">Todos os leitores</h5>
            <p class="panel-subtitle"><?= count($readers) ?> registro(s)</p>
        </div>

        <form method="get" action="/leitores" class="d-flex gap-2" role="search">
            <input type="search" class="form-control form-control-sm" name="q"
                   placeholder="Buscar por nome, e-mail ou documento..." value="<?= e($search) ?>"
                   aria-label="Buscar leitores" style="min-width: 240px;">

            <select class="form-select form-select-sm" name="status" aria-label="Filtrar por status"
                    style="min-width: 130px;" onchange="this.form.submit()">
                <option value="">Todos</option>
                <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Ativos</option>
                <option value="inactive" <?= $statusFilter === 'inactive' ? 'selected' : '' ?>>Inativos</option>
            </select>

            <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Leitor</th>
                    <th>Contato</th>
                    <th>Status</th>
                    <th>Empréstimos</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($readers === []): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Nenhum leitor encontrado.</td></tr>
                <?php endif; ?>

                <?php foreach ($readers as $reader): ?>
                    <?php
                    $isActive = (string) $reader['status'] === 'active';
                    $initial = mb_strtoupper(mb_substr((string) $reader['name'], 0, 1));
                    ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="user-avatar"><?= e($initial) ?></span>
                                <div>
                                    <strong><?= e($reader['name']) ?></strong>
                                    <?php if (!empty($reader['document'])): ?>
                                        <div class="text-muted" style="font-size: 0.78rem;">
                                            Doc: <code style="font-size: 0.72rem;"><?= e($reader['document']) ?></code>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-size: 0.85rem;"><?= e($reader['email'] ?? '—') ?></div>
                            <div class="text-muted" style="font-size: 0.78rem;"><?= e($reader['phone'] ?? '') ?></div>
                        </td>
                        <td>
                            <?php if ($isActive): ?>
                                <span class="badge-status badge-success">Ativo</span>
                            <?php else: ?>
                                <span class="badge-status" style="color: var(--red); background-color: rgba(220,38,38,.12);">Inativo</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge-status"><?= (int) $reader['loans_count'] ?> total</span>
                            <?php if ((int) $reader['active_loans'] > 0): ?>
                                <span class="badge-status badge-warning"><?= (int) $reader['active_loans'] ?> ativo(s)</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                <a href="/leitores/<?= (int) $reader['id'] ?>/edit" class="btn btn-sm btn-outline-secondary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="post" action="/leitores/<?= (int) $reader['id'] ?>/delete"
                                      onsubmit="return confirm('Excluir o leitor &quot;<?= e($reader['name']) ?>&quot;?');"
                                      class="d-inline">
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
