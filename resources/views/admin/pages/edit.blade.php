@extends('layouts.app_admin')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <div>
        {{-- BREADCRUMB YANG BISA DIKLIK --}}
        <div class="flex items-center gap-2 text-xs text-on-surface-variant opacity-70 mb-1">
            <a href="{{ route('admin.pages.index') }}" class="hover:text-primary hover:underline transition-colors">
                Pages Management
            </a>
            <span class="material-symbols-outlined text-[12px]">chevron_right</span>
            <span class="text-primary font-medium uppercase">Edit {{ $page->slug }}</span>
        </div>
        <h1 class="font-headline-md text-2xl font-bold text-on-surface tracking-wide">
            Edit Halaman: <span class="uppercase text-secondary">{{ $page->slug }}</span>
        </h1>
        <p class="text-xs text-on-surface-variant opacity-70 mt-1">Perbarui komponen data tekstual dan unggahan media gambar khusus untuk tampilan frontend.</p>
    </div>

    <form action="{{ route('admin.pages.update', $page->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl border border-outline-variant shadow-sm p-6 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-bold text-on-surface mb-2">Judul Utama Halaman (Meta Title)</label>
            <input type="text" name="title" value="{{ old('title', $page->title) }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5 focus:border-primary focus:ring-primary" required>
        </div>

        <div class="border-t border-outline-variant/60 my-4"></div>

        @if($page->slug == 'home')
            @include('admin.pages.forms.home')
        @elseif($page->slug == 'about')
            @include('admin.pages.forms.about')
        @elseif($page->slug == 'contact')
            @include('admin.pages.forms.contact')
        @elseif($page->slug == 'faq')
            @include('admin.pages.forms.faq')
        @endif

        <div class="flex justify-end gap-3 pt-4 border-t border-outline-variant/60">
            <a href="{{ route('admin.pages.index') }}" class="px-4 py-2 text-sm font-semibold border border-outline text-secondary rounded-lg hover:bg-surface-container-low transition-all">Batal</a>
            <button type="submit" class="px-5 py-2 text-sm font-semibold bg-primary text-white rounded-lg hover:bg-primary/90 transition-all flex items-center gap-1 shadow-sm">
                <span class="material-symbols-outlined text-[18px]">save</span> Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection