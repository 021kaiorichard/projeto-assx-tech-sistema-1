<?php

declare(strict_types=1);

namespace LibraryManager\Controllers;

use LibraryManager\Core\Request;
use LibraryManager\Core\Session;
use LibraryManager\Models\Book;
use LibraryManager\Models\Category;
use LibraryManager\Models\Copy;
use LibraryManager\Models\Loan;
use LibraryManager\Models\Reader;
use LibraryManager\Models\ReturnRecord;

/**
 * Relatorios e indicadores do acervo.
 */
final class ReportsController extends Controller
{
    public function index(Request $request): void
    {
        // Totais gerais
        $totalBooks = count((new Book())->all());
        $totalCopies = count((new Copy())->all());
        $totalReaders = count((new Reader())->all());
        $totalLoans = count((new Loan())->all());
        $activeLoans = count((new Loan())->active());
        $overdueLoans = count((new Loan())->overdue());
        $totalReturns = count((new ReturnRecord())->all());

        $copyStatusCounts = (new Copy())->countByStatus();

        // Emprestimos ativos por leitor (top 5)
        $topReaders = (new Loan())->all(null, 'active');
        usort($topReaders, static fn (array $a, array $b): int => strcmp((string) $a['reader_name'], (string) $b['reader_name']));
        $topReaders = array_slice($topReaders, 0, 5);

        // Emprestimos atrasados
        $overdueList = (new Loan())->overdue();

        // Livros mais emprestados (contagem simples por empréstimos ativos)
        $bookLoanCounts = [];
        foreach ((new Loan())->all() as $loan) {
            $title = (string) $loan['book_title'];
            $bookLoanCounts[$title] = ($bookLoanCounts[$title] ?? 0) + 1;
        }
        arsort($bookLoanCounts);
        $topBooks = array_slice($bookLoanCounts, 0, 5, true);

        $this->view('reports/index', [
            'pageTitle' => 'Relatórios',
            'totalBooks' => $totalBooks,
            'totalCopies' => $totalCopies,
            'totalReaders' => $totalReaders,
            'totalLoans' => $totalLoans,
            'activeLoans' => $activeLoans,
            'overdueLoans' => $overdueLoans,
            'totalReturns' => $totalReturns,
            'copyStatusCounts' => $copyStatusCounts,
            'topReaders' => $topReaders,
            'overdueList' => $overdueList,
            'topBooks' => $topBooks,
            'flashSuccess' => Session::pullFlash('success'),
            'flashError' => Session::pullFlash('error'),
        ]);
    }
}
