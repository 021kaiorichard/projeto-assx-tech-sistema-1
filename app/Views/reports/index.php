<?php

/**
 * Relatorios e indicadores.
 *
 * @var int $totalBooks
 * @var int $totalCopies
 * @var int $totalReaders
 * @var int $totalLoans
 * @var int $activeLoans
 * @var int $overdueLoans
 * @var int $totalReturns
 * @var array<string, int> $copyStatusCounts
 * @var list<array<string, mixed>> $topReaders
 * @var list<array<string, mixed>> $overdueList
 * @var array<string, int> $topBooks
 */
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title">Relatórios</h1>
        <p class="page-subtitle">Indicadores e gráficos do acervo da biblioteca.</p>
    </div>
</section>

<?php require BASE_PATH . '/app/Views/partials/flash.php'; ?>

<!-- Cartoes de indicadores -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <span class="stat-icon" style="background-color: rgba(57,120,213,.12); color: var(--accent);"><i class="bi bi-book"></i></span>
            <div class="stat-info">
                <span class="stat-label">Livros cadastrados</span>
                <span class="stat-value"><?= (int) $totalBooks ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <span class="stat-icon" style="background-color: rgba(40,167,69,.12); color: var(--accent);"><i class="bi bi-collection"></i></span>
            <div class="stat-info">
                <span class="stat-label">Exemplares</span>
                <span class="stat-value"><?= (int) $totalCopies ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <span class="stat-icon" style="background-color: rgba(108,117,125,.12); color: var(--accent);"><i class="bi bi-people"></i></span>
            <div class="stat-info">
                <span class="stat-label">Leitores</span>
                <span class="stat-value"><?= (int) $totalReaders ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <span class="stat-icon" style="background-color: rgba(255,193,7,.12); color: var(--accent);"><i class="bi bi-arrow-left-right"></i></span>
            <div class="stat-info">
                <span class="stat-label">Empréstimos ativos</span>
                <span class="stat-value"><?= (int) $activeLoans ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <span class="stat-icon" style="background-color: rgba(220,53,69,.12); color: var(--accent);"><i class="bi bi-clock"></i></span>
            <div class="stat-info">
                <span class="stat-label">Atrasados</span>
                <span class="stat-value"><?= (int) $overdueLoans ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <span class="stat-icon" style="background-color: rgba(153,102,255,.12); color: var(--accent);"><i class="bi bi-check-circle"></i></span>
            <div class="stat-info">
                <span class="stat-label">Devoluções</span>
                <span class="stat-value"><?= (int) $totalReturns ?></span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Grafico: Status dos exemplares -->
    <div class="col-lg-6">
        <div class="panel h-100">
            <div class="panel-header">
                <div>
                    <h5 class="panel-title">Exemplares por status</h5>
                    <p class="panel-subtitle">Distribuição dos exemplares físicos</p>
                </div>
            </div>
            <div class="panel-body" style="height: 320px;">
                <canvas id="chartCopyStatus"></canvas>
            </div>
        </div>
    </div>

    <!-- Grafico: Empréstimos x Devoluções -->
    <div class="col-lg-6">
        <div class="panel h-100">
            <div class="panel-header">
                <div>
                    <h5 class="panel-title">Empréstimos vs Devoluções</h5>
                    <p class="panel-subtitle">Volume de movimentação do acervo</p>
                </div>
            </div>
            <div class="panel-body" style="height: 320px;">
                <canvas id="chartLoansReturns"></canvas>
            </div>
        </div>
    </div>

    <!-- Grafico: Livros mais emprestados -->
    <div class="col-lg-6">
        <div class="panel h-100">
            <div class="panel-header">
                <div>
                    <h5 class="panel-title">Livros mais emprestados</h5>
                    <p class="panel-subtitle">Top 5 obras com mais empréstimos registrados</p>
                </div>
            </div>
            <div class="panel-body" style="height: 320px;">
                <canvas id="chartTopBooks"></canvas>
            </div>
        </div>
    </div>

    <!-- Tabela: Empréstimos atrasados -->
    <div class="col-lg-6">
        <div class="panel h-100">
            <div class="panel-header">
                <div>
                    <h5 class="panel-title">Empréstimos atrasados</h5>
                    <p class="panel-subtitle">Exemplares vencidos e não devolvidos</p>
                </div>
            </div>
            <div class="panel-body">
                <?php if ($overdueList === []): ?>
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 2rem;"></i>
                        <p class="mt-2">Nenhum empréstimo atrasado.</p>
                    </div>
                <?php else: ?>
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width: 30%;">Leitor</th>
                                <th style="width: 35%;">Exemplar</th>
                                <th>Vencimento</th>
                                <th style="width: 110px;">Dias atraso</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($overdueList as $loan): ?>
                                <tr>
                                    <td><?= e($loan['reader_name']) ?></td>
                                    <td><?= e($loan['book_title']) ?> <br>
                                        <span class="text-muted small"><?= e($loan['inventory_code']) ?></span>
                                    </td>
                                    <td class="text-muted"><?= e(date('d/m/Y', strtotime((string) $loan['due_date']))) ?></td>
                                    <td>
                                        <span class="badge-status badge-danger"><?= (int) $loan['dias_atraso'] ?> dias</span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Tabela: Leitores com emprestimos ativos -->
<?php if ($topReaders !== []): ?>
    <div class="panel mt-4">
        <div class="panel-header">
            <div>
                <h5 class="panel-title">Leitores com empréstimos ativos</h5>
                <p class="panel-subtitle">Quem tem exemplares emprestados no momento</p>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Leitor</th>
                        <th>Livro / Exemplar</th>
                        <th>Vencimento</th>
                        <th class="text-end">Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($topReaders as $loan): ?>
                        <tr>
                            <td><?= e($loan['reader_name']) ?></td>
                            <td>
                                <?= e($loan['book_title']) ?> <br>
                                <span class="text-muted small"><?= e($loan['inventory_code']) ?></span>
                            </td>
                            <td class="text-muted"><?= e(date('d/m/Y', strtotime((string) $loan['due_date']))) ?></td>
                            <td>
                                <a href="/devolucoes/<?= (int) $loan['id'] ?>/registrar" class="btn btn-sm btn-primary">
                                    <i class="bi bi-arrow-return-left me-1"></i> Devolver
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
    const copyStatusCtx = document.getElementById('chartCopyStatus').getContext('2d');
    new Chart(copyStatusCtx, {
        type: 'doughnut',
        data: {
            labels: [<?php
                $labels = [];
                foreach ($copyStatusCounts as $status => $count) {
                    $labels[] = '"' . ucfirst($status) . '"';
                }
                echo implode(',', $labels);
            ?>],
            datasets: [{
                data: [<?php echo implode(',', array_values($copyStatusCounts)); ?>],
                backgroundColor: [
                    'rgba(40,167,69,.8)',
                    'rgba(255,193,7,.8)',
                    'rgba(220,53,69,.8)',
                    'rgba(108,117,125,.8)',
                ],
                borderColor: '#ffffff',
                borderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    const loansReturnsCtx = document.getElementById('chartLoansReturns').getContext('2d');
    new Chart(loansReturnsCtx, {
        type: 'bar',
        data: {
            labels: ['Empréstimos', 'Devoluções'],
            datasets: [{
                label: 'Quantidade',
                data: [<?= (int) $totalLoans ?>, <?= (int) $totalReturns ?>],
                backgroundColor: [
                    'rgba(57,120,213,.8)',
                    'rgba(153,102,255,.8)',
                ],
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
            plugins: { legend: { display: false } }
        }
    });

    const topBooksCtx = document.getElementById('chartTopBooks').getContext('2d');
    new Chart(topBooksCtx, {
        type: 'bar',
        data: {
            labels: [<?php
                $labels = [];
                foreach ($topBooks as $title => $count) {
                    $labels[] = '"' . addslashes($title) . '"';
                }
                echo implode(',', $labels);
            ?>],
            datasets: [{
                label: 'Empréstimos',
                data: [<?php echo implode(',', array_values($topBooks)); ?>],
                backgroundColor: 'rgba(57,120,213,.8)',
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            indexAxis: 'y',
            scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } },
            plugins: { legend: { display: false } }
        }
    });
</script>
