@extends('layout')

@section('content')
<style>
    /* Styling Khusus Tabel Produk */
    .product-img-thumb {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #f1f5f9;
    }
    
    .table-card {
        background: white;
        border-radius: 16px;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 10px rgba(0,0,0,0.02);
        overflow: hidden;
    }

    .table th {
        background: #f8fafc;
        color: #64748b;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 16px;
        border-bottom: 1px solid #e2e8f0;
    }

    .table td {
        vertical-align: middle;
        padding: 12px 16px;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
    }

    .badge-stock {
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .stock-safe { background: #ecfdf5; color: #059669; border: 1px solid #d1fae5; }
    .stock-low { background: #fef2f2; color: #dc2626; border: 1px solid #fee2e2; }

    /* Action Buttons */
    .btn-action {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s;
        border: none;
        text-decoration: none;
    }
    .btn-edit { background: #eff6ff; color: #3b82f6; }
    .btn-edit:hover { background: #3b82f6; color: white; }
    .btn-delete { background: #fff1f2; color: #e11d48; cursor: pointer; }
    .btn-delete:hover { background: #e11d48; color: white; }
</style>

<div class="d-flex flex-column h-100">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark m-0">Manajemen Produk</h4>
            <p class="text-muted small m-0">Kelola menu, harga, dan stok barang.</p>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" style="background: #432818; border: none;">
            <i class="bi bi-plus-lg me-2"></i> Tambah Produk
        </a>
    </div>

    <div class="table-card">
        
        <div class="p-3 border-bottom bg-light d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-box-seam text-muted"></i>
                <span class="fw-bold text-dark small">Total Produk: {{ $products->total() }}</span>
            </div>
            <div style="width: 300px;">
                <form action="{{ route('products.index') }}" method="GET">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Cari nama produk..." value="{{ request('search') }}">
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                @if($product->image && file_exists(public_path('uploads/products/' . $product->image)))
                                    <img src="{{ asset('uploads/products/' . $product->image) }}" 
                                         class="product-img-thumb" 
                                         alt="{{ $product->name }}">
                                @else
                                    <div class="product-img-thumb d-flex align-items-center justify-content-center bg-secondary text-white fw-bold fs-5">
                                        {{ substr($product->name, 0, 1) }}
                                    </div>
                                @endif
                                
                                <div class="d-flex flex-column">
                                    <span class="fw-bold text-dark">{{ $product->name }}</span>
                                    <small class="text-muted" style="font-size: 11px;">SKU: P-{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border text-capitalize">{{ $product->category ?? 'Lainnya' }}</span>
                        </td>
                        <td class="fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>
                            @if($product->stock < 5)
                                <span class="badge-stock stock-low">
                                    <i class="bi bi-exclamation-circle-fill me-1"></i> {{ $product->stock }}
                                </span>
                            @else
                                <span class="badge-stock stock-safe">
                                    {{ $product->stock }} Tersedia
                                </span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('products.edit', $product->id) }}" class="btn-action btn-edit" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                
                                <button type="button" onclick="confirmDelete({{ $product->id }})" class="btn-action btn-delete" title="Hapus">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                                
                                {{-- Form Tersembunyi untuk Hapus --}}
                                <form id="delete-form-{{ $product->id }}" action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-none">
                                    @csrf 
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <i class="bi bi-box2 text-muted opacity-25" style="font-size: 3rem;"></i>
                                <h6 class="text-muted mt-2">Belum ada produk.</h6>
                                <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary mt-2 rounded-pill px-3" style="background:#432818; border:none;">Tambah Sekarang</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3 border-top">
            @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
                {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
            @endif
        </div>
    </div>
</div>

{{-- Memastikan SweetAlert2 ter-load --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Produk?',
            text: "Data produk akan hilang permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        })
    }
</script>
@endsection