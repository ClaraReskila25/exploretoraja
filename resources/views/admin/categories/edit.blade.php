@extends('layouts.app_admin')

@section('content')
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
    tailwind.config = {
        darkMode: "class",
        theme: {
            extend: {
                "colors": {
                    "on-error-container": "#93000a",
                    "error": "#ba1a1a",
                    "surface-container": "#eeeeee",
                    "error-container": "#ffdad6",
                    "surface-container-low": "#f3f3f3",
                    "surface-bright": "#f9f9f9",
                    "secondary": "#7a5649",
                    "surface-variant": "#e2e2e2",
                    "on-primary-fixed-variant": "#005312",
                    "primary-fixed-dim": "#88d982",
                    "on-secondary": "#ffffff",
                    "outline-variant": "#bfcaba",
                    "surface-tint": "#1b6d24",
                    "on-tertiary-fixed-variant": "#5b4300",
                    "on-tertiary-container": "#ffefd6",
                    "background": "#f9f9f9",
                    "on-secondary-container": "#795548",
                    "tertiary": "#6d5100",
                    "primary": "#0d631b",
                    "surface-container-high": "#e8e8e8",
                    "outline": "#707a6c",
                    "secondary-fixed": "#ffdbcf",
                    "on-primary-container": "#cbffc2",
                    "inverse-primary": "#88d982",
                    "tertiary-container": "#8c6800",
                    "surface-container-highest": "#e2e2e2",
                    "on-tertiary": "#ffffff",
                    "tertiary-fixed-dim": "#fabd00",
                    "surface-container-lowest": "#ffffff",
                    "surface-dim": "#dadada",
                    "on-secondary-fixed-variant": "#603f33",
                    "on-secondary-fixed": "#2e150b",
                    "inverse-on-surface": "#f1f1f1",
                    "inverse-surface": "#2f3131",
                    "surface": "#f9f9f9",
                    "secondary-container": "#fdcdbc",
                    "on-primary": "#ffffff",
                    "on-error": "#ffffff",
                    "on-surface": "#1a1c1c",
                    "primary-fixed": "#a3f69c",
                    "on-surface-variant": "#40493d",
                    "secondary-fixed-dim": "#ebbcac",
                    "on-primary-fixed": "#002204",
                    "on-tertiary-fixed": "#261a00",
                    "tertiary-fixed": "#ffdf9e",
                    "primary-container": "#2e7d32",
                    "on-background": "#1a1c1c"
                },
                "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
                },
                "spacing": {
                    "margin-mobile": "16px",
                    "container-max-width": "1440px",
                    "gutter": "24px",
                    "margin-desktop": "32px",
                    "sidebar-width": "280px",
                    "base": "8px"
                },
                "fontFamily": {
                    "body-lg": ["Inter"],
                    "label-md": ["Inter"],
                    "label-sm": ["Inter"],
                    "headline-lg-mobile": ["Playfair Display"],
                    "display-lg": ["Playfair Display"],
                    "headline-lg": ["Playfair Display"],
                    "body-md": ["Inter"],
                    "headline-md": ["Playfair Display"]
                },
                "fontSize": {
                    "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                    "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "500"}],
                    "label-sm": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}],
                    "headline-lg-mobile": ["28px", {"lineHeight": "36px", "fontWeight": "700"}],
                    "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "headline-lg": ["32px", {"lineHeight": "40px", "fontWeight": "700"}],
                    "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                    "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}]
                }
            },
        },
    }
</script>

<style>
    .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
</style>

<div class="w-full p-margin-desktop space-y-gutter min-h-screen">
    <header class="mb-6">
        <nav class="flex items-center gap-2 text-label-sm font-label-sm text-outline mb-2">
            <a class="hover:text-primary transition-colors" href="#">CMS</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <a class="hover:text-primary transition-colors" href="{{ route('admin.categories.index') }}">Categories</a>
            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
            <span class="text-primary font-bold">Edit Category</span>
        </nav>
        <h2 class="font-headline-lg text-headline-lg text-on-surface">Edit Category: {{ $category->name }}</h2>
        <p class="font-body-md text-body-md text-on-surface-variant mt-1 max-w-2xl">
            Perbarui data kategori pengelompokan. Pastikan perubahan nama tidak merusak struktur navigasi utama yang sudah ada.
        </p>
    </header>

    <div class="grid grid-cols-12 gap-gutter">
        <div class="col-span-12 lg:col-span-8">
            <div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden border border-outline-variant">
                
                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT') 
                    
                    <div class="p-8 space-y-6">
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant block" for="category_name">Category Name</label>
                            <input 
                                class="w-full px-4 py-3 rounded-lg text-body-md font-body-md bg-white border transition-all placeholder:text-outline/50 @error('name') border-error focus:ring-error focus:border-error @else border-outline-variant focus:ring-primary focus:border-primary @enderror" 
                                id="category_name" 
                                name="name" 
                                placeholder="e.g. Traditional Rituals" 
                                type="text" 
                                value="{{ old('name', $category->name) }}"
                            />
                            @error('name')
                                <p class="text-error font-label-sm text-label-sm flex items-center gap-1 core-error-msg mt-1">
                                    <span class="material-symbols-outlined text-[16px]">error</span>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant block" for="slug">URL Slug</label>
                            <div class="relative">
                                <input 
                                    class="w-full pl-4 pr-10 py-3 rounded-lg border border-outline-variant bg-surface-container-low text-outline font-body-md text-body-md cursor-not-allowed" 
                                    readonly 
                                    id="slug" 
                                    name="slug" 
                                    type="text" 
                                    value="{{ old('slug', $category->slug) }}"
                                />
                                <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline text-[20px]">lock</span>
                            </div>
                            <p class="font-label-sm text-label-sm text-outline/80">Slug dikunci untuk menjaga integritas URL SEO artikel/destinasi yang sudah terbit.</p>
                        </div>

                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant block" for="category_type">Category Type</label>
                            <div class="relative">
                                <select class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-primary focus:border-primary appearance-none bg-white font-body-md text-body-md" id="category_type" name="type">
                                    <option value="destination" {{ old('type', $category->type) == 'destination' ? 'selected' : '' }}>Destination</option>
                                    <option value="blog" {{ old('type', $category->type) == 'blog' ? 'selected' : '' }}>Blog / Article</option>
                                </select>
                                <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-outline pointer-events-none">expand_more</span>
                            </div>
                        </div>

                        </div>

                    <div class="bg-surface-container-low px-8 py-5 flex items-center justify-end gap-4 border-t border-outline-variant">
                        <a href="{{ route('admin.categories.index') }}" class="px-6 py-2.5 rounded-lg border border-secondary text-secondary font-label-md text-label-md hover:bg-secondary/5 transition-all text-center">
                            Cancel
                        </a>
                        <button type="submit" class="px-8 py-2.5 rounded-lg bg-primary text-white font-label-md text-label-md hover:bg-primary-container hover:text-on-primary-container transition-all shadow-md">
                            Update Category
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-span-12 lg:col-span-4 space-y-6">
            <div class="bg-secondary-container p-6 rounded-xl border border-secondary/20 shadow-sm">
                <div class="flex items-center gap-3 mb-4 text-on-secondary-container">
                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">lightbulb</span>
                    <h3 class="font-label-md text-label-md font-bold uppercase tracking-wide">SEO Best Practices</h3>
                </div>
                <ul class="space-y-4">
                    <li class="flex gap-3">
                        <span class="material-symbols-outlined text-on-secondary-container text-[20px] shrink-0">check_circle</span>
                        <p class="font-body-md text-body-md text-on-secondary-fixed-variant leading-tight">
                            <strong>Concise Naming:</strong> Gunakan nama yang ringkas (1-3 kata) agar rapi saat menjadi navigasi menu ataupun filter halaman.
                        </p>
                    </li>
                    <li class="flex gap-3">
                        <span class="material-symbols-outlined text-on-secondary-container text-[20px] shrink-0">check_circle</span>
                        <p class="font-body-md text-body-md text-on-secondary-fixed-variant leading-tight">
                            <strong>Slug Integrity:</strong> Disarankan tidak mengubah susunan tautan URL (*Slug*) pasca data digunakan, demi menghindari eror 404 pada mesin pencari Google.
                        </p>
                    </li>
                </ul>
            </div>

            <div class="bg-white p-6 rounded-xl border border-outline-variant shadow-sm overflow-hidden">
                <h3 class="font-label-md text-label-md font-bold text-on-surface-variant mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">visibility</span>
                    Live Preview Card
                </h3>
                <div class="rounded-lg border border-outline-variant/50 p-5 bg-surface-container-lowest shadow-inner">
                    <div class="flex flex-col gap-2">
                        <div>
                            <span id="preview_type" class="bg-primary text-white text-[10px] px-2 py-0.5 rounded font-bold uppercase tracking-wider inline-block">
                                {{ old('type', $category->type) == 'destination' ? 'Destination' : 'Blog / Article' }}
                            </span>
                        </div>
                        <h4 class="text-on-surface font-headline-md text-headline-md leading-tight break-words" id="preview_name">
                            {{ old('name', $category->name) }}
                        </h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const nameInput = document.getElementById('category_name');
    const previewName = document.getElementById('preview_name');
    const typeSelect = document.getElementById('category_type');
    const previewType = document.getElementById('preview_type');

    // 1. Live Text Preview Penamaan Kategori
    nameInput.addEventListener('input', (e) => {
        const val = e.target.value;
        previewName.textContent = val || "Category Name";
        
        // Hapus penanda eror merah secara real-time bila user mulai mengetik ulang
        const errorMsg = document.querySelector('.core-error-msg');
        if (val.trim().length > 0) {
            nameInput.classList.remove('border-error', 'focus:ring-error', 'focus:border-error');
            nameInput.classList.add('border-outline-variant', 'focus:ring-primary', 'focus:border-primary');
            if (errorMsg) errorMsg.classList.add('hidden');
        }
    });

    // 2. Live Badge Preview Tipe Kategori
    typeSelect.addEventListener('change', (e) => {
        previewType.textContent = e.target.options[e.target.selectedIndex].text;
    });
</script>
@endsection