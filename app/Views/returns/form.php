<?php

/**
 * Formulario de registro de devolucao.
 *
 * @var array<string, mixed> $loan
 * @var array<string, string> $errors
 */

$errors = $errors ?? [];
$today = date('Y-m-d');
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title">Registrar devolução</h1>
        <p class="page-subtitle">Empréstimo #<?= (int) $loan['id'] ?> — <?= e($loan['reader_name']) ?></p>
    </div>
    <a href="/emprestimos/<?= (int) $loan['id'] ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Voltar ao empréstimo
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h5 class="panel-title">Dados da devolução</h5>
                    <p class="panel-subtitle">Campos com * são obrigatórios</p>
                </div>
            </div>
            <div class="panel-body">
                <form method="post" action="/devolucoes/<?= (int) $loan['id'] ?>/registrar" novalidate>
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Livro</label>
                            <p class="mb-0 text-muted"><?= e($loan['book_title']) ?></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Exemplar</label>
                            <p class="mb-0 text-muted"><code><?= e($loan['inventory_code']) ?></code></p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Data de vencimento</label>
                            <p class="mb-0 text-muted"><?= e(date('d/m/Y', strtotime((string) $loan['due_date']))) ?></p>
                        </div>
                        <div class="col-md-6">
                            <label for="returned_at" class="form-label">Data da devolução *</label>
                            <input type="date"
                                   class="form-control <?= isset($errors['returned_at']) ? 'is-invalid' : '' ?>"
                                   id="returned_at" name="returned_at" required
                                   value="<?= e(old('returned_at', $today)) ?>">
                            <?php if (isset($errors['returned_at'])): ?>
                                <div class="invalid-feedback"><?= e($errors['returned_at']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label for="copy_condition" class="form-label">Estado do exemplar *</label>
                            <select class="form-select" id="copy_condition" name="copy_condition">
                                <option value="good" <?= old('copy_condition', 'good') === 'good' ? 'selected' : '' ?>>Bom</option>
                                <option value="fair" <?= old('copy_condition') === 'fair' ? 'selected' : '' ?>>Regular</option>
                                <option value="damaged" <?= old('copy_condition') === 'damaged' ? 'selected' : '' ?>>Danhado</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="observations" class="form-label">Observações</label>
                            <textarea class="form-control" id="observations" name="observations" rows="3"
                                      placeholder="Observações sobre o estado do exemplar..."><?= e(old('observations')) ?></textarea>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Confirmar devolução
                        </button>
                        <a href="/emprestimos/<?= (int) $loan['id'] ?>" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
