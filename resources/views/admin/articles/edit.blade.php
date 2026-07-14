@extends('layouts.app_admin')

@section('content')
<!-- Tailwind & Icon -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />

<!-- header_scripts -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">

<script id="tailwind-config">
    tailwind.config = {
        theme: {
            extend: {
                "colors": {
                    "error": "#ba1a1a",
                    "outline-variant": "#bfcaba",
                    "primary": "#0d631b",
                    "outline": "#707a6c",
                    "surface-container-low": "#f3f3f3",
                    "surface-container-high": "#e8e8e8",
                    "surface-container-lowest": "#ffffff",
                    "on-surface": "#1a1c1c",
                    "on-surface-variant": "#40493d",
                    "secondary": "#7a5649"
                },
                "spacing": { "margin-desktop": "32px", "gutter": "24px" },
                "fontFamily": { "body-md": ["Inter"], "headline-lg": ["Playfair Display"], "headline-md": ["Playfair Display"] }
            }
        }
    }
</script>

<style>
    .note-editor.note-frame {
        border: 1px solid #bfcaba !important;
        border-radius: 0.5rem !important;
        overflow: hidden !important;
    }
    .note-toolbar {
        background-color: #f3f3f3 !important;
        border-bottom: 1px solid #bfcaba !important;
    }
</style>

<div class="w-full p-margin-desktop space-y-gutter min-h-screen">
    <header class="mb-6">
        <nav class="flex items-center gap-2 text-[12px] text-outline mb-2">
            <a class="hover:text-primary transition-colors" href="#">CMS</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <a class="hover:text-primary transition-colors" href="{{ route('admin.articles.index') }}">Articles</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-primary font-bold">Edit Article</span>
        </nav>
        <h2 class="font-headline-lg text-3xl font-bold text-on-surface">Edit Artikel</h2>
        <p class="font-body-md text-sm text-on-surface-variant mt-1">Perbarui atau sunting data tulisan agar informasi tetap akurat.</p>
    </header>

    <div class="grid grid-cols-12 gap-gutter">
        <div class="col-span-12 lg:col-span-8">
            <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden">
                <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="p-8 space-y-5">
                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-on-surface-variant block" for="art_title">Judul Artikel</label>
                            <input class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-primary focus:border-primary" id="art_title" name="title" type="text" value="{{ old('title', $article->title) }}">
                            @error('title') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-on-surface-variant block" for="category_id">Kategori Topik</label>
                            <select class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-primary focus:border-primary bg-white" id="category_id" name="category_id">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1">
                            <label class="text-sm font-semibold text-on-surface-variant block" for="art_content">Isi Lengkap Artikel</label>
                            <div class="@error('content') border border-error rounded-lg p-0.5 @enderror">
                                <!-- Menggunakan class texteditor sesuai petunjuk -->
                                <textarea id="art_content" class="texteditor" name="content">{{ old('content', $article->content) }}</textarea>
                            </div>
                            @error('content') <p class="text-error text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-semibold text-on-surface-variant block" for="image">Ganti Foto Cover</label>
                            @if($article->image)
                                <div class="p-2 bg-surface-container-low rounded-lg inline-block border border-outline-variant">
                                    <p class="text-[10px] text-outline font-bold uppercase mb-1">Cover Aktif:</p>
                                    <img src="{{ asset('storage/' . $article->image) }}" class="h-20 w-36 object-cover rounded">
                                </div>
                            @endif
                            <input type="file" id="image" name="image" accept="image/*" class="w-full border border-outline-variant rounded-lg p-2.5 bg-white">
                            <p class="text-xs text-outline">Biarkan kosong jika tidak ingin mengubah cover artikel.</p>
                        </div>
                    </div>

                    <div class="bg-surface-container-low px-8 py-5 flex items-center justify-end gap-4 border-t border-outline-variant">
                        <a href="{{ route('admin.articles.index') }}" class="px-6 py-2.5 rounded-lg border border-secondary text-secondary font-medium hover:bg-secondary/5 transition-all">Batal</a>
                        <button type="submit" class="px-8 py-2.5 rounded-lg bg-primary text-white font-medium hover:bg-primary-container transition-all shadow-md">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-span-12 lg:col-span-4">
            <div class="bg-white p-6 rounded-xl border border-outline-variant shadow-sm sticky top-6 space-y-4">
                <h3 class="text-sm font-bold text-on-surface-variant flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">visibility</span> Live Preview Blog Card
                </h3>
                <div class="rounded-xl overflow-hidden border border-outline-variant/40 bg-white shadow-sm flex flex-col">
                    <div class="h-44 bg-surface-container-high relative overflow-hidden">
                        <img id="preview_img" class="w-full h-full object-cover" src="{{ asset('storage/' . $article->image) }}" alt="Cover">
                        <span id="preview_cate" class="absolute top-3 left-3 bg-primary text-white text-[9px] font-bold uppercase px-2 py-0.5 rounded border">Topik</span>
                    </div>
                    <div class="p-5 space-y-2 flex-1">
                        <h4 id="preview_title" class="font-headline-md text-lg font-bold text-on-surface line-clamp-2 leading-tight">{{ old('title', $article->title) }}</h4>
                        <p id="preview_text" class="text-xs text-on-surface-variant line-clamp-3 leading-relaxed">Pratinjau isi paragraf tulisan...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- footer_scripts -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>
<script>
    $(document).ready(function () {
        $('.texteditor').summernote({
            height: 300,
            placeholder: 'Tulis konten di sini...',
            callbacks: {
                onInit: function() {
                    // Isi teks preview awal saat halaman edit terbuka pertama kali
                    updatePreview($('.texteditor').summernote('code'));
                },
                onChange: function(contents, $editable) {
                    updatePreview(contents);
                }
            }
        });
    });

    function updatePreview(htmlData) {
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = htmlData;
        document.getElementById('preview_text').textContent = tempDiv.textContent || tempDiv.innerText || "Pratinjau isi paragraf tulisan...";
    }

    // Vanilla JS untuk preview Title, Kategori, dan Gambar
    const titleInput = document.getElementById('art_title');
    const previewTitle = document.getElementById('preview_title');
    const cateSelect = document.getElementById('category_id');
    const previewCate = document.getElementById('preview_cate');
    const imageInput = document.getElementById('image');
    const previewImg = document.getElementById('preview_img');

    titleInput.addEventListener('input', (e) => previewTitle.textContent = e.target.value || "Judul Tulisan Kamu");
    
    if(cateSelect && cateSelect.selectedIndex >= 0) {
        previewCate.textContent = cateSelect.options[cateSelect.selectedIndex].text;
    }
    
    cateSelect.addEventListener('change', (e) => {
        if(e.target.selectedIndex >= 0) {
            previewCate.textContent = e.target.options[e.target.selectedIndex].text;
        }
    });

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