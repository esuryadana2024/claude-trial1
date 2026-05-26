@extends('layouts.app')

@section('title', 'Laporan Laba Rugi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-primary mb-0"><i class="bi bi-graph-up me-2"></i>Laporan Laba Rugi</h2>
        <p class="text-muted mb-0">Income Statement - Pendapatan vs Beban</p>
    </div>
    <div class="no-print">
        <button onclick="window.print()" class="btn btn-outline-secondary">
            <i class="bi bi-printer me-2"></i>Cetak
        </button>
    </div>
</div>

<div class="card mb-4 no-print">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.income-statement') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Dari Tanggal</label>
                <input type="date" name="date_from" class="form-control" value="{{ $dateFrom }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Sampai Tanggal</label>
                <input type="date" name="date_to" class="form-control" value="{{ $dateTo }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search me-2"></i>Tampilkan
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header text-center">
        <h5 class="mb-0 fw-bold">LAPORAN LABA RUGI</h5>
        <small class="text-muted">
            Periode: {{ \Carbon\Carbon::parse($dateFrom)->translatedFormat('d F Y') }}
            s/d {{ \Carbon\Carbon::parse($dateTo)->translatedFormat('d F Y') }}
        </small>
    </div>
    <div class="card-body p-0">
        {{-- PENDAPATAN --}}
        <div class="p-3 bg-success bg-opacity-10 border-bottom">
            <h6 class="mb-0 fw-bold text-success">PENDAPATAN</h6>
        </div>
        <table class="table mb-0">
            <tbody>
                @forelse($revenues as $row)
                    <tr>
                        <td class="ps-4">
                            <span class="text-muted small me-2">{{ $row['account']->code }}</span>
                            {{ $row['account']->name }}
                        </td>
                        <td class="text-end pe-4 fw-semibold {{ $row['amount'] < 0 ? 'text-danger' : 'text-success' }}">
                            Rp {{ number_format($row['amount'], 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="text-center text-muted py-3">Tidak ada pendapatan pada periode ini</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="table-success fw-bold">
                    <td class="ps-4">Total Pendapatan</td>
                    <td class="text-end pe-4">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        {{-- BEBAN --}}
        <div class="p-3 bg-danger bg-opacity-10 border-top border-bottom">
            <h6 class="mb-0 fw-bold text-danger">BEBAN</h6>
        </div>
        <table class="table mb-0">
            <tbody>
                @forelse($expenses as $row)
                    <tr>
                        <td class="ps-4">
                            <span class="text-muted small me-2">{{ $row['account']->code }}</span>
                            {{ $row['account']->name }}
                        </td>
                        <td class="text-end pe-4 fw-semibold {{ $row['amount'] < 0 ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format($row['amount'], 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="text-center text-muted py-3">Tidak ada beban pada periode ini</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="table-danger fw-bold">
                    <td class="ps-4">Total Beban</td>
                    <td class="text-end pe-4">Rp {{ number_format($totalExpense, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        {{-- NET INCOME --}}
        <div class="p-4 border-top">
            <div class="row align-items-center">
                <div class="col">
                    <h5 class="fw-bold mb-0 {{ $netIncome >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ $netIncome >= 0 ? 'LABA BERSIH' : 'RUGI BERSIH' }}
                    </h5>
                    <small class="text-muted">Pendapatan - Beban</small>
                </div>
                <div class="col-auto">
                    <span class="fs-4 fw-bold {{ $netIncome >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ $netIncome < 0 ? '(' : '' }}Rp {{ number_format(abs($netIncome), 0, ',', '.') }}{{ $netIncome < 0 ? ')' : '' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
