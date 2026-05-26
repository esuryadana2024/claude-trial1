@extends('layouts.app')

@section('title', 'Buat Jurnal Baru')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="{{ route('journal-entries.index') }}" class="btn btn-outline-secondary me-3">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h2 class="fw-bold text-primary mb-0"><i class="bi bi-plus-circle me-2"></i>Buat Jurnal Baru</h2>
        <p class="text-muted mb-0">Referensi: <strong>{{ $reference }}</strong></p>
    </div>
</div>

<form action="{{ route('journal-entries.store') }}" method="POST" id="journalForm">
    @csrf

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">Informasi Jurnal</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control @error('date') is-invalid @enderror"
                                   value="{{ old('date', date('Y-m-d')) }}" required>
                            @error('date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Keterangan <span class="text-danger">*</span></label>
                            <input type="text" name="description" class="form-control @error('description') is-invalid @enderror"
                                   value="{{ old('description') }}" placeholder="Keterangan transaksi..." required>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Catatan</label>
                            <textarea name="notes" class="form-control @error('notes') is-invalid @enderror"
                                      rows="2" placeholder="Catatan tambahan...">{{ old('notes') }}</textarea>
                            @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Baris Jurnal</span>
                    <button type="button" class="btn btn-sm btn-success" onclick="addLine()">
                        <i class="bi bi-plus me-1"></i>Tambah Baris
                    </button>
                </div>
                <div class="card-body p-0">
                    @error('lines')
                        <div class="alert alert-danger m-3">{{ $message }}</div>
                    @enderror
                    <div class="table-responsive">
                        <table class="table mb-0" id="linesTable">
                            <thead>
                                <tr>
                                    <th style="width:35%">Akun</th>
                                    <th style="width:25%">Keterangan</th>
                                    <th style="width:17%" class="text-end">Debit (Rp)</th>
                                    <th style="width:17%" class="text-end">Kredit (Rp)</th>
                                    <th style="width:6%" class="text-center">-</th>
                                </tr>
                            </thead>
                            <tbody id="linesBody">
                                @php $oldLines = old('lines', [['account_id'=>'','description'=>'','debit'=>'','credit'=>''],['account_id'=>'','description'=>'','debit'=>'','credit'=>'']]) @endphp
                                @foreach($oldLines as $i => $line)
                                    <tr class="line-row">
                                        <td>
                                            <select name="lines[{{ $i }}][account_id]" class="form-select form-select-sm account-select" required>
                                                <option value="">-- Pilih Akun --</option>
                                                @foreach($accounts as $account)
                                                    <option value="{{ $account->id }}" {{ ($line['account_id'] ?? '') == $account->id ? 'selected' : '' }}>
                                                        {{ $account->code }} - {{ $account->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error("lines.{$i}.account_id") <div class="text-danger small">{{ $message }}</div> @enderror
                                        </td>
                                        <td>
                                            <input type="text" name="lines[{{ $i }}][description]" class="form-control form-control-sm"
                                                   value="{{ $line['description'] ?? '' }}" placeholder="Keterangan baris">
                                        </td>
                                        <td>
                                            <input type="number" name="lines[{{ $i }}][debit]" class="form-control form-control-sm text-end debit-input"
                                                   value="{{ $line['debit'] ?? '0' }}" min="0" step="0.01" oninput="calcTotals()">
                                        </td>
                                        <td>
                                            <input type="number" name="lines[{{ $i }}][credit]" class="form-control form-control-sm text-end credit-input"
                                                   value="{{ $line['credit'] ?? '0' }}" min="0" step="0.01" oninput="calcTotals()">
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeLine(this)">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="2" class="fw-bold text-end">Total:</td>
                                    <td class="text-end fw-bold text-primary" id="totalDebit">Rp 0</td>
                                    <td class="text-end fw-bold text-primary" id="totalCredit">Rp 0</td>
                                    <td></td>
                                </tr>
                                <tr id="balanceRow" class="d-none">
                                    <td colspan="5" class="text-center">
                                        <span id="balanceMsg"></span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card sticky-top" style="top:1rem">
                <div class="card-header">Ringkasan</div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Debit</span>
                            <strong id="summaryDebit" class="text-primary">Rp 0</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Kredit</span>
                            <strong id="summaryCredit" class="text-primary">Rp 0</strong>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-2 mt-2">
                            <span class="text-muted">Selisih</span>
                            <strong id="summaryDiff" class="text-danger">Rp 0</strong>
                        </div>
                    </div>
                    <div id="balanceAlert" class="alert alert-warning d-none p-2 small">
                        <i class="bi bi-exclamation-triangle me-1"></i>Debit &amp; Kredit harus seimbang
                    </div>
                    <div id="okAlert" class="alert alert-success d-none p-2 small">
                        <i class="bi bi-check-circle me-1"></i>Jurnal seimbang
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-save me-2"></i>Simpan Jurnal
                    </button>
                    <a href="{{ route('journal-entries.index') }}" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
const accountOptions = `@foreach($accounts as $account)<option value="{{ $account->id }}">{{ $account->code }} - {{ addslashes($account->name) }}</option>@endforeach`;
let lineIndex = {{ count(old('lines', [[], []])) }};

function addLine() {
    const tbody = document.getElementById('linesBody');
    const row = document.createElement('tr');
    row.className = 'line-row';
    row.innerHTML = `
        <td>
            <select name="lines[${lineIndex}][account_id]" class="form-select form-select-sm account-select" required>
                <option value="">-- Pilih Akun --</option>
                ${accountOptions}
            </select>
        </td>
        <td><input type="text" name="lines[${lineIndex}][description]" class="form-control form-control-sm" placeholder="Keterangan baris"></td>
        <td><input type="number" name="lines[${lineIndex}][debit]" class="form-control form-control-sm text-end debit-input" value="0" min="0" step="0.01" oninput="calcTotals()"></td>
        <td><input type="number" name="lines[${lineIndex}][credit]" class="form-control form-control-sm text-end credit-input" value="0" min="0" step="0.01" oninput="calcTotals()"></td>
        <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger" onclick="removeLine(this)"><i class="bi bi-x"></i></button></td>
    `;
    tbody.appendChild(row);
    lineIndex++;
    calcTotals();
}

function removeLine(btn) {
    const rows = document.querySelectorAll('.line-row');
    if (rows.length <= 2) { alert('Minimal 2 baris jurnal.'); return; }
    btn.closest('tr').remove();
    calcTotals();
}

function calcTotals() {
    let debit = 0, credit = 0;
    document.querySelectorAll('.debit-input').forEach(i => debit += parseFloat(i.value) || 0);
    document.querySelectorAll('.credit-input').forEach(i => credit += parseFloat(i.value) || 0);
    const diff = Math.abs(debit - credit);
    const fmt = n => 'Rp ' + n.toLocaleString('id-ID', {minimumFractionDigits: 0});

    document.getElementById('totalDebit').textContent = fmt(debit);
    document.getElementById('totalCredit').textContent = fmt(credit);
    document.getElementById('summaryDebit').textContent = fmt(debit);
    document.getElementById('summaryCredit').textContent = fmt(credit);
    document.getElementById('summaryDiff').textContent = fmt(diff);

    const balAlert = document.getElementById('balanceAlert');
    const okAlert = document.getElementById('okAlert');
    if (diff < 0.01 && debit > 0) {
        balAlert.classList.add('d-none');
        okAlert.classList.remove('d-none');
        document.getElementById('summaryDiff').className = 'text-success fw-bold';
    } else {
        okAlert.classList.add('d-none');
        balAlert.classList.remove('d-none');
        document.getElementById('summaryDiff').className = 'text-danger fw-bold';
    }
}

document.addEventListener('DOMContentLoaded', calcTotals);
</script>
@endpush
