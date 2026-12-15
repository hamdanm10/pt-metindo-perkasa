{{-- Spin dryer: the basket spins, the water leaves through the holes and flies off in a spray. --}}
@php
    $spray = [];
    foreach (range(0, 11) as $i) {
        $a = deg2rad($i * 30 + 12);
        $spray[] = [round(120 + 45 * sin($a), 1), round(86 - 45 * cos($a), 1), round(20 * sin($a), 1), round(-20 * cos($a), 1)];
    }
@endphp
<ellipse cx="120" cy="157" rx="78" ry="5" fill="#1B1F3B" opacity=".14"/>
<rect x="74" y="124" width="92" height="30" rx="8" fill="#4C54A0"/>
<rect x="74" y="124" width="92" height="9" rx="4.5" fill="#6E78AE"/>
<circle class="sa-led" cx="90" cy="143" r="2.8" fill="#5BFFA0"/><rect x="100" y="140" width="44" height="6" rx="3" fill="#1B1F3B" opacity=".5"/><circle cx="154" cy="143" r="3.6" fill="#D6283A"/>
<circle cx="120" cy="86" r="48" fill="#6E78AE"/>
<circle cx="120" cy="86" r="42" fill="#E3E5F5"/>
<circle cx="120" cy="86" r="42" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-opacity=".7"/>
<g class="sa-spin" style="--t: 1.1s">
    <g stroke="#C5C9EA" stroke-width="2.4" stroke-linecap="round"><path d="M120 50V122M84 86H156M94.6 60.6L145.4 111.4M145.4 60.6L94.6 111.4" opacity=".6"/></g>
    @foreach ([0, 120, 240] as $a)
        <g transform="rotate({{ $a }} 120 86) translate(120 60) scale(.78)">
            <g transform="rotate({{ -$a }})">@include('components.process.animation._gear', ['ring' => false])</g>
        </g>
    @endforeach
    <circle cx="120" cy="86" r="8" fill="#6E78AE"/><circle cx="120" cy="86" r="3.2" fill="#E3E5F5"/>
    @foreach (range(0, 17) as $i)
        <circle cx="{{ round(120 + 36 * sin(deg2rad($i * 20)), 1) }}" cy="{{ round(86 - 36 * cos(deg2rad($i * 20)), 1) }}" r="1.6" fill="#8E92C9"/>
    @endforeach
</g>
<g fill="none" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round"><path class="sa-whirl" d="M84 70A38 38 0 0 1 106 52" opacity=".9"/><path class="sa-whirl" style="--i: 1" d="M156 102A38 38 0 0 1 134 120" opacity=".9"/></g>
<g>
    @foreach ($spray as $i => [$x, $y, $tx, $ty])
        <path class="sa-spray-drop" style="--i: {{ $i }}; --tx: {{ $tx }}px; --ty: {{ $ty }}px" d="M{{ $x }} {{ $y - 3 }}c-2 3 -2 5 0 5.4c2 -.4 2 -2.4 0 -5.4Z" fill="#6CBBF2" stroke="#FFFFFF" stroke-width=".6"/>
    @endforeach
</g>
<path d="M76 38Q120 22 164 38" fill="none" stroke="#4C54A0" stroke-width="5" stroke-linecap="round"/><rect x="110" y="28" width="20" height="9" rx="4" fill="#1B1F3B"/>
