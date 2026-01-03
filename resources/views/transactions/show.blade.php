@extends('layout')

@section('content')
<style>
    /* --- CSS UNTUK TAMPILAN LAYAR (SCREEN) --- */
    .receipt-wrapper {
        background: #e0e0e0;
        padding: 40px 20px;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }

    .receipt-container {
        /* PERUBAHAN DISINI: */
        width: 100%;
        max-width: 450px; /* Kita perlebar di layar agar nyaman dibaca */
        
        background: #fff;
        padding: 20px; /* Padding lebih lega di layar */
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border-radius: 8px; /* Sedikit rounded di layar */
        
        /* Font tetap Monospace */
        font-family: 'Consolas', 'Courier New', Courier, monospace; 
        font-size: 14px; /* Font sedikit lebih besar di layar */
        color: #000;
        line-height: 1.4;
    }

    /* Tombol Aksi */
    .action-panel {
        position: fixed;
        bottom: 30px;
        right: 30px;
        display: flex;
        gap: 10px;
        z-index: 999;
    }

    /* Garis Putus-putus */
    .dashed-line {
        border-bottom: 2px dashed #000; /* Garis lebih tebal di layar */
        margin: 15px 0;
        display: block;
    }

    .fw-bold { font-weight: 700; }
    .text-center { text-align: center; }
    .text-end { text-align: right; }
    
    .item-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
    }

    /* --- CSS KHUSUS SAAT DICETAK (PRINTER) --- */
    @media print {
        @page {
            size: 80mm auto; /* Paksa ukuran kertas printer */
            margin: 0mm;
        }

        html, body {
            width: 80mm !important;
            min-width: 80mm !important;
            max-width: 80mm !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
        }

        /* Sembunyikan elemen UI */
        nav, header, footer, .sidebar, .action-panel, .navbar, .mobile-toggle, .btn, .alert {
            display: none !important;
        }

        .receipt-wrapper {
            width: 80mm !important;
            padding: 0 !important;
            margin: 0 !important;
            background: #fff !important;
            display: block !important;
            min-height: auto !important;
        }

        .receipt-container {
            /* KEMBALIKAN KE UKURAN STRUK ASLI SAAT PRINT */
            width: 100% !important;
            max-width: 80mm !important; 
            
            padding: 2mm 3mm !important; /* Padding tipis untuk hemat kertas */
            border-radius: 0 !important;
            box-shadow: none !important;
            font-size: 11px !important; /* Font diperkecil agar muat 80mm */
            line-height: 1.2 !important;
        }

        .dashed-line {
            border-bottom: 1px dashed #000 !important; /* Garis tipis saat print */
            margin: 5px 0 !important;
        }
        
        .item-row {
            margin-bottom: 2px !important;
        }
        
        /* Reset margin konten utama dari layout */
        .main-content {
            margin: 0 !important;
            padding: 0 !important;
        }
    }
</style>

<div class="receipt-wrapper">
    
    <div class="action-panel">
        <a href="{{ route('history') }}" class="btn btn-secondary rounded-pill shadow-sm px-4">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
        <button onclick="window.print()" class="btn btn-dark rounded-pill shadow-lg px-4" style="background: #432818; border: none;">
            <i class="bi bi-printer-fill me-2"></i>Cetak Struk
        </button>
    </div>

    <div class="receipt-container">
        
        <div class="text-center">
            <h2 class="fw-bold m-0" style="font-size: 1.4em;">KOPIQ CAFE</h2>
            <div>Jl. Teknologi No. 34, Jakarta</div>
            <div>WA: 0812-3456-7890</div>
        </div>

        <div class="dashed-line"></div>

        <div class="item-row">
            <span>{{ $transaction->created_at->format('d/m/y H:i') }}</span>
            <span>Kasir: {{ substr($transaction->user->name ?? 'Admin', 0, 10) }}</span>
        </div>
        <div class="item-row">
            <span>Order: #{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</span>
            <span>Meja: {{ $transaction->table_number ?? '-' }}</span>
        </div>
        <div class="item-row">
            <span class="fw-bold">Pel: {{ substr($transaction->customer_name ?? 'Guest', 0, 20) }}</span>
        </div>

        <div class="dashed-line"></div>

        @foreach($transaction->products as $product)
        <div style="margin-bottom: 5px;">
            <div class="fw-bold">{{ $product->name }}</div>
            <div class="item-row">
                <span style="padding-left: 10px; color: #555;">
                    {{ $product->pivot->quantity }} x {{ number_format($product->pivot->price_at_transaction, 0, ',', '.') }}
                </span>
                <span>{{ number_format($product->pivot->quantity * $product->pivot->price_at_transaction, 0, ',', '.') }}</span>
            </div>
        </div>
        @endforeach

        <div class="dashed-line"></div>

        <div class="item-row">
            <span>Subtotal</span>
            <span>{{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
        </div>

        @if($transaction->discount > 0)
        <div class="item-row text-danger">
            <span>Diskon</span>
            <span>( {{ number_format($transaction->discount, 0, ',', '.') }} )</span>
        </div>
        @endif

        <div class="item-row">
            <span>Pajak (10%)</span>
            <span>{{ number_format($transaction->tax, 0, ',', '.') }}</span>
        </div>

        <div class="dashed-line"></div>

        <div class="item-row" style="font-size: 1.2em; margin: 10px 0;">
            <span class="fw-bold">TOTAL</span>
            <span class="fw-bold">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
        </div>
        
        <div class="item-row">
            <span>Bayar ({{ strtoupper($transaction->payment_method) }})</span>
            <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
        </div>

        <div class="dashed-line"></div>

        <div class="text-center" style="margin-top: 20px;">
            <div class="fw-bold">WIFI: KopiQ_Free</div>
            <div>Pass: kopiqenak123</div>
            <br>
            <div class="fw-bold">** Terima Kasih **</div>
            <small>Simpan struk ini sebagai bukti pembayaran</small>
        </div>
        
        <div class="text-center d-none d-print-block" style="font-size: 9px; margin-top: 20px;">.</div>

    </div>
</div>
@endsection