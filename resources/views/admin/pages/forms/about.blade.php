<div class="space-y-6">
    <h3 class="text-sm font-bold text-primary uppercase tracking-wider">Hero Section</h3>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Label (ESTABLISHED)</label>
        <input type="text" name="content[hero_label]" value="{{ old('content.hero_label', $page->content['hero_label'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
    </div>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Judul Utama</label>
        <input type="text" name="content[hero_title]" value="{{ old('content.hero_title', $page->content['hero_title'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
    </div>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Subtitle</label>
        <textarea name="content[hero_subtitle]" rows="2" class="w-full rounded-lg border-outline-variant text-sm p-2.5">{{ old('content.hero_subtitle', $page->content['hero_subtitle'] ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Banner Image</label>
        <input type="file" name="hero_banner" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary">
        @if(isset($page->content['hero_banner']))
            <img src="{{ asset('storage/' . $page->content['hero_banner']) }}" class="w-48 h-24 object-cover rounded-lg mt-2 border">
        @endif
    </div>

    <div class="border-t border-outline-variant/60 my-6"></div>
    <h3 class="text-sm font-bold text-primary uppercase tracking-wider">Visi & Misi</h3>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Judul Misi</label>
        <input type="text" name="content[mission_title]" value="{{ old('content.mission_title', $page->content['mission_title'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
    </div>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Deskripsi Misi</label>
        <textarea name="content[mission_desc]" rows="3" class="w-full rounded-lg border-outline-variant text-sm p-2.5">{{ old('content.mission_desc', $page->content['mission_desc'] ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Poin-poin Misi (Pisahkan dengan Enter)</label>
        <textarea name="content[mission_items]" rows="3" class="w-full rounded-lg border-outline-variant text-sm p-2.5">{{ old('content.mission_items', $page->content['mission_items'] ?? '') }}</textarea>
    </div>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Judul Visi</label>
        <input type="text" name="content[vision_title]" value="{{ old('content.vision_title', $page->content['vision_title'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
    </div>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Deskripsi Visi</label>
        <textarea name="content[vision_desc]" rows="3" class="w-full rounded-lg border-outline-variant text-sm p-2.5">{{ old('content.vision_desc', $page->content['vision_desc'] ?? '') }}</textarea>
    </div>

    <div class="border-t border-outline-variant/60 my-6"></div>
    <h3 class="text-sm font-bold text-primary uppercase tracking-wider">Tim Kami (4 Anggota)</h3>
    @for ($i = 1; $i <= 4; $i++)
        <div class="p-4 bg-surface-container-low/40 rounded-lg space-y-3">
            <p class="text-xs font-bold text-secondary">Anggota {{ $i }}</p>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-on-surface-variant mb-1">Nama</label>
                    <input type="text" name="content[team_{{ $i }}_name]" value="{{ old('content.team_'.$i.'_name', $page->content['team_'.$i.'_name'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-on-surface-variant mb-1">Jabatan/Role</label>
                    <input type="text" name="content[team_{{ $i }}_role]" value="{{ old('content.team_'.$i.'_role', $page->content['team_'.$i.'_role'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-on-surface-variant mb-1">Foto</label>
                <input type="file" name="team_{{ $i }}_image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary/10 file:text-primary">
                @if(isset($page->content['team_'.$i.'_image']))
                    <img src="{{ asset('storage/' . $page->content['team_'.$i.'_image']) }}" class="w-32 h-32 object-cover rounded-lg mt-2 border">
                @endif
            </div>
        </div>
    @endfor

    <div class="border-t border-outline-variant/60 my-6"></div>
    <h3 class="text-sm font-bold text-primary uppercase tracking-wider">Call to Action (CTA)</h3>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Judul CTA</label>
        <input type="text" name="content[cta_title]" value="{{ old('content.cta_title', $page->content['cta_title'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
    </div>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Deskripsi CTA</label>
        <textarea name="content[cta_desc]" rows="2" class="w-full rounded-lg border-outline-variant text-sm p-2.5">{{ old('content.cta_desc', $page->content['cta_desc'] ?? '') }}</textarea>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Teks Tombol 1</label>
            <input type="text" name="content[cta_btn_1]" value="{{ old('content.cta_btn_1', $page->content['cta_btn_1'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
        </div>
        <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Teks Tombol 2</label>
            <input type="text" name="content[cta_btn_2]" value="{{ old('content.cta_btn_2', $page->content['cta_btn_2'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
        </div>
    </div>
</div>