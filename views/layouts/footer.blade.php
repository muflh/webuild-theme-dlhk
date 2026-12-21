@php
    $footerColumns = ['footer_col_1', 'footer_col_2', 'footer_col_3'];
    $footerAreas = collect($footerColumns)->mapWithKeys(fn ($area) => [
        $area => collect(isset($layoutSections) ? $layoutSections->get($area, []) : []),
    ]);
    $hasFooterLayout = $footerAreas->contains(fn ($items) => $items->isNotEmpty());

    // Pengaturan baris hak cipta diambil dari komponen "footer" (theme.json → component_settings.footer)
    $footerSectionItem = $footerAreas->reduce(fn ($items, $columnItems) => $items->concat($columnItems), collect())
        ->first(fn ($s) => data_get($s, 'section_type') === 'footer');
    $footerConfig = array_merge(
        (array) (is_array($sections ?? null) ? ($sections['footer']['configuration'] ?? []) : []),
        (array) (data_get($footerSectionItem, 'configuration') ?? []),
    );
    $footerSiteName = data_get($profile ?? null, 'website_name') ?? data_get($application ?? null, 'name') ?? config('app.name', 'Webuild');
    $footerCopyright = trim((string) ($footerConfig['copyright_text'] ?? '')) ?: 'Hak cipta dilindungi undang-undang.';
    $footerPrivacyUrl = $footerConfig['privacy_url'] ?? null;
    $footerTermsUrl = $footerConfig['terms_url'] ?? null;
@endphp

<footer class="site-footer surface-secondary mt-auto text-sm">
    <div class="container-page grid gap-10 py-12 md:grid-cols-3">
        @if($hasFooterLayout)
            @foreach($footerAreas as $area => $footerSections)
                @if($footerSections->isNotEmpty())
                    <div class="min-w-0 space-y-6">
                        @foreach($footerSections as $footerSection)
                            @include('themes.dlhk.components.render-section', ['sectionItem' => $footerSection, 'area' => 'footer', 'section' => $footerSection])
                        @endforeach
                    </div>
                @endif
            @endforeach
        @else
            <div class="min-w-0 md:col-span-2">
                @include('themes.dlhk.sections.footer.footer.footer', ['config' => $footerConfig, 'inFooter' => true])
            </div>
            <div class="min-w-0">
                @include('themes.dlhk.sections.footer.quick_links.quick_links', ['config' => [], 'inFooter' => true])
            </div>
        @endif
    </div>

    <div class="border-t border-on-secondary/10">
        <div class="container-page flex flex-col gap-3 py-5 text-xs sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ $footerSiteName }}. {{ $footerCopyright }}</p>
            @if(! empty($footerPrivacyUrl) || ! empty($footerTermsUrl))
                <div class="flex flex-wrap gap-4">
                    @if(! empty($footerPrivacyUrl))
                        <a href="{{ $footerPrivacyUrl }}" class="inline-flex min-h-10 items-center hover:underline">Kebijakan Privasi</a>
                    @endif
                    @if(! empty($footerTermsUrl))
                        <a href="{{ $footerTermsUrl }}" class="inline-flex min-h-10 items-center hover:underline">Syarat &amp; Ketentuan</a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</footer>
