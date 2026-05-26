@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2 class="fw-bold text-primary"><i class="bi bi-speedometer2 me-2"></i>Dashboard</h2>
        <p class="text-muted">Ringkasan sistem akuntansi</p>
    </div>
</div>

@php
    use App\Models\Account;
    use App\Models\JournalEntry;

    $totalAccounts = Account::count();
    $totalPosted   = JournalEntry::where('status', 'posted')->count();
    $totalDraft    = JournalEntry::where('status', 'draft')->count();
    $totalAssets   = Account::where('type', 'asset')->get()->sum('balance');
    $totalLiab     = Account::where('type', 'liability')->get()->sum('balance');
    $totalEquity   = Account::where('type', 'equity')->get()->sum('balance');
    $totalRevenue  = Account::where('type', 'revenue')->get()->sum('balance');
    $totalExpense  = Account::where('type', 'expense')->get()->sum('balance');
    $netIncome     = $totalRevenue - $totalExpense;

    $recentEntries = JournalEntry::with('lines')->orderByDesc('date')->orderByDesc('id')->limit(5)->get();
@endphp

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0 me-3">
                    <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                        <i class="bi bi-list-columns text-primary fs-3"></i>
                    </div>
                </div>
                <div>
                    <div class="text-muted small">Total Akun</div>
                    <div class="fs-3 fw-bold">{{ $totalAccounts }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0 me-3">
                    <div class="bg-success bg-opacity-10 rounded-3 p-3">
                        <i class="bi bi-journal-check text-success fs-3"></i>
                    </div>
                </div>
                <div>
                    <div class="text-muted small">Jurnal Diposting</div>
                    <div class="fs-3 fw-bold">{{ $totalPosted }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0 me-3">
                    <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                        <i class="bi bi-journal-minus text-warning fs-3"></i>
                    </div>
                </div>
                <div>
                    <div class="text-muted small">Jurnal Draft</div>
                    <div class="fs-3 fw-bold">{{ $totalDraft }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="flex-shrink-0 me-3">
                    <div class="bg-info bg-opacity-10 rounded-3 p-3">
                        <i class="bi bi-graph-up text-info fs-3"></i>
                    </div>
                </div>
                <div>
                    <div class="text-muted small">Laba Bersih</div>
                    <div class="fs-5 fw-bold {{ $netIncome >= 0 ? 'text-success' : 'text-danger' }}">
                        Rp {{ number_format($netIncome, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-pie-chart me-2"></i>Posisi Keuangan
            </div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tbody>
                        <tr>
                            <td class="text-muted">Total Aset</td>
                            <td class="text-end fw-bold text-primary">Rp {{ number_format($totalAssets, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Total Kewajiban</td>
                            <td class="text-end fw-bold text-danger">Rp {{ number_format($totalLiab, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Total Ekuitas</td>
                            <td class="text-end fw-bold text-success">Rp {{ number_format($totalEquity, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="border-top">
                            <td class="text-muted">Total Pendapatan</td>
                            <td class="text-end fw-bold text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Total Beban</td>
                            <td class="text-end fw-bold text-danger">Rp {{ number_format($totalExpense, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2"></i>Jurnal Terbaru</span>
                <a href="{{ route('journal-entries.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @if($recentEntries->isEmpty())
                    <div class="p-4 text-center text-muted">
                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>Belum ada jurnal
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($recentEntries as $entry)
                            <a href="{{ route('journal-entries.show', $entry) }}" class="list-group-item list-group-item-action py-2 px-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="fw-semibold small">{{ $entry->reference }}</span>
                                        <span class="badge ms-1 {{ $entry->status === 'posted' ? 'bg-success' : ($entry->status === 'draft' ? 'bg-secondary' : 'bg-danger') }}">
                                            {{ ucfirst($entry->status) }}
                                        </span>
                                        <div class="text-muted small">{{ $entry->description }}</div>
                                    </div>
                                    <div class="text-end">
                                        <div class="small fw-semibold">Rp {{ number_format($entry->total_debit, 0, ',', '.') }}</div>
                                        <div class="text-muted small">{{ $entry->date->format('d/m/Y') }}</div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-lightning me-2"></i>Aksi Cepat
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('journal-entries.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Buat Jurnal Baru
                    </a>
                    <a href="{{ route('accounts.create') }}" class="btn btn-outline-primary">
                        <i class="bi bi-plus me-2"></i>Tambah Akun
                    </a>
                    <a href="{{ route('reports.trial-balance') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-table me-2"></i>Neraca Saldo
                    </a>
                    <a href="{{ route('reports.balance-sheet') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-building me-2"></i>Neraca
                    </a>
                    <a href="{{ route('reports.income-statement') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-graph-up me-2"></i>Laba Rugi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
