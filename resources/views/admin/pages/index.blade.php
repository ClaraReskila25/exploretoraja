@extends('layouts.app_admin')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            {{-- BREADCRUMB YANG BISA DIKLIK --}}
            <div class="flex items-center gap-2 text-xs text-on-surface-variant opacity-70 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-primary hover:underline transition-colors">
                    Dashboard
                </a>
                <span class="material-symbols-outlined text-[12px]">chevron_right</span>
                <span class="text-primary font-medium">Pages</span>
            </div>
            <h1 class="font-headline-md text-2xl font-bold text-on-surface tracking-wide">Manajemen Konten Halaman</h1>
            <p class="text-sm text-on-surface-variant opacity-70">
                Kelola data objek banner hero, teks deskripsi, dan informasi statis halaman publik website.
            </p>
        </div>
    </div>

    @if(session('success'))
        <div class="p-4 bg-green-50 border border-primary/20 text-primary text-sm rounded-xl flex items-center gap-2 shadow-sm">
            <span class="material-symbols-outlined text-[20px]">check_circle</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-outline-variant shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low border-b border-outline-variant text-xs font-bold text-on-surface-variant uppercase tracking-wider">
                        <th class="py-4 px-6 text-center w-16">NO</th>
                        <th class="py-4 px-6">NAMA HALAMAN</th>
                        <th class="py-4 px-6">JUDUL UTAMA (TITLE)</th>
                        <th class="py-4 px-6">TERAKHIR DIPERBARUI</th>
                        <th class="py-4 px-6 text-center w-32">ACTIONS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/60 text-sm text-on-surface">
                    @foreach($pages as $index => $page)
                        <tr class="hover:bg-surface-container-low/30 transition-colors">
                            <td class="py-4 px-6 text-center text-on-surface-variant font-medium">
                                {{ $index + 1 }}
                            </td>
                            <td class="py-4 px-6 font-semibold">
                                <span class="px-2.5 py-1 bg-surface-container-low text-secondary border border-outline-variant/60 rounded-md text-xs uppercase tracking-wide">
                                    {{ $page->slug }}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-medium text-gray-800">
                                {{ $page->title }}
                            </td>
                            <td class="py-4 px-6 text-xs text-on-surface-variant opacity-80">
                                {{ $page->updated_at->diffForHumans() }}
                            </td>
                            <td class="py-4 px-6 text-center">
                                <a href="{{ route('admin.pages.edit', $page->id) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:text-primary/80 transition-colors">
                                    <span class="material-symbols-outlined text-[16px]">edit</span> Edit
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection