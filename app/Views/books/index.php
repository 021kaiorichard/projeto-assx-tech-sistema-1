<?php

/**
 * Lista de livros do acervo.
 *
 * @var list<array<string, mixed>> $books
 * @var string $search
 */
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title">Livros</h1>
        <p class="page-subtitle">Obras do acervo da biblioteca.</p>
    </div>
    <a href="/livros/create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Novo livro
    </a>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h5 class="panel-title">Acervo de livros</h5>
            <p class="panel-subtitle"><?= count($books) ?> obra(s)</p>
        </div>

        <form method="get" action="/livros" class="d-flex gap-2" role="search">
            <input type="search" class="form-control form-control-sm" name="q"
                   placeholder="Buscar por título ou ISBN..." value="<?= e($search) ?>"
                   aria-label="Buscar livros" style="min-width: 240px;">
            <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Livro</th>
                    <th>Editora</th>
                    <th>Autores</th>
                    <th style="width: 110px;">Exemplares</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($books === []): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Nenhum livro encontrado.</td></tr>
                <?php endif; ?>

                <?php foreach ($books as $book): ?>
                    <tr>
                        <td>
                            <strong><?= e($book['title']) ?></strong>
                            <?php if (!empty($book['subtitle'])): ?>
                                <div class="text-muted" style="font-size: 0.8rem;"><?= e($book['subtitle']) ?></div>
                            <?php endif; ?>
                            <div class="text-muted" style="font-size: 0.78rem;">
                                <?php if (!empty($book['isbn'])): ?>
                                    ISBN <code style="font-size: 0.72rem;"><?= e($book['isbn']) ?></code>
                                <?php endif; ?>
                                <?php if (!empty($book['publication_year'])): ?>
                                    · <?= (int) $book['publication_year'] ?>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="text-muted"><?= e($book['publisher_name'] ?? '—') ?></td>
                        <td style="max-width: 220px;">
                            <span class="text-muted" style="font-size: 0.85rem;">
                                <?= e($book['authors'] !== '' ? $book['authors'] : '—') ?>
                            </span>
                        </td>
                        <td><span class="badge-status"><?= (int) $book['copies_count'] ?> un.</span></td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                <a href="/livros/<?= (int) $book['id'] ?>/edit" class="btn btn-sm btn-outline-secondary" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="post" action="/livros/<?= (int) $book['id'] ?>/delete"
                                      onsubmit="return confirm('Excluir o livro &quot;<?= e($book['title']) ?>&quot;?');"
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
