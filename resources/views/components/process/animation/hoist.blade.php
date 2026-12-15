{{-- Loading and unloading: the hoist lowers a rack onto the bench to pick the parts up (loading), or brings them back and leaves them there (unloading). --}}
@php
    $unload = $tone === 'unload';
    $slots = [94, 120, 146];
    $mini = fn (int $x, int $y) => "translate($x $y) scale(.72)";
@endphp
<ellipse cx="120" cy="157" rx="92" ry="5" fill="#1B1F3B" opacity=".14"/>
<rect x="0" y="8" width="240" height="6" fill="#4C54A0"/>
<rect x="0" y="12" width="240" height="2" fill="#3A4080" opacity=".6"/>
{{-- The bench the parts wait on. --}}
<g>
    <rect x="62" y="138" width="116" height="9" rx="3.5" fill="#4C54A0"/>
    <rect x="62" y="138" width="116" height="3" rx="1.5" fill="#6E78AE"/>
    <rect x="70" y="147" width="6" height="9" fill="#3A4080"/><rect x="164" y="147" width="6" height="9" fill="#3A4080"/>
</g>
@if ($unload)
    <g class="sa-bench-parts">
        @foreach ($slots as $x)
            <g transform="{{ $mini($x, 124) }}">@include('components.process.animation._gear')</g>
        @endforeach
        <g class="sa-check">
            @foreach ($slots as $i => $x)
                <g transform="translate({{ $x }} 104)"><circle r="6" fill="#2FB36B"/><path d="M-3 0L-.8 2.4L3.4 -2" fill="none" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></g>
            @endforeach
        </g>
    </g>
@elseif (true)
    <g class="sa-bench-parts sa-bench-load">
        @foreach ($slots as $x)
            <g transform="{{ $mini($x, 124) }}">@include('components.process.animation._gear')</g>
        @endforeach
    </g>
@endif
<g class="{{ $unload ? 'sa-trolley sa-trolley-unload' : 'sa-trolley sa-trolley-load' }}">
    <rect class="sa-rope {{ $unload ? 'sa-rope-unload' : 'sa-rope-load' }}" x="119.2" y="18" width="1.6" height="26" fill="#1B1F3B"/>
    <rect x="104" y="4" width="32" height="15" rx="4.5" fill="#1B1F3B"/>
    <circle cx="112" cy="6.5" r="2.6" fill="#8E92C9"/><circle cx="128" cy="6.5" r="2.6" fill="#8E92C9"/>
    <rect x="116" y="11" width="8" height="3" rx="1.5" fill="#D6283A"/>
    <g class="{{ $unload ? 'sa-rack sa-rack-unload' : 'sa-rack sa-rack-load' }}">
        <rect x="76" y="43" width="88" height="6" rx="3" fill="#6E78AE"/>
        <rect x="76" y="43" width="88" height="2.4" rx="1.2" fill="#8E92C9"/>
        <rect x="117" y="38" width="6" height="6" rx="2" fill="#4C54A0"/>
        @foreach ($slots as $x)
            <path d="M{{ $x }} 49V55" stroke="#1B1F3B" stroke-width="1.6"/>
        @endforeach
        <g class="{{ $unload ? 'sa-hung-unload' : 'sa-hung-load' }}">
            @foreach ($slots as $x)
                <g class="{{ $unload ? '' : 'sa-part-o' }}"><g transform="{{ $mini($x, 74) }}">@include('components.process.animation._gear')</g></g>
            @endforeach
        </g>
    </g>
</g>
<g transform="{{ $unload ? 'translate(366 0) scale(-1 1)' : '' }}"><path class="sa-nudge" d="M176 28l7 7l-7 7M188 28l7 7l-7 7" fill="none" stroke="#4F46E5" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></g>
