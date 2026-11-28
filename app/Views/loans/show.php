<?php

/**
 * Detalhes de um emprestimo.
 *
 * @var array<string, mixed> $loan
 */
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title">Empréstimo #<?= (int) $loan['id'] ?></h1>
        <p class="page-subtitle">Detalhes e histórico deste empréstimo.</p>
    </div>
    <a href="/emprestimos" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Voltar
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<?php
$isActive = (string) $loan['status'] === 'active';
$isOverdue = $isActive && strtotime((string) $loan['due_date']) < time();
?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h5 class="panel-title">Dados do empréstimo</h5>
                    <p class="panel-subtitle">Leitor, exemplar e datas.</p>
                </div>
            </div>
            <div class="panel-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Leitor</label>
                        <p class="mb-0"><strong><?= e($loan['reader_name']) ?></strong></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Exemplar</label>
                        <p class="mb-0"><code><?= e($loan['inventory_code']) ?></code></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Livro</label>
                        <p class="mb-0"><?= e($loan['book_title']) ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Data do empréstimo</label>
                        <p class="mb-0"><?= e(date('d/m/Y H:i', strtotime((string) $loan['loaned_at']))) ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Vencimento</label>
                        <p class="mb-0">
                            <?php if ($isOverdue): ?>
                                <span style="color: var(--red); font-weight: 600;">
                                    <?= e(date('d/m/Y', strtotime((string) $loan['due_date']))) ?> — ATRASADO
                                </span>
                            <?php else: ?>
                                <?= e(date('d/m/Y', strtotime((string) $loan['due_date']))) ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <p class="mb-0">
                            <span class="badge-status <?= $isActive ? 'badge-warning' : 'badge-success' ?>">
                                <?= $isActive ? 'Ativo' : 'Devolvido' ?>
                            </span>
                        </p>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Observações</label>
                        <p class="mb-0 text-muted"><?= e($loan['notes'] ?? '—') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-header">
                <h5 class="panel-title"><i class="bi bi-arrow-return-left me-1 text-accent"></i> Ações</h5>
            </div>
            <div class="panel-body">
                <?php if ($isActive): ?>
                    <a href="/devolucoes/<?= (int) $loan['id'] ?>/registrar" class="btn btn-primary w-100 mb-3">
                        <i class="bi bi-arrow-return-left me-1"></i> Registrar devolução
                    </a>
                <?php else: ?>
                    <span class="badge-status badge-success w-100 mb-3">
                        <i class="bi bi-check-circle me-1"></i> Já devolvido
                    </span>
                <?php endif; ?>

                <form method="post" action="/emprestimos/<?= (int) $loan['id'] ?>/delete"
                      onsubmit="return confirm('Excluir este empréstimo?');"
                      class="d-inline w-100">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="bi bi-trash me-1"></i> Excluir empréstimo
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
