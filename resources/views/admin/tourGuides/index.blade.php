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
                    "surface-container-low": "#f3f3f3",
                    "primary": "#0d631b",
                    "outline-variant": "#bfcaba",
                    "outline": "#707a6c",
                    "surface-container-lowest": "#ffffff",
                    "on-surface": "#1a1c1c",
                    "on-surface-variant": "#40493d",
                    "primary-container": "#2e7d32"
                },
                "spacing": {
                    "gutter": "24px",
                    "margin-desktop": "32px"
                },
                "fontFamily": {
                    "label-sm": ["Inter"],
                    "label-md": ["Inter"],
                    "body-md": ["Inter"],
                    "headline-lg": ["Playfair Display"]
                },
                "fontSize": {
                    "label-sm": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}],
                    "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "500"}],
                    "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                    "headline-lg": ["32px", {"lineHeight": "40px", "fontWeight": "700"}]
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
                <span class="text-primary font-bold">Tour Guides</span>
            </nav>
            <h2 class="font-headline-lg text-headline-lg text-on-surface">Manajemen Tour Guide</h2>
            <p class="font-body-md text-sm text-on-surface-variant mt-1 max-w-2xl">
                Kelola data para pemandu wisata profesional, biodata, tarif harian, beserta kontak operasional mereka.
            </p>
        </div>
        
        <div>
            <a href="{{ route('admin.tourGuides.create') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-primary text-white font-label-md text-label-md hover:bg-primary-container transition-all shadow-md">
                <span class="material-symbols-outlined text-[20px]">add_circle</span>
                Tambah Tour Guide
            </a>
        </div>
    </header>

    <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider w-16 text-center">No</th>
                        <th class="py-4 px-4 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider w-24 text-center">Foto</th>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Nama & Detail</th>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Asal Daerah</th>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Bahasa</th>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Kontak & Email</th>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider">Tarif / Hari</th>
                        <th class="py-4 px-6 font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider text-center w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/50 font-body-md text-sm text-on-surface">
                    @forelse($tourGuides as $index => $guide)
                    <tr class="hover:bg-surface-container-low/30 transition-colors">
                        <!-- 1. No -->
                        <td class="py-4 px-6 text-center text-outline font-medium">{{ $index + $tourGuides->firstItem() }}</td>
                        
                        <!-- 2. Foto -->
                        <td class="py-4 px-4 text-center">
                            <img src="{{ asset('storage/' . $guide->image) }}" class="w-14 h-14 object-cover rounded-full border border-outline-variant inline-block shadow-sm" alt="{{ $guide->name }}">
                        </td>
                        
                        <!-- 3. Nama, Usia, Gender -->
                        <td class="py-4 px-6">
                            <div class="font-bold text-on-surface text-base">{{ $guide->name }}</div>
                            <div class="text-xs text-on-surface-variant mt-0.5">
                                {{ $guide->age }} Tahun &bull; {{ $guide->gender }}
                            </div>
                        </td>
                        
                        <!-- 4. Asal Daerah -->
                        <td class="py-4 px-6 text-on-surface-variant font-medium">{{ $guide->origin }}</td>
                        
                        <!-- 5. Bahasa yang Dikuasai -->
                        <td class="py-4 px-6">
                            <span class="text-xs bg-surface-container-low text-on-surface-variant px-2.5 py-1 rounded-md border border-outline-variant/40 font-medium">
                                {{ $guide->languages }}
                            </span>
                        </td>
                        
                        <!-- 6. Kontak (WhatsApp & Email) -->
                        <td class="py-4 px-6">
                            <div class="font-mono text-xs text-on-surface font-semibold flex items-center gap-1">
                                <span class="text-primary text-[14px] font-sans">WA:</span> {{ $guide->phone }}
                            </div>
                            <div class="text-xs text-outline mt-0.5">{{ $guide->email }}</div>
                        </td>
                        
                        <!-- 7. Tarif -->
                        <td class="py-4 px-6 text-primary font-bold text-base">
                            Rp {{ number_format($guide->price_per_day, 0, ',', '.') }}
                        </td>
                        
                        <!-- 8. Aksi -->
                        <td class="py-4 px-6 text-center">
                            <div class="flex justify-center items-center gap-3">
                                <a href="{{ route('admin.tourGuides.edit', $guide->id) }}" class="inline-flex items-center gap-1 text-primary hover:text-primary-container font-label-md text-label-md transition-colors">
                                    <span class="material-symbols-outlined text-[16px]">edit</span> Edit
                                </a>
                                
                                <span class="text-outline-variant/60">|</span>
                                
                                <button type="button" onclick="confirmDelete('{{ $guide->id }}', '{{ $guide->name }}')" class="inline-flex items-center gap-1 text-error hover:text-on-error-container font-label-md text-label-md transition-colors">
                                    <span class="material-symbols-outlined text-[16px]">delete</span> Hapus
                                </button>
                                
                                <form id="delete-form-{{ $guide->id }}" action="{{ route('admin.tourGuides.destroy', $guide->id) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <!-- Colspan disesuaikan menjadi 8 sesuai jumlah kolom terbaru -->
                        <td colspan="8" class="py-16 text-center text-outline bg-surface-container-low/10">
                            <span class="material-symbols-outlined text-[48px] text-outline/30 mb-2 block">group</span>
                            Belum ada data tour guide yang terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($tourGuides->hasPages())
        <div class="px-6 py-4 border-t border-outline-variant bg-surface-container-low">
            {{ $tourGuides->links() }}
        </div>
        @endif
    </div>
</div>

<div id="flash-message" data-success="{{ session('success') ?: '' }}"></div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const successMessage = document.getElementById('flash-message').getAttribute('data-success');
        if (successMessage && successMessage.trim() !== '') {
            Swal.fire({
                title: 'Berhasil!',
                text: successMessage,
                icon: 'success',
                confirmButtonColor: '#0d631b',
                timer: 3000,
                timerProgressBar: true
            });
        }
    });

    function confirmDelete(id, name) {
        Swal.fire({
            title: 'Hapus Data Tour Guide?',
            text: `Profil "${name}" akan dihapus permanen dari sistem!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ba1a1a',
            cancelButtonColor: '#707a6c',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>
@endsection