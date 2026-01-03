@extends('layout')

@section('content')
<style>
    /* Styling Card & Table */
    .history-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.02);
        border: 1px solid #f1f5f9;
        overflow: hidden;
    }
    
    .filter-bar {
        background: #f8fafc;
        padding: 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .table-hover tbody tr:hover {
        background-color: #fafafa;
        transition: all 0.2s;
    }
    
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: #64748b;
        background: #fff;
        border-bottom: 2px solid #f1f5f9;
        padding: 16px;
    }
    
    .table td {
        padding: 16px;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
        font-size: 0.9rem;
    }

    /* Badges Status Pembayaran */
    .badge-method {
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .badge-cash { background: #ecfdf5; color: #059669; border: 1px solid #d1fae5; }
    .badge-qris { background: #eff6ff; color: #2563eb; border: 1px solid #dbeafe; }

    /* Badges Tipe Pesanan (Dine In / Take Away) */
    .badge-type {
        font-size: 10px;
        padding: 4px 8px;
        border-radius: 6px;
        font-weight: 700;
        letter-spacing: 0.3px;
        display: inline-flex;
        align-items: center;
        margin-top: 4px;
    }
    
    /* Style Dine In (Orange/Warm) */
    .type-dinein {
        background: #fff7ed; 
        color: #c2410c; 
        border: 1px solid #ffedd5;
    }

    /* Style Take Away (Teal/Cool) */
    .type-takeaway {
        background: #f0fdfa; 
        color: #0f766e; 
        border: 1px solid #ccfbf1;
    }

    /* [BARU] Custom Tombol Struk */
    .btn-struk {
        background: white;
        border: 1px solid #432818;
        color: #432818;
        font-size: 0.8rem;
        transition: all 0.2s;
    }
    
    .btn-struk:hover {
        background-color: #432818;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(67, 40, 24, 0.2);
    }
</style>

<div class="d-flex flex-column h-100">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark m-0">Riwayat Transaksi</h4>
            <p class="text-muted small m-0">Pantau semua pemasukan dan detail order.</p>
        </div>
        <a href="{{ route('transaction.create') }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" style="background: #432818; border: none;">
            <i class="bi bi-plus-lg me-2"></i> Transaksi Baru
        </a>
    </div>

    <div class="history-card">
        
        <div class="filter-bar">
            <form action="{{ route('history') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="small fw-bold text-muted mb-1">Cari Transaksi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="ID Order / Nama Pelanggan..." value="{{ request('search') }}">
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <label class="small fw-bold text-muted mb-1">Dari Tanggal</label>
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="small fw-bold text-muted mb-1">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-dark w-100 fw-bold" style="background: #432818; border:none;">Filter</button>
                        @if(request()->has('search') || request()->has('start_date'))
                        <a href="{{ route('history') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        @if(request()->has('start_date') || request()->has('search'))
        <div class="px-4 py-3 bg-light border-bottom d-flex justify-content-between align-items-center">
            <span class="text-muted small"><i class="bi bi-info-circle me-1"></i> Menampilkan hasil filter</span>
            <span class="fw-bold text-dark">Total Omzet: <span class="text-success">Rp {{ number_format($filteredOmzet, 0, ',', '.') }}</span></span>
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="width:100%">
                <thead>
                    <tr>
                        <th class="ps-4">ID Order</th>
                        <th>Waktu</th>
                        <th style="width: 25%;">Pelanggan & Tipe</th> <th>Total Bayar</th>
                        <th>Metode</th>
                        <th>Kasir</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                    <tr>
                        <td class="ps-4 fw-bold text-primary">#{{ $trx->id }}</td>
                        <td>
                            <div class="d-flex flex-column">
                                <span class="fw-bold text-dark" style="font-size: 0.85rem;">{{ $trx->created_at->format('d M Y') }}</span>
                                <small class="text-muted" style="font-size: 0.75rem;">{{ $trx->created_at->format('H:i') }} WIB</small>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3 text-muted fw-bold shadow-sm" style="min-width: 36px; height: 36px; font-size: 12px;">
                                    {{ substr($trx->customer_name ?? 'G', 0, 1) }}
                                </div>
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark">{{ $trx->customer_name ?? 'Guest' }}</span>
                                    
                                    @if($trx->table_number && $trx->table_number !== '-')
                                        <span class="badge-type type-dinein">
                                            <i class="bi bi-shop me-1"></i> Dine In (Meja {{ $trx->table_number }})
                                        </span>
                                    @else
                                        <span class="badge-type type-takeaway">
                                            <i class="bi bi-bag-fill me-1"></i> Take Away
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="fw-bold text-dark">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</span>
                        </td>
                        <td>
                            @if($trx->payment_method == 'cash')
                                <span class="badge-method badge-cash"><i class="bi bi-cash"></i> TUNAI</span>
                            @else
                                <span class="badge-method badge-qris"><i class="bi bi-qr-code"></i> QRIS</span>
                            @endif
                        </td>
                        <td class="text-muted small">{{ $trx->user->name ?? '-' }}</td>
                        <td class="text-end pe-4">
                            {{-- [UPDATE] Tombol Struk dengan Class Baru --}}
                            <a href="{{ route('transaction.show', $trx->id) }}" class="btn btn-sm rounded-pill px-3 fw-bold shadow-sm btn-struk">
                                <i class="bi bi-printer me-1"></i> Struk
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <i class="bi bi-inbox text-muted opacity-25" style="font-size: 3rem;"></i>
                                <h6 class="text-muted mt-2">Tidak ada data transaksi ditemukan.</h6>
                                <a href="{{ route('transaction.create') }}" class="btn btn-link text-decoration-none mt-1">Buat Transaksi Baru</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-top">
            {{ $transactions->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection