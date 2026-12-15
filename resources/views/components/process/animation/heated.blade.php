{{-- A heated bath (hot rinse, electroless nickel): the heating coil glows, steam rises, and the thermometer climbs. --}}
@php($electroless = $tone === 'electroless')
@include('components.process.animation._tank', ['layer' => 'back'])
@include('components.process.animation._rail')
<g class="sa-hang">
    <g transform="translate(120 58)">
        @include('components.process.animation._gear')
        @if ($electroless)
            <path class="sa-grow" d="{{ $gear }}" fill="url(#{{ $id }}-metal)" stroke="{{ $p['metal'] }}" stroke-linejoin="round" style="--w: 3px"/>
        @else
            <g class="sa-fade"><path d="{{ $gear }}" fill="#B9A97F" opacity=".8"/><g fill="#7A6A3C" opacity=".55"><circle cx="-8" cy="-6" r="3"/><circle cx="7" cy="6" r="3.6"/></g></g>
        @endif
        <g clip-path="url(#{{ $id }}-gear)"><rect class="sa-sweep" x="-34" y="-24" width="11" height="48" fill="#FFFFFF" opacity=".8" transform="skewX(-18)"/></g>
        <g class="sa-finish">
            <path class="sa-spark" style="--i: 0" d="M16 -22l1.5 -4l1.5 4l4 1.5l-4 1.5l-1.5 4l-1.5 -4l-4 -1.5Z" fill="#FFC933"/>
            <path class="sa-spark" style="--i: 2" d="M-20 -13l1 -3l1 3l3 1l-3 1l-1 3l-1 -3l-3 -1Z" fill="#FFC933"/>
        </g>
    </g>
</g>
@include('components.process.animation._tank', ['layer' => 'liquid'])
<g class="sa-coil" fill="none" stroke="#E8505F" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M56 143h8l4 -6l6 12l6 -12l6 12l6 -12l4 6h8"/><path d="M142 143h8l4 -6l6 12l6 -12l6 12l6 -12l4 6h8"/></g>
<g class="sa-fx">
    @foreach ([[104, 124], [116, 130], [128, 122], [136, 128], [110, 112], [124, 108]] as $i => [$x, $y])
        <circle class="sa-b" style="--i: {{ $i }}" cx="{{ $x }}" cy="{{ $y }}" r="{{ 1.3 + ($i % 3) * .6 }}" fill="#FFFFFF" fill-opacity=".5" stroke="#FFFFFF" stroke-width=".8"/>
    @endforeach
    @if ($electroless)
        @foreach ([[98, 118], [142, 122], [104, 134], [136, 136], [120, 140]] as $i => [$x, $y])
            <circle class="sa-ion" style="--i: {{ $i }}; --dx: {{ $x < 120 ? 18 : -18 }}px" cx="{{ $x }}" cy="{{ $y }}" r="2" fill="{{ $p['metal'] }}" stroke="#FFFFFF" stroke-width=".6"/>
        @endforeach
    @endif
</g>
<g fill="none" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-opacity=".85">
    @foreach ([88, 112, 138, 158] as $i => $x)
        <path class="sa-steam" style="--i: {{ $i }}" d="M{{ $x }} 80c-5 -6 5 -10 0 -17c-5 -7 5 -10 0 -16"/>
    @endforeach
</g>
<g>
    <rect x="206" y="62" width="10" height="62" rx="5" fill="#FFFFFF" stroke="#8E92C9" stroke-width="2"/>
    <circle cx="211" cy="124" r="9" fill="#D6283A"/>
    <rect class="sa-mercury" x="209" y="66" width="4" height="56" rx="2" fill="#D6283A"/>
    <path d="M218 74h5M218 86h5M218 98h5M218 110h5" stroke="#8E92C9" stroke-width="1.4" stroke-linecap="round"/>
</g>
@if ($electroless)
    @include('components.process.animation._lens', ['lens' => 'plate'])
@endif
@include('components.process.animation._tank', ['layer' => 'front'])
