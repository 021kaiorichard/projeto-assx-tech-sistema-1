<?php

/**
 * Lista de categorias.
 *
 * @var list<array<string, mixed>> $categories
 * @var string $search
 */
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title">Categorias</h1>
        <p class="page-subtitle">Classificação temática dos livros do acervo.</p>
    </div>
    <a href="/categorias/create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Nova categoria
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h5 class="panel-title">Todas as categorias</h5>
            <p class="panel-subtitle"><?= count($categories) ?> registro(s)</p>
        </div>

        <form method="get" action="/categorias" class="d-flex gap-2" role="search">
            <input type="search" class="form-control form-control-sm" name="q"
                   placeholder="Buscar por nome..." value="<?= e($search) ?>"
                   aria-label="Buscar categorias" style="min-width: 220px;">
            <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Categoria</th>
                    <th>Descrição</th>
                    <th style="width: 130px;">Livros</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($categories === []): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">Nenhuma categoria encontrada.</td></tr>
                <?php endif; ?>

                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td>
                            <span class="badge-status badge-success">
                                <i class="bi bi-tag me-1"></i><?= e($category['name']) ?>
                            </span>
                        </td>
                        <td class="text-muted"><?= e($category['description'] ?? '—') ?></td>
                        <td><span class="badge-status"><?= (int) $category['books_count'] ?> livro(s)</span></td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                <a href="/categorias/<?= (int) $category['id'] ?>/edit" class="btn btn-sm btn-outline-secondary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="post" action="/categorias/<?= (int) $category['id'] ?>/delete"
                                      onsubmit="return confirm('Excluir a categoria &quot;<?= e($category['name']) ?>&quot;?');"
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
