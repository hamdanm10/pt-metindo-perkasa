{{-- The magnifier: a cross-section of the surface, showing what happens to the metal. $lens: plate, oxide, pores or seal. --}}
<g>
    <circle cx="36" cy="44" r="19.5" fill="#FFFFFF"/>
    <g clip-path="url(#{{ $id }}-lens)">
        <rect x="14" y="48" width="44" height="22" fill="#98A2C4"/>
        <path d="M14 52h44M14 58h44M14 64h44" stroke="#FFFFFF" stroke-opacity=".25" stroke-width="1"/>
        @if ($lens === 'plate')
            <rect class="sa-layer" x="14" y="38" width="44" height="10" fill="url(#{{ $id }}-metal)"/>
            @foreach ([22, 31, 40, 49] as $i => $x)
                <circle class="sa-drop-in" style="--i: {{ $i }}" cx="{{ $x }}" cy="30" r="1.7" fill="{{ $p['metal'] }}" stroke="#FFFFFF" stroke-width=".5"/>
            @endforeach
        @elseif ($lens === 'oxide')
            <g class="sa-layer">
                <rect x="14" y="34" width="44" height="14" fill="{{ $p['metal'] }}"/>
                <path d="M19 36V48M25 36V48M31 36V48M37 36V48M43 36V48M49 36V48M55 36V48" stroke="#1B1F3B" stroke-opacity=".5" stroke-width="1.3"/>
            </g>
        @else
            <rect x="14" y="34" width="44" height="14" fill="#E8CFA2"/>
            @foreach ([19, 27.5, 36, 44.5, 53] as $i => $x)
                @if ($lens === 'pores')
                    <rect x="{{ $x - 1.6 }}" y="35" width="3.2" height="13" fill="#6B5F8A" opacity=".55"/>
                    <rect class="sa-pore" style="--i: {{ $i }}" x="{{ $x - 1.6 }}" y="35" width="3.2" height="13" fill="#E8505F"/>
                @else
                    <rect x="{{ $x - 1.6 }}" y="35" width="3.2" height="13" fill="#6B5F8A" opacity=".55"/>
                    <rect class="sa-cap" style="--i: {{ $i }}" x="{{ $x - 2.2 }}" y="34" width="4.4" height="5" rx="1.6" fill="#F4E2BF"/>
                @endif
            @endforeach
        @endif
    </g>
    <circle cx="36" cy="44" r="19.5" fill="none" stroke="#1B1F3B" stroke-width="3"/>
    <path d="M50 58L59 68" stroke="#1B1F3B" stroke-width="4.5" stroke-linecap="round"/>
    <path d="M24 33A15 15 0 0 1 34 29" fill="none" stroke="#FFFFFF" stroke-opacity=".9" stroke-width="2" stroke-linecap="round"/>
</g>
