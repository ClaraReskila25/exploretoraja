@extends('layouts.app_admin')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-8">
    <div>
        <h2 class="text-3xl font-bold text-gray-900 font-headline-md">Overview Dashboard</h2>
        <p class="text-sm text-on-surface-variant mt-1">Selamat datang kembali! Berikut ringkasan performa CMS ExploreToraja hari ini.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-outline-variant shadow-sm flex items-center gap-4">
            <div class="p-3 bg-green-100 text-primary rounded-xl">
                <span class="material-symbols-outlined text-[32px]">payments</span>
            </div>
            <div>
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Total Omzet</p>
                <h3 class="text-xl font-bold text-gray-900 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-outline-variant shadow-sm flex items-center gap-4">
            <div class="p-3 bg-blue-100 text-blue-700 rounded-xl">
                <span class="material-symbols-outlined text-[32px]">map</span>
            </div>
            <div>
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Destinasi</p>
                <h3 class="text-2xl font-bold text-gray-900 mt-1">{{ $totalDestinations }} <span class="text-xs font-normal text-gray-400">Lokasi</span></h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-outline-variant shadow-sm flex items-center gap-4">
            <div class="p-3 bg-amber-100 text-amber-700 rounded-xl">
                <span class="material-symbols-outlined text-[32px]">person_pin_circle</span>
            </div>
            <div>
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Tour Guides</p>
                <h3 class="text-2xl font-bold text-gray-900 mt-1">{{ $totalTourGuides }} <span class="text-xs font-normal text-gray-400">Personel</span></h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-outline-variant shadow-sm flex items-center gap-4">
            <div class="p-3 bg-purple-100 text-purple-700 rounded-xl">
                <span class="material-symbols-outlined text-[32px]">article</span>
            </div>
            <div>
                <p class="text-xs font-semibold text-on-surface-variant uppercase tracking-wider">Artikel / Blog</p>
                <h3 class="text-2xl font-bold text-gray-900 mt-1">{{ $totalArticles }} <span class="text-xs font-normal text-gray-400">Postingan</span></h3>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-outline-variant shadow-sm overflow-hidden">
            <div class="p-6 border-b border-outline-variant/60 flex justify-between items-center">
                <h3 class="font-bold text-lg text-gray-900">Reservasi Terbaru</h3>
                <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold text-primary hover:underline">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-outline-variant/30 text-xs font-semibold text-on-surface-variant uppercase">
                            <th class="p-4">Klien</th>
                            <th class="p-4">Tour Guide</th>
                            <th class="p-4">Total Biaya</th>
                            <th class="p-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-gray-700">
                        @foreach($recentBookings as $booking)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="p-4">
                                <div class="font-bold text-gray-900">{{ $booking->customer_name }}</div>
                                <div class="text-[11px] text-gray-400 mt-0.5">{{ $booking->customer_phone }}</div>
                            </td>
                            <td class="p-4 font-medium text-primary">
                                {{ $booking->tourGuide->name ?? 'Tour Guide Dihapus' }}
                            </td>
                            <td class="p-4 font-bold text-gray-900">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold inline-block
                                    {{ $booking->status == 'Confirmed' ? 'bg-green-100 text-green-700' : ($booking->status == 'Cancelled' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                                    {{ $booking->status }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                        @if($recentBookings->isEmpty())
                        <tr>
                            <td colspan="4" class="p-8 text-center text-gray-400 italic">Belum ada transaksi masuk.</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-outline-variant shadow-sm flex flex-col items-center">
            <h3 class="font-bold text-lg text-gray-900 self-start mb-6">Proporsi Status Pesanan</h3>
            <div class="w-full max-w-[220px] aspect-square flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
            <div class="grid grid-cols-3 gap-2 w-full mt-6 text-center text-xs font-semibold text-on-surface-variant">
                <div class="bg-yellow-50 p-2 rounded-xl border border-yellow-100">
                    <div class="text-yellow-600 font-bold text-base">{{ $statusCounts['Pending'] }}</div>
                    <div>Pending</div>
                </div>
                <div class="bg-green-50 p-2 rounded-xl border border-green-100">
                    <div class="text-green-600 font-bold text-base">{{ $statusCounts['Confirmed'] }}</div>
                    <div>Confirmed</div>
                </div>
                <div class="bg-red-50 p-2 rounded-xl border border-red-100">
                    <div class="text-red-600 font-bold text-base">{{ $statusCounts['Cancelled'] }}</div>
                    <div>Cancelled</div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Ambil elemen canvas
        const canvas = document.getElementById('statusChart');
        if (!canvas) return;

        // Ambil data statistik status langsung tanpa menggunakan tanda kurung kurawal di baris Javascript
        const pendingCount = Number(canvas.getAttribute('data-pending') || 0);
        const confirmedCount = Number(canvas.getAttribute('data-confirmed') || 0);
        const cancelledCount = Number(canvas.getAttribute('data-cancelled') || 0);

        const ctx = canvas.getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Confirmed', 'Cancelled'],
                datasets: [{
                    data: [pendingCount, confirmedCount, cancelledCount],
                    backgroundColor: ['#fde047', '#4ade80', '#f87171'], // Warna kuning, hijau, merah yang lebih kontras
                    hoverBackgroundColor: ['#eab308', '#22c55e', '#ef4444'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                cutout: '75%'
            }
        });
    });
</script>
@endsection