@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-primary mb-0"><i class="bi bi-list-columns me-2"></i>Daftar Akun</h2>
        <p class="text-muted mb-0">Kelola bagan akun</p>
    </div>
    <a href="{{ route('accounts.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Tambah Akun
    </a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('accounts.index') }}" class="row g-2">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari kode/nama akun..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="type" class="form-select">
                    <option value="">Semua Jenis</option>
                    <option value="asset" {{ request('type') === 'asset' ? 'selected' : '' }}>Aset</option>
                    <option value="liability" {{ request('type') === 'liability' ? 'selected' : '' }}>Kewajiban</option>
                    <option value="equity" {{ request('type') === 'equity' ? 'selected' : '' }}>Ekuitas</option>
                    <option value="revenue" {{ request('type') === 'revenue' ? 'selected' : '' }}>Pendapatan</option>
                    <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>Beban</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="is_active" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="1" {{ request('is_active') === '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ request('is_active') === '0' ? 'selected' : '' }}>Non-Aktif</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('accounts.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($accounts->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                <p class="text-muted">Belum ada akun. <a href="{{ route('accounts.create') }}">Tambah sekarang</a></p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Akun</th>
                            <th>Jenis</th>
                            <th>Saldo Normal</th>
                            <th>Akun Induk</th>
                            <th class="text-end">Saldo</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($accounts as $account)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $account->code }}</span></td>
                                <td>
                                    <a href="{{ route('accounts.show', $account) }}" class="text-decoration-none fw-semibold">
                                        {{ $account->name }}
                                    </a>
                                    @if($account->description)
                                        <div class="text-muted small">{{ Str::limit($account->description, 50) }}</div>
                                    @endif
                                </td>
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
                                <td>{{ $account->normal_balance === 'debit' ? 'Debit' : 'Kredit' }}</td>
                                <td>{{ $account->parent ? $account->parent->code . ' - ' . $account->parent->name : '-' }}</td>
                                <td class="text-end fw-semibold {{ $account->balance < 0 ? 'text-danger' : '' }}">
                                    Rp {{ number_format($account->balance, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $account->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $account->is_active ? 'Aktif' : 'Non-Aktif' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('accounts.show', $account) }}" class="btn btn-outline-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('accounts.edit', $account) }}" class="btn btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('accounts.destroy', $account) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Hapus akun {{ $account->name }}?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $accounts->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
