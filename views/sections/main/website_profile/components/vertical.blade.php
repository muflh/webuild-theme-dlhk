<div class="space-y-8">
    <div class="grid grid-cols-1 items-end gap-6 lg:gap-10 {{ !$isColumnMode ? 'lg:grid-cols-12' : '' }}">
        <div class="min-w-0 space-y-4 {{ !$isColumnMode ? 'lg:col-span-8' : '' }}">
            <div class="flex min-w-0 items-start gap-4 sm:gap-5">
                @if($showLogo && !empty($profileData['logo_url']))
                    <div class="flex size-14 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2 sm:size-16">
                        <img src="{{ $profileData['logo_url'] }}" alt="Logo {{ $profileData['display_name'] }}" class="size-full object-contain">
                    </div>
                @endif

                <div class="min-w-0 flex-1 space-y-1">
                    @if($customTitle !== '')
                        <p class="break-words text-sm font-medium text-slate-500">{{ $customTitle }}</p>
                    @endif
                    <h2 class="break-words text-2xl font-bold leading-tight tracking-tight text-slate-900 sm:text-3xl">
                        {{ $profileData['display_name'] }}
                    </h2>
                    @if(!empty($profileData['organization_name']) && $profileData['organization_name'] !== $profileData['display_name'])
                        <p class="break-words text-sm font-semibold text-slate-700 sm:text-base">
                            {{ $profileData['organization_name'] }}
                        </p>
                    @endif
                </div>
            </div>

            @if($showTagline && !empty($profileData['tagline']))
                <p class="max-w-3xl break-words text-sm leading-relaxed text-slate-600 sm:text-base">
                    {{ $profileData['tagline'] }}
                </p>
            @endif

            @if($subtitle !== '')
                <p class="max-w-3xl break-words text-sm leading-relaxed text-slate-500">
                    {{ $subtitle }}
                </p>
            @endif

            @if($showAddressLine)
                <div class="flex max-w-3xl items-start gap-2.5 pt-1 text-sm leading-relaxed text-slate-600">
                    @include('themes.dlhk.components.icon', ['name' => 'map-pin', 'class' => 'mt-1 size-4 text-primary-ink'])
                    <span class="min-w-0 break-words">{{ $profileData['full_address'] }}</span>
                </div>
            @endif
        </div>

        @if($showButton)
            <div class="min-w-0 {{ !$isColumnMode ? 'lg:col-span-4 lg:flex lg:justify-end' : '' }}">
                <a href="{{ $safeButtonUrl }}" class="group btn btn-primary btn-sm transition-transform duration-150 hover:-translate-y-0.5 active:translate-y-0">
                    <span>{{ $buttonText }}</span>
                    @include('themes.dlhk.components.icon', ['name' => 'arrow-right', 'class' => 'size-4 transition-transform duration-150 group-hover:translate-x-0.5'])
                </a>
            </div>
        @endif
    </div>

    @if($showVisionMissionBlock)
        @php
            $hasBothVisionMission = $profileData['has_vision'] && $profileData['has_mission'] && !$isColumnMode;
        @endphp
        <div class="grid grid-cols-1 gap-8 border-t border-slate-200 pt-8 lg:gap-10 {{ $hasBothVisionMission ? 'md:grid-cols-12' : '' }}">
            @if($profileData['has_vision'])
                <div class="min-w-0 space-y-2 border-l-2 border-primary-ink pl-4 {{ $hasBothVisionMission ? 'md:col-span-5' : '' }}">
                    <h3 class="text-sm font-semibold text-slate-900">Visi</h3>
                    <p class="break-words text-base leading-relaxed text-slate-700 whitespace-pre-line">{{ $profileData['vision'] }}</p>
                </div>
            @endif

            @if($profileData['has_mission'])
                <div class="min-w-0 space-y-2.5 {{ $hasBothVisionMission ? 'md:col-span-7 md:border-l md:border-slate-200 md:pl-8' : '' }}">
                    <h3 class="text-sm font-semibold text-slate-900">Misi</h3>
                    @if($profileData['mission']['is_list'])
                        <ol class="divide-y divide-slate-200/70 text-sm leading-relaxed text-slate-700 sm:text-base">
                            @foreach($profileData['mission']['items'] as $idx => $missionItem)
                                <li class="flex items-start gap-3 py-2.5 first:pt-0 last:pb-0">
                                    <span class="mt-1 shrink-0 text-xs font-bold tabular-nums text-primary-ink">
                                        {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <span class="min-w-0 flex-1 break-words">{{ $missionItem }}</span>
                                </li>
                            @endforeach
                        </ol>
                    @else
                        <p class="break-words text-sm leading-relaxed text-slate-700 sm:text-base">{{ $profileData['mission']['items'][0] }}</p>
                    @endif
                </div>
            @endif
        </div>
    @endif
</div>
