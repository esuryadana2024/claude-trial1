@extends('layouts.app')

@section('title', $account->name)

@section('content')
<div class="d-flex align-items-center mb-4 no-print">
    <a href="{{ route('accounts.index') }}" class="btn btn-outline-secondary me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div class="flex-grow-1">
        <h2 class="fw-bold text-primary mb-0">
            <span class="badge bg-secondary me-2">{{ $account->code }}</span>{{ $account->name }}
        </h2>
        <p class="text-muted mb-0">Detail akun dan buku besar</p>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="bi bi-printer me-2"></i>Cetak
        </button>
        <a href="{{ route('accounts.edit', $account) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-2"></i>Edit
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header">Informasi Akun</div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr>
                        <td class="text-muted">Kode</td>
                        <td class="fw-semibold">{{ $account->code }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Nama</td>
                        <td class="fw-semibold">{{ $account->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Jenis</td>
                        <td>
                            @php
                                $typeBadge = match($account->type) {
                                    'asset' => 'primary', 'liability' => 'warning',
                                    'equity' => 'info', 'revenue' => 'success', 'expense' => 'danger',
                                    default => 'secondary'
                                };
                                $typeLabel = match($account->type) {
                                    'asset' => 'Aset', 'liability' => 'Kewajiban',
                                    'equity' => 'Ekuitas', 'revenue' => 'Pendapatan', 'expense' => 'Beban',
                                    default => ucfirst($account->type)
                                };
                            @endphp
                            <span class="badge bg-{{ $typeBadge }}">{{ $typeLabel }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Saldo Normal</td>
                        <td>{{ $account->normal_balance === 'debit' ? 'Debit' : 'Kredit' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Akun Induk</td>
                        <td>{{ $account->parent ? $account->parent->code . ' - ' . $account->parent->name : '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status</td>
                        <td><span class="badge {{ $account->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $account->is_active ? 'Aktif' : 'Non-Aktif' }}</span></td>
                    </tr>
                </table>
                @if($account->description)
                    <div class="mt-3 pt-3 border-top">
                        <small class="text-muted">Keterangan:</small>
                        <p class="mb-0">{{ $account->description }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body text-center">
                <div class="text-muted small mb-1">Saldo Saat Ini</div>
                <div class="fs-3 fw-bold {{ $account->balance < 0 ? 'text-danger' : 'text-success' }}">
                    Rp {{ number_format($account->balance, 0, ',', '.') }}
                </div>
            </div>
        </div>

        @if($account->children->isNotEmpty())
            <div class="card">
                <div class="card-header">Sub-Akun</div>
                <div class="list-group list-group-flush">
                    @foreach($account->children as $child)
                        <a href="{{ route('accounts.show', $child) }}" class="list-group-item list-group-item-action py-2">
                            <span class="badge bg-secondary me-2">{{ $child->code }}</span>{{ $child->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Buku Besar</div>
            <div class="card-body p-0">
                @if($account->journalLines->isEmpty())
                    <div class="text-center py-5">
                        <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                        <p class="text-muted">Belum ada transaksi untuk akun ini</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Referensi</th>
                                    <th>Keterangan</th>
                                    <th>Status</th>
                                    <th class="text-end">Debit</th>
                                    <th class="text-end">Kredit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($account->journalLines->sortByDesc(fn($l) => $l->journalEntry?->date) as $line)
                                    <tr>
                                        <td class="small">{{ $line->journalEntry?->date?->format('d/m/Y') ?? '-' }}</td>
                                        <td>
                                            @if($line->journalEntry)
                                                <a href="{{ route('journal-entries.show', $line->journalEntry) }}" class="text-decoration-none small">
                                                    {{ $line->journalEntry->reference }}
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="small">{{ $line->description ?? $line->journalEntry?->description ?? '-' }}</td>
                                        <td>
                                            @if($line->journalEntry)
                                                <span class="badge {{ $line->journalEntry->status === 'posted' ? 'bg-success' : ($line->journalEntry->status === 'draft' ? 'bg-secondary' : 'bg-danger') }}">
                                                    {{ ucfirst($line->journalEntry->status) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-end small">
                                            {{ $line->debit > 0 ? 'Rp ' . number_format($line->debit, 0, ',', '.') : '-' }}
                                        </td>
                                        <td class="text-end small">
                                            {{ $line->credit > 0 ? 'Rp ' . number_format($line->credit, 0, ',', '.') : '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td colspan="4" class="text-end">Total:</td>
                                    <td class="text-end">Rp {{ number_format($account->journalLines->sum('debit'), 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($account->journalLines->sum('credit'), 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
