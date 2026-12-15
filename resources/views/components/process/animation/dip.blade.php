{{-- A dip: soak clean, activation, etching, neutralization, catalyst and acid pickling. The part goes down, the bath does its work, the part comes out changed. --}}
@php
    $bubbles = [[104, 128], [113, 120], [127, 126], [136, 116], [119, 132], [123, 109], [107, 111], [133, 134], [116, 104], [130, 106]];
    $dirty = ['soak' => '#8C7A5C', 'pickle' => '#A9693C', 'etching' => '#7B7F99'][$tone] ?? null;
@endphp
@include('components.process.animation._tank', ['layer' => 'back'])
@include('components.process.animation._rail')
<g class="sa-hang">
    <g transform="translate(120 58)">
        @include('components.process.animation._gear')
        @if ($dirty)
            <g class="sa-fade">
                <path d="{{ $gear }}" fill="{{ $dirty }}" opacity=".88"/>
                <g fill="#FFFFFF" opacity=".16"><circle cx="-8" cy="-6" r="4"/><circle cx="7" cy="5" r="5"/><circle cx="-4" cy="10" r="3"/></g>
                @if ($tone === 'soak')
                    <g fill="#4A3A1F" opacity=".75"><circle cx="-9" cy="-8" r="3.4"/><circle cx="8" cy="-3" r="2.6"/><circle cx="1" cy="9" r="3.8"/><circle cx="-12" cy="6" r="2.2"/></g>
                @endif
            </g>
        @endif
        @if ($tone === 'etching')
            <g class="sa-reveal" fill="#4B5073" opacity=".7"><circle cx="-10" cy="-6" r="1.3"/><circle cx="-4" cy="-12" r="1.1"/><circle cx="6" cy="-9" r="1.4"/><circle cx="11" cy="1" r="1.1"/><circle cx="2" cy="9" r="1.4"/><circle cx="-9" cy="8" r="1.2"/><circle cx="-14" cy="0" r="1"/></g>
        @endif
        @if ($tone === 'catalyst')
            <g fill="#D9A441" stroke="#FFF4D0" stroke-width=".6">
                @foreach ([[-11, -7], [-4, -13], [7, -10], [12, 0], [4, 11], [-10, 8], [-13, 1], [0, -3], [3, 5], [-5, 3]] as $i => [$x, $y])
                    <circle class="sa-dot" style="--i: {{ $i }}" cx="{{ $x }}" cy="{{ $y }}" r="1.9"/>
                @endforeach
            </g>
        @endif
        @if ($tone === 'activation')
            <circle class="sa-glow" r="21.5" fill="none" stroke="#FFC933" stroke-width="2.4"/>
        @endif
        <g clip-path="url(#{{ $id }}-gear)"><rect class="sa-sweep" x="-34" y="-24" width="11" height="48" fill="#FFFFFF" opacity=".75" transform="skewX(-18)"/></g>
        <g class="sa-finish">
            <path class="sa-spark" style="--i: 0" d="M16 -22l1.5 -4l1.5 4l4 1.5l-4 1.5l-1.5 4l-1.5 -4l-4 -1.5Z" fill="#FFC933"/>
            <path class="sa-spark" style="--i: 2" d="M-20 -13l1 -3l1 3l3 1l-3 1l-1 3l-1 -3l-3 -1Z" fill="#FFC933"/>
            <path class="sa-spark" style="--i: 1" d="M20 8l1 -3l1 3l3 1l-3 1l-1 3l-1 -3l-3 -1Z" fill="#FFFFFF" stroke="#FFC933" stroke-width=".6"/>
        </g>
    </g>
</g>
@include('components.process.animation._tank', ['layer' => 'liquid'])
@if ($tone === 'neutral')
    <g clip-path="url(#{{ $id }}-tank)"><rect class="sa-turn" x="44" y="96" width="152" height="58" fill="#F5A3B8" opacity=".4"/></g>
@endif
<g class="sa-fx">
    @foreach ($bubbles as $i => [$x, $y])
        <circle class="sa-b" style="--i: {{ $i }}" cx="{{ $x }}" cy="{{ $y }}" r="{{ 1.6 + ($i % 3) * .7 }}" fill="#FFFFFF" fill-opacity=".55" stroke="#FFFFFF" stroke-width=".9"/>
    @endforeach
    @if ($tone === 'soak')
        @foreach ([[110, 118], [128, 124], [121, 112], [136, 120]] as $i => [$x, $y])
            <circle class="sa-oil" style="--i: {{ $i }}" cx="{{ $x }}" cy="{{ $y }}" r="2.6" fill="#B98A2E" opacity=".85"/>
        @endforeach
        <g class="sa-film"><ellipse cx="96" cy="96.8" rx="13" ry="1.8" fill="#B98A2E" opacity=".55"/><ellipse cx="146" cy="96.8" rx="16" ry="1.8" fill="#B98A2E" opacity=".5"/></g>
    @elseif ($tone === 'pickle')
        @foreach ([[110, 112], [126, 108], [134, 118], [116, 120]] as $i => [$x, $y])
            <path class="sa-flake" style="--i: {{ $i }}" d="M{{ $x }} {{ $y }}l3 -1.5l1.8 2.4l-2.6 2.2Z" fill="#9A5A30"/>
        @endforeach
    @elseif ($tone === 'activation')
        @foreach ([[104, 118], [136, 124], [120, 138], [112, 108], [130, 110]] as $i => [$x, $y])
            <g transform="translate({{ $x }} {{ $y }})"><path class="sa-spark" style="--i: {{ $i }}" d="M0 -4l1.2 -2.8l1.2 2.8l2.8 1.2l-2.8 1.2l-1.2 2.8l-1.2 -2.8l-2.8 -1.2Z" fill="#FFC933"/></g>
        @endforeach
    @elseif ($tone === 'etching')
        <g fill="none" stroke="#FFFFFF" stroke-opacity=".7" stroke-width="1.1" stroke-linecap="round"><path class="sa-flow" d="M100 124q6 -6 12 0"/><path class="sa-flow" d="M130 128q6 -6 12 0"/><path class="sa-flow" d="M112 140q6 -6 12 0"/></g>
    @endif
</g>
@if ($tone === 'neutral')
    <g class="sa-meter"><circle cx="222" cy="40" r="13" fill="#FFFFFF" stroke="#8E92C9" stroke-width="2"/><circle class="sa-turn-dot" cx="222" cy="40" r="8" fill="#F5A3B8"/><text x="222" y="43" text-anchor="middle" font-size="8" font-weight="800" fill="#1B1F3B" font-family="sans-serif">pH</text></g>
@endif
@include('components.process.animation._tank', ['layer' => 'front'])
