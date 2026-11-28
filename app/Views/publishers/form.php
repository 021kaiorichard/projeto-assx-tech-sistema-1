<?php

/**
 * Formulario de editora.
 *
 * @var array<string, mixed>|null $publisher
 * @var array<string, string> $errors
 */

$isEdit = $publisher !== null;
$action = $isEdit ? '/editoras/' . (int) $publisher['id'] : '/editoras';
$errors = $errors ?? [];
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title"><?= $isEdit ? 'Editar editora' : 'Nova editora' ?></h1>
        <p class="page-subtitle">Dados da editora das obras.</p>
    </div>
    <a href="/editoras" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Voltar
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h5 class="panel-title">Dados da editora</h5>
                    <p class="panel-subtitle">Campos com * são obrigatórios</p>
                </div>
            </div>
            <div class="panel-body">
                <form method="post" action="<?= e($action) ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nome *</label>
                        <input type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                               id="name" name="name" maxlength="150" required
                               placeholder="ex: Editora Atlas"
                               value="<?= e($isEdit ? $publisher['name'] : old('name')) ?>">
                        <?php if (isset($errors['name'])): ?>
                            <div class="invalid-feedback"><?= e($errors['name']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="website" class="form-label">Site</label>
                        <input type="url" class="form-control <?= isset($errors['website']) ? 'is-invalid' : '' ?>"
                               id="website" name="website" maxlength="255"
                               placeholder="https://www.editora.com.br"
                               value="<?= e($isEdit ? ($publisher['website'] ?? '') : old('website')) ?>">
                        <?php if (isset($errors['website'])): ?>
                            <div class="invalid-feedback"><?= e($errors['website']) ?></div>
                        <?php endif; ?>
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>
                            <?= $isEdit ? 'Salvar alterações' : 'Criar editora' ?>
                        </button>
                        <a href="/editoras" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
