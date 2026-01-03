@extends('layout')

@section('content')
<style>
    /* --- DASHBOARD V2.1 CLEAN STYLE --- */
    
    .welcome-card {
        background: linear-gradient(135deg, #432818 0%, #2c1810 100%);
        color: white;
        border-radius: 16px;
        padding: 2rem;
        position: relative;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 10px 20px rgba(67, 40, 24, 0.15);
    }
    
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        border: 1px solid #f1f5f9;
        transition: transform 0.2s;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .stat-card:hover { transform: translateY(-3px); border-color: #e2e8f0; }
    
    .icon-square {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }

    .chart-box {
        background: white;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 2px 4px rgba(0,0,0,0.01);
    }

    /* Side Panel Widgets (Compact) */
    .widget-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #f1f5f9;
        overflow: hidden;
        margin-bottom: 24px;
    }
    .widget-header {
        padding: 15px 20px;
        border-bottom: 1px solid #f8fafc;
        background: #fff;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    /* Feed Item */
    .feed-item {
        padding: 12px 20px;
        border-bottom: 1px dashed #e2e8f0;
        display: flex;
        align-items: center;
    }
    .feed-item:last-child { border-bottom: none; }
    .feed-avatar {
        width: 32px;
        height: 32px;
        background: #f1f5f9;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        color: #64748b;
        margin-right: 12px;
    }
</style>

<div class="row g-4">
    
    <div class="col-xl-8 col-lg-8">
        
        <div class="welcome-card d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold mb-1">Dashboard</h2>
                <p class="mb-0 opacity-75">Ringkasan performa penjualan KopiQ.</p>
            </div>
            <div class="d-none d-md-block">
                <a href="{{ route('transaction.create') }}" class="btn btn-light text-dark fw-bold rounded-pill px-4 shadow-sm">
                    <i class="bi bi-plus-lg me-2"></i> Transaksi Baru
                </a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-card shadow-sm">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <small class="text-muted fw-bold text-uppercase">Pendapatan</small>
                        <div class="icon-square bg-success bg-opacity-10 text-success"><i class="bi bi-wallet2"></i></div>
                    </div>
                    <h4 class="fw-bold text-dark m-0">Rp {{ number_format($todaySales, 0, ',', '.') }}</h4>
                    <small class="text-muted" style="font-size: 11px;">Hari ini</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card shadow-sm">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <small class="text-muted fw-bold text-uppercase">Transaksi</small>
                        <div class="icon-square bg-primary bg-opacity-10 text-primary"><i class="bi bi-receipt"></i></div>
                    </div>
                    <h4 class="fw-bold text-dark m-0">{{ number_format($totalTransactions) }}</h4>
                    <small class="text-muted" style="font-size: 11px;">Total Order</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card shadow-sm">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <small class="text-muted fw-bold text-uppercase">Terlaris</small>
                        <div class="icon-square bg-warning bg-opacity-10 text-warning"><i class="bi bi-star-fill"></i></div>
                    </div>
                    <h5 class="fw-bold text-dark m-0 text-truncate">{{ $productName }}</h5>
                    <small class="text-muted" style="font-size: 11px;">{{ $productSold }} Terjual</small>
                </div>
            </div>
        </div>

        <div class="chart-box">
            <h6 class="fw-bold mb-4">Tren Penjualan (7 Hari Terakhir)</h6>
            <div id="salesChart"></div>
        </div>

    </div>

    <div class="col-xl-4 col-lg-4">
        
        <div class="widget-card shadow-sm">
            <div class="widget-header">
                <h6 class="fw-bold m-0">Transaksi Terakhir</h6>
                <a href="{{ route('history') }}" class="text-decoration-none small text-muted">Lihat Semua</a>
            </div>
            <div class="d-flex flex-column">
                @forelse($recentTransactions as $trx)
                <div class="feed-item">
                    <div class="feed-avatar">
                        <i class="bi bi-bag"></i>
                    </div>
                    <div style="flex: 1;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark" style="font-size: 0.85rem;">#{{ $trx->id }} - {{ substr($trx->customer_name ?? 'Guest', 0, 10) }}</span>
                            <span class="text-success fw-bold" style="font-size: 0.8rem;">+{{ number_format($trx->total_amount/1000, 0) }}k</span>
                        </div>
                        
                        {{-- [PERUBAHAN] Menambahkan Status Dine In / Take Away --}}
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <small class="text-muted" style="font-size: 10px;">
                                {{ $trx->created_at->diffForHumans() }} • {{ ucfirst($trx->payment_method) }}
                            </small>
                            
                            @if($trx->table_number && $trx->table_number !== '-')
                                <span class="badge bg-warning bg-opacity-10 text-warning" style="font-size: 9px;">Dine In</span>
                            @else
                                <span class="badge bg-info bg-opacity-10 text-info" style="font-size: 9px;">Take Away</span>
                            @endif
                        </div>

                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4 small">Belum ada transaksi.</div>
                @endforelse
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
    // --- CHART AREA (PENJUALAN) ---
    const rawData = @json($chartData);
    
    const dates = rawData.map(item => {
        const d = new Date(item.date);
        return d.toLocaleDateString('id-ID', {day: '2-digit', month: 'short'}); 
    });
    
    const totals = rawData.map(item => parseInt(item.total));

    var optionsArea = {
        series: [{
            name: 'Omzet',
            data: totals
        }],
        chart: {
            type: 'area',
            height: 280,
            toolbar: { show: false },
            fontFamily: 'Inter, sans-serif',
            zoom: { enabled: false }
        },
        colors: ['#432818'], // Warna Coklat Kopi
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.05,
                stops: [0, 90, 100]
            }
        },
        dataLabels: { enabled: false },
        stroke: {
            curve: 'smooth',
            width: 2
        },
        xaxis: {
            categories: dates,
            axisBorder: { show: false },
            axisTicks: { show: false },
            labels: {
                style: { colors: '#94a3b8', fontSize: '10px' }
            }
        },
        yaxis: {
            labels: {
                style: { colors: '#94a3b8', fontSize: '10px' },
                formatter: function (val) {
                    if (val >= 1000000) return (val / 1000000).toFixed(1) + "jt";
                    if (val >= 1000) return (val / 1000).toFixed(0) + "k";
                    return val;
                }
            }
        },
        grid: {
            borderColor: '#f1f5f9',
            strokeDashArray: 4,
            yaxis: { lines: { show: true } },
            xaxis: { lines: { show: false } }
        },
        tooltip: {
            theme: 'light',
            y: {
                formatter: function (val) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
                }
            }
        },
        markers: {
            size: 4,
            colors: ['#fff'],
            strokeColors: '#432818',
            strokeWidth: 2,
            hover: { size: 6 }
        }
    };

    var chart = new ApexCharts(document.querySelector("#salesChart"), optionsArea);
    chart.render();
</script>
@endsection