<?php

/**
 * Formulario de autor.
 *
 * @var array<string, mixed>|null $author
 * @var array<string, string> $errors
 */

$isEdit = $author !== null;
$action = $isEdit ? '/autores/' . (int) $author['id'] : '/autores';
$errors = $errors ?? [];
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title"><?= $isEdit ? 'Editar autor' : 'Novo autor' ?></h1>
        <p class="page-subtitle">Dados do autor e sua biografia.</p>
    </div>
    <a href="/autores" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Voltar
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h5 class="panel-title">Dados do autor</h5>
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
                               value="<?= e($isEdit ? $author['name'] : old('name')) ?>">
                        <?php if (isset($errors['name'])): ?>
                            <div class="invalid-feedback"><?= e($errors['name']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="biography" class="form-label">Biografia</label>
                        <textarea class="form-control <?= isset($errors['biography']) ? 'is-invalid' : '' ?>"
                                  id="biography" name="biography" rows="5"
                                  placeholder="Conte sobre a vida e a obra do autor..."><?= e($isEdit ? ($author['biography'] ?? '') : old('biography')) ?></textarea>
                        <?php if (isset($errors['biography'])): ?>
                            <div class="invalid-feedback"><?= e($errors['biography']) ?></div>
                        <?php endif; ?>
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>
                            <?= $isEdit ? 'Salvar alterações' : 'Criar autor' ?>
                        </button>
                        <a href="/autores" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
