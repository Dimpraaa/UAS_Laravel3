@extends('layout')

@section('content')
<style>
    /* --- CSS SYSTEM --- */
    body { background-color: #f8f9fa; }
    
    /* Category Tabs */
    .category-tab { cursor: pointer; transition: all 0.3s; border: 1px solid #eef2f6; background: white; color: #64748b; font-weight: 600; font-size: 0.9rem; }
    .category-tab:hover, .category-tab.active { background-color: #432818; color: white; border-color: #432818; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(67, 40, 24, 0.2); }
    
    /* Product Card */
    .product-card { transition: all 0.25s cubic-bezier(0.25, 0.8, 0.25, 1); cursor: pointer; border: 1px solid #f1f5f9; background: white; }
    .product-card:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.08) !important; border-color: #432818; }
    .product-card:active { transform: scale(0.98); }
    
    .product-img { height: 130px; width: 100%; border-radius: 12px 12px 0 0; position: relative; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; font-weight: 800; color: rgba(255,255,255,0.2); overflow: hidden; }
    .stock-badge { position: absolute; top: 10px; right: 10px; background: rgba(255,255,255,0.95); padding: 4px 10px; border-radius: 20px; font-size: 0.7rem; font-weight: 700; color: #432818; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }

    /* Bill Panel */
    .bill-panel { 
        background: white; 
        border-radius: 16px; 
        box-shadow: 0 4px 20px rgba(0,0,0,0.03); 
        /* [PERBAIKAN] Tinggi disesuaikan agar lebih fit ke bawah (sebelumnya 100px) */
        height: calc(100vh - 80px); 
        display: flex; 
        flex-direction: column; 
        border: 1px solid #e2e8f0; 
        overflow: hidden; 
    }
    .bill-header { padding: 15px 20px; background: #fff; border-bottom: 1px solid #f1f5f9; z-index: 10; }
    .bill-items { flex: 1; overflow-y: auto; padding: 15px 20px; background: #fafafa; }
    .bill-footer { padding: 20px; background: #fff; border-top: 1px solid #f1f5f9; box-shadow: 0 -4px 20px rgba(0,0,0,0.02); z-index: 10; }

    /* Input Styles */
    .form-floating > .form-control { border-radius: 10px; border: 1px solid #e2e8f0; height: 50px; min-height: 50px; padding-top: 1.625rem; padding-bottom: 0.625rem; font-weight: 600; }
    .form-floating > .form-control:focus { border-color: #432818; box-shadow: 0 0 0 4px rgba(67, 40, 24, 0.1); }
    
    /* Order Type Toggle */
    .order-type-switch { background: #f1f5f9; padding: 4px; border-radius: 10px; display: flex; margin-bottom: 12px; }
    .type-option { flex: 1; text-align: center; padding: 8px; border-radius: 8px; font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: all 0.2s; color: #64748b; }
    .type-option.active { background: #432818; color: white; box-shadow: 0 2px 5px rgba(67, 40, 24, 0.3); }

    /* Cart Item */
    .cart-item { background: white; border-radius: 12px; padding: 12px; border: 1px solid #f1f5f9; box-shadow: 0 2px 5px rgba(0,0,0,0.02); margin-bottom: 10px; transition: all 0.2s; position: relative; }
    .cart-item:hover { border-color: #432818; }
    
    .qty-control { background: #f8fafc; border-radius: 8px; padding: 2px; display: flex; align-items: center; border: 1px solid #e2e8f0; }
    .qty-btn { width: 26px; height: 26px; display: flex; align-items: center; justify-content: center; border-radius: 6px; border: none; background: white; color: #432818; box-shadow: 0 1px 2px rgba(0,0,0,0.05); }
    .qty-btn:active { transform: scale(0.9); background: #eee; }
    .qty-display { width: 28px; text-align: center; font-weight: 700; font-size: 0.85rem; }

    .action-btn-group { display: flex; gap: 5px; margin-left: 8px; }
    .btn-icon { width: 30px; height: 30px; border-radius: 8px; display: flex; align-items: center; justify-content: center; border: none; transition: 0.2s; }
    .btn-note { background: #fff7ed; color: #ea580c; }
    .btn-note:hover { background: #ea580c; color: white; }
    .btn-trash { background: #fef2f2; color: #ef4444; }
    .btn-trash:hover { background: #ef4444; color: white; }
    
    .item-note { font-size: 0.75rem; color: #ea580c; font-style: italic; margin-top: 4px; display: block; }

    /* Quick Money Buttons */
    .btn-quick-money { border: 1px solid #e2e8f0; background: white; color: #64748b; font-size: 0.8rem; font-weight: 600; padding: 6px; border-radius: 6px; transition: all 0.2s; width: 100%; }
    .btn-quick-money:hover { border-color: #432818; color: #432818; background: #fbf8f6; }
</style>

<div class="row h-100 g-3">
    <div class="col-lg-8 d-flex flex-column">
        <div class="d-flex justify-content-between align-items-center mb-4 pt-2">
            <div>
                <h4 class="fw-bold text-dark m-0">Menu Kasir</h4>
                <p class="text-muted small m-0">Selamat bekerja, {{ Auth::user()->name ?? 'Kasir' }}!</p>
            </div>
            <div class="position-relative" style="width: 300px;">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                <input type="text" id="searchMenu" class="form-control rounded-pill ps-5 border-0 shadow-sm" placeholder="Cari menu (Ketik nama)..." style="background: white;">
            </div>
        </div>

        <div class="d-flex gap-2 mb-4 overflow-auto pb-2 px-1" style="scrollbar-width: none;">
            <div class="category-tab px-4 py-2 rounded-pill shadow-sm active" onclick="filterMenu('all', this)"><i class="bi bi-grid-fill me-1"></i> Semua</div>
            <div class="category-tab px-4 py-2 rounded-pill shadow-sm" onclick="filterMenu('kopi', this)"><i class="bi bi-cup-hot-fill me-1"></i> Coffee</div>
            <div class="category-tab px-4 py-2 rounded-pill shadow-sm" onclick="filterMenu('non-kopi', this)"><i class="bi bi-droplet-fill me-1"></i> Non-Coffee</div>
            <div class="category-tab px-4 py-2 rounded-pill shadow-sm" onclick="filterMenu('makanan', this)"><i class="bi bi-egg-fried me-1"></i> Makanan</div>
        </div>
        
        <div class="row g-3 overflow-auto pe-2" style="max-height: calc(100vh - 180px); padding-bottom: 80px;">
            @foreach($products as $product)
            @php
                $lowerName = strtolower($product->name);
                $category = 'makanan';
                if(str_contains($lowerName, 'kopi') || str_contains($lowerName, 'americano') || str_contains($lowerName, 'latte')) $category = 'kopi';
                elseif(str_contains($lowerName, 'tea') || str_contains($lowerName, 'ice') || str_contains($lowerName, 'jus')) $category = 'non-kopi';
                
                $grad = $category == 'kopi' ? 'linear-gradient(135deg, #432818 0%, #2c1810 100%)' : ($category == 'makanan' ? 'linear-gradient(135deg, #d4a373 0%, #b08968 100%)' : 'linear-gradient(135deg, #64748b 0%, #475569 100%)');
            @endphp
            <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 menu-item" data-category="{{ $category }}" data-name="{{ $lowerName }}">
                <div class="card h-100 border-0 shadow-sm product-card rounded-4" onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->price }}, {{ $product->stock }})">
                    @if($product->image && file_exists(public_path('uploads/products/' . $product->image)))
                        <div class="product-img" style="background: white;">
                            <img src="{{ asset('uploads/products/' . $product->image) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                            <div class="stock-badge shadow-sm">{{ $product->stock }} Stok</div>
                        </div>
                    @else
                        <div class="product-img" style="background: {{ $grad }};">
                            {{ substr($product->name, 0, 1) }}
                            <div class="stock-badge shadow-sm">{{ $product->stock }} Stok</div>
                        </div>
                    @endif

                    <div class="card-body p-3 d-flex flex-column">
                        <h6 class="fw-bold text-dark mb-1 text-truncate">{{ $product->name }}</h6>
                        <div class="mt-auto d-flex justify-content-between align-items-center">
                            <span class="text-primary fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            <i class="bi bi-plus-circle-fill fs-4 text-light text-secondary"></i>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="bill-panel">
            <div class="bill-header">
                <div class="order-type-switch">
                    <div class="type-option active" id="opt-dinein" onclick="setOrderType('dinein')">Dine In</div>
                    <div class="type-option" id="opt-takeaway" onclick="setOrderType('takeaway')">Take Away</div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <h6 class="fw-bold m-0">Order Bill</h6>
                        <span class="badge bg-light text-dark border" id="item-count-badge">0 Item</span>
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-3" id="col-table">
                        <div class="form-floating">
                            <input type="text" id="bill-table" class="form-control" placeholder="No" maxlength="3">
                            <label for="bill-table">Meja</label>
                        </div>
                    </div>
                    <div class="col-9" id="col-customer">
                        <div class="form-floating">
                            <input type="text" id="bill-customer" class="form-control" placeholder="Nama">
                            <label for="bill-customer">Nama Pelanggan</label>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bill-items" id="cart-area">
                <div id="empty-state" class="text-center py-5 mt-4"><h6 class="fw-bold text-muted">Keranjang Kosong</h6></div>
                <div id="cart-items"></div>
            </div>

            <div class="bill-footer">
                <div class="d-flex justify-content-between mb-1 text-muted small"><span>Subtotal</span><span class="fw-bold text-dark" id="cart-subtotal">Rp 0</span></div>
                <div class="d-flex justify-content-between mb-1 text-danger small"><span>Diskon (10%)</span><span class="fw-bold" id="cart-discount">- Rp 0</span></div>
                <div class="d-flex justify-content-between mb-3 text-muted small"><span>Pajak (10%)</span><span class="fw-bold text-dark" id="cart-tax">Rp 0</span></div>
                
                <div class="p-3 bg-light rounded-3 border border-dashed mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div><small class="text-muted fw-bold text-uppercase" style="font-size: 0.7rem;">Total Bayar</small></div>
                        <span class="fw-bold fs-4 text-dark" id="cart-grand-total">Rp 0</span>
                    </div>
                    
                    <button type="button" onclick="showPaymentModal()" class="btn btn-dark w-100 py-2 rounded-3 fw-bold shadow" style="background: #432818; border:none;">
                        Bayar <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="paymentModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <h5 class="modal-title fw-bold">Konfirmasi Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="{{ route('transaction.store') }}" method="POST">
                    @csrf
                    <div id="hidden-cart-inputs"></div>
                    <input type="hidden" name="table_number" id="modal-table-input">
                    <input type="hidden" name="customer_name" id="modal-customer-input">
                    <input type="hidden" name="order_type" id="modal-type-input"> 

                    <div class="text-center mb-4">
                        <small class="text-muted text-uppercase fw-bold">Total Tagihan</small>
                        <h1 class="fw-bold text-dark display-5 m-0" id="modal-total-display">Rp 0</h1>
                    </div>

                    <div class="d-flex gap-2 mb-4 bg-light p-1 rounded-3 border">
                        <input type="radio" class="btn-check" name="payment_method" id="pay-cash" value="cash" checked onchange="togglePayment(this.value)">
                        <label class="btn btn-sm w-50 fw-bold rounded-3 btn-dark" for="pay-cash" id="lbl-cash">Tunai</label>
                        <input type="radio" class="btn-check" name="payment_method" id="pay-qris" value="qris" onchange="togglePayment(this.value)">
                        <label class="btn btn-sm w-50 fw-bold rounded-3" for="pay-qris" id="lbl-qris">QRIS</label>
                    </div>

                    <div id="cash-section">
                        <label class="fw-bold mb-2 small text-muted">UANG DITERIMA</label>
                        <div class="input-group input-group-lg mb-3">
                            <span class="input-group-text bg-white border-end-0 text-muted">Rp</span>
                            <input type="number" id="cash-input" class="form-control border-start-0 ps-1 fw-bold" placeholder="0">
                        </div>
                        
                        <div class="row g-2 mb-3">
                            <div class="col-4"><button type="button" class="btn btn-quick-money" onclick="setCash('exact')">Uang Pas</button></div>
                            <div class="col-4"><button type="button" class="btn btn-quick-money" onclick="setCash(50000)">50.000</button></div>
                            <div class="col-4"><button type="button" class="btn btn-quick-money" onclick="setCash(100000)">100.000</button></div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded-3 border border-dashed">
                            <span class="text-muted fw-bold">Kembalian</span>
                            <span class="fw-bold fs-4 text-success" id="change-display">Rp 0</span>
                        </div>
                    </div>
                    
                    <div id="qris-section" class="d-none text-center py-4 bg-light rounded-3 border border-dashed">
                        <i class="bi bi-qr-code-scan display-1 text-dark opacity-50"></i>
                        <p class="mt-2 fw-bold mb-0">Scan QR Code</p>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-3 rounded-4 fw-bold mt-4" id="btn-process" disabled style="background: #432818; border:none;">Selesaikan Transaksi</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
let cart = {};
let subtotal = 0;
let finalTotal = 0;
let currentOrderType = 'dinein'; 

function setOrderType(type) {
    currentOrderType = type;
    document.getElementById('opt-dinein').className = type === 'dinein' ? 'type-option active' : 'type-option';
    document.getElementById('opt-takeaway').className = type === 'takeaway' ? 'type-option active' : 'type-option';
    
    const colTable = document.getElementById('col-table');
    const colCust = document.getElementById('col-customer');
    
    if(type === 'takeaway') {
        colTable.style.display = 'none';
        colCust.className = 'col-12';
        document.getElementById('bill-table').value = '-';
    } else {
        colTable.style.display = 'block';
        colCust.className = 'col-9';
        if(document.getElementById('bill-table').value === '-') document.getElementById('bill-table').value = '';
    }
}

function addToCart(id, name, price, stock) {
    if(stock <= 0) return Swal.fire({ icon: 'error', title: 'Stok Habis', toast: true, position: 'top-end', showConfirmButton: false, timer: 1500 });
    if(!cart[id]) cart[id] = { name: name, price: price, qty: 1, max: stock, note: '' };
    else {
        if(cart[id].qty >= stock) return Swal.fire({ icon: 'warning', title: 'Stok Maksimal', toast: true, position: 'top-end', showConfirmButton: false, timer: 1500 });
        cart[id].qty++;
    }
    renderCart();
}

function addNote(id) {
    // Pastikan item ada di keranjang sebelum menambah catatan
    if (!cart[id]) return;

    Swal.fire({
        title: 'Catatan untuk ' + cart[id].name,
        input: 'text',
        inputLabel: 'Tambahkan instruksi khusus (misal: Less Sugar, Tanpa Sambal)',
        inputValue: cart[id].note || '',
        placeholder: 'Ketik catatan di sini...',
        showCancelButton: true,
        confirmButtonColor: '#432818',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Simpan Catatan',
        cancelButtonText: 'Batal',
        inputValidator: (value) => {
            if (value.length > 50) {
                return 'Catatan terlalu panjang (maks 50 karakter)';
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Simpan hasil input ke objek cart
            cart[id].note = result.value;
            // Render ulang keranjang untuk menampilkan indikator catatan
            renderCart();
            
            // Notifikasi sukses kecil (Toast)
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
            Toast.fire({
                icon: 'success',
                title: 'Catatan disimpan'
            });
        }
    });
}

function updateQty(id, change) {
    if(cart[id]) {
        cart[id].qty += change;
        if(cart[id].qty <= 0) delete cart[id];
        else if(cart[id].qty > cart[id].max) cart[id].qty = cart[id].max;
    }
    renderCart();
}

function removeItem(id) { delete cart[id]; renderCart(); }
function clearCart() { cart = {}; renderCart(); }

function renderCart() {
    let html = '';
    let inputs = '';
    subtotal = 0;
    let count = 0;

    for(let id in cart) {
        let item = cart[id];
        let itemTotal = item.price * item.qty;
        subtotal += itemTotal;
        count++;

        html += `
        <div class="cart-item d-flex justify-content-between align-items-center">
            <div style="flex:1" class="me-2">
                <div class="fw-bold text-dark text-truncate">${item.name}</div>
                <div class="text-muted small">Rp ${item.price.toLocaleString('id-ID')}</div>
                ${item.note ? `<span class="item-note"><i class="bi bi-pencil-fill me-1" style="font-size:9px;"></i>${item.note}</span>` : ''}
            </div>
            <div class="d-flex align-items-center">
                <div class="qty-control">
                    <button type="button" onclick="updateQty(${id}, -1)" class="qty-btn"><i class="bi bi-dash"></i></button>
                    <div class="qty-display">${item.qty}</div>
                    <button type="button" onclick="updateQty(${id}, 1)" class="qty-btn"><i class="bi bi-plus"></i></button>
                </div>
                <div class="action-btn-group">
                    <button type="button" onclick="addNote(${id})" class="btn-icon btn-note" title="Catatan"><i class="bi bi-pencil-square"></i></button>
                    <button type="button" onclick="removeItem(${id})" class="btn-icon btn-trash" title="Hapus"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        </div>`;
        
        inputs += `<input type="hidden" name="cart[${id}][quantity]" value="${item.qty}">`;
        inputs += `<input type="hidden" name="cart[${id}][note]" value="${item.note}">`; 
    }

    let discount = (subtotal > 100000) ? subtotal * 0.10 : 0;
    let taxableAmount = subtotal - discount;
    let tax = taxableAmount * 0.10;
    finalTotal = taxableAmount + tax;

    document.getElementById('cart-items').innerHTML = html;
    document.getElementById('hidden-cart-inputs').innerHTML = inputs;
    document.getElementById('cart-subtotal').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
    document.getElementById('cart-discount').innerText = discount > 0 ? '- Rp ' + discount.toLocaleString('id-ID') : '- Rp 0';
    document.getElementById('cart-tax').innerText = 'Rp ' + tax.toLocaleString('id-ID');
    document.getElementById('cart-grand-total').innerText = 'Rp ' + finalTotal.toLocaleString('id-ID');
    
    let badge = document.getElementById('item-count-badge');
    if(badge) badge.innerText = count + ' Item';
    
    document.getElementById('empty-state').style.display = count === 0 ? 'block' : 'none';
}

function showPaymentModal() {
    if(Object.keys(cart).length === 0) return Swal.fire({ icon: 'warning', title: 'Keranjang Kosong' });
    
    let tableVal = document.getElementById('bill-table').value;
    if(currentOrderType === 'dinein' && !tableVal) return Swal.fire({ icon: 'info', title: 'Isi Nomor Meja' });

    document.getElementById('modal-table-input').value = tableVal;
    document.getElementById('modal-customer-input').value = document.getElementById('bill-customer').value || 'Guest';
    document.getElementById('modal-type-input').value = currentOrderType;
    document.getElementById('modal-total-display').innerText = 'Rp ' + finalTotal.toLocaleString('id-ID');
    
    document.getElementById('cash-input').value = '';
    document.getElementById('change-display').innerText = 'Rp 0';
    document.getElementById('btn-process').disabled = true;
    document.getElementById('pay-cash').checked = true;
    togglePayment('cash');
    
    const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
    modal.show();
    
    setTimeout(() => { document.getElementById('cash-input').focus(); }, 500);
}

function togglePayment(method) {
    let btn = document.getElementById('btn-process');
    let lblCash = document.getElementById('lbl-cash');
    let lblQris = document.getElementById('lbl-qris');
    if(method === 'qris') {
        document.getElementById('cash-section').classList.add('d-none');
        document.getElementById('qris-section').classList.remove('d-none');
        btn.disabled = false;
        lblQris.classList.add('btn-dark'); lblCash.classList.remove('btn-dark');
    } else {
        document.getElementById('cash-section').classList.remove('d-none');
        document.getElementById('qris-section').classList.add('d-none');
        validateCash();
        lblCash.classList.add('btn-dark'); lblQris.classList.remove('btn-dark');
    }
}

function setCash(amount) {
    document.getElementById('cash-input').value = amount === 'exact' ? Math.ceil(finalTotal) : amount;
    validateCash();
}

function validateCash() {
    let cash = parseInt(document.getElementById('cash-input').value) || 0;
    let change = cash - finalTotal;
    let btn = document.getElementById('btn-process');
    let changeEl = document.getElementById('change-display');
    if(change >= 0) {
        changeEl.innerText = 'Rp ' + change.toLocaleString('id-ID');
        changeEl.className = 'fw-bold fs-4 text-success';
        btn.disabled = false;
    } else {
        changeEl.innerText = 'Kurang Rp ' + Math.abs(change).toLocaleString('id-ID');
        changeEl.className = 'fw-bold fs-4 text-danger';
        btn.disabled = true;
    }
}
document.getElementById('cash-input').addEventListener('input', validateCash);

function filterMenu(cat, el) {
    document.querySelectorAll('.category-tab').forEach(e => e.classList.remove('active')); el.classList.add('active');
    document.querySelectorAll('.menu-item').forEach(i => i.style.display = (cat === 'all' || i.dataset.category === cat) ? 'block' : 'none');
}
document.getElementById('searchMenu').addEventListener('keyup', function() {
    let val = this.value.toLowerCase();
    document.querySelectorAll('.menu-item').forEach(i => i.style.display = i.dataset.name.includes(val) ? 'block' : 'none');
});

window.onload = function() {
    document.getElementById('searchMenu').focus();
};
</script>
@endsection