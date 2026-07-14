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
    <h3 class="text-sm font-bold text-primary uppercase tracking-wider">Daftar FAQ (4 Item)</h3>
    @for ($i = 1; $i <= 4; $i++)
        <div class="p-4 bg-surface-container-low/60 rounded-xl border border-outline-variant/60 space-y-3">
            <p class="text-xs font-bold text-secondary">Pertanyaan #{{ $i }}</p>
            <div>
                <label class="block text-xs font-semibold text-on-surface-variant mb-1">Pertanyaan</label>
                <input type="text" name="content[faq_{{ $i }}_q]" value="{{ old('content.faq_'.$i.'_q', $page->content['faq_'.$i.'_q'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2">
            </div>
            <div>
                <label class="block text-xs font-semibold text-on-surface-variant mb-1">Jawaban</label>
                <textarea name="content[faq_{{ $i }}_a]" rows="3" class="w-full rounded-lg border-outline-variant text-sm p-2">{{ old('content.faq_'.$i.'_a', $page->content['faq_'.$i.'_a'] ?? '') }}</textarea>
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
    <div>
        <label class="block text-xs font-semibold text-on-surface-variant mb-1">Teks Tombol CTA</label>
        <input type="text" name="content[cta_btn_text]" value="{{ old('content.cta_btn_text', $page->content['cta_btn_text'] ?? '') }}" class="w-full rounded-lg border-outline-variant text-sm p-2.5">
    </div>
</div>