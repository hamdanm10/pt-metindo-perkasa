{{-- Drying: a fan blows warm air across the part, the water beads shrink away and the vapour drifts up. --}}
<rect x="0" y="8" width="240" height="6" fill="#4C54A0"/><rect x="0" y="12" width="240" height="2" fill="#3A4080" opacity=".6"/>
<rect x="144" y="4" width="32" height="15" rx="4.5" fill="#1B1F3B"/><circle cx="152" cy="6.5" r="2.6" fill="#8E92C9"/><circle cx="168" cy="6.5" r="2.6" fill="#8E92C9"/><rect x="156" y="11" width="8" height="3" rx="1.5" fill="#D6283A"/>
<ellipse cx="120" cy="157" rx="96" ry="5" fill="#1B1F3B" opacity=".14"/>
<g>
    <rect x="16" y="64" width="54" height="86" rx="10" fill="#4C54A0"/>
    <rect x="16" y="64" width="54" height="12" rx="6" fill="#6E78AE"/>
    <circle cx="43" cy="104" r="22" fill="#2E3470"/>
    <g class="sa-spin" style="--t: .5s">
        @foreach ([0, 72, 144, 216, 288] as $a)
            <ellipse cx="43" cy="92" rx="5" ry="11" fill="#8E92C9" transform="rotate({{ $a }} 43 104)"/>
        @endforeach
        <circle cx="43" cy="104" r="22" fill="none" stroke="#6E78AE" stroke-width="2"/>
    </g>
    <circle cx="43" cy="104" r="5" fill="#E3E5F5"/>
    <circle class="sa-led" cx="28" cy="70" r="2.2" fill="#5BFFA0"/>
    <rect x="26" y="138" width="34" height="6" rx="3" fill="#1B1F3B" opacity=".5"/>
    <rect x="24" y="150" width="8" height="6" fill="#3A4080"/><rect x="54" y="150" width="8" height="6" fill="#3A4080"/>
</g>
<g fill="none" stroke-linecap="round">
    @foreach ([78, 92, 106, 120] as $i => $y)
        <path class="sa-flow sa-air" style="--i: {{ $i }}" d="M76 {{ $y }}H{{ 150 + ($i % 2) * 24 }}" stroke="#FFFFFF" stroke-width="2.4" stroke-opacity=".95"/>
    @endforeach
</g>
<g class="sa-sway">
    <rect x="159.2" y="18" width="1.6" height="26" fill="#1B1F3B"/>
    <g transform="translate(160 70)">
        @include('components.process.animation._gear')
        <g class="sa-fade"><path d="{{ $gear }}" fill="#8FC8EE" opacity=".6"/></g>
        <g fill="#7CC4F2" stroke="#FFFFFF" stroke-width=".6">
            @foreach ([[-10, -7], [6, -9], [11, 3], [-4, 10], [-13, 3]] as $i => [$x, $y])
                <circle class="sa-bead" style="--i: {{ $i }}" cx="{{ $x }}" cy="{{ $y }}" r="2.4"/>
            @endforeach
        </g>
        <g clip-path="url(#{{ $id }}-gear)"><rect class="sa-sweep sa-sweep-loop" x="-34" y="-24" width="11" height="48" fill="#FFFFFF" opacity=".75" transform="skewX(-18)"/></g>
    </g>
</g>
<g fill="none" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-opacity=".9">
    @foreach ([140, 160, 180] as $i => $x)
        <path class="sa-steam" style="--i: {{ $i }}" d="M{{ $x }} 56c-5 -6 5 -10 0 -17c-5 -7 5 -10 0 -16"/>
    @endforeach
</g>
<g>
    <rect x="196" y="52" width="10" height="62" rx="5" fill="#FFFFFF" stroke="#8E92C9" stroke-width="2"/>
    <circle cx="201" cy="114" r="9" fill="#D6283A"/>
    <rect class="sa-mercury" x="199" y="56" width="4" height="56" rx="2" fill="#D6283A"/>
    <path d="M208 64h5M208 76h5M208 88h5M208 100h5" stroke="#8E92C9" stroke-width="1.4" stroke-linecap="round"/>
    <g><rect x="186" y="126" width="46" height="13" rx="6.5" fill="#1B1F3B" opacity=".86"/><text x="209" y="135.4" text-anchor="middle" font-size="7.4" font-weight="800" fill="#FFFFFF" font-family="sans-serif" letter-spacing=".4">HOT AIR</text></g>
</g>
