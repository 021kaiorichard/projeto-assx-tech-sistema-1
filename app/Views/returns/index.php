<?php

/**
 * Lista de devolucoes.
 *
 * @var list<array<string, mixed>> $returns
 * @var string $search
 */
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title">Devoluções</h1>
        <p class="page-subtitle">Histórico de exemplares devolvidos.</p>
    </div>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<div class="panel">
    <div class="panel-header">
        <div>
            <h5 class="panel-title">Registros de devolução</h5>
            <p class="panel-subtitle"><?= count($returns) ?> registro(s)</p>
        </div>

        <form method="get" action="/devolucoes" class="d-flex gap-2" role="search">
            <input type="search" class="form-control form-control-sm" name="q"
                   placeholder="Buscar por leitor, livro ou código..." value="<?= e($search) ?>"
                   aria-label="Buscar devoluções" style="min-width: 240px;">
            <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Leitor</th>
                    <th>Livro / Exemplar</th>
                    <th>Data da devolução</th>
                    <th>Estado do exemplar</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($returns === []): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Nenhuma devolução registrada.</td></tr>
                <?php endif; ?>

                <?php foreach ($returns as $ret): ?>
                    <tr>
                        <td><strong><?= e($ret['reader_name']) ?></strong></td>
                        <td>
                            <div><?= e($ret['book_title']) ?></div>
                            <div class="text-muted" style="font-size: 0.78rem;"><?= e($ret['inventory_code']) ?></div>
                        </td>
                        <td class="text-muted"><?= e(date('d/m/Y H:i', strtotime((string) $ret['returned_at']))) ?></td>
                        <td>
                            <span class="badge-status
                                <?= $ret['copy_condition'] === 'good' ? 'badge-success' : ($ret['copy_condition'] === 'fair' ? 'badge-warning' : 'badge-danger') ?>">
                                <?= ucfirst(e($ret['copy_condition'])) ?>
                            </span>
                        </td>
                        <td>
                            <div class="d-flex justify-content-end gap-1">
                                <form method="post" action="/devolucoes/<?= (int) $ret['id'] ?>/delete"
                                      onsubmit="return confirm('Excluir este registro de devolução?');"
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
