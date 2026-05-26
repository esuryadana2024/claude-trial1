<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $query = Account::with('parent')->orderBy('code');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active === '1');
        }

        $accounts = $query->paginate(20)->withQueryString();

        return view('accounts.index', compact('accounts'));
    }

    public function create()
    {
        $parents = Account::orderBy('code')->get();
        $types = ['asset', 'liability', 'equity', 'revenue', 'expense'];
        return view('accounts.create', compact('parents', 'types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'           => 'required|string|max:20|unique:accounts,code',
            'name'           => 'required|string|max:255',
            'type'           => 'required|in:asset,liability,equity,revenue,expense',
            'normal_balance' => 'required|in:debit,credit',
            'parent_id'      => 'nullable|exists:accounts,id',
            'description'    => 'nullable|string',
            'is_active'      => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        Account::create($validated);

        return redirect()->route('accounts.index')
            ->with('success', 'Akun berhasil dibuat.');
    }

    public function show(Account $account)
    {
        $account->load(['parent', 'children', 'journalLines.journalEntry', 'journalLines.account']);
        return view('accounts.show', compact('account'));
    }

    public function edit(Account $account)
    {
        $parents = Account::where('id', '!=', $account->id)->orderBy('code')->get();
        $types = ['asset', 'liability', 'equity', 'revenue', 'expense'];
        return view('accounts.edit', compact('account', 'parents', 'types'));
    }

    public function update(Request $request, Account $account)
    {
        $validated = $request->validate([
            'code'           => 'required|string|max:20|unique:accounts,code,' . $account->id,
            'name'           => 'required|string|max:255',
            'type'           => 'required|in:asset,liability,equity,revenue,expense',
            'normal_balance' => 'required|in:debit,credit',
            'parent_id'      => 'nullable|exists:accounts,id',
            'description'    => 'nullable|string',
            'is_active'      => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $account->update($validated);

        return redirect()->route('accounts.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(Account $account)
    {
        if ($account->journalLines()->exists()) {
            return redirect()->route('accounts.index')
                ->with('error', 'Akun tidak dapat dihapus karena memiliki transaksi terkait.');
        }

        if ($account->children()->exists()) {
            return redirect()->route('accounts.index')
                ->with('error', 'Akun tidak dapat dihapus karena memiliki sub-akun.');
        }

        $account->delete();

        return redirect()->route('accounts.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}
