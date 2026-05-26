@extends('layouts.app')

@section('title', 'Tambah Akun')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex align-items-center mb-4">
            <a href="{{ route('accounts.index') }}" class="btn btn-outline-secondary me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h2 class="fw-bold text-primary mb-0"><i class="bi bi-plus-circle me-2"></i>Tambah Akun</h2>
                <p class="text-muted mb-0">Buat akun baru dalam bagan akun</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">Informasi Akun</div>
            <div class="card-body">
                <form action="{{ route('accounts.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kode Akun <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                                   value="{{ old('code') }}" placeholder="mis. 1100" maxlength="20" required>
                            @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Nama Akun <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="mis. Kas" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Jenis Akun <span class="text-danger">*</span></label>
                            <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required onchange="setNormalBalance(this.value)">
                                <option value="">-- Pilih Jenis --</option>
                                @foreach($types as $type)
                                    @php
                                        $label = match($type) {
                                            'asset' => 'Aset', 'liability' => 'Kewajiban',
                                            'equity' => 'Ekuitas', 'revenue' => 'Pendapatan',
                                            'expense' => 'Beban', default => ucfirst($type)
                                        };
                                    @endphp
                                    <option value="{{ $type }}" {{ old('type') === $type ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Saldo Normal <span class="text-danger">*</span></label>
                            <select name="normal_balance" id="normal_balance" class="form-select @error('normal_balance') is-invalid @enderror" required>
                                <option value="">-- Pilih --</option>
                                <option value="debit" {{ old('normal_balance') === 'debit' ? 'selected' : '' }}>Debit</option>
                                <option value="credit" {{ old('normal_balance') === 'credit' ? 'selected' : '' }}>Kredit</option>
                            </select>
                            @error('normal_balance') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Akun Induk (Opsional)</label>
                            <select name="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                                <option value="">-- Tidak Ada Induk --</option>
                                @foreach($parents as $parent)
                                    <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                        {{ $parent->code }} - {{ $parent->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('parent_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">Keterangan</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                      rows="3" placeholder="Deskripsi akun...">{{ old('description') }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
                                       value="1" {{ old('is_active', '1') ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold" for="is_active">Akun Aktif</label>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>Simpan Akun
                        </button>
                        <a href="{{ route('accounts.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function setNormalBalance(type) {
    const nb = document.getElementById('normal_balance');
    const map = { asset: 'debit', liability: 'credit', equity: 'credit', revenue: 'credit', expense: 'debit' };
    if (map[type]) nb.value = map[type];
}
</script>
@endpush
