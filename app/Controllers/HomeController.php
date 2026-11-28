<?php

declare(strict_types=1);

namespace LibraryManager\Controllers;

use LibraryManager\Core\Request;
use LibraryManager\Models\Book;
use LibraryManager\Models\Copy;
use LibraryManager\Models\Loan;
use LibraryManager\Models\Reader;
use LibraryManager\Models\ReturnRecord;

/**
 * Dashboard principal (Fase 6).
 *
 * Exibe indicadores reais do acervo: livros, exemplares,
 * leitores, empréstimos ativos, atrasados e devoluções.
 */
final class HomeController extends Controller
{
    public function index(Request $request): void
    {
        $totalBooks = count((new Book())->all());
        $totalCopies = count((new Copy())->all());
        $totalReaders = count((new Reader())->all());
        $totalLoans = count((new Loan())->all());
        $activeLoans = count((new Loan())->active());
        $overdueLoans = count((new Loan())->overdue());
        $totalReturns = count((new ReturnRecord())->all());
        $copyStatusCounts = (new Copy())->countByStatus();

        $this->view('home/index', [
            'pageTitle' => 'Dashboard',
            'totalBooks' => $totalBooks,
            'totalCopies' => $totalCopies,
            'totalReaders' => $totalReaders,
            'totalLoans' => $totalLoans,
            'activeLoans' => $activeLoans,
            'overdueLoans' => $overdueLoans,
            'totalReturns' => $totalReturns,
            'copyStatusCounts' => $copyStatusCounts,
        ]);
    }
}
