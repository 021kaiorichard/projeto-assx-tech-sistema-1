<?php

/**
 * Formulario de novo emprestimo.
 *
 * @var list<array<string, mixed>> $readers
 * @var list<array<string, mixed>> $copies
 * @var array<string, string> $errors
 */

$errors = $errors ?? [];
$today = date('Y-m-d');
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title">Novo empréstimo</h1>
        <p class="page-subtitle">Registre a saída de um exemplar para um leitor.</p>
    </div>
    <a href="/emprestimos" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Voltar
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h5 class="panel-title">Dados do empréstimo</h5>
                    <p class="panel-subtitle">Campos com * são obrigatórios</p>
                </div>
            </div>
            <div class="panel-body">
                <form method="post" action="/emprestimos" novalidate>
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="reader_id" class="form-label">Leitor *</label>
                            <select class="form-select <?= isset($errors['reader_id']) ? 'is-invalid' : '' ?>"
                                    id="reader_id" name="reader_id" required>
                                <option value="">Selecione o leitor...</option>
                                <?php if ($readers === []): ?>
                                    <option disabled>Nenhum leitor ativo cadastrado</option>
                                <?php else: ?>
                                    <?php foreach ($readers as $reader): ?>
                                        <option value="<?= (int) $reader['id'] ?>">
                                            <?= e($reader['name']) ?>
                                            <?php if (!empty($reader['document'])): ?> (<?= e($reader['document']) ?>)<?php endif; ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <?php if (isset($errors['reader_id'])): ?>
                                <div class="invalid-feedback"><?= e($errors['reader_id']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label for="copy_id" class="form-label">Exemplar *</label>
                            <select class="form-select <?= isset($errors['copy_id']) ? 'is-invalid' : '' ?>"
                                    id="copy_id" name="copy_id" required>
                                <option value="">Selecione o exemplar...</option>
                                <?php if ($copies === []): ?>
                                    <option disabled>Nenhum exemplar disponível</option>
                                <?php else: ?>
                                    <?php foreach ($copies as $copy): ?>
                                        <option value="<?= (int) $copy['id'] ?>">
                                            <?= e($copy['inventory_code']) ?> — <?= e($copy['book_title']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                            <?php if (isset($errors['copy_id'])): ?>
                                <div class="invalid-feedback"><?= e($errors['copy_id']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label for="loaned_at" class="form-label">Data do empréstimo *</label>
                            <input type="date"
                                   class="form-control <?= isset($errors['loaned_at']) ? 'is-invalid' : '' ?>"
                                   id="loaned_at" name="loaned_at" max="<?= e($today) ?>" required
                                   value="<?= e(old('loaned_at', $today)) ?>">
                            <?php if (isset($errors['loaned_at'])): ?>
                                <div class="invalid-feedback"><?= e($errors['loaned_at']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <label for="due_date" class="form-label">Data de vencimento *</label>
                            <input type="date"
                                   class="form-control <?= isset($errors['due_date']) ? 'is-invalid' : '' ?>"
                                   id="due_date" name="due_date" required
                                   value="<?= e(old('due_date', date('Y-m-d', strtotime('+7 days')))) ?>">
                            <?php if (isset($errors['due_date'])): ?>
                                <div class="invalid-feedback"><?= e($errors['due_date']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-12">
                            <label for="notes" class="form-label">Observações</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"
                                      placeholder="Observações sobre este empréstimo..."><?= e(old('notes')) ?></textarea>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i> Registrar empréstimo
                        </button>
                        <a href="/emprestimos" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-header">
                <h5 class="panel-title"><i class="bi bi-info-circle me-1 text-accent"></i> Regras de negócio</h5>
            </div>
            <div class="panel-body">
                <ul class="list-unstyled mb-0 d-flex flex-column gap-2" style="font-size: 0.87rem;">
                    <li><i class="bi bi-check2 text-success me-1"></i> Só leitores ativos podem pegar empréstimos.</li>
                    <li><i class="bi bi-check2 text-success me-1"></i> Só exemplares "Disponível" podem ser emprestados.</li>
                    <li><i class="bi bi-check2 text-success me-1"></i> Um leitor só pode ter um empréstimo ativo por vez.</li>
                    <li><i class="bi bi-shield-lock text-accent me-1"></i> O vencimento não pode ser anterior à data do empréstimo.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
