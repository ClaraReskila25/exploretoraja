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
    <div class="max-w-[800px] mx-auto px-6">
        
        <div class="flex justify-between items-center mb-8">
            <a href="{{ route('articles.index') }}" class="text-sm font-medium text-outline hover:text-primary transition-colors flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]">arrow_back</span> Kembali ke Artikel
            </a>
            <a href="{{ route('articles.category', $article->category->slug ?? '#') }}" class="text-xs font-semibold px-3 py-1 rounded-full bg-primary/10 text-primary border border-primary/20 hover:bg-primary hover:text-white transition-colors">
                {{ $article->category->name ?? 'Umum' }}
            </a>
        </div>

        <header class="space-y-4 mb-8">
            <h1 class="font-headline text-3xl md:text-5xl font-bold text-on-surface leading-tight tracking-tight">
                {{ $article->title }}
            </h1>
            
            <div class="flex items-center gap-4 text-sm text-outline border-y border-outline-variant/30 py-3">
                <span class="flex items-center gap-1">👤 Admin</span>
                <span>•</span>
                <span class="flex items-center gap-1">📅 {{ $article->created_at->format('d F Y') }}</span>
                <span>•</span>
                <span class="flex items-center gap-1">👁️ {{ $article->views ?? 0 }} x Dibaca</span>
            </div>
        </header>

        @if($article->image)
            <div class="rounded-2xl overflow-hidden shadow-sm border border-outline-variant/30 mb-10 aspect-video bg-zinc-100">
                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <article class="prose prose-zinc max-w-none text-on-surface-variant leading-relaxed text-justify space-y-6 text-base">
            {!! $article->content !!}
        </article>

        <div class="mt-12 pt-8 border-t border-outline-variant/30">
            <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-outline hover:text-primary transition-colors">
                <span class="material-symbols-outlined text-[14px]">arrow_back</span> Kembali ke Semua Artikel
            </a>
        </div>
        
    </div>
</div>
@endsection