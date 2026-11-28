<?php

/**
 * Lista de exemplares.
 *
 * @var list<array<string, mixed>> $copies
 * @var string $search
 * @var string $statusFilter
 * @var array<string, int> $statusCounts
 */

$labels = [
    'available' => ['Disponível', 'badge-success'],
    'loaned' => ['Emprestado', 'badge-warning'],
    'lost' => ['Perdido', 'badge-danger'],
    'retired' => ['Baixado', ''],
];
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title">Exemplares</h1>
        <p class="page-subtitle">Unidades físicas dos livros disponíveis no acervo.</p>
    </div>
    <a href="/exemplares/create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Novo exemplar
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="row g-3 mb-4">
    <?php foreach ($labels as $statusKey => [$label, $badge]): ?>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <span class="stat-icon" style="background-color: rgba(57,120,213,.12); color: var(--accent);">
                    <i class="bi bi-collection"></i>
                </span>
                <div class="stat-info">
                    <span class="stat-label"><?= e($label) ?></span>
                    <span class="stat-value"><?= (int) ($statusCounts[$statusKey] ?? 0) ?></span>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h5 class="panel-title">Todos os exemplares</h5>
            <p class="panel-subtitle"><?= count($copies) ?> registro(s)</p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <form method="get" action="/exemplares" class="d-flex gap-2" role="search">
                <input type="search" class="form-control form-control-sm" name="q"
                       placeholder="Buscar por código ou título..." value="<?= e($search) ?>"
                       aria-label="Buscar exemplares" style="min-width: 220px;">

                <select class="form-select form-select-sm" name="status" aria-label="Filtrar por status"
                        style="min-width: 150px;" onchange="this.form.submit()">
                    <option value="">Todos os status</option>
                    <?php foreach ($labels as $statusKey => [$label]): ?>
                        <option value="<?= e($statusKey) ?>" <?= $statusFilter === $statusKey ? 'selected' : '' ?>>
                            <?= e($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Livro</th>
                    <th>Status</th>
                    <th>Aquisição</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($copies === []): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Nenhum exemplar encontrado.</td></tr>
                <?php endif; ?>

                <?php foreach ($copies as $copy): ?>
                    <?php [$label, $badge] = $labels[(string) $copy['status']] ?? ['—', '']; ?>
                    <tr>
                        <td>
                            <code style="font-size: 0.82rem;"><?= e($copy['inventory_code']) ?></code>
                        </td>
                        <td>
                            <strong><?= e($copy['book_title']) ?></strong>
                        </td>
                        <td>
                            <span class="badge-status <?= e($badge) ?>">
                                <?php if ($copy['status'] === 'available'): ?><i class="bi bi-check-circle me-1"></i><?php endif; ?>
                                <?php if ($copy['status'] === 'loaned'): ?><i class="bi bi-arrow-left-right me-1"></i><?php endif; ?>
                                <?= e($label) ?>
                            </span>
                        </td>
                        <td class="text-muted">
                            <?= $copy['acquired_at'] !== null
                                ? e(date('d/m/Y', strtotime((string) $copy['acquired_at'])))
                                : '—' ?>
                        </td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                <a href="/exemplares/<?= (int) $copy['id'] ?>/edit" class="btn btn-sm btn-outline-secondary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="post" action="/exemplares/<?= (int) $copy['id'] ?>/delete"
                                      onsubmit="return confirm('Excluir o exemplar &quot;<?= e($copy['inventory_code']) ?>&quot;?');"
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
