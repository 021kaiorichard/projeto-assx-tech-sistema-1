<?php

/**
 * Lista de emprestimos.
 *
 * @var list<array<string, mixed>> $loans
 * @var string $search
 * @var string $statusFilter
 */
$labels = [
    'active' => ['Ativo', 'badge-warning'],
    'returned' => ['Devolvido', 'badge-success'],
];
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title">Empréstimos</h1>
        <p class="page-subtitle">Controle de exemplares emprestados aos leitores.</p>
    </div>
    <a href="/emprestimos/create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Novo empréstimo
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <span class="stat-icon" style="background-color: rgba(255,193,7,.12); color: var(--accent);">
                <i class="bi bi-arrow-left-right"></i>
            </span>
            <div class="stat-info">
                <span class="stat-label">Empréstimos ativos</span>
                <span class="stat-value"><?= count(array_filter($loans, fn ($l) => (string) $l['status'] === 'active')) ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <span class="stat-icon" style="background-color: rgba(40,167,69,.12); color: var(--accent);">
                <i class="bi bi-check-circle"></i>
            </span>
            <div class="stat-info">
                <span class="stat-label">Devolvidos</span>
                <span class="stat-value"><?= count(array_filter($loans, fn ($l) => (string) $l['status'] === 'returned')) ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <span class="stat-icon" style="background-color: rgba(220,53,69,.12); color: var(--accent);">
                <i class="bi bi-clock"></i>
            </span>
            <div class="stat-info">
                <span class="stat-label">Atrasados</span>
                <span class="stat-value"><?= count(array_filter($loans, fn ($l) => (string) $l['status'] === 'active' && strtotime((string) $l['due_date']) < time())) ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <span class="stat-icon" style="background-color: rgba(108,117,125,.12); color: var(--accent);">
                <i class="bi bi-book"></i>
            </span>
            <div class="stat-info">
                <span class="stat-label">Total de empréstimos</span>
                <span class="stat-value"><?= count($loans) ?></span>
            </div>
        </div>
    </div>
</div>

<div class="panel">
    <div class="panel-header">
        <div>
            <h5 class="panel-title">Todos os empréstimos</h5>
            <p class="panel-subtitle"><?= count($loans) ?> registro(s)</p>
        </div>

        <form method="get" action="/emprestimos" class="d-flex gap-2" role="search">
            <input type="search" class="form-control form-control-sm" name="q"
                   placeholder="Buscar por leitor, livro ou código..." value="<?= e($search) ?>"
                   aria-label="Buscar empréstimos" style="min-width: 240px;">

            <select class="form-select form-select-sm" name="status" aria-label="Filtrar por status"
                    style="min-width: 130px;" onchange="this.form.submit()">
                <option value="">Todos</option>
                <?php foreach ($labels as $statusKey => [$label]): ?>
                    <option value="<?= e($statusKey) ?>" <?= $statusFilter === $statusKey ? 'selected' : '' ?>>
                        <?= e($label) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Leitor</th>
                    <th>Livro / Exemplar</th>
                    <th>Empréstimo</th>
                    <th>Vencimento</th>
                    <th>Status</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($loans === []): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Nenhum empréstimo encontrado.</td></tr>
                <?php endif; ?>

                <?php foreach ($loans as $loan): ?>
                    <?php [$label, $badge] = $labels[(string) $loan['status']] ?? ['—', '']; ?>
                    <?php
                    $isOverdue = (string) $loan['status'] === 'active' && strtotime((string) $loan['due_date']) < time();
                    $dueLabel = e(date('d/m/Y', strtotime((string) $loan['due_date'])));
                    if ($isOverdue) {
                        $dueLabel = '<span style="color: var(--red); font-weight: 600;">' . $dueLabel . ' <i class="bi bi-clock"></i></span>';
                    }
                    ?>
                    <tr>
                        <td>
                            <strong><?= e($loan['reader_name']) ?></strong>
                        </td>
                        <td>
                            <div><?= e($loan['book_title']) ?></div>
                            <div class="text-muted" style="font-size: 0.78rem;"><?= e($loan['inventory_code']) ?></div>
                        </td>
                        <td class="text-muted">
                            <?= e(date('d/m/Y', strtotime((string) $loan['loaned_at']))) ?>
                        </td>
                        <td>
                            <?= $dueLabel ?>
                        </td>
                        <td>
                            <span class="badge-status <?= e($badge) ?>">
                                <?php if ($isOverdue): ?><i class="bi bi-exclamation-triangle me-1"></i><?php endif; ?>
                                <?= e($label) ?>
                            </span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                <a href="/emprestimos/<?= (int) $loan['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Ver detalhes">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if ((string) $loan['status'] === 'active'): ?>
                                    <a href="/devolucoes/<?= (int) $loan['id'] ?>/registrar" class="btn btn-sm btn-primary" title="Registrar devolução">
                                        <i class="bi bi-arrow-return-left"></i>
                                    </a>
                                <?php endif; ?>
                                <form method="post" action="/emprestimos/<?= (int) $loan['id'] ?>/delete"
                                      onsubmit="return confirm('Excluir este empréstimo?');"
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
