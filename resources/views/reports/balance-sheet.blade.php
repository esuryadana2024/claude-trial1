@extends('layouts.app')

@section('title', 'Neraca')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-primary mb-0"><i class="bi bi-building me-2"></i>Neraca</h2>
        <p class="text-muted mb-0">Balance Sheet - Per {{ now()->translatedFormat('d F Y') }}</p>
    </div>
    <div class="no-print">
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="bi bi-printer me-2"></i>Cetak
        </button>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header text-center">
        <h5 class="mb-0 fw-bold">NERACA</h5>
        <small class="text-muted">Per {{ now()->translatedFormat('d F Y') }}</small>
    </div>
    <div class="card-body p-0">
        <div class="row g-0">
            {{-- ASSETS --}}
            <div class="col-md-6 border-end">
                <div class="p-3 bg-primary bg-opacity-10 border-bottom">
                    <h6 class="mb-0 fw-bold text-primary">ASET</h6>
                </div>
                <table class="table table-sm mb-0">
                    <tbody>
                        @foreach($assets as $row)
                            <tr>
                                <td class="ps-3">
                                    <span class="text-muted small me-2">{{ $row['account']->code }}</span>
                                    {{ $row['account']->name }}
                                </td>
                                <td class="text-end pe-3 fw-semibold {{ $row['balance'] < 0 ? 'text-danger' : '' }}">
                                    {{ number_format($row['balance'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-primary fw-bold">
                            <td class="ps-3">Total Aset</td>
                            <td class="text-end pe-3">{{ number_format($totalAssets, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- LIABILITIES + EQUITY --}}
            <div class="col-md-6">
                <div class="p-3 bg-warning bg-opacity-10 border-bottom">
                    <h6 class="mb-0 fw-bold text-warning">KEWAJIBAN</h6>
                </div>
                <table class="table table-sm mb-0">
                    <tbody>
                        @foreach($liabilities as $row)
                            <tr>
                                <td class="ps-3">
                                    <span class="text-muted small me-2">{{ $row['account']->code }}</span>
                                    {{ $row['account']->name }}
                                </td>
                                <td class="text-end pe-3 fw-semibold {{ $row['balance'] < 0 ? 'text-danger' : '' }}">
                                    {{ number_format($row['balance'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-warning fw-bold">
                            <td class="ps-3">Total Kewajiban</td>
                            <td class="text-end pe-3">{{ number_format($totalLiabilities, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>

                <div class="p-3 bg-info bg-opacity-10 border-top border-bottom">
                    <h6 class="mb-0 fw-bold text-info">EKUITAS</h6>
                </div>
                <table class="table table-sm mb-0">
                    <tbody>
                        @foreach($equities as $row)
                            <tr>
                                <td class="ps-3">
                                    <span class="text-muted small me-2">{{ $row['account']->code }}</span>
                                    {{ $row['account']->name }}
                                </td>
                                <td class="text-end pe-3 fw-semibold {{ $row['balance'] < 0 ? 'text-danger' : '' }}">
                                    {{ number_format($row['balance'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-info fw-bold">
                            <td class="ps-3">Total Ekuitas</td>
                            <td class="text-end pe-3">{{ number_format($totalEquity, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="table-dark fw-bold">
                            <td class="ps-3">Total Kewajiban + Ekuitas</td>
                            <td class="text-end pe-3">{{ number_format($totalLiabilities + $totalEquity, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Balance Check --}}
        <div class="p-3 border-top text-center">
            @if(abs($totalAssets - ($totalLiabilities + $totalEquity)) < 1)
                <span class="badge bg-success fs-6">
                    <i class="bi bi-check-circle me-2"></i>Neraca Seimbang: Aset = Kewajiban + Ekuitas = Rp {{ number_format($totalAssets, 0, ',', '.') }}
                </span>
            @else
                <span class="badge bg-danger fs-6">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Neraca Tidak Seimbang (Selisih: Rp {{ number_format(abs($totalAssets - ($totalLiabilities + $totalEquity)), 0, ',', '.') }})
                </span>
            @endif
        </div>
    </div>
</div>
@endsection
