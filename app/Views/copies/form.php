<?php

/**
 * Formulario de exemplar.
 *
 * @var array<string, mixed>|null $copy
 * @var list<array<string, mixed>> $books
 * @var array<string, string> $errors
 */

$isEdit = $copy !== null;
$action = $isEdit ? '/exemplares/' . (int) $copy['id'] : '/exemplares';
$errors = $errors ?? [];

$statusOptions = [
    'available' => 'Disponível',
    'loaned' => 'Emprestado',
    'lost' => 'Perdido',
    'retired' => 'Baixado',
];
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title"><?= $isEdit ? 'Editar exemplar' : 'Novo exemplar' ?></h1>
        <p class="page-subtitle">Dados da unidade física no acervo.</p>
    </div>
    <a href="/exemplares" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Voltar
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h5 class="panel-title">Dados do exemplar</h5>
                    <p class="panel-subtitle">Campos com * são obrigatórios</p>
                </div>
            </div>
            <div class="panel-body">
                <form method="post" action="<?= e($action) ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="book_id" class="form-label">Livro *</label>
                            <select class="form-select <?= isset($errors['book_id']) ? 'is-invalid' : '' ?>"
                                    id="book_id" name="book_id" required>
                                <option value="">Selecione...</option>
                                <?php foreach ($books as $book): ?>
                                    <?php
                                    $selected = $isEdit
                                        ? (int) $copy['book_id'] === (int) $book['id']
                                        : (string) old('book_id') === (string) $book['id'];
                                    ?>
                                    <option value="<?= (int) $book['id'] ?>" <?= $selected ? 'selected' : '' ?>>
                                        <?= e($book['title']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (isset($errors['book_id'])): ?>
                                <div class="invalid-feedback"><?= e($errors['book_id']) ?></div>
                            <?php elseif ($books === []): ?>
                                <div class="form-text">Nenhum livro cadastrado. <a href="/livros/create">Cadastrar livro</a>.</div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-4">
                            <label for="inventory_code" class="form-label">Código de inventário *</label>
                            <input type="text"
                                   class="form-control <?= isset($errors['inventory_code']) ? 'is-invalid' : '' ?>"
                                   id="inventory_code" name="inventory_code" maxlength="50" required
                                   placeholder="ex: EXC-0001"
                                   value="<?= e($isEdit ? $copy['inventory_code'] : old('inventory_code')) ?>">
                            <?php if (isset($errors['inventory_code'])): ?>
                                <div class="invalid-feedback"><?= e($errors['inventory_code']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label">Status</label>
                            <select class="form-select" id="status" name="status">
                                <?php foreach ($statusOptions as $value => $label): ?>
                                    <?php
                                    $selected = $isEdit
                                        ? (string) $copy['status'] === $value
                                        : (string) old('status', 'available') === $value;
                                    ?>
                                    <option value="<?= e($value) ?>" <?= $selected ? 'selected' : '' ?>>
                                        <?= e($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-text">O status "Emprestado" é gerido pelos empréstimos.</div>
                        </div>

                        <div class="col-md-4">
                            <label for="acquired_at" class="form-label">Data de aquisição</label>
                            <input type="date"
                                   class="form-control <?= isset($errors['acquired_at']) ? 'is-invalid' : '' ?>"
                                   id="acquired_at" name="acquired_at"
                                   max="<?= e(date('Y-m-d')) ?>"
                                   value="<?= e($isEdit ? ($copy['acquired_at'] ?? '') : old('acquired_at')) ?>">
                            <?php if (isset($errors['acquired_at'])): ?>
                                <div class="invalid-feedback"><?= e($errors['acquired_at']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-12">
                            <label for="notes" class="form-label">Observações</label>
                            <textarea class="form-control <?= isset($errors['notes']) ? 'is-invalid' : '' ?>"
                                      id="notes" name="notes" rows="3" maxlength="255"
                                      placeholder="Estado físico, marcações, etc."><?= e($isEdit ? ($copy['notes'] ?? '') : old('notes')) ?></textarea>
                            <?php if (isset($errors['notes'])): ?>
                                <div class="invalid-feedback"><?= e($errors['notes']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>
                            <?= $isEdit ? 'Salvar alterações' : 'Cadastrar exemplar' ?>
                        </button>
                        <a href="/exemplares" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-header">
                <h5 class="panel-title"><i class="bi bi-info-circle me-1 text-accent"></i> Observações</h5>
            </div>
            <div class="panel-body">
                <ul class="list-unstyled mb-0 d-flex flex-column gap-2" style="font-size: 0.87rem;">
                    <li><i class="bi bi-check2 text-success me-1"></i> O código de inventário é único no sistema.</li>
                    <li><i class="bi bi-check2 text-success me-1"></i> Cada exemplar pertence a um livro do acervo.</li>
                    <li><i class="bi bi-arrow-left-right text-accent me-1"></i> O status muda automaticamente no empréstimo/devolução.</li>
                    <li><i class="bi bi-shield-lock text-accent me-1"></i> Exemplares com empréstimo ativo não são excluídos.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
