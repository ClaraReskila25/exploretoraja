<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>ExploreToraja CMS - Admin Panel</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            line-height: 1;
        }
    </style>
    
    <script id="tailwind-config">
        tailwind.config = {
            theme: {
                extend: {
                    "colors": {
                        "error": "#ba1a1a",
                        "surface-container-low": "#f3f3f3",
                        "surface-container-high": "#e8e8e8",
                        "surface-container-lowest": "#ffffff",
                        "outline-variant": "#bfcaba",
                        "primary": "#0d631b", 
                        "secondary": "#7a5649",
                        "outline": "#707a6c",
                        "on-surface": "#1a1c1c",
                        "on-surface-variant": "#40493d"
                    },
                    "spacing": {
                        "margin-desktop": "32px",
                        "gutter": "24px",
                        "sidebar-width": "280px"
                    },
                    "fontFamily": {
                        "body-md": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-lg": ["Playfair Display"],
                        "headline-md": ["Playfair Display"]
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#f9f9f9] font-body-md text-on-surface antialiased" x-data="{ pagesOpen: {{ request()->routeIs('admin.pages.*') ? 'true' : 'false' }} }">

    <aside class="fixed left-0 top-0 h-screen w-[280px] flex flex-col bg-white border-r border-outline-variant shadow-sm z-50">
        <div class="p-8">
            <h1 class="font-headline-md text-2xl font-bold text-primary tracking-wide">ExploreToraja</h1>
            <p class="font-label-md text-xs text-on-surface-variant opacity-70">Heritage CMS Panel</p>
        </div>
        
        <nav class="flex-1 px-4 space-y-1 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 py-3 px-4 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'text-primary font-bold border-l-4 border-primary bg-surface-container-low' : 'text-secondary hover:bg-surface-container-low' }}">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="font-label-md text-sm">Dashboard</span>
            </a>
            
            <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 py-3 px-4 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.categories.*') ? 'text-primary font-bold border-l-4 border-primary bg-surface-container-low' : 'text-secondary hover:bg-surface-container-low' }}">
                <span class="material-symbols-outlined">category</span>
                <span class="font-label-md text-sm">Categories</span>
            </a>
            
            <a href="{{ route('admin.destinations.index') }}" class="flex items-center gap-3 py-3 px-4 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.destinations.*') ? 'text-primary font-bold border-l-4 border-primary bg-surface-container-low' : 'text-secondary hover:bg-surface-container-low' }}">
                <span class="material-symbols-outlined">map</span>
                <span class="font-label-md text-sm">Destinations</span>
            </a>
            
            <a href="{{ route('admin.articles.index') }}" class="flex items-center gap-3 py-3 px-4 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.articles.*') ? 'text-primary font-bold border-l-4 border-primary bg-surface-container-low' : 'text-secondary hover:bg-surface-container-low' }}">
                <span class="material-symbols-outlined">article</span>
                <span class="font-label-md text-sm">Articles / Blog</span>
            </a>
            
            <a href="{{ route('admin.tourGuides.index') }}" class="flex items-center gap-3 py-3 px-4 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.tourGuides.*') ? 'text-primary font-bold border-l-4 border-primary bg-surface-container-low' : 'text-secondary hover:bg-surface-container-low' }}">
                <span class="material-symbols-outlined">person_pin_circle</span>
                <span class="font-label-md text-sm">Tour Guides</span>
            </a>

            <a href="{{ route('admin.bookings.index') }}" class="flex items-center gap-3 py-3 px-4 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.bookings.*') ? 'text-primary font-bold border-l-4 border-primary bg-surface-container-low' : 'text-secondary hover:bg-surface-container-low' }}">
                <span class="material-symbols-outlined">book_online</span>
                <span class="font-label-md text-sm">Bookings</span>
            </a>
<div class="space-y-1" x-data="{ pagesOpen: {{ request()->routeIs('admin.pages.*') || request()->is('admin/pages*') ? 'true' : 'false' }} }">
    
    <a href="{{ route('admin.pages.index') }}" 
       class="flex items-center justify-between w-full py-3 px-4 rounded-lg transition-all duration-200 group {{ request()->routeIs('admin.pages.index') ? 'text-primary font-bold bg-surface-container-low' : (request()->routeIs('admin.pages.*') ? 'text-primary font-bold bg-surface-container-low/60' : 'text-secondary hover:bg-surface-container-low') }}">
        
        <div class="flex items-center gap-3">
            <span class="material-symbols-outlined">pages</span>
            <span class="font-label-md text-sm">Pages Management</span>
        </div>

        <!-- <button type="button" 
                @click.prevent="pagesOpen = !pagesOpen" 
                class="p-0.5 hover:bg-outline-variant/20 rounded transition-colors flex items-center justify-center">
            <span class="material-symbols-outlined text-sm transition-transform duration-200" :class="pagesOpen ? 'rotate-180' : ''">
                keyboard_arrow_down
            </span>
        </button> -->
    </a>

    <!-- <div x-show="pagesOpen" 
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="opacity-0 transform -translate-y-2"
         x-transition:enter-end="opacity-100 transform translate-y-0"
         class="pl-6 pr-2 my-1 border-l-2 border-outline-variant/40 ml-6 space-y-0.5">
         
        <a href="{{ route('admin.pages.edit', 1) }}" 
           class="flex items-center gap-3 py-2 px-4 rounded-lg transition-all duration-200 text-sm {{ request()->is('admin/pages/1/edit') ? 'text-primary font-bold bg-surface-container-low' : 'text-secondary hover:bg-surface-container-low' }}">
            <span class="font-label-md">Home</span>
        </a>
        
        <a href="{{ route('admin.pages.edit', 2) }}" 
           class="flex items-center gap-3 py-2 px-4 rounded-lg transition-all duration-200 text-sm {{ request()->is('admin/pages/2/edit') ? 'text-primary font-bold bg-surface-container-low' : 'text-secondary hover:bg-surface-container-low' }}">
            <span class="font-label-md">About</span>
        </a>
        
        <a href="{{ route('admin.pages.edit', 3) }}" 
           class="flex items-center gap-3 py-2 px-4 rounded-lg transition-all duration-200 text-sm {{ request()->is('admin/pages/3/edit') ? 'text-primary font-bold bg-surface-container-low' : 'text-secondary hover:bg-surface-container-low' }}">
            <span class="font-label-md">Contact</span>
        </a>
        
        <a href="{{ route('admin.pages.edit', 4) }}" 
           class="flex items-center gap-3 py-2 px-4 rounded-lg transition-all duration-200 text-sm {{ request()->is('admin/pages/4/edit') ? 'text-primary font-bold bg-surface-container-low' : 'text-secondary hover:bg-surface-container-low' }}">
            <span class="font-label-md">FAQ</span>
        </a>
    </div> -->
</div>
        </nav>
        
        <div class="p-6 border-t border-outline-variant bg-surface-container-low/50">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-bold shadow-sm">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-sm font-bold text-on-surface truncate max-w-[120px]">{{ Auth::user()->name ?? 'Admin User' }}</p>
                        <p class="text-[11px] text-on-surface-variant">Administrator</p>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-error hover:bg-error/10 p-2 rounded-lg transition-colors flex items-center justify-center" title="Keluar Sistem">
                        <span class="material-symbols-outlined text-[20px]">logout</span>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <header class="fixed top-0 right-0 w-[calc(100%-280px)] h-16 z-40 bg-white border-b border-outline-variant shadow-sm flex justify-between items-center px-8">
        <div class="flex items-center gap-4 w-1/2">
            <div class="relative w-full max-w-md group">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant group-focus-within:text-primary transition-colors">search</span>
                <input class="w-full pl-10 pr-4 py-2 bg-surface-container-low border-none rounded-lg focus:ring-2 focus:ring-primary/20 text-sm transition-all" placeholder="Cari data records CMS..." type="text"/>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <a href="/" target="_blank" class="text-xs font-semibold px-4 py-1.5 border border-primary text-primary rounded-lg hover:bg-primary/5 transition-all flex items-center gap-1">
                <span class="material-symbols-outlined text-[14px]">visibility</span> Lihat Website
            </a>
            <div class="h-6 w-px bg-outline-variant"></div>
            <span class="text-xs font-bold text-primary bg-primary/10 px-3 py-1 rounded-full uppercase tracking-wider">Live Development</span>
        </div>
    </header>

    <main class="ml-[280px] pt-24 pb-16 px-8 min-h-screen">
        @yield('content')
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const buttons = document.querySelectorAll('button, a');
            buttons.forEach(btn => {
                btn.addEventListener('mousedown', () => btn.style.transform = 'scale(0.98)');
                btn.addEventListener('mouseup', () => btn.style.transform = 'scale(1)');
            });
        });
    </script>
</body>
</html>