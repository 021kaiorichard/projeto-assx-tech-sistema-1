<?php

/**
 * Formulario de livro (criacao e edicao) com autores e categorias.
 *
 * @var array<string, mixed>|null $book
 * @var list<int> $authorIds
 * @var list<int> $categoryIds
 * @var list<array<string, mixed>> $authors
 * @var list<array<string, mixed>> $categories
 * @var list<array<string, mixed>> $publishers
 * @var array<string, string> $errors
 */

$isEdit = $book !== null;
$action = $isEdit ? '/livros/' . (int) $book['id'] : '/livros';
$errors = $errors ?? [];

// No reenvio com erro, os ids vêm do old; na edicao, do banco.
$oldAuthorIds = old('author_ids');
$oldCategoryIds = old('category_ids');

if (is_array($oldAuthorIds)) {
    $authorIds = array_map('intval', $oldAuthorIds);
}

if (is_array($oldCategoryIds)) {
    $categoryIds = array_map('intval', $oldCategoryIds);
}

$currentYear = (int) date('Y');
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title"><?= $isEdit ? 'Editar livro' : 'Novo livro' ?></h1>
        <p class="page-subtitle">Dados da obra, autores e categorias.</p>
    </div>
    <a href="/livros" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Voltar
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<form method="post" action="<?= e($action) ?>" novalidate>
    <?= csrf_field() ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Dados da obra</h5>
                        <p class="panel-subtitle">Campos com * são obrigatórios</p>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="title" class="form-label">Título *</label>
                            <input type="text" class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>"
                                   id="title" name="title" maxlength="255" required
                                   value="<?= e($isEdit ? $book['title'] : old('title')) ?>">
                            <?php if (isset($errors['title'])): ?>
                                <div class="invalid-feedback"><?= e($errors['title']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-4">
                            <label for="isbn" class="form-label">ISBN</label>
                            <input type="text" class="form-control <?= isset($errors['isbn']) ? 'is-invalid' : '' ?>"
                                   id="isbn" name="isbn" maxlength="20"
                                   placeholder="978-85-00000-00-0"
                                   value="<?= e($isEdit ? ($book['isbn'] ?? '') : old('isbn')) ?>">
                            <?php if (isset($errors['isbn'])): ?>
                                <div class="invalid-feedback"><?= e($errors['isbn']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-12">
                            <label for="subtitle" class="form-label">Subtítulo</label>
                            <input type="text" class="form-control" id="subtitle" name="subtitle" maxlength="255"
                                   value="<?= e($isEdit ? ($book['subtitle'] ?? '') : old('subtitle')) ?>">
                        </div>

                        <div class="col-md-6">
                            <label for="publisher_id" class="form-label">Editora</label>
                            <select class="form-select" id="publisher_id" name="publisher_id">
                                <option value="">— Sem editora —</option>
                                <?php foreach ($publishers as $publisher): ?>
                                    <?php
                                    $selected = $isEdit
                                        ? (int) ($book['publisher_id'] ?? 0) === (int) $publisher['id']
                                        : (string) old('publisher_id') === (string) $publisher['id'];
                                    ?>
                                    <option value="<?= (int) $publisher['id'] ?>" <?= $selected ? 'selected' : '' ?>>
                                        <?= e($publisher['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="publication_year" class="form-label">Ano</label>
                            <input type="number" class="form-control <?= isset($errors['publication_year']) ? 'is-invalid' : '' ?>"
                                   id="publication_year" name="publication_year"
                                   min="1400" max="<?= $currentYear + 1 ?>"
                                   value="<?= e($isEdit ? ($book['publication_year'] ?? '') : old('publication_year')) ?>">
                            <?php if (isset($errors['publication_year'])): ?>
                                <div class="invalid-feedback"><?= e($errors['publication_year']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-3">
                            <label for="edition" class="form-label">Edição</label>
                            <input type="text" class="form-control" id="edition" name="edition" maxlength="20"
                                   placeholder="1ª"
                                   value="<?= e($isEdit ? ($book['edition'] ?? '') : old('edition')) ?>">
                        </div>

                        <div class="col-12">
                            <label for="synopsis" class="form-label">Sinopse</label>
                            <textarea class="form-control" id="synopsis" name="synopsis" rows="5"
                                      placeholder="Resumo da obra..."><?= e($isEdit ? ($book['synopsis'] ?? '') : old('synopsis')) ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Autores</h5>
                        <p class="panel-subtitle">Selecione ao menos um</p>
                    </div>
                </div>
                <div class="panel-body" style="max-height: 260px; overflow-y: auto;">
                    <?php if ($authors === []): ?>
                        <p class="text-muted mb-0" style="font-size: 0.87rem;">
                            Nenhum autor cadastrado. <a href="/autores/create">Criar autor</a>.
                        </p>
                    <?php else: ?>
                        <?php foreach ($authors as $author): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="author_ids[]"
                                       value="<?= (int) $author['id'] ?>" id="author<?= (int) $author['id'] ?>"
                                       <?= in_array((int) $author['id'], $authorIds, true) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="author<?= (int) $author['id'] ?>" style="font-size: 0.87rem;">
                                    <?= e($author['name']) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h5 class="panel-title">Categorias</h5>
                        <p class="panel-subtitle">Classificação da obra</p>
                    </div>
                </div>
                <div class="panel-body" style="max-height: 220px; overflow-y: auto;">
                    <?php if ($categories === []): ?>
                        <p class="text-muted mb-0" style="font-size: 0.87rem;">
                            Nenhuma categoria cadastrada. <a href="/categorias/create">Criar categoria</a>.
                        </p>
                    <?php else: ?>
                        <?php foreach ($categories as $category): ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="category_ids[]"
                                       value="<?= (int) $category['id'] ?>" id="cat<?= (int) $category['id'] ?>"
                                       <?= in_array((int) $category['id'], $categoryIds, true) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="cat<?= (int) $category['id'] ?>" style="font-size: 0.87rem;">
                                    <?= e($category['name']) ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-check-lg me-1"></i>
                    <?= $isEdit ? 'Salvar' : 'Cadastrar' ?>
                </button>
                <a href="/livros" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </div>
    </div>
</form>
