{{-- Coloring and sealing an anodic film: the magnifier shows dye filling the pores, or hot water closing them. --}}
@php($coloring = $tone === 'color')
@include('components.process.animation._tank', ['layer' => 'back'])
@include('components.process.animation._rail')
<g class="sa-hang">
    <g transform="translate(120 58)">
        @include('components.process.animation._gear', ['gearFill' => '#E8CFA2'])
        <path d="{{ $gear }}" fill="#E8CFA2" opacity=".7"/>
        @if ($coloring)
            <path class="sa-reveal sa-dye" d="{{ $gear }}" opacity=".78"/>
        @endif
        <g clip-path="url(#{{ $id }}-gear)"><rect class="sa-sweep" x="-34" y="-24" width="11" height="48" fill="#FFFFFF" opacity=".8" transform="skewX(-18)"/></g>
        <g class="sa-finish">
            <path class="sa-spark" style="--i: 0" d="M16 -22l1.5 -4l1.5 4l4 1.5l-4 1.5l-1.5 4l-1.5 -4l-4 -1.5Z" fill="#FFC933"/>
            <path class="sa-spark" style="--i: 2" d="M-20 -13l1 -3l1 3l3 1l-3 1l-1 3l-1 -3l-3 -1Z" fill="#FFC933"/>
        </g>
    </g>
</g>
@include('components.process.animation._tank', ['layer' => 'liquid'])
@if ($coloring)
    <g clip-path="url(#{{ $id }}-tank)"><rect class="sa-dye" x="44" y="96" width="152" height="58" opacity=".42"/></g>
@endif
<g class="sa-fx">
    @foreach ([[106, 126], [116, 134], [128, 124], [136, 130], [112, 112], [124, 110]] as $i => [$x, $y])
        <circle class="sa-b" style="--i: {{ $i }}" cx="{{ $x }}" cy="{{ $y }}" r="{{ 1.3 + ($i % 3) * .6 }}" fill="#FFFFFF" fill-opacity=".5" stroke="#FFFFFF" stroke-width=".8"/>
    @endforeach
</g>
@unless ($coloring)
    <g fill="none" stroke="#FFFFFF" stroke-width="2.6" stroke-linecap="round" stroke-opacity=".85">
        @foreach ([88, 112, 138, 158] as $i => $x)
            <path class="sa-steam" style="--i: {{ $i }}" d="M{{ $x }} 80c-5 -6 5 -10 0 -17c-5 -7 5 -10 0 -16"/>
        @endforeach
    </g>
@endunless
@include('components.process.animation._lens', ['lens' => $coloring ? 'pores' : 'seal'])
@include('components.process.animation._tank', ['layer' => 'front'])
