<?php

/**
 * Formulario de categoria.
 *
 * @var array<string, mixed>|null $category
 * @var array<string, string> $errors
 */

$isEdit = $category !== null;
$action = $isEdit ? '/categorias/' . (int) $category['id'] : '/categorias';
$errors = $errors ?? [];
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title"><?= $isEdit ? 'Editar categoria' : 'Nova categoria' ?></h1>
        <p class="page-subtitle">Nome e descrição da categoria temática.</p>
    </div>
    <a href="/categorias" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Voltar
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="row">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-header">
                <div>
                    <h5 class="panel-title">Dados da categoria</h5>
                    <p class="panel-subtitle">Campos com * são obrigatórios</p>
                </div>
            </div>
            <div class="panel-body">
                <form method="post" action="<?= e($action) ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nome *</label>
                        <input type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                               id="name" name="name" maxlength="100" required
                               placeholder="ex: Ficção científica"
                               value="<?= e($isEdit ? $category['name'] : old('name')) ?>">
                        <?php if (isset($errors['name'])): ?>
                            <div class="invalid-feedback"><?= e($errors['name']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Descrição</label>
                        <textarea class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"
                                  id="description" name="description" rows="3" maxlength="255"
                                  placeholder="Descreva esta categoria..."><?= e($isEdit ? ($category['description'] ?? '') : old('description')) ?></textarea>
                        <?php if (isset($errors['description'])): ?>
                            <div class="invalid-feedback"><?= e($errors['description']) ?></div>
                        <?php endif; ?>
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1"></i>
                            <?= $isEdit ? 'Salvar alterações' : 'Criar categoria' ?>
                        </button>
                        <a href="/categorias" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
