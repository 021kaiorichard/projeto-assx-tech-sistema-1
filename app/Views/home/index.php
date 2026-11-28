<?php

/**
 * Dashboard principal da biblioteca.
 *
 * @var int $totalBooks
 * @var int $totalCopies
 * @var int $totalReaders
 * @var int $totalLoans
 * @var int $activeLoans
 * @var int $overdueLoans
 * @var int $totalReturns
 * @var array<string, int> $copyStatusCounts
 */

$labels = [
    'available' => ['Disponível', 'badge-success'],
    'loaned' => ['Emprestado', 'badge-warning'],
    'lost' => ['Perdido', 'badge-danger'],
    'retired' => ['Baixado', ''],
];
?>
<section class="page-intro">
    <div class="intro-text">
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Visão geral do acervo da biblioteca.</p>
    </div>
</section>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-2">
        <div class="stat-card">
            <span class="stat-icon" style="background-color: rgba(57,120,213,.12); color: var(--accent);"><i class="bi bi-book"></i></span>
            <div class="stat-info">
                <span class="stat-label">Livros cadastrados</span>
                <span class="stat-value"><?= (int) $totalBooks ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="stat-card">
            <span class="stat-icon" style="background-color: rgba(40,167,69,.12); color: var(--accent);"><i class="bi bi-collection"></i></span>
            <div class="stat-info">
                <span class="stat-label">Exemplares</span>
                <span class="stat-value"><?= (int) $totalCopies ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="stat-card">
            <span class="stat-icon" style="background-color: rgba(108,117,125,.12); color: var(--accent);"><i class="bi bi-people"></i></span>
            <div class="stat-info">
                <span class="stat-label">Leitores</span>
                <span class="stat-value"><?= (int) $totalReaders ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="stat-card">
            <span class="stat-icon" style="background-color: rgba(255,193,7,.12); color: var(--accent);"><i class="bi bi-arrow-left-right"></i></span>
            <div class="stat-info">
                <span class="stat-label">Empréstimos ativos</span>
                <span class="stat-value"><?= (int) $activeLoans ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
        <div class="stat-card">
            <span class="stat-icon" style="background-color: rgba(220,53,69,.12); color: var(--accent);"><i class="bi bi-clock"></i></span>
            <div class="stat-info">
                <span class="stat-label">Atrasados</span>
                <span class="stat-value"><?= (int) $overdueLoans ?></span>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-2">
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
    <div class="col-lg-6">
        <div class="panel h-100">
            <div class="panel-header">
                <div>
                    <h5 class="panel-title">Exemplares por status</h5>
                    <p class="panel-subtitle">Distribuição dos exemplares físicos no acervo</p>
                </div>
            </div>
            <div class="panel-body" style="height: 300px;">
                <canvas id="chartCopyStatus"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="panel h-100">
            <div class="panel-header">
                <div>
                    <h5 class="panel-title">Movimentação</h5>
                    <p class="panel-subtitle">Empréstimos totais vs devoluções registradas</p>
                </div>
            </div>
            <div class="panel-body" style="height: 300px;">
                <canvas id="chartLoansReturns"></canvas>
            </div>
        </div>
    </div>
</div>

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
</script>
