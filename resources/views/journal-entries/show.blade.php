@extends('layouts.app')

@section('title', $journalEntry->reference)

@section('content')
<div class="d-flex align-items-center mb-4 no-print">
    <a href="{{ route('journal-entries.index') }}" class="btn btn-outline-secondary me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div class="flex-grow-1">
        <h2 class="fw-bold text-primary mb-0">
            {{ $journalEntry->reference }}
            <span class="badge ms-2 {{ $journalEntry->status === 'posted' ? 'bg-success' : ($journalEntry->status === 'draft' ? 'bg-secondary' : 'bg-danger') }}">
                {{ ucfirst($journalEntry->status) }}
            </span>
        </h2>
        <p class="text-muted mb-0">{{ $journalEntry->description }}</p>
    </div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="bi bi-printer me-2"></i>Cetak
        </button>
        @if($journalEntry->status === 'draft')
            <a href="{{ route('journal-entries.edit', $journalEntry) }}" class="btn btn-warning">
                <i class="bi bi-pencil me-2"></i>Edit
            </a>
            <form action="{{ route('journal-entries.post', $journalEntry) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Posting jurnal ini? Data tidak dapat diubah setelah diposting.')">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle me-2"></i>Posting
                </button>
            </form>
            <form action="{{ route('journal-entries.destroy', $journalEntry) }}" method="POST" class="d-inline"
                  onsubmit="return confirm('Hapus jurnal ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash me-2"></i>Hapus
                </button>
            </form>
        @endif
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Informasi Jurnal</div>
            <div class="card-body">
                <table class="table table-sm mb-0">
                    <tr>
                        <td class="text-muted">Referensi</td>
                        <td class="fw-semibold">{{ $journalEntry->reference }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal</td>
                        <td>{{ $journalEntry->date->format('d MMMM Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal</td>
                        <td>{{ $journalEntry->date->translatedFormat('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status</td>
                        <td>
                            <span class="badge {{ $journalEntry->status === 'posted' ? 'bg-success' : ($journalEntry->status === 'draft' ? 'bg-secondary' : 'bg-danger') }}">
                                {{ ucfirst($journalEntry->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Total Debit</td>
                        <td class="fw-bold text-primary">Rp {{ number_format($journalEntry->total_debit, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Total Kredit</td>
                        <td class="fw-bold text-primary">Rp {{ number_format($journalEntry->total_credit, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Seimbang</td>
                        <td>
                            @if($journalEntry->isBalanced())
                                <span class="badge bg-success"><i class="bi bi-check me-1"></i>Ya</span>
                            @else
                                <span class="badge bg-danger"><i class="bi bi-x me-1"></i>Tidak</span>
                            @endif
                        </td>
                    </tr>
                </table>
                @if($journalEntry->notes)
                    <div class="mt-3 pt-3 border-top">
                        <small class="text-muted">Catatan:</small>
                        <p class="mb-0">{{ $journalEntry->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Baris Jurnal</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Akun</th>
                                <th>Keterangan</th>
                                <th class="text-end">Debit</th>
                                <th class="text-end">Kredit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($journalEntry->lines as $line)
                                <tr>
                                    <td>
                                        @if($line->account)
                                            <a href="{{ route('accounts.show', $line->account) }}" class="text-decoration-none">
                                                <span class="badge bg-secondary me-1">{{ $line->account->code }}</span>
                                                {{ $line->account->name }}
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-muted small">{{ $line->description ?? '-' }}</td>
                                    <td class="text-end">
                                        @if($line->debit > 0)
                                            <span class="fw-semibold">Rp {{ number_format($line->debit, 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if($line->credit > 0)
                                            <span class="fw-semibold">Rp {{ number_format($line->credit, 0, ',', '.') }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="2" class="text-end">Total:</td>
                                <td class="text-end text-primary">Rp {{ number_format($journalEntry->total_debit, 0, ',', '.') }}</td>
                                <td class="text-end text-primary">Rp {{ number_format($journalEntry->total_credit, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
