<?php

/**
 * Lista de editoras.
 *
 * @var list<array<string, mixed>> $publishers
 * @var string $search
 */
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title">Editoras</h1>
        <p class="page-subtitle">Editoras das obras do acervo.</p>
    </div>
    <a href="/editoras/create" class="btn btn-primary">
        <i class="bi bi-building-add me-1"></i> Nova editora
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h5 class="panel-title">Todas as editoras</h5>
            <p class="panel-subtitle"><?= count($publishers) ?> registro(s)</p>
        </div>

        <form method="get" action="/editoras" class="d-flex gap-2" role="search">
            <input type="search" class="form-control form-control-sm" name="q"
                   placeholder="Buscar por nome..." value="<?= e($search) ?>"
                   aria-label="Buscar editoras" style="min-width: 220px;">
            <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Editora</th>
                    <th>Site</th>
                    <th style="width: 130px;">Livros</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($publishers === []): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">Nenhuma editora encontrada.</td></tr>
                <?php endif; ?>

                <?php foreach ($publishers as $publisher): ?>
                    <tr>
                        <td><strong><?= e($publisher['name']) ?></strong></td>
                        <td>
                            <?php if (!empty($publisher['website'])): ?>
                                <a href="<?= e($publisher['website']) ?>" target="_blank" rel="noopener noreferrer">
                                    <?= e(parse_url((string) $publisher['website'], PHP_URL_HOST)) ?>
                                    <i class="bi bi-box-arrow-up-right" style="font-size: 0.7rem;"></i>
                                </a>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge-status"><?= (int) $publisher['books_count'] ?> livro(s)</span></td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                <a href="/editoras/<?= (int) $publisher['id'] ?>/edit" class="btn btn-sm btn-outline-secondary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="post" action="/editoras/<?= (int) $publisher['id'] ?>/delete"
                                      onsubmit="return confirm('Excluir a editora &quot;<?= e($publisher['name']) ?>&quot;?');"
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
