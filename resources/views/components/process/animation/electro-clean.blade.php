{{-- Electro clean: current drives a stream of fine bubbles off the part and lifts the soil. --}}
@include('components.process.animation._tank', ['layer' => 'back'])
@include('components.process.animation._electrodes', ['plate' => '#A2AACB'])
@include('components.process.animation._rail')
<g class="sa-hang">
    <g transform="translate(120 58)">
        @include('components.process.animation._gear')
        <g class="sa-fade"><path d="{{ $gear }}" fill="#8C7A5C" opacity=".88"/><g fill="#4A3A1F" opacity=".7"><circle cx="-9" cy="-8" r="3.2"/><circle cx="8" cy="-3" r="2.6"/><circle cx="1" cy="9" r="3.6"/></g></g>
        <g clip-path="url(#{{ $id }}-gear)"><rect class="sa-sweep" x="-34" y="-24" width="11" height="48" fill="#FFFFFF" opacity=".75" transform="skewX(-18)"/></g>
        <g class="sa-finish">
            <path class="sa-spark" style="--i: 0" d="M16 -22l1.5 -4l1.5 4l4 1.5l-4 1.5l-1.5 4l-1.5 -4l-4 -1.5Z" fill="#FFC933"/>
            <path class="sa-spark" style="--i: 2" d="M-20 -13l1 -3l1 3l3 1l-3 1l-1 3l-1 -3l-3 -1Z" fill="#FFC933"/>
        </g>
    </g>
</g>
@include('components.process.animation._tank', ['layer' => 'liquid'])
<g class="sa-fx">
    @foreach ([[102, 132], [108, 124], [114, 134], [126, 130], [132, 122], [138, 134], [120, 140], [118, 114], [128, 110], [110, 108], [136, 112], [104, 118]] as $i => [$x, $y])
        <circle class="sa-b" style="--i: {{ $i }}" cx="{{ $x }}" cy="{{ $y }}" r="{{ 1.1 + ($i % 3) * .6 }}" fill="#FFFFFF" fill-opacity=".6" stroke="#FFFFFF" stroke-width=".8"/>
    @endforeach
    <path class="sa-flow" d="M66 114H174M66 130H174" fill="none" stroke="#FFC933" stroke-opacity=".6" stroke-width="1.4" stroke-linecap="round"/>
    <g transform="translate(98 122)"><path class="sa-spark" style="--i: 0" d="M0 -4l1.2 -2.8l1.2 2.8l2.8 1.2l-2.8 1.2l-1.2 2.8l-1.2 -2.8l-2.8 -1.2Z" fill="#FFC933"/></g>
    <g transform="translate(142 118)"><path class="sa-spark" style="--i: 1" d="M0 -4l1.2 -2.8l1.2 2.8l2.8 1.2l-2.8 1.2l-1.2 2.8l-1.2 -2.8l-2.8 -1.2Z" fill="#FFC933"/></g>
</g>
@include('components.process.animation._tank', ['layer' => 'front'])
