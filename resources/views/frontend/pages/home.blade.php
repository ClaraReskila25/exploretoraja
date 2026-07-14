@extends('layouts.app')

@section('content')
<div id="isi">
    @php
        // Siapkan URL Hero Banner dengan fallback
        $heroBanner = isset($page->content['hero_banner']) 
            ? asset('storage/' . $page->content['hero_banner']) 
            : 'https://lh3.googleusercontent.com/aida-public/AB6AXuCMr_O6sVhutbq1b0WNFdn0eoMHtkqDsNJ9Mum7SrByQLVtmSjteOSZqU1Xihw361P0dFHhRx-VllNg7Uh7HXukzc7Wpzh0-S25eAfF9DlHo4XBwNorX65WIVGGiZt95TC3omg2-_QY-zFZDL9L8KdhojHeAtAS0ykXJCLg-WVOyUqw2dq_6VDNow3EZLnUFvr8Bygtsbqo3FsHQaZoiSgFUzWoKRhYSuVFlMbsOAK-FT3qvkZSYazQ_qRLMHYjI1-cU61O2Qr_xrwk';
        
        // Siapkan URL About Banner dengan fallback
        $aboutBanner = isset($page->content['about_banner']) 
            ? asset('storage/' . $page->content['about_banner']) 
            : 'https://lh3.googleusercontent.com/aida-public/AB6AXuBVLZLVD55Buq3r7P6jXNAhuSFfUeFr0S02UgX74EhEPlCaPEWD4ZL5inzZf8ciWUltCWsAt-qBPMSVm2E6kcRS9cX_UZVfORDNYCcO-dAT-pe4x6OsabwcQzRgKI0xQYQNMlOwlaUiGHnbZJPZouH9BpptjvgvH_3wg8EwAfiYo0LjPjH52T8GwvSEdHpsPlNFrJqwRQMnmSC4E7b9tBTRC2bdOIl_K3xRV8YlCarToVJubIqn06KTW3AD1kvbXZFvQ4AMh5vs4z1X';
        
        // Konversi URL YouTube ke format embed - ROBUST VERSION
        $videoUrl = trim($page->content['hero_video_url'] ?? '');
        $videoId = '';
        $embedUrl = '';
        
        if (!empty($videoUrl)) {
            // Hapus semua parameter setelah ? atau &
            if (strpos($videoUrl, '?') !== false) {
                $videoUrl = substr($videoUrl, 0, strpos($videoUrl, '?'));
            }
            if (strpos($videoUrl, '&') !== false) {
                $videoUrl = substr($videoUrl, 0, strpos($videoUrl, '&'));
            }
            
            // Extract video ID dari berbagai format
            if (strpos($videoUrl, 'youtu.be/') !== false) {
                $videoId = substr($videoUrl, strpos($videoUrl, 'youtu.be/') + 9);
            } elseif (strpos($videoUrl, 'youtube.com/watch') !== false) {
                parse_str(parse_url($videoUrl, PHP_URL_QUERY) ?? '', $params);
                $videoId = $params['v'] ?? '';
            } elseif (strpos($videoUrl, 'youtube.com/embed/') !== false) {
                $videoId = substr($videoUrl, strpos($videoUrl, 'embed/') + 6);
            } elseif (strpos($videoUrl, 'youtube.com/v/') !== false) {
                $videoId = substr($videoUrl, strpos($videoUrl, '/v/') + 3);
            }
            
            // Bersihkan video ID
            $videoId = trim($videoId);
            $videoId = preg_replace('/[^a-zA-Z0-9_-]/', '', $videoId);
            
            // Build embed URL jika video ID valid
            if (!empty($videoId) && strlen($videoId) >= 10) {
                $embedUrl = "https://www.youtube.com/embed/{$videoId}?autoplay=1&rel=0&modestbranding=1";
            }
        }
    @endphp

    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {   
          extend: {
            "colors": {
                    "background": "#f9f9f9",
                    "tertiary-fixed": "#ffdf9e",
                    "on-primary-container": "#cbffc2",
                    "on-error-container": "#93000a",
                    "on-secondary": "#ffffff",
                    "on-tertiary-fixed": "#261a00",
                    "on-secondary-fixed-variant": "#603f33",
                    "surface": "#f9f9f9",
                    "primary-container": "#2e7d32",
                    "surface-container-high": "#e8e8e8",
                    "surface-container": "#eeeeee",
                    "error": "#ba1a1a",
                    "secondary-container": "#fdcdbc",
                    "surface-container-highest": "#e2e2e2",
                    "on-secondary-fixed": "#2e150b",
                    "tertiary-fixed-dim": "#fabd00",
                    "on-tertiary-container": "#ffefd6",
                    "inverse-primary": "#88d982",
                    "surface-dim": "#dadada",
                    "surface-container-low": "#f3f3f3",
                    "on-primary": "#ffffff",
                    "primary-fixed": "#a3f69c",
                    "primary": "#0d631b",
                    "tertiary": "#6d5100",
                    "surface-tint": "#1b6d24",
                    "on-surface": "#1a1c1c",
                    "outline-variant": "#bfcaba",
                    "primary-fixed-dim": "#88d982",
                    "inverse-surface": "#2f3131",
                    "on-error": "#ffffff",
                    "on-background": "#1a1c1c",
                    "error-container": "#ffdad6",
                    "on-primary-fixed": "#002204",
                    "on-secondary-container": "#795548",
                    "surface-variant": "#e2e2e2",
                    "secondary": "#7a5649",
                    "secondary-fixed": "#ffdbcf",
                    "surface-bright": "#f9f9f9",
                    "on-surface-variant": "#40493d",
                    "on-primary-fixed-variant": "#005312",
                    "outline": "#707a6c",
                    "surface-container-lowest": "#ffffff",
                    "on-tertiary": "#ffffff",
                    "tertiary-container": "#8c6800",
                    "secondary-fixed-dim": "#ebbcac",
                    "on-tertiary-fixed-variant": "#5b4300",
                    "inverse-on-surface": "#f1f1f1"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "gutter": "24px",
                    "margin-desktop": "32px",
                    "container-max-width": "1440px",
                    "margin-mobile": "16px",
                    "base": "8px",
                    "sidebar-width": "280px"
            },
            "fontFamily": {
                    "body-md": ["Inter"],
                    "headline-lg-mobile": ["Playfair Display"],
                    "headline-lg": ["Playfair Display"],
                    "display-lg": ["Playfair Display"],
                    "label-sm": ["Inter"],
                    "headline-md": ["Playfair Display"],
                    "body-lg": ["Inter"],
                    "label-md": ["Inter"]
            },
            "fontSize": {
                    "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                    "headline-lg-mobile": ["28px", {"lineHeight": "36px", "fontWeight": "700"}],
                    "headline-lg": ["32px", {"lineHeight": "40px", "fontWeight": "700"}],
                    "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "label-sm": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}],
                    "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                    "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                    "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "500"}]
            }
          },
        },
      }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .hero-gradient {
            background: linear-gradient(to bottom, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.1) 50%, rgba(0,0,0,0.6) 100%);
        }
        
        /* Video Modal Animations */
        .video-modal-enter {
            animation: modalFadeIn 0.3s ease-out;
        }
        @keyframes modalFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>

    <main class="pt-16">
        <!-- Hero Section -->
        <section class="relative h-[90vh] flex items-center justify-center overflow-hidden">
            <div class="absolute inset-0 bg-cover bg-center transition-transform duration-[10s] hover:scale-110 transition-all duration-700 opacity-100 translate-y-0" 
                 style="background-image: url('{{ $heroBanner }}');">
                <div class="absolute inset-0 hero-gradient"></div>
            </div>
            <div class="relative z-10 text-center text-white px-margin-mobile transition-all duration-700 opacity-100 translate-y-0">
                <h1 class="font-display-lg text-[40px] md:text-[64px] leading-tight mb-6 animate-fade-in-up">
                    {{ $page->content['hero_title'] ?? 'Discover the Sacred Highlands' }}
                </h1>
                <p class="font-body-lg text-body-lg mb-10 max-w-2xl mx-auto opacity-90">
                    {{ $page->content['hero_subtitle'] ?? 'Experience the ancient traditions, majestic architecture, and breathtaking landscapes of Tana Toraja.' }}
                </p>
                <div class="flex flex-col md:flex-row gap-4 justify-center">
                    <a href="#destinations" class="bg-primary text-on-primary px-8 py-4 rounded-xl font-label-md text-body-lg hover:shadow-lg transition-all active:scale-95 flex items-center justify-center">
                        {{ $page->content['hero_btn_1_text'] ?? 'Explore Destinations' }}
                    </a>
                    
                    @if(!empty($embedUrl))
                        <button onclick="openVideoModal()" class="bg-white/10 backdrop-blur-md border border-white/30 text-white px-8 py-4 rounded-xl font-label-md text-body-lg hover:bg-white/20 transition-all active:scale-95 flex items-center gap-2 justify-center cursor-pointer">
                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">play_circle</span>
                            {{ $page->content['hero_btn_2_text'] ?? 'Watch Our Story' }}
                        </button>
                    @else
                        <button disabled class="bg-white/10 backdrop-blur-md border border-white/30 text-white px-8 py-4 rounded-xl font-label-md text-body-lg opacity-50 cursor-not-allowed flex items-center gap-2 justify-center">
                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">play_circle</span>
                            {{ $page->content['hero_btn_2_text'] ?? 'Watch Our Story' }}
                        </button>
                    @endif
                </div>
            </div>
        </section>

        <!-- About Toraja -->
        <section class="py-24 px-margin-desktop max-w-container-max-width mx-auto grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
            <div class="relative transition-all duration-700 opacity-100 translate-y-0">
                <div class="aspect-[4/5] rounded-xl overflow-hidden shadow-2xl">
                    <img alt="Toraja Culture" class="w-full h-full object-cover" src="{{ $aboutBanner }}">
                </div>
                <div class="absolute -bottom-8 -right-8 w-48 h-48 bg-primary-container rounded-xl flex items-center justify-center p-6 text-on-primary-container hidden md:flex">
                    <p class="font-headline-md text-headline-md text-center">
                        {{ $page->content['about_badge_text'] ?? 'Centuries of Culture' }}
                    </p>
                </div>
            </div>
            <div class="transition-all duration-700 opacity-100 translate-y-0">
                <span class="text-primary font-label-md text-label-md uppercase tracking-widest mb-4 block">
                    {{ $page->content['about_label'] ?? 'Our Heritage' }}
                </span>
                <h2 class="font-headline-lg text-headline-lg mb-8 text-on-surface">
                    {{ $page->content['about_title'] ?? 'Spirit of the Ancestors' }}
                </h2>
                <div class="space-y-6 text-on-surface-variant font-body-md">
                    <p>{{ $page->content['about_desc_1'] ?? "Tana Toraja, known as the 'Land of the Heavenly Kings,' is one of Indonesia's most unique cultural destinations. Nestling in the lush highlands of South Sulawesi, it remains a place where ancient rituals and modern life coexist in a beautiful, somber harmony." }}</p>
                    <p>{{ $page->content['about_desc_2'] ?? 'The Forest Green valleys are dotted with Tongkonan—traditional ancestral houses with boat-shaped roofs that pierce the sky. Here, the cycle of life and death is celebrated with world-renowned funeral ceremonies that reflect a deep-rooted respect for the journey beyond.' }}</p>
                </div>
                <div class="mt-10 flex gap-8 border-l-4 border-primary pl-6">
                    <div>
                        <div class="font-headline-md text-headline-md text-primary">
                            {{ $page->content['stat_1_num'] ?? '450+' }}
                        </div>
                        <div class="font-label-sm text-label-sm uppercase">
                            {{ $page->content['stat_1_label'] ?? 'Sacred Sites' }}
                        </div>
                    </div>
                    <div>
                        <div class="font-headline-md text-headline-md text-primary">
                            {{ $page->content['stat_2_num'] ?? '12k' }}
                        </div>
                        <div class="font-label-sm text-label-sm uppercase">
                            {{ $page->content['stat_2_label'] ?? 'Annual Visitors' }}
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 1. POPULAR DESTINATIONS -->
        <section id="destinations" class="py-24 bg-surface-container-low">
            <div class="px-margin-desktop max-w-container-max-width mx-auto transition-all duration-700 opacity-100 translate-y-0">
                <div class="flex justify-between items-end mb-12">
                    <div>
                        <h2 class="font-headline-lg text-headline-lg mb-4">
                            {{ $page->content['destinations_title'] ?? 'Popular Destinations' }}
                        </h2>
                        <p class="text-on-surface-variant font-body-md max-w-md">
                            {{ $page->content['destinations_desc'] ?? 'Venture into the heart of the highlands and discover our most revered locations.' }}
                        </p>
                    </div>
                    <a class="text-primary font-label-md flex items-center gap-2 hover:underline" href="{{ route('destinations.index') }}">
                        View All Destinations <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                    @forelse($destinations->take(3) as $destination)
                        <a href="{{ route('destinations.show', $destination->slug ?? $destination->id) }}" class="group relative aspect-[3/4] rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 block">
                            @if($destination->image)
                                <img alt="{{ $destination->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" src="{{ asset('storage/' . $destination->image) }}">
                            @else
                                <div class="w-full h-full bg-zinc-300 flex items-center justify-center text-zinc-500">No Image</div>
                            @endif
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-60 group-hover:opacity-80 transition-opacity"></div>
                            <div class="absolute bottom-0 left-0 p-8 w-full transform group-hover:-translate-y-2 transition-transform duration-500">
                                <span class="bg-primary/20 backdrop-blur-md text-primary-fixed text-label-sm px-3 py-1 rounded-full mb-3 inline-block">
                                    {{ $destination->location ?? 'Tana Toraja' }}
                                </span>
                                <h3 class="text-white font-headline-md text-headline-md mb-2">{{ $destination->name }}</h3>
                                <p class="text-white/80 font-label-md text-label-md opacity-0 group-hover:opacity-100 transition-opacity duration-500 line-clamp-2">
                                    {{ strip_tags($destination->description) }}
                                </p>
                            </div>
                        </a>
                    @empty
                        <div class="col-span-1 md:col-span-3 text-center py-12 text-on-surface-variant bg-surface-container rounded-xl">
                            <p class="font-body-md">Belum ada destinasi wisata yang ditambahkan.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- 2. LATEST ARTICLES -->
        <section class="py-24 px-margin-desktop max-w-container-max-width mx-auto">
            <div class="text-center mb-16 transition-all duration-700 opacity-100 translate-y-0">
                <h2 class="font-headline-lg text-headline-lg mb-4">
                    {{ $page->content['articles_title'] ?? 'Latest Articles' }}
                </h2>
                <p class="text-on-surface-variant font-body-md max-w-2xl mx-auto">
                    {{ $page->content['articles_desc'] ?? 'Insights, stories, and travel tips from our community of local experts.' }}
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter transition-all duration-700 opacity-100 translate-y-0">
                @forelse($articles->take(3) as $article)
                    <article class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between h-full group">
                        <div>
                            <div class="aspect-video relative overflow-hidden bg-zinc-200">
                                @if($article->image)
                                    <img alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" src="{{ asset('storage/' . $article->image) }}">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-zinc-300 text-zinc-500">No Image</div>
                                @endif
                            </div>
                            <div class="p-8">
                                <div class="flex items-center gap-4 text-on-surface-variant font-label-sm mb-4">
                                    <span>📅 {{ $article->created_at ? $article->created_at->format('M d, Y') : 'Recent' }}</span>
                                    <span class="w-1 h-1 bg-outline rounded-full"></span>
                                    <span class="text-primary font-semibold">{{ $article->category->name ?? 'Culture' }}</span>
                                </div>
                                <h3 class="font-headline-md text-[20px] leading-tight mb-4 group-hover:text-primary transition-colors line-clamp-2">
                                    {{ $article->title }}
                                </h3>
                                <p class="text-on-surface-variant font-body-md mb-6 line-clamp-2">
                                    {{ strip_tags($article->content ?? $article->body) }}
                                </p>
                            </div>
                        </div>
                        <div class="px-8 pb-8">
                            <a class="text-primary font-label-md flex items-center gap-2 group/btn" href="{{ route('articles.show', $article->slug ?? $article->id) }}">
                                Read More <span class="material-symbols-outlined text-[18px] group-hover/btn:translate-x-1 transition-transform">arrow_forward</span>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-1 md:col-span-3 text-center py-12 text-on-surface-variant bg-surface-container rounded-xl">
                        <p class="font-body-md">Belum ada artikel yang diterbitkan saat ini.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <!-- 3. FEATURED TOUR GUIDES -->
        <section class="py-24 bg-surface-container-highest">
            <div class="px-margin-desktop max-w-container-max-width mx-auto transition-all duration-700 opacity-100 translate-y-0">
                <div class="text-center mb-16">
                    <h2 class="font-headline-lg text-headline-lg mb-4">
                        {{ $page->content['tour_guides_title'] ?? 'Featured Tour Guides' }}
                    </h2>
                    <p class="text-on-surface-variant font-body-md max-w-2xl mx-auto">
                        {{ $page->content['tour_guides_desc'] ?? 'Meet our certified local experts who will guide you through the heart of Toraja.' }}
                    </p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                    @forelse($tourGuides->take(3) as $guide)
                        <div class="bg-surface rounded-xl p-8 flex flex-col items-center text-center shadow-sm hover:translate-y-[-4px] transition-all">
                            <div class="w-32 h-32 rounded-full overflow-hidden mb-6 border-4 border-primary/10 bg-zinc-200">
                                @if($guide->avatar ?? $guide->image)
                                    <img alt="{{ $guide->name }}" class="w-full h-full object-cover" src="{{ asset('storage/' . ($guide->avatar ?? $guide->image)) }}">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-zinc-400"><span class="material-symbols-outlined">person</span></div>
                                @endif
                            </div>
                            <h3 class="font-headline-md text-headline-md mb-1">{{ $guide->name }}</h3>
                            <p class="text-primary font-label-md mb-4">{{ $guide->specialty ?? 'Local Guide Specialist' }}</p>
                            <p class="text-on-surface-variant font-body-md mb-6 line-clamp-3">
                                "{{ $guide->bio ?? 'Ready to welcome you as a guest and treat you as family. Discover the true depth of Toraja.' }}"
                            </p>
                            <div class="flex gap-2 items-center justify-center">
                                <span class="material-symbols-outlined text-tertiary" style="font-variation-settings: 'FILL' 1;">star</span>
                                <span class="font-label-md font-bold">{{ $guide->rating ?? '5.0' }}</span>
                                <span class="text-on-surface-variant">({{ $guide->reviews_count ?? rand(50, 150) }} reviews)</span>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-1 md:col-span-3 text-center py-12 text-on-surface-variant bg-surface rounded-xl">
                            <p class="font-body-md">Belum ada data Tour Guide terdaftar.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

    </main>

    <!-- Video Modal -->
    <div id="videoModal" 
         class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/90 backdrop-blur-sm p-4"
         data-video-url="{{ $embedUrl }}"
         onclick="closeVideoModal(event)">
        
        <!-- Close Button -->
        <button onclick="closeVideoModal(event)" class="absolute top-4 right-4 md:top-8 md:right-8 w-12 h-12 bg-white/10 hover:bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center text-white transition-all z-10 border border-white/20">
            <span class="material-symbols-outlined text-3xl">close</span>
        </button>
        
        <!-- Video Container -->
        <div class="relative w-full max-w-5xl aspect-video bg-black rounded-2xl overflow-hidden shadow-2xl border border-white/10" onclick="event.stopPropagation()">
            <div id="videoFrameContainer" class="w-full h-full"></div>
            
            <!-- Loading State -->
            <div id="videoLoading" class="absolute inset-0 flex items-center justify-center bg-black">
                <div class="flex flex-col items-center gap-4">
                    <div class="w-12 h-12 border-4 border-white/20 border-t-white rounded-full animate-spin"></div>
                    <p class="text-white font-label-md">Loading video...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Micro-interactions and effects
    window.addEventListener('scroll', () => {
        const header = document.querySelector('header');
        if(header) {
            if (window.scrollY > 50) {
                header.classList.add('shadow-md', 'py-2');
                header.classList.remove('py-4');
            } else {
                header.classList.remove('shadow-md', 'py-2');
                header.classList.add('py-4');
            }
        }
    });

    // Simple Fade-in Observer
    const observerOptions = { threshold: 0.1 };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('opacity-100', 'translate-y-0');
                entry.target.classList.remove('opacity-0', 'translate-y-8');
            }
        });
    }, observerOptions);

    document.querySelectorAll('section > div').forEach(el => {
        el.classList.add('transition-all', 'duration-700', 'opacity-0', 'translate-y-8');
        observer.observe(el);
    });

    // ========== VIDEO MODAL LOGIC ==========
    function openVideoModal() {
        const modal = document.getElementById('videoModal');
        const videoUrl = modal.dataset.videoUrl;
        
        if (!videoUrl) {
            alert('Video tidak tersedia. Silakan hubungi administrator.');
            return;
        }
        
        const container = document.getElementById('videoFrameContainer');
        const loading = document.getElementById('videoLoading');
        
        // Tampilkan modal
        modal.classList.remove('hidden');
        modal.classList.add('flex', 'video-modal-enter');
        document.body.style.overflow = 'hidden';
        
        // Reset
        loading.style.display = 'flex';
        container.innerHTML = '';
        
        // Buat iframe
        const iframe = document.createElement('iframe');
        iframe.src = videoUrl;
        iframe.setAttribute('frameborder', '0');
        iframe.setAttribute('allow', 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share');
        iframe.setAttribute('allowfullscreen', '');
        iframe.className = 'w-full h-full';
        
        iframe.onload = function() {
            loading.style.display = 'none';
        };
        
        container.appendChild(iframe);
    }
    
    function closeVideoModal(event) {
        if (event && event.target !== event.currentTarget && !event.target.closest('button')) return;
        
        const modal = document.getElementById('videoModal');
        const container = document.getElementById('videoFrameContainer');
        
        // Hapus iframe untuk stop video
        container.innerHTML = '';
        
        // Sembunyikan modal
        modal.classList.add('hidden');
        modal.classList.remove('flex', 'video-modal-enter');
        document.body.style.overflow = '';
    }
    
    // ESC key untuk tutup modal
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('videoModal');
            if (!modal.classList.contains('hidden')) {
                closeVideoModal({target: modal, currentTarget: modal});
            }
        }
    });
</script>
@endsection