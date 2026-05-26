@extends('layouts.app')

@section('title', 'Neraca Saldo')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-primary mb-0"><i class="bi bi-table me-2"></i>Neraca Saldo</h2>
        <p class="text-muted mb-0">Trial Balance - Berdasarkan jurnal yang telah diposting</p>
    </div>
    <div class="d-flex gap-2 no-print">
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="bi bi-printer me-2"></i>Cetak
        </button>
        <a href="{{ route('reports.balance-sheet') }}" class="btn btn-outline-primary">
            <i class="bi bi-building me-2"></i>Neraca
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header text-center">
        <h5 class="mb-0 fw-bold">NERACA SALDO</h5>
        <small class="text-muted">Per {{ now()->translatedFormat('d F Y') }}</small>
    </div>
    <div class="card-body p-0">
        @if($rows->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                <p class="text-muted">Belum ada data. Posting jurnal terlebih dahulu.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th style="width:12%">Kode</th>
                            <th>Nama Akun</th>
                            <th style="width:15%" class="text-center">Jenis</th>
                            <th style="width:20%" class="text-end">Debit (Rp)</th>
                            <th style="width:20%" class="text-end">Kredit (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $currentType = null; @endphp
                        @foreach($rows as $row)
                            @if($currentType !== $row['account']->type)
                                @php $currentType = $row['account']->type @endphp
                                @php
                                    $typeLabel = match($currentType) {
                                        'asset' => 'ASET', 'liability' => 'KEWAJIBAN',
                                        'equity' => 'EKUITAS', 'revenue' => 'PENDAPATAN', 'expense' => 'BEBAN',
                                        default => strtoupper($currentType)
                                    };
                                @endphp
                                <tr class="table-secondary">
                                    <td colspan="5" class="fw-bold small text-uppercase letter-spacing-1">{{ $typeLabel }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td><span class="badge bg-light text-dark border">{{ $row['account']->code }}</span></td>
                                <td>{{ $row['account']->name }}</td>
                                <td class="text-center">
                                    @php
                                        $typeBadge = match($row['account']->type) {
                                            'asset' => 'primary', 'liability' => 'warning',
                                            'equity' => 'info', 'revenue' => 'success', 'expense' => 'danger',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $typeBadge }} bg-opacity-25 text-{{ $typeBadge }}">
                                        {{ match($row['account']->type) {
                                            'asset' => 'Aset', 'liability' => 'Kewajiban',
                                            'equity' => 'Ekuitas', 'revenue' => 'Pendapatan', 'expense' => 'Beban',
                                            default => ucfirst($row['account']->type)
                                        } }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    {{ $row['debit'] > 0 ? number_format($row['debit'], 0, ',', '.') : '-' }}
                                </td>
                                <td class="text-end">
                                    {{ $row['credit'] > 0 ? number_format($row['credit'], 0, ',', '.') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-dark">
                        <tr>
                            <td colspan="3" class="fw-bold text-end">TOTAL</td>
                            <td class="text-end fw-bold">{{ number_format($totalDebit, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold">{{ number_format($totalCredit, 0, ',', '.') }}</td>
                        </tr>
                        @if(abs($totalDebit - $totalCredit) < 0.01)
                            <tr class="table-success">
                                <td colspan="5" class="text-center fw-bold">
                                    <i class="bi bi-check-circle me-2"></i>Neraca Saldo Seimbang
                                </td>
                            </tr>
                        @else
                            <tr class="table-danger">
                                <td colspan="5" class="text-center fw-bold">
                                    <i class="bi bi-exclamation-triangle me-2"></i>Neraca Saldo Tidak Seimbang
                                    (Selisih: Rp {{ number_format(abs($totalDebit - $totalCredit), 0, ',', '.') }})
                                </td>
                            </tr>
                        @endif
                    </tfoot>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
