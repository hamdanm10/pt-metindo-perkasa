{{-- Electroplating and anodizing: current between the plates and the part moves metal ions onto the part, and the magnifier shows the layer growing. --}}
@php
    $anodize = $tone === 'anodize';
    $hard = $tone === 'hardchrome';
    $left = [[68, 102], [70, 116], [67, 130], [71, 108], [69, 138]];
    $right = [[172, 106], [170, 120], [173, 134], [169, 112], [171, 142]];
@endphp
@include('components.process.animation._tank', ['layer' => 'back'])
@include('components.process.animation._electrodes', ['plate' => $anodize ? '#5E668F' : '#9AA3C4'])
@include('components.process.animation._rail')
<g class="sa-hang">
    <g transform="translate(120 58)">
        @include('components.process.animation._gear')
        <path class="sa-grow" d="{{ $gear }}" fill="url(#{{ $id }}-metal)" stroke="{{ $p['metal'] }}" stroke-linejoin="round" style="--w: {{ $hard ? 5.4 : 3.2 }}px"/>
        <g clip-path="url(#{{ $id }}-gear)"><rect class="sa-sweep" x="-34" y="-24" width="11" height="48" fill="#FFFFFF" opacity=".85" transform="skewX(-18)"/></g>
        <g class="sa-finish">
            <path class="sa-spark" style="--i: 0" d="M16 -22l1.5 -4l1.5 4l4 1.5l-4 1.5l-1.5 4l-1.5 -4l-4 -1.5Z" fill="#FFC933"/>
            <path class="sa-spark" style="--i: 2" d="M-20 -13l1 -3l1 3l3 1l-3 1l-1 3l-1 -3l-3 -1Z" fill="#FFC933"/>
            <path class="sa-spark" style="--i: 1" d="M20 8l1 -3l1 3l3 1l-3 1l-1 3l-1 -3l-3 -1Z" fill="#FFFFFF" stroke="#FFC933" stroke-width=".6"/>
        </g>
    </g>
</g>
@include('components.process.animation._tank', ['layer' => 'liquid'])
<g class="sa-fx">
    @foreach ($left as $i => [$x, $y])
        <circle class="sa-ion" style="--i: {{ $i }}; --dx: {{ 30 + ($i % 3) * 4 }}px" cx="{{ $x }}" cy="{{ $y }}" r="2.2" fill="{{ $p['metal'] }}" stroke="#FFFFFF" stroke-width=".7"/>
    @endforeach
    @foreach ($right as $i => [$x, $y])
        <circle class="sa-ion" style="--i: {{ $i + 2 }}; --dx: -{{ 30 + ($i % 3) * 4 }}px" cx="{{ $x }}" cy="{{ $y }}" r="2.2" fill="{{ $p['metal'] }}" stroke="#FFFFFF" stroke-width=".7"/>
    @endforeach
    @foreach ([[108, 130], [132, 126], [120, 138], [114, 112], [128, 114]] as $i => [$x, $y])
        <circle class="sa-b" style="--i: {{ $i }}" cx="{{ $x }}" cy="{{ $y }}" r="{{ $hard ? 2.2 : 1.5 }}" fill="#FFFFFF" fill-opacity=".5" stroke="#FFFFFF" stroke-width=".8"/>
    @endforeach
    <path class="sa-flow" d="M66 120H174" fill="none" stroke="#FFC933" stroke-opacity=".55" stroke-width="1.4" stroke-linecap="round"/>
</g>
@include('components.process.animation._lens', ['lens' => $anodize ? 'oxide' : 'plate'])
@if ($hard)
    <g><circle cx="26" cy="104" r="12" fill="#FFFFFF" stroke="#8E92C9" stroke-width="2"/><path class="sa-hand" d="M26 104V96" stroke="#1B1F3B" stroke-width="2" stroke-linecap="round"/><circle cx="26" cy="104" r="1.6" fill="#D6283A"/><text x="26" y="124" text-anchor="middle" font-size="7" font-weight="800" fill="#4C54A0" font-family="sans-serif">1-5 h</text></g>
@endif
@include('components.process.animation._tank', ['layer' => 'front'])
