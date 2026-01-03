@extends('layout')

@section('title', 'Pengaturan Toko')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-11">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-dark m-0">Profil Toko</h4>
                <p class="text-muted small m-0">Sesuaikan identitas cafe Anda yang muncul di sistem dan struk.</p>
            </div>
        </div>

        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4">
                            <h6 class="fw-bold mb-4 text-primary"><i class="bi bi-shop me-2"></i>Informasi Umum</h6>
                            
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">NAMA TOKO</label>
                                <input type="text" name="shop_name" class="form-control form-control-lg fs-6" 
                                       placeholder="Contoh: KopiQ POS" value="{{ $setting->shop_name }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold text-muted">NOMOR TELEPON</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-telephone"></i></span>
                                    <input type="text" name="shop_phone" class="form-control fs-6" 
                                           placeholder="0812xxxx" value="{{ $setting->shop_phone }}">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label small fw-bold text-muted">ALAMAT LENGKAP</label>
                                <textarea name="shop_address" class="form-control fs-6" rows="4" 
                                          placeholder="Jl. Raya Coffee No. 1...">{{ $setting->shop_address }}</textarea>
                            </div>

                            <hr class="border-dashed my-4">

                            <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 fw-bold shadow-sm" style="background: #432818; border: none;">
                                <i class="bi bi-check-circle me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-4 text-center">
                            <h6 class="fw-bold mb-3 text-dark text-start"><i class="bi bi-image me-2"></i>Logo Toko</h6>
                            
                            <div class="image-preview-box mb-3 d-flex align-items-center justify-content-center bg-light rounded-4 overflow-hidden position-relative" 
                                 style="width: 100%; height: 250px; border: 2px dashed #cbd5e1; cursor: pointer;">
                                
                                @if($setting->shop_logo)
                                    <img id="preview-logo" src="{{ asset('uploads/logo/'.$setting->shop_logo) }}" style="width: 100%; height: 100%; object-fit: contain;">
                                @else
                                    <img id="preview-logo" src="#" style="display: none; width: 100%; height: 100%; object-fit: contain;">
                                    <div id="placeholder-logo">
                                        <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                        <p class="text-muted small mt-2">Belum ada logo</p>
                                    </div>
                                @endif
                                
                                <input type="file" name="shop_logo" class="position-absolute top-0 start-0 w-100 h-100 opacity-0" 
                                       style="cursor: pointer;" onchange="previewFile(this)">
                            </div>
                            
                            <p class="small text-muted mb-0">Disarankan format PNG transparan dengan ukuran maksimal 1MB.</p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function previewFile(input) {
        var preview = document.getElementById('preview-logo');
        var placeholder = document.getElementById('placeholder-logo');
        
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                if(placeholder) placeholder.style.display = 'none';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection