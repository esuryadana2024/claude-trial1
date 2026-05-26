@extends('layouts.app')

@section('title', 'Daftar Jurnal')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold text-primary mb-0"><i class="bi bi-journal-text me-2"></i>Daftar Jurnal</h2>
        <p class="text-muted mb-0">Kelola entri jurnal</p>
    </div>
    <a href="{{ route('journal-entries.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Buat Jurnal
    </a>
</div>

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('journal-entries.index') }}" class="row g-2">
            <div class="col-md-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Referensi/keterangan..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-2">
                <input type="date" name="date_from" class="form-control" placeholder="Dari Tanggal" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="date_to" class="form-control" placeholder="Sampai Tanggal" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="posted" {{ request('status') === 'posted' ? 'selected' : '' }}>Posted</option>
                    <option value="reversed" {{ request('status') === 'reversed' ? 'selected' : '' }}>Reversed</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('journal-entries.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        @if($entries->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted d-block mb-3"></i>
                <p class="text-muted">Belum ada jurnal. <a href="{{ route('journal-entries.create') }}">Buat sekarang</a></p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Referensi</th>
                            <th>Tanggal</th>
                            <th>Keterangan</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Total Debit</th>
                            <th class="text-end">Total Kredit</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($entries as $entry)
                            <tr>
                                <td>
                                    <a href="{{ route('journal-entries.show', $entry) }}" class="text-decoration-none fw-semibold">
                                        {{ $entry->reference }}
                                    </a>
                                </td>
                                <td>{{ $entry->date->format('d/m/Y') }}</td>
                                <td>{{ Str::limit($entry->description, 50) }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $entry->status === 'posted' ? 'bg-success' : ($entry->status === 'draft' ? 'bg-secondary' : 'bg-danger') }}">
                                        {{ ucfirst($entry->status) }}
                                    </span>
                                </td>
                                <td class="text-end">Rp {{ number_format($entry->total_debit, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($entry->total_credit, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('journal-entries.show', $entry) }}" class="btn btn-outline-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($entry->status === 'draft')
                                            <a href="{{ route('journal-entries.edit', $entry) }}" class="btn btn-outline-warning" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('journal-entries.post', $entry) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Posting jurnal {{ $entry->reference }}?')">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-success" title="Posting">
                                                    <i class="bi bi-check-circle"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('journal-entries.destroy', $entry) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Hapus jurnal {{ $entry->reference }}?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $entries->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
