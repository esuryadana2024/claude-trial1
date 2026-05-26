<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function trialBalance()
    {
        $accounts = Account::with(['journalLines' => function ($q) {
            $q->whereHas('journalEntry', fn($q2) => $q2->where('status', 'posted'));
        }])
        ->orderBy('code')
        ->get()
        ->filter(fn($a) => $a->journalLines->isNotEmpty());

        $totalDebit  = 0;
        $totalCredit = 0;

        $rows = $accounts->map(function ($account) use (&$totalDebit, &$totalCredit) {
            $debit  = $account->journalLines->sum('debit');
            $credit = $account->journalLines->sum('credit');
            $totalDebit  += $debit;
            $totalCredit += $credit;
            return [
                'account' => $account,
                'debit'   => $debit,
                'credit'  => $credit,
            ];
        });

        return view('reports.trial-balance', compact('rows', 'totalDebit', 'totalCredit'));
    }

    public function generalLedger(Request $request)
    {
        $accounts = Account::orderBy('code')->get();
        $selectedAccount = null;
        $lines = collect();
        $runningBalance = 0;

        if ($request->filled('account_id')) {
            $selectedAccount = Account::findOrFail($request->account_id);

            $query = JournalEntryLine::with('journalEntry')
                ->where('account_id', $request->account_id)
                ->whereHas('journalEntry', fn($q) => $q->where('status', 'posted'));

            if ($request->filled('date_from')) {
                $query->whereHas('journalEntry', fn($q) => $q->where('date', '>=', $request->date_from));
            }

            if ($request->filled('date_to')) {
                $query->whereHas('journalEntry', fn($q) => $q->where('date', '<=', $request->date_to));
            }

            $rawLines = $query->get()->sortBy('journalEntry.date');

            $balance = 0;
            $lines = $rawLines->map(function ($line) use (&$balance, $selectedAccount) {
                if ($selectedAccount->normal_balance === 'debit') {
                    $balance += $line->debit - $line->credit;
                } else {
                    $balance += $line->credit - $line->debit;
                }
                return [
                    'line'    => $line,
                    'balance' => $balance,
                ];
            });

            $runningBalance = $balance;
        }

        return view('reports.general-ledger', compact('accounts', 'selectedAccount', 'lines', 'runningBalance'));
    }

    public function balanceSheet()
    {
        $assets = Account::where('type', 'asset')
            ->orderBy('code')
            ->get()
            ->map(fn($a) => ['account' => $a, 'balance' => $a->balance]);

        $liabilities = Account::where('type', 'liability')
            ->orderBy('code')
            ->get()
            ->map(fn($a) => ['account' => $a, 'balance' => $a->balance]);

        $equities = Account::where('type', 'equity')
            ->orderBy('code')
            ->get()
            ->map(fn($a) => ['account' => $a, 'balance' => $a->balance]);

        $totalAssets      = $assets->sum('balance');
        $totalLiabilities = $liabilities->sum('balance');
        $totalEquity      = $equities->sum('balance');

        return view('reports.balance-sheet', compact(
            'assets', 'liabilities', 'equities',
            'totalAssets', 'totalLiabilities', 'totalEquity'
        ));
    }

    public function incomeStatement(Request $request)
    {
        $dateFrom = $request->filled('date_from') ? $request->date_from : date('Y-01-01');
        $dateTo   = $request->filled('date_to')   ? $request->date_to   : date('Y-m-d');

        $revenues = Account::where('type', 'revenue')
            ->orderBy('code')
            ->get()
            ->map(function ($account) use ($dateFrom, $dateTo) {
                $amount = $account->journalLines()
                    ->whereHas('journalEntry', fn($q) => $q->where('status', 'posted')
                        ->whereBetween('date', [$dateFrom, $dateTo]))
                    ->selectRaw('SUM(credit) - SUM(debit) as net')
                    ->value('net') ?? 0;
                return ['account' => $account, 'amount' => (float) $amount];
            });

        $expenses = Account::where('type', 'expense')
            ->orderBy('code')
            ->get()
            ->map(function ($account) use ($dateFrom, $dateTo) {
                $amount = $account->journalLines()
                    ->whereHas('journalEntry', fn($q) => $q->where('status', 'posted')
                        ->whereBetween('date', [$dateFrom, $dateTo]))
                    ->selectRaw('SUM(debit) - SUM(credit) as net')
                    ->value('net') ?? 0;
                return ['account' => $account, 'amount' => (float) $amount];
            });

        $totalRevenue = $revenues->sum('amount');
        $totalExpense = $expenses->sum('amount');
        $netIncome    = $totalRevenue - $totalExpense;

        return view('reports.income-statement', compact(
            'revenues', 'expenses', 'totalRevenue', 'totalExpense', 'netIncome', 'dateFrom', 'dateTo'
        ));
    }
}
