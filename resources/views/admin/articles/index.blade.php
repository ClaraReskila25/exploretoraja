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

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="w-full p-margin-desktop space-y-gutter min-h-screen">
    
    <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-label-sm font-label-sm text-outline mb-2">
                <a class="hover:text-primary transition-colors" href="#">Dashboard</a>
                <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                <span class="text-primary font-bold">Articles</span>
            </nav>
            <h2 class="font-headline-lg text-headline-lg text-on-surface">Edukasi & Artikel Budaya</h2>
            <p class="font-body-md text-body-md text-on-surface-variant mt-1 max-w-2xl">
                Kelola konten tulisan, sejarah, adat istiadat, dan berita seputar Tana Toraja.
            </p>
        </div>
        
        <div>
            <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-primary text-white font-label-md text-label-md hover:bg-primary-container hover:text-on-primary-container transition-all shadow-md">
                <span class="material-symbols-outlined text-[20px]">add_circle</span>
                Tulis Artikel Baru
            </a>
        </div>
    </header>

    <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider w-16 text-center">No</th>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Cover Image</th>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Judul Artikel</th>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Topik Kategori</th>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider"><span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]">visibility</span> Dibaca</span></th>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tanggal Rilis</th>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center w-44">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/50 font-body-md text-body-md text-on-surface">
                    @forelse($articles as $index => $article)
                    <tr class="hover:bg-surface-container-low/30 transition-colors">
                        <td class="py-4 px-6 text-center text-outline font-medium">{{ $index + 1 }}</td>
                        <td class="py-4 px-6">
                            <img src="{{ asset('storage/' . $article->image) }}" class="w-24 h-14 object-cover rounded border border-outline-variant" alt="{{ $article->title }}">
                        </td>
                        <td class="py-4 px-6 font-bold text-on-surface max-w-[250px] truncate">{{ $article->title }}</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-secondary/10 text-secondary border border-secondary/20">
                                <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> {{ $article->category->name }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-on-surface-variant font-medium">{{ number_format($article->views, 0, ',', '.') }} x</td>
                        <td class="py-4 px-6 text-outline font-mono text-sm">{{ $article->created_at->format('d M Y, H:i') }}</td>
                        
                        <td class="py-4 px-6 text-center">
                            <div class="flex justify-center items-center gap-4">
                                <a href="{{ route('admin.articles.edit', $article->id) }}" class="inline-flex items-center gap-1 text-primary hover:text-primary-container font-label-md text-label-md transition-colors">
                                    <span class="material-symbols-outlined text-[16px]">edit</span> Edit
                                </a>
                                
                                <span class="text-outline-variant">|</span>
                                
                                <form id="delete-form-{{ $article->id }}" action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="confirmDelete('{{ $article->id }}', '{{ $article->title }}')" class="inline-flex items-center gap-1 text-error hover:text-on-error-container font-label-md text-label-md transition-colors">
                                        <span class="material-symbols-outlined text-[16px]">delete</span> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-16 text-center text-outline bg-surface-container-low/10">
                            <span class="material-symbols-outlined text-[48px] text-outline/30 mb-2 block">folder_open</span>
                            Belum ada artikel yang diterbitkan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($articles->hasPages())
        <div class="px-6 py-4 border-t border-outline-variant bg-surface-container-low">
            {{ $articles->links() }}
        </div>
        @endif
    </div>
</div>

<div id="flash-message" 
     data-success="{{ session('success') ? session('success') : '' }}" 
     data-primary-color="#0d631b" 
     data-error-color="#ba1a1a" 
     data-outline-color="#707a6c">
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const flashElement = document.getElementById('flash-message');
        
        if (flashElement) {
            const successMessage = flashElement.getAttribute('data-success');
            const primaryColor = flashElement.getAttribute('data-primary-color');

            if (successMessage && successMessage.trim() !== '') {
                Swal.fire({
                    title: 'Berhasil!',
                    text: successMessage,
                    icon: 'success',
                    confirmButtonColor: primaryColor, 
                    timer: 3000,
                    timerProgressBar: true
                });
            }
        }
    });

    function confirmDelete(id, title) {
        const flashElement = document.getElementById('flash-message');
        const errorColor = flashElement ? flashElement.getAttribute('data-error-color') : '#ba1a1a';
        const outlineColor = flashElement ? flashElement.getAttribute('data-outline-color') : '#707a6c';

        Swal.fire({
            title: 'Apakah kamu yakin?',
            text: `Artikel "${title}" akan dihapus permanen dari sistem CMS!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: errorColor, 
            cancelButtonColor: outlineColor,  
            confirmButtonText: 'Ya, Hapus Data!',
            cancelButtonText: 'Batalkan'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection