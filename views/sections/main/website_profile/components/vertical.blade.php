<div class="space-y-8">
    <div class="grid grid-cols-1 {{ !$isColumnMode ? 'lg:grid-cols-12' : '' }} gap-6 lg:gap-10 items-end">
        <div class="{{ !$isColumnMode ? 'lg:col-span-8' : '' }} space-y-4">
            <div class="flex items-start gap-4 sm:gap-5 min-w-0">
                @if($showLogo && !empty($profileData['logo_url']))
                    <div class="size-14 sm:size-16 rounded-xl border border-slate-200 bg-slate-50 p-2 flex items-center justify-center shrink-0 overflow-hidden">
                        <img src="{{ $profileData['logo_url'] }}" alt="Logo {{ $profileData['display_name'] }}" class="size-full object-contain">
                    </div>
                @endif

                <div class="min-w-0 flex-1 space-y-1">
                    @if($customTitle !== '')
                        <p class="text-sm font-medium text-slate-500">{{ $customTitle }}</p>
                    @endif
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight leading-tight">
                        {{ $profileData['display_name'] }}
                    </h2>
                    @if(!empty($profileData['organization_name']) && $profileData['organization_name'] !== $profileData['display_name'])
                        <p class="text-sm sm:text-base font-semibold text-slate-700">
                            {{ $profileData['organization_name'] }}
                        </p>
                    @endif
                </div>
            </div>

            @if($showTagline && !empty($profileData['tagline']))
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-3xl">
                    {{ $profileData['tagline'] }}
                </p>
            @endif

            @if($subtitle !== '')
                <p class="text-sm text-slate-500 leading-relaxed max-w-3xl">
                    {{ $subtitle }}
                </p>
            @endif

            @if($showAddressLine)
                <div class="flex items-start gap-2.5 pt-1 text-sm text-slate-600 leading-relaxed max-w-3xl">
                    @include('themes.dlhk.components.icon', ['name' => 'map-pin', 'class' => 'size-4 text-primary mt-1'])
                    <span>{{ $profileData['full_address'] }}</span>
                </div>
            @endif
        </div>

        @if($showButton)
            <div class="{{ !$isColumnMode ? 'lg:col-span-4 lg:flex lg:justify-end' : '' }}">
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
        <div class="grid grid-cols-1 {{ $hasBothVisionMission ? 'md:grid-cols-12' : '' }} gap-8 lg:gap-10 pt-8 border-t border-slate-200">
            @if($profileData['has_vision'])
                <div class="{{ $hasBothVisionMission ? 'md:col-span-5' : '' }} space-y-2 border-l-2 border-primary pl-4">
                    <h3 class="text-sm font-semibold text-slate-900">Visi</h3>
                    <p class="text-base text-slate-700 leading-relaxed whitespace-pre-line">{{ $profileData['vision'] }}</p>
                </div>
            @endif

            @if($profileData['has_mission'])
                <div class="{{ $hasBothVisionMission ? 'md:col-span-7 md:border-l md:border-slate-200 md:pl-8' : '' }} space-y-2.5">
                    <h3 class="text-sm font-semibold text-slate-900">Misi</h3>
                    @if($profileData['mission']['is_list'])
                        <ol class="divide-y divide-slate-200/70 text-sm sm:text-base text-slate-700 leading-relaxed">
                            @foreach($profileData['mission']['items'] as $idx => $missionItem)
                                <li class="flex items-start gap-3 py-2.5 first:pt-0 last:pb-0">
                                    <span class="text-xs font-bold tabular-nums text-primary shrink-0 mt-1">
                                        {{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <span class="flex-1">{{ $missionItem }}</span>
                                </li>
                            @endforeach
                        </ol>
                    @else
                        <p class="text-sm sm:text-base text-slate-700 leading-relaxed">{{ $profileData['mission']['items'][0] }}</p>
                    @endif
                </div>
            @endif
        </div>
    @endif
</div>
