@extends('layouts.app')

@section('title', 'Buku Besar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-primary mb-0"><i class="bi bi-book me-2"></i>Buku Besar</h2>
        <p class="text-muted mb-0">General Ledger - Transaksi per akun dengan saldo berjalan</p>
    </div>
    <div class="d-flex gap-2 no-print">
        @if($selectedAccount)
            <button onclick="window.print()" class="btn btn-outline-secondary">
                <i class="bi bi-printer me-2"></i>Cetak
            </button>
        @endif
    </div>
</div>

<div class="card mb-4 no-print">
    <div class="card-header">Filter</div>
    <div class="card-body">
        <form method="GET" action="{{ route('reports.general-ledger') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Akun <span class="text-danger">*</span></label>
                <select name="account_id" class="form-select" required>
                    <option value="">-- Pilih Akun --</option>
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}" {{ request('account_id') == $account->id ? 'selected' : '' }}>
                            {{ $account->code }} - {{ $account->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Dari Tanggal</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Sampai Tanggal</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Tampilkan
                </button>
            </div>
        </form>
    </div>
</div>

@if($selectedAccount)
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0 fw-bold">
                        <span class="badge bg-secondary me-2">{{ $selectedAccount->code }}</span>
                        {{ $selectedAccount->name }}
                    </h5>
                    <small class="text-muted">
                        Saldo Normal: {{ $selectedAccount->normal_balance === 'debit' ? 'Debit' : 'Kredit' }}
                        @if(request('date_from') || request('date_to'))
                            | Periode: {{ request('date_from') ? \Carbon\Carbon::parse(request('date_from'))->format('d/m/Y') : 'Awal' }}
                            s/d {{ request('date_to') ? \Carbon\Carbon::parse(request('date_to'))->format('d/m/Y') : 'Sekarang' }}
                        @endif
                    </small>
                </div>
                <div class="text-end">
                    <div class="text-muted small">Saldo Akhir</div>
                    <div class="fs-5 fw-bold {{ $runningBalance < 0 ? 'text-danger' : 'text-success' }}">
                        Rp {{ number_format($runningBalance, 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            @if($lines->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                    <p class="text-muted">Tidak ada transaksi untuk akun ini pada periode yang dipilih.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Referensi</th>
                                <th>Keterangan</th>
                                <th class="text-end">Debit (Rp)</th>
                                <th class="text-end">Kredit (Rp)</th>
                                <th class="text-end">Saldo (Rp)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="table-light">
                                <td colspan="5" class="fw-semibold text-muted small">Saldo Awal</td>
                                <td class="text-end fw-bold">0</td>
                            </tr>
                            @foreach($lines as $item)
                                @php $line = $item['line']; @endphp
                                <tr>
                                    <td class="small">{{ $line->journalEntry->date->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('journal-entries.show', $line->journalEntry) }}" class="text-decoration-none small fw-semibold">
                                            {{ $line->journalEntry->reference }}
                                        </a>
                                    </td>
                                    <td class="small">{{ $line->description ?? $line->journalEntry->description }}</td>
                                    <td class="text-end small">
                                        {{ $line->debit > 0 ? number_format($line->debit, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="text-end small">
                                        {{ $line->credit > 0 ? number_format($line->credit, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="text-end fw-semibold {{ $item['balance'] < 0 ? 'text-danger' : '' }}">
                                        {{ number_format($item['balance'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-dark">
                            <tr>
                                <td colspan="3" class="fw-bold text-end">SALDO AKHIR</td>
                                <td class="text-end fw-bold">{{ number_format($lines->sum(fn($i) => $i['line']->debit), 0, ',', '.') }}</td>
                                <td class="text-end fw-bold">{{ number_format($lines->sum(fn($i) => $i['line']->credit), 0, ',', '.') }}</td>
                                <td class="text-end fw-bold {{ $runningBalance < 0 ? 'text-warning' : 'text-success' }}">
                                    {{ number_format($runningBalance, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    </div>
@else
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-book fs-1 text-muted d-block mb-3"></i>
            <p class="text-muted">Pilih akun di atas untuk menampilkan buku besar.</p>
        </div>
    </div>
@endif
@endsection
