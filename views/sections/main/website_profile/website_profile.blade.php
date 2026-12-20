{{--
    Section Profil Website (Identitas + Alamat Opsional + Visi & Misi + CTA ke /profil).
    Tanpa media sosial, kontak telepon/email, maupun peta.
    Pengaturan: title, subtitle, layout_orientation (vertical|horizontal), show_logo, show_tagline, show_address, show_vision_mission, show_button, button_text, button_url.
--}}
@php
    $isFeatureDisabled = isset($application) && method_exists($application, 'isFeatureExplicitlyDisabled') && $application->isFeatureExplicitlyDisabled('feature.profil_website');
@endphp

@if(! $isFeatureDisabled)
    @php
        $sanitizeExternalUrl = static function (?string $url): ?string {
            $trimmed = trim((string) $url);
            if ($trimmed === '' || filter_var($trimmed, FILTER_VALIDATE_URL) === false) {
                return null;
            }
            $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));
            return in_array($scheme, ['http', 'https'], true) ? $trimmed : null;
        };

        $profileService = class_exists(\App\Services\Public\PublicWebsiteProfileService::class)
            ? app(\App\Services\Public\PublicWebsiteProfileService::class)
            : null;

        if ($profileService && isset($application) && $application instanceof \App\Models\Application\Application) {
            $profileData = $profileService->buildViewModel($application, $profile ?? null, $address ?? null);
        } else {
            $rawMission = trim((string) ($profile?->mission ?? ''));
            $missionLines = $rawMission !== ''
                ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $rawMission) ?: []), fn (string $line): bool => $line !== ''))
                : [];
            $missionIsList = count($missionLines) > 1;
            $missionItems = $missionIsList
                ? array_map(function (string $line): string {
                    $cleaned = trim((string) preg_replace('/^\s*(?:\d+[\.\)\-:]\s*|[-•*–—]\s*)/u', '', $line));
                    return $cleaned !== '' ? $cleaned : $line;
                }, $missionLines)
                : $missionLines;

            $visionText = trim((string) ($profile?->vision ?? ''));
            $visionVal = $visionText !== '' ? $visionText : null;
            $fullAddr = trim((string) ($address?->full_address ?? $profile?->address ?? ''));

            $profileData = [
                'display_name' => trim((string) ($profile?->website_name ?: ($application?->name ?? 'Portal Resmi'))),
                'organization_name' => trim((string) ($profile?->organization_name ?? '')) ?: null,
                'tagline' => trim((string) ($profile?->tagline ?? '')) ?: null,
                'logo_url' => trim((string) ($profile?->logo_url ?? '')) ?: null,
                'full_address' => $fullAddr !== '' ? $fullAddr : null,
                'vision' => $visionVal,
                'mission' => ['is_list' => $missionIsList, 'items' => $missionItems],
                'has_vision' => $visionVal !== null,
                'has_mission' => $missionItems !== [],
                'has_vision_or_mission' => $visionVal !== null || $missionItems !== [],
            ];
        }

        $rawTitle = trim((string) ($config['title'] ?? ''));
        $customTitle = in_array(mb_strtolower($rawTitle), ['profil website', 'profil website resmi'], true) ? '' : $rawTitle;
        $subtitle = trim((string) ($config['subtitle'] ?? ''));
        $layoutOrientation = ($config['layout_orientation'] ?? 'vertical') === 'horizontal' ? 'horizontal' : 'vertical';
        $showLogo = ($config['show_logo'] ?? true) !== false;
        $showTagline = ($config['show_tagline'] ?? true) !== false;
        $showAddress = ($config['show_address'] ?? true) !== false;
        $showVisionMission = ($config['show_vision_mission'] ?? true) !== false;
        $showButton = ($config['show_button'] ?? true) !== false;
        $buttonText = trim((string) ($config['button_text'] ?? 'Lihat Profil Lengkap')) ?: 'Lihat Profil Lengkap';

        $rawButtonUrl = trim((string) ($config['button_url'] ?? '/profil'));
        $safeButtonUrl = '/profil';
        if ($rawButtonUrl !== '') {
            if (str_starts_with($rawButtonUrl, '/') || str_starts_with($rawButtonUrl, '#')) {
                $safeButtonUrl = $rawButtonUrl;
            } else {
                $safeButtonUrl = ($profileService ? $profileService->sanitizeExternalUrl($rawButtonUrl) : $sanitizeExternalUrl($rawButtonUrl)) ?? '/profil';
            }
        }

        $colSpan = (int) ($col['col_span'] ?? 12);
        $isColumnMode = $colSpan < 12 || (($is_page ?? false) && empty($is_homepage));
        $showVisionMissionBlock = $showVisionMission && ($profileData['has_vision_or_mission'] ?? false);
        $showAddressLine = $showAddress && !empty($profileData['full_address']);
    @endphp

    <section class="section border-b border-slate-200 bg-white" data-section-type="website_profile">
        <div class="container-page">
            @if($layoutOrientation === 'horizontal')
                @include('themes.dlhk.sections.main.website_profile.components.horizontal')
            @else
                @include('themes.dlhk.sections.main.website_profile.components.vertical')
            @endif
        </div>
    </section>
@endif
