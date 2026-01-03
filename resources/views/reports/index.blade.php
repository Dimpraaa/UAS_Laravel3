@extends('layout')

@section('content')
<div class="d-flex flex-column h-100">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark m-0">Laporan Penjualan</h4>
            <p class="text-muted small m-0">Rekapitulasi pendapatan dan transaksi toko.</p>
        </div>
        <button class="btn btn-outline-dark rounded-pill px-4 fw-bold shadow-sm" onclick="window.print()">
            <i class="bi bi-printer me-2"></i> Cetak Laporan
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <form action="{{ route('report') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">DARI TANGGAL</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-muted">SAMPAI TANGGAL</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate->format('Y-m-d') }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100 fw-bold" style="background: #432818; border: none;">
                        <i class="bi bi-filter me-2"></i> Tampilkan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 text-white" style="background: linear-gradient(135deg, #432818, #6f4e37);">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="opacity-75 small text-uppercase fw-bold">Total Omzet</span>
                        <i class="bi bi-wallet2 fs-4 opacity-50"></i>
                    </div>
                    <h2 class="fw-bold m-0">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</h2>
                    <small class="opacity-75">Periode: {{ $startDate->format('d M') }} - {{ $endDate->format('d M Y') }}</small>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 bg-white text-dark">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-muted small text-uppercase fw-bold">Total Transaksi</span>
                        <i class="bi bi-receipt fs-4 text-primary"></i>
                    </div>
                    <h2 class="fw-bold m-0">{{ $totalTransaksi }}</h2>
                    <small class="text-muted">Transaksi berhasil</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-white p-4 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="fw-bold m-0 text-dark">Rincian Transaksi</h6>
            <small class="text-muted">Menampilkan {{ $transactions->count() }} dari {{ $transactions->total() }} data</small>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-muted small text-uppercase">ID Transaksi</th>
                        <th class="py-3 text-muted small text-uppercase">Waktu</th>
                        <th class="py-3 text-muted small text-uppercase">Pelanggan</th>
                        <th class="py-3 text-muted small text-uppercase">Metode</th>
                        <th class="pe-4 py-3 text-end text-muted small text-uppercase">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                    <tr>
                        <td class="ps-4 fw-bold text-primary">#{{ $trx->id }}</td>
                        <td>{{ $trx->created_at->format('d M Y, H:i') }} WIB</td>
                        <td>{{ $trx->customer_name ?? 'Guest' }}</td>
                        <td>
                            @if($trx->payment_method == 'cash')
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">TUNAI</span>
                            @else
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">QRIS</span>
                            @endif
                        </td>
                        <td class="pe-4 text-end fw-bold">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-file-earmark-x text-muted opacity-25" style="font-size: 3rem;"></i>
                            <h6 class="text-muted mt-2">Tidak ada data penjualan pada periode ini.</h6>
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

<style>
    @media print {
        .btn, .sidebar, .mobile-toggle, .card-header small, .border-top { display: none !important; }
        .main-content { margin: 0 !important; padding: 0 !important; }
        body { background: white; }
    }
</style>
@endsection