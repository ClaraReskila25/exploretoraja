<div class="space-y-6">
    <h3 class="text-sm font-bold text-primary uppercase tracking-wider">Hero Section</h3>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Judul</label>
        <input type="text" name="content[hero_title]" value="{{ old('content.hero_title', $page->content['hero_title'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
    </div>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Subtitle</label>
        <textarea name="content[hero_subtitle]" rows="2" class="w-full rounded-lg border-outline-variant text-sm p-2.5">{{ old('content.hero_subtitle', $page->content['hero_subtitle'] ?? '') }}</textarea>
    </div>

    <div class="border-t border-outline-variant/60 my-6"></div>
    <h3 class="text-sm font-bold text-primary uppercase tracking-wider">Informasi Kontak</h3>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Alamat Lengkap (Gunakan Enter untuk baris baru)</label>
        <textarea name="content[address]" rows="3" class="w-full rounded-lg border-outline-variant text-sm p-2.5">{{ old('content.address', $page->content['address'] ?? '') }}</textarea>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Nomor Telepon/WhatsApp (Gunakan Enter untuk baris baru)</label>
            <textarea name="content[phone]" rows="2" class="w-full rounded-lg border-outline-variant text-sm p-2.5">{{ old('content.phone', $page->content['phone'] ?? '') }}</textarea>
        </div>
        <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Email (Gunakan Enter untuk baris baru)</label>
            <textarea name="content[email]" rows="2" class="w-full rounded-lg border-outline-variant text-sm p-2.5">{{ old('content.email', $page->content['email'] ?? '') }}</textarea>
        </div>
    </div>

    <div class="border-t border-outline-variant/60 my-6"></div>
    <h3 class="text-sm font-bold text-primary uppercase tracking-wider">Peta Lokasi</h3>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Judul Peta</label>
            <input type="text" name="content[map_title]" value="{{ old('content.map_title', $page->content['map_title'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
        </div>
        <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Label Lokasi</label>
            <input type="text" name="content[map_label]" value="{{ old('content.map_label', $page->content['map_label'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
        </div>
    </div>

    {{-- Info Card di Peta --}}
    <div class="border-t border-outline-variant/60 my-6"></div>
    <h3 class="text-sm font-bold text-primary uppercase tracking-wider">Info Card di Peta</h3>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Judul Card</label>
        <input type="text" name="content[map_card_title]" value="{{ old('content.map_card_title', $page->content['map_card_title'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
    </div>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Deskripsi Card</label>
        <textarea name="content[map_card_desc]" rows="2" class="w-full rounded-lg border-outline-variant text-sm p-2.5">{{ old('content.map_card_desc', $page->content['map_card_desc'] ?? '') }}</textarea>
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">URL Link</label>
            <input type="text" name="content[map_card_link]" value="{{ old('content.map_card_link', $page->content['map_card_link'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5" placeholder="https://maps.google.com/...">
        </div>
        <div>
            <label class="block text-xs font-semibold text-on-surface-variant mb-1">Teks Link</label>
            <input type="text" name="content[map_card_link_text]" value="{{ old('content.map_card_link_text', $page->content['map_card_link_text'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
        </div>
    </div>

    {{-- Call to Action --}}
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
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">URL Link CTA</label>
        <input type="text" name="content[cta_link]" value="{{ old('content.cta_link', $page->content['cta_link'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5" placeholder="/contact">
    </div>
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Teks Tombol CTA</label>
        <input type="text" name="content[cta_btn_text]" value="{{ old('content.cta_btn_text', $page->content['cta_btn_text'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
    </div>
</div>