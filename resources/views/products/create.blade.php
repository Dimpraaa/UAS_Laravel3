@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark m-0">Tambah Produk Baru</h4>
                <p class="text-muted small m-0">Isi informasi produk dengan lengkap.</p>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-light border shadow-sm rounded-pill px-4 fw-bold text-muted">
                <i class="bi bi-arrow-left me-2"></i> Kembali
            </a>
        </div>

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-4 text-primary"><i class="bi bi-file-text me-2"></i>Informasi Produk</h6>
                            
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted">NAMA PRODUK</label>
                                <input type="text" 
                                       name="name" 
                                       class="form-control form-control-lg fs-6 @error('name') is-invalid @enderror" 
                                       placeholder="Masukkan nama produk" 
                                       value="{{ old('name') }}">
                                @error('name')
                                    <div class="invalid-feedback fw-bold">
                                        <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted">KATEGORI</label>
                                <select name="category" class="form-select form-select-lg fs-6 @error('category') is-invalid @enderror">
                                    <option value="" disabled selected>Pilih Kategori Produk</option>
                                    <option value="coffee" {{ old('category') == 'coffee' ? 'selected' : '' }}>Coffee</option>
                                    <option value="non-coffee" {{ old('category') == 'non-coffee' ? 'selected' : '' }}>Non-Coffee</option>
                                    <option value="makanan" {{ old('category') == 'makanan' ? 'selected' : '' }}>Makanan</option>
                                </select>
                                @error('category')
                                    <div class="invalid-feedback fw-bold">
                                        <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">HARGA JUAL</label>
                                    <div class="input-group has-validation">
                                        <span class="input-group-text bg-light fw-bold text-muted">Rp</span>
                                        <input type="number" 
                                               name="price" 
                                               class="form-control form-control-lg fs-6 @error('price') is-invalid @enderror" 
                                               placeholder="0" 
                                               value="{{ old('price') }}">
                                        @error('price')
                                            <div class="invalid-feedback fw-bold">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <small class="text-muted" style="font-size: 0.75rem;">* Minimal harga harus lebih dari 1 rupiah</small>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-muted">STOK AWAL</label>
                                    <div class="input-group has-validation">
                                        <input type="number" 
                                               name="stock" 
                                               class="form-control form-control-lg fs-6 @error('stock') is-invalid @enderror" 
                                               placeholder="0" 
                                               value="{{ old('stock') }}">
                                        <span class="input-group-text bg-light text-muted">Unit</span>
                                        @error('stock')
                                            <div class="invalid-feedback fw-bold">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <small class="text-muted" style="font-size: 0.75rem;">* Minimal stok harus lebih dari 1</small>
                                </div>
                            </div>

                            <hr class="border-dashed my-4">

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 fw-bold shadow-sm" style="background: #432818; border: none;">
                                    <i class="bi bi-save me-2"></i> Simpan Produk
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center text-center">
                            <h6 class="fw-bold mb-3 text-dark w-100 text-start"><i class="bi bi-image me-2"></i>Foto Produk</h6>
                            
                            <div class="image-preview-box mb-3 d-flex align-items-center justify-content-center bg-light rounded-3 overflow-hidden position-relative @error('image') border border-danger @enderror" style="width: 100%; height: 250px; border: 2px dashed #cbd5e1;">
                                <img id="preview-img" src="#" alt="Preview" style="display: none; width: 100%; height: 100%; object-fit: cover;">
                                
                                <div id="placeholder-text">
                                    <i class="bi bi-cloud-arrow-up text-muted" style="font-size: 3rem;"></i>
                                    <p class="text-muted small mt-2">Klik untuk upload foto</p>
                                </div>
                                
                                <input type="file" name="image" id="image-input" class="position-absolute top-0 start-0 w-100 h-100 opacity-0" style="cursor: pointer;" onchange="previewImage(this)">
                            </div>
                            
                            @error('image')
                                <div class="text-danger small fw-bold mb-2">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted" style="font-size: 0.8rem;">
                                Format: JPG, PNG. Maksimal 2MB.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(input) {
        var preview = document.getElementById('preview-img');
        var placeholder = document.getElementById('placeholder-text');
        
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection