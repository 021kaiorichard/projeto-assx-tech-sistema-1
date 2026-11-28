<?php

/**
 * Lista de autores.
 *
 * @var list<array<string, mixed>> $authors
 * @var string $search
 */
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title">Autores</h1>
        <p class="page-subtitle">Autores das obras do acervo.</p>
    </div>
    <a href="/autores/create" class="btn btn-primary">
        <i class="bi bi-person-plus-fill me-1"></i> Novo autor
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h5 class="panel-title">Todos os autores</h5>
            <p class="panel-subtitle"><?= count($authors) ?> registro(s)</p>
        </div>

        <form method="get" action="/autores" class="d-flex gap-2" role="search">
            <input type="search" class="form-control form-control-sm" name="q"
                   placeholder="Buscar por nome..." value="<?= e($search) ?>"
                   aria-label="Buscar autores" style="min-width: 220px;">
            <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Autor</th>
                    <th style="width: 130px;">Obras</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($authors === []): ?>
                    <tr><td colspan="3" class="text-center text-muted py-4">Nenhum autor encontrado.</td></tr>
                <?php endif; ?>

                <?php foreach ($authors as $author): ?>
                    <tr>
                        <td>
                            <strong><?= e($author['name']) ?></strong>
                            <?php if (!empty($author['biography'])): ?>
                                <div class="text-muted" style="font-size: 0.8rem;">
                                    <?= e(mb_strimwidth((string) $author['biography'], 0, 120, '…')) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge-status"><?= (int) $author['books_count'] ?> obra(s)</span></td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                <a href="/autores/<?= (int) $author['id'] ?>/edit" class="btn btn-sm btn-outline-secondary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="post" action="/autores/<?= (int) $author['id'] ?>/delete"
                                      onsubmit="return confirm('Excluir o autor &quot;<?= e($author['name']) ?>&quot;? Os vínculos com livros serão removidos.');"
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
