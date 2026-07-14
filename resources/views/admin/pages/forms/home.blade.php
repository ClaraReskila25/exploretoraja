<div class="space-y-6">
    <h3 class="text-sm font-bold text-primary uppercase tracking-wider">Komponen Hero Banner</h3>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Hero Title</label>
        <input type="text" name="content[hero_title]" value="{{ old('content.hero_title', $page->content['hero_title'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
    </div>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Hero Subtitle</label>
        <textarea name="content[hero_subtitle]" rows="2" class="w-full rounded-lg border-outline-variant text-sm p-2.5">{{ old('content.hero_subtitle', $page->content['hero_subtitle'] ?? '') }}</textarea>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Teks Tombol 1</label>
            <input type="text" name="content[hero_btn_1_text]" value="{{ old('content.hero_btn_1_text', $page->content['hero_btn_1_text'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
        </div>
        <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Teks Tombol 2</label>
            <input type="text" name="content[hero_btn_2_text]" value="{{ old('content.hero_btn_2_text', $page->content['hero_btn_2_text'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
        </div>
    </div>
    
    {{-- URL Video untuk Tombol 2 --}}
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">
            <span class="flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] text-primary">play_circle</span>
                URL Video YouTube (untuk Tombol 2)
            </span>
        </label>
        <input type="text" name="content[hero_video_url]" value="{{ old('content.hero_video_url', $page->content['hero_video_url'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5 font-mono" placeholder="https://youtu.be/hekegT2kiSY">
        <p class="text-xs text-on-surface-variant mt-1 italic">
            💡 Paste link YouTube di sini. Video akan muncul dalam popup modal saat tombol 2 diklik.
        </p>
    </div>
    
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Ganti File Hero Banner Image</label>
        <input type="file" name="hero_banner" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
        @if(isset($page->content['hero_banner']))
            <div class="mt-2">
                <p class="text-[11px] text-on-surface-variant mb-1">Banner Aktif:</p>
                <img src="{{ asset('storage/' . $page->content['hero_banner']) }}" class="w-64 h-32 object-cover rounded-lg border shadow-sm">
            </div>
        @endif
    </div>

    <div class="border-t border-outline-variant/60 my-6"></div>
    <h3 class="text-sm font-bold text-primary uppercase tracking-wider">Komponen About Toraja (Home Section)</h3>
    
    {{-- Upload gambar About --}}
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Gambar About Toraja</label>
        <input type="file" name="about_banner" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary hover:file:bg-primary/20">
        @if(isset($page->content['about_banner']))
            <div class="mt-2">
                <p class="text-[11px] text-on-surface-variant mb-1">Banner Aktif:</p>
                <img src="{{ asset('storage/' . $page->content['about_banner']) }}" class="w-64 h-32 object-cover rounded-lg border shadow-sm">
            </div>
        @endif
    </div>
    
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Label Atas</label>
            <input type="text" name="content[about_label]" value="{{ old('content.about_label', $page->content['about_label'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
        </div>
        <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Judul Section</label>
            <input type="text" name="content[about_title]" value="{{ old('content.about_title', $page->content['about_title'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
        </div>
    </div>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Paragraf 1</label>
        <textarea name="content[about_desc_1]" rows="3" class="w-full rounded-lg border-outline-variant text-sm p-2.5">{{ old('content.about_desc_1', $page->content['about_desc_1'] ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Paragraf 2</label>
        <textarea name="content[about_desc_2]" rows="3" class="w-full rounded-lg border-outline-variant text-sm p-2.5">{{ old('content.about_desc_2', $page->content['about_desc_2'] ?? '') }}</textarea>
    </div>
    
    {{-- Text di Box Hijau --}}
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Teks Box Hijau (Badge)</label>
        <input type="text" name="content[about_badge_text]" value="{{ old('content.about_badge_text', $page->content['about_badge_text'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5" placeholder="Centuries of Culture">
    </div>
    
    <div class="grid grid-cols-4 gap-4">
        <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Stat 1 Angka</label>
            <input type="text" name="content[stat_1_num]" value="{{ old('content.stat_1_num', $page->content['stat_1_num'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
        </div>
        <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Stat 1 Label</label>
            <input type="text" name="content[stat_1_label]" value="{{ old('content.stat_1_label', $page->content['stat_1_label'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
        </div>
        <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Stat 2 Angka</label>
            <input type="text" name="content[stat_2_num]" value="{{ old('content.stat_2_num', $page->content['stat_2_num'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
        </div>
        <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Stat 2 Label</label>
            <input type="text" name="content[stat_2_label]" value="{{ old('content.stat_2_label', $page->content['stat_2_label'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
        </div>
    </div>

    {{-- Section Popular Destinations --}}
    <div class="border-t border-outline-variant/60 my-6"></div>
    <h3 class="text-sm font-bold text-primary uppercase tracking-wider">Section Popular Destinations</h3>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Judul Section</label>
        <input type="text" name="content[destinations_title]" value="{{ old('content.destinations_title', $page->content['destinations_title'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5" placeholder="Popular Destinations">
    </div>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Deskripsi Section</label>
        <textarea name="content[destinations_desc]" rows="2" class="w-full rounded-lg border-outline-variant text-sm p-2.5">{{ old('content.destinations_desc', $page->content['destinations_desc'] ?? '') }}</textarea>
    </div>

    {{-- Section Latest Articles --}}
    <div class="border-t border-outline-variant/60 my-6"></div>
    <h3 class="text-sm font-bold text-primary uppercase tracking-wider">Section Latest Articles</h3>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Judul Section</label>
        <input type="text" name="content[articles_title]" value="{{ old('content.articles_title', $page->content['articles_title'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5" placeholder="Latest Articles">
    </div>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Deskripsi Section</label>
        <textarea name="content[articles_desc]" rows="2" class="w-full rounded-lg border-outline-variant text-sm p-2.5">{{ old('content.articles_desc', $page->content['articles_desc'] ?? '') }}</textarea>
    </div>

    {{-- Section Featured Tour Guides --}}
    <div class="border-t border-outline-variant/60 my-6"></div>
    <h3 class="text-sm font-bold text-primary uppercase tracking-wider">Section Featured Tour Guides</h3>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Judul Section</label>
        <input type="text" name="content[tour_guides_title]" value="{{ old('content.tour_guides_title', $page->content['tour_guides_title'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5" placeholder="Featured Tour Guides">
    </div>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Deskripsi Section</label>
        <textarea name="content[tour_guides_desc]" rows="2" class="w-full rounded-lg border-outline-variant text-sm p-2.5">{{ old('content.tour_guides_desc', $page->content['tour_guides_desc'] ?? '') }}</textarea>
    </div>
</div>