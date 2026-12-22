@props(['platform', 'stroke' => 1.8])

{{-- A simple outline icon for each social platform, drawn in the current text color. Decorative: the name always sits next to it. --}}
<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes }}>
    @switch($platform)
        @case('instagram')
            <rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="0.6" fill="currentColor"/>
            @break
        @case('facebook')
            <rect x="3" y="3" width="18" height="18" rx="3"/><path d="M15.5 8H14a1.5 1.5 0 0 0-1.5 1.5V21M9.5 13h5"/>
            @break
        @case('linkedin')
            <rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 11v5M8 8v.01M12 16v-5m0 2.5c0-1.4 1-2.5 2.5-2.5S17 12 17 13.5V16"/>
            @break
        @case('youtube')
            <rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="m10 9.5 5 2.5-5 2.5Z" fill="currentColor"/>
            @break
        @case('tiktok')
            <path d="M14 4v10.5a3.5 3.5 0 1 1-3.5-3.5M14 4c.3 2.3 1.9 3.9 4.5 4.2"/>
            @break
        @default
            <path d="M4 4l16 16M20 4 4 20"/>
    @endswitch
</svg>
