@extends('layouts.app_admin')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">

<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
    tailwind.config = {
        theme: {
            extend: {
                "colors": {
                    "error": "#ba1a1a",
                    "surface-container-low": "#f3f3f3",
                    "secondary": "#7a5649",
                    "outline-variant": "#bfcaba",
                    "primary": "#0d631b",
                    "outline": "#707a6c",
                    "surface-container-high": "#e8e8e8",
                    "surface-container-lowest": "#ffffff",
                    "on-surface": "#1a1c1c",
                    "on-surface-variant": "#40493d",
                    "secondary-container": "#ffdbcf",
                    "on-secondary-container": "#795548",
                    "on-secondary-fixed-variant": "#603f33"
                },
                "spacing": { "margin-desktop": "32px", "gutter": "24px" },
                "fontFamily": { "body-md": ["Inter"], "headline-lg": ["Playfair Display"], "headline-md": ["Playfair Display"] }
            }
        }
    }
</script>

<style>
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
    /* Memperbaiki konflik reset CSS Tailwind terhadap komponen toolbar Summernote */
    .note-editor .note-btn { background-color: transparent !important; color: #333 !important; padding: 4px 8px !important; border: 1px solid transparent !important; }
    .note-editor .note-btn:hover { background-color: #f5f5f5 !important; }
    .note-editor p { margin: 0 !important; padding: 0 !important; }
</style>

<div class="w-full p-margin-desktop space-y-gutter min-h-screen">
    <header class="mb-6">
        <nav class="flex items-center gap-2 text-[12px] text-outline mb-2">
            <a class="hover:text-primary transition-colors" href="#">CMS</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <a class="hover:text-primary transition-colors" href="{{ route('admin.destinations.index') }}">Destinations</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-primary font-bold">Create Destination</span>
        </nav>
        <h2 class="font-headline-lg text-3xl font-bold text-on-surface">Tambah Destinasi Wisata</h2>
        <p class="font-body-md text-sm text-on-surface-variant mt-1">Publikasikan titik wisata baru lengkap dengan informasi harga tiket dan lokasinya.</p>
    </header>

    <div class="grid grid-cols-12 gap-gutter">
        <div class="col-span-12 lg:col-span-8">
            <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden">
                <form action="{{ route('admin.destinations.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="p-8 space-y-5">
                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-on-surface-variant block" for="dest_name">Nama Destinasi</label>
                            <input class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-primary focus:border-primary @error('name') border-error focus:ring-error @enderror" id="dest_name" name="name" type="text" value="{{ old('name') }}" placeholder="e.g. Kete Kesu">
                            @error('name') <p class="text-error text-xs flex items-center gap-1 mt-1"><span class="material-symbols-outlined text-[14px]">error</span>{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-on-surface-variant block" for="category_id">Kategori Wisata</label>
                            <div class="relative">
                                <select class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-primary focus:border-primary bg-white" id="category_id" name="category_id">
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-on-surface-variant block" for="dest_location">Lokasi / Alamat</label>
                            <input class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-primary focus:border-primary" id="dest_location" name="location" type="text" value="{{ old('location') }}" placeholder="e.g. Kesu, Kabupaten Toraja Utara">
                            @error('location') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-on-surface-variant block" for="dest_price">Harga Tiket Masuk (Rp)</label>
                            <input class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-primary focus:border-primary" id="dest_price" name="ticket_price" type="number" value="{{ old('ticket_price', 0) }}">
                            @error('ticket_price') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-on-surface-variant block" for="dest_desc">Deskripsi Lengkap</label>
                            <div class="bg-white rounded-lg overflow-hidden border border-outline-variant">
                                <textarea class="texteditor w-full" id="dest_desc" name="description">{{ old('description') }}</textarea>
                            </div>
                            @error('description') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-on-surface-variant block" for="image">Cover Image</label>
                            <input type="file" id="image" name="image" accept="image/*" class="w-full border border-outline-variant rounded-lg p-2.5 bg-white">
                            @error('image') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="bg-surface-container-low px-8 py-5 flex items-center justify-end gap-4 border-t border-outline-variant">
                        <a href="{{ route('admin.destinations.index') }}" class="px-6 py-2.5 rounded-lg border border-secondary text-secondary font-medium hover:bg-secondary/5 transition-all text-center">Batal</a>
                        <button type="submit" class="px-8 py-2.5 rounded-lg bg-primary text-white font-medium hover:bg-primary-container transition-all shadow-md">Simpan Destinasi</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-span-12 lg:col-span-4 space-y-6">
            <div class="bg-[#ffdbcf] p-6 rounded-xl border border-secondary/20 shadow-sm">
                <div class="flex items-center gap-3 mb-3 text-[#795548] font-bold">
                    <span class="material-symbols-outlined">lightbulb</span>
                    <h3 class="text-sm uppercase tracking-wide">Tips Konten</h3>
                </div>
                <p class="text-sm text-[#603f33] leading-relaxed">Gunakan foto beresolusi lanskap (*landscape*) terbaik untuk memikat wisatawan saat halaman depan dimuat.</p>
            </div>

            <div class="bg-white p-6 rounded-xl border border-outline-variant shadow-sm">
                <h3 class="text-sm font-bold text-on-surface-variant mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">visibility</span> Live Preview Card
                </h3>
                <div class="rounded-lg overflow-hidden border border-outline-variant/30 shadow-sm">
                    <div class="h-44 bg-surface-container-high relative">
                        <img id="preview_img" alt="Preview" class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1542224566-6e85f2e6772f?q=80&w=600"/>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4 text-white">
                            <span id="preview_cate" class="bg-primary text-[10px] px-2 py-0.5 rounded font-bold uppercase">Kategori</span>
                            <h4 class="font-headline-md text-xl leading-tight mt-1 break-words" id="preview_name">Nama Destinasi</h4>
                            <p class="text-[11px] text-gray-300 flex items-center gap-0.5 mt-1"><span class="material-symbols-outlined text-[12px]">location_on</span> <span id="preview_loc">Lokasi Tempat</span></p>
                            <p class="text-xs font-bold text-yellow-400 mt-0.5" id="preview_price">Rp 0</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

<script>
    $(document).ready(function() {
        $('.texteditor').summernote({
            height: 250,
            placeholder: 'Tuliskan cerita sejarah atau daya tarik wisata ini...',
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
    });

    const nameInput = document.getElementById('dest_name');
    const previewName = document.getElementById('preview_name');
    const cateSelect = document.getElementById('category_id');
    const previewCate = document.getElementById('preview_cate');
    const locInput = document.getElementById('dest_location');
    const previewLoc = document.getElementById('preview_loc');
    const priceInput = document.getElementById('dest_price');
    const previewPrice = document.getElementById('preview_price');
    const imageInput = document.getElementById('image');
    const previewImg = document.getElementById('preview_img');

    nameInput.addEventListener('input', (e) => previewName.textContent = e.target.value || "Nama Destinasi");
    locInput.addEventListener('input', (e) => previewLoc.textContent = e.target.value || "Lokasi Tempat");
    priceInput.addEventListener('input', (e) => {
        const val = parseInt(e.target.value) || 0;
        previewPrice.textContent = "Rp " + val.toLocaleString('id-ID');
    });
    
    if(cateSelect.options.length > 0) previewCate.textContent = cateSelect.options[cateSelect.selectedIndex].text;
    cateSelect.addEventListener('change', (e) => previewCate.textContent = e.target.options[e.target.selectedIndex].text);

    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) { previewImg.setAttribute('src', e.target.result); }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection