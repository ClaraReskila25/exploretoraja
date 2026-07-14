@extends('layouts.app')

@section('content')
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
    tailwind.config = {
        theme: { 
            extend: { 
                "colors": { 
                    "primary": "#0d631b", 
                    "surface": "#f9f9f9", 
                    "on-surface": "#1a1c1c", 
                    "on-surface-variant": "#40493d", 
                    "outline-variant": "#bfcaba", 
                    "outline": "#707a6c", 
                    "surface-container-low": "#f3f3f3", 
                    "surface-container-lowest": "#ffffff" 
                }, 
                "fontFamily": { 
                    "headline": ["Playfair Display", "serif"], 
                    "body": ["Inter", "sans-serif"] 
                } 
            } 
        }
    }
</script>

<div class="bg-surface min-h-screen py-12 font-body">
    <div class="max-w-[1200px] mx-auto px-6">
        
        <div class="mb-6">
            <a href="{{ route('articles.index') }}" class="text-sm font-medium text-outline hover:text-primary transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]">arrow_back</span> Kembali ke Semua Artikel
            </a>
        </div>

        <div class="border-b border-outline-variant/40 pb-6 mb-12">
            <p class="text-xs font-bold uppercase tracking-wider text-outline mb-1">Arsip Kategori</p>
            <h1 class="font-headline text-3xl md:text-4xl font-bold text-on-surface">
                📰 Kategori: <span class="text-primary">{{ $category->name }}</span>
            </h1>
            <p class="text-on-surface-variant text-sm mt-2">
                Ditemukan {{ $articles->total() }} artikel dalam kategori ini.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($articles as $article)
                <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/40 overflow-hidden hover:shadow-md transition-all group flex flex-col h-full">
                    
                    <div class="relative h-52 overflow-hidden bg-surface-container-low">
                        @if($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-zinc-100 text-zinc-400">No Image</div>
                        @endif
                        <div class="absolute top-4 left-4">
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-surface-container-lowest/90 backdrop-blur-sm text-primary shadow-sm">
                                {{ $article->category->name ?? 'Umum' }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6 flex flex-col flex-grow space-y-3">
                        <div class="flex items-center gap-3 text-xs text-outline font-medium">
                            <span class="flex items-center gap-1">
                                📅 {{ $article->created_at->format('d M Y') }}
                            </span>
                            <span>•</span>
                            <span class="flex items-center gap-1">
                                👁️ {{ $article->views ?? 0 }} Dilihat
                            </span>
                        </div>
                        
                        <h3 class="font-headline font-bold text-xl text-on-surface group-hover:text-primary transition-colors line-clamp-2">
                            <a href="{{ route('articles.show', $article->slug ?? $article->id) }}">
                                {{ $article->title }}
                            </a>
                        </h3>
                        
                        <p class="text-on-surface-variant text-sm line-clamp-3 leading-relaxed flex-grow">
                            {{ Str::limit(strip_tags($article->content), 120) }}
                        </p>

                        <div class="pt-4 border-t border-outline-variant/30 mt-4 flex justify-end">
                            <a href="{{ route('articles.show', $article->slug ?? $article->id) }}" class="inline-flex items-center gap-1 text-xs font-bold text-primary hover:text-primary-container transition-all">
                                Baca Selengkapnya ➔
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-20 bg-surface-container-lowest rounded-2xl border border-dashed border-outline-variant/60">
                    <span class="material-symbols-outlined text-[56px] text-outline/30 mb-3 block">newspaper</span>
                    <p class="text-outline font-medium font-headline text-lg">Belum Ada Artikel</p>
                    <p class="text-on-surface-variant text-sm mt-1">Tidak ditemukan artikel di dalam kategori {{ $category->name }}.</p>
                </div>
            @endforelse
        </div>

        @if($articles->hasPages())
            <div class="mt-12">
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection