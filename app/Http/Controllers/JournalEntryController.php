<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Illuminate\Http\Request;

class JournalEntryController extends Controller
{
    public function index(Request $request)
    {
        $query = JournalEntry::with('lines')->orderByDesc('date')->orderByDesc('id');

        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('reference', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $entries = $query->paginate(20)->withQueryString();

        return view('journal-entries.index', compact('entries'));
    }

    public function create()
    {
        $accounts = Account::where('is_active', true)->orderBy('code')->get();
        $reference = JournalEntry::generateReference();
        return view('journal-entries.create', compact('accounts', 'reference'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date'               => 'required|date',
            'description'        => 'required|string|max:255',
            'notes'              => 'nullable|string',
            'lines'              => 'required|array|min:2',
            'lines.*.account_id' => 'required|exists:accounts,id',
            'lines.*.debit'      => 'required|numeric|min:0',
            'lines.*.credit'     => 'required|numeric|min:0',
            'lines.*.description'=> 'nullable|string|max:255',
        ]);

        $lines = $request->lines;

        // Validate at least one debit and one credit
        $totalDebit  = array_sum(array_column($lines, 'debit'));
        $totalCredit = array_sum(array_column($lines, 'credit'));

        if (abs($totalDebit - $totalCredit) > 0.001) {
            return back()->withInput()
                ->with('error', 'Total debit dan kredit harus seimbang. Debit: ' . number_format($totalDebit, 2) . ', Kredit: ' . number_format($totalCredit, 2));
        }

        if ($totalDebit == 0) {
            return back()->withInput()
                ->with('error', 'Jumlah transaksi tidak boleh nol.');
        }

        $entry = JournalEntry::create([
            'reference'   => JournalEntry::generateReference(),
            'date'        => $request->date,
            'description' => $request->description,
            'status'      => 'draft',
            'notes'       => $request->notes,
        ]);

        foreach ($lines as $line) {
            if ($line['debit'] > 0 || $line['credit'] > 0) {
                $entry->lines()->create([
                    'account_id'  => $line['account_id'],
                    'description' => $line['description'] ?? null,
                    'debit'       => $line['debit'],
                    'credit'      => $line['credit'],
                ]);
            }
        }

        return redirect()->route('journal-entries.show', $entry)
            ->with('success', 'Jurnal berhasil dibuat dengan referensi ' . $entry->reference);
    }

    public function show(JournalEntry $journalEntry)
    {
        $journalEntry->load(['lines.account', 'creator']);
        return view('journal-entries.show', compact('journalEntry'));
    }

    public function edit(JournalEntry $journalEntry)
    {
        if ($journalEntry->status !== 'draft') {
            return redirect()->route('journal-entries.show', $journalEntry)
                ->with('error', 'Hanya jurnal berstatus draft yang dapat diedit.');
        }

        $accounts = Account::where('is_active', true)->orderBy('code')->get();
        $journalEntry->load('lines.account');

        return view('journal-entries.edit', compact('journalEntry', 'accounts'));
    }

    public function update(Request $request, JournalEntry $journalEntry)
    {
        if ($journalEntry->status !== 'draft') {
            return redirect()->route('journal-entries.show', $journalEntry)
                ->with('error', 'Hanya jurnal berstatus draft yang dapat diedit.');
        }

        $request->validate([
            'date'               => 'required|date',
            'description'        => 'required|string|max:255',
            'notes'              => 'nullable|string',
            'lines'              => 'required|array|min:2',
            'lines.*.account_id' => 'required|exists:accounts,id',
            'lines.*.debit'      => 'required|numeric|min:0',
            'lines.*.credit'     => 'required|numeric|min:0',
            'lines.*.description'=> 'nullable|string|max:255',
        ]);

        $lines = $request->lines;
        $totalDebit  = array_sum(array_column($lines, 'debit'));
        $totalCredit = array_sum(array_column($lines, 'credit'));

        if (abs($totalDebit - $totalCredit) > 0.001) {
            return back()->withInput()
                ->with('error', 'Total debit dan kredit harus seimbang. Debit: ' . number_format($totalDebit, 2) . ', Kredit: ' . number_format($totalCredit, 2));
        }

        if ($totalDebit == 0) {
            return back()->withInput()
                ->with('error', 'Jumlah transaksi tidak boleh nol.');
        }

        $journalEntry->update([
            'date'        => $request->date,
            'description' => $request->description,
            'notes'       => $request->notes,
        ]);

        $journalEntry->lines()->delete();

        foreach ($lines as $line) {
            if ($line['debit'] > 0 || $line['credit'] > 0) {
                $journalEntry->lines()->create([
                    'account_id'  => $line['account_id'],
                    'description' => $line['description'] ?? null,
                    'debit'       => $line['debit'],
                    'credit'      => $line['credit'],
                ]);
            }
        }

        return redirect()->route('journal-entries.show', $journalEntry)
            ->with('success', 'Jurnal berhasil diperbarui.');
    }

    public function post(JournalEntry $journalEntry)
    {
        if ($journalEntry->status !== 'draft') {
            return redirect()->route('journal-entries.show', $journalEntry)
                ->with('error', 'Hanya jurnal berstatus draft yang dapat diposting.');
        }

        $journalEntry->load('lines');

        $totalDebit  = $journalEntry->lines->sum('debit');
        $totalCredit = $journalEntry->lines->sum('credit');

        if (abs($totalDebit - $totalCredit) > 0.001) {
            return redirect()->route('journal-entries.show', $journalEntry)
                ->with('error', 'Jurnal tidak seimbang, tidak dapat diposting.');
        }

        $journalEntry->update(['status' => 'posted']);

        return redirect()->route('journal-entries.show', $journalEntry)
            ->with('success', 'Jurnal berhasil diposting.');
    }

    public function destroy(JournalEntry $journalEntry)
    {
        if ($journalEntry->status !== 'draft') {
            return redirect()->route('journal-entries.index')
                ->with('error', 'Hanya jurnal berstatus draft yang dapat dihapus.');
        }

        $journalEntry->lines()->delete();
        $journalEntry->delete();

        return redirect()->route('journal-entries.index')
            ->with('success', 'Jurnal berhasil dihapus.');
    }
}
