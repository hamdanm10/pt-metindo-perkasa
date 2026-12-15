{{-- A conversion or protective film (trivalent chrome passivation, phosphate, oil): the part comes out wearing a new skin. --}}
@php
    $phosphate = $tone === 'phosphate';
    $oil = $tone === 'oil';
    $film = ['blue' => ['#9CC2FF', '#5B8CFF', '#B7A6FF'], 'yellow' => ['#FFF0A8', '#F2BF3A', '#E39A2E'], 'black' => ['#4A5075', '#272B49', '#14172D']][$tone] ?? null;
@endphp
@include('components.process.animation._tank', ['layer' => 'back'])
@include('components.process.animation._rail')
<g class="sa-hang">
    <g transform="translate(120 58)">
        @include('components.process.animation._gear')
        @if ($film)
            <defs><linearGradient id="{{ $id }}-film" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="{{ $film[0] }}"/><stop offset=".5" stop-color="{{ $film[1] }}"/><stop offset="1" stop-color="{{ $film[2] }}"/></linearGradient></defs>
            <path class="sa-reveal" d="{{ $gear }}" fill="url(#{{ $id }}-film)" opacity=".92"/>
        @elseif ($phosphate)
            <path class="sa-reveal" d="{{ $gear }}" fill="#4D5578"/>
            <g fill="#8C95BC" opacity=".9">
                @foreach ([[-11, -8], [-3, -13], [7, -10], [12, 0], [4, 11], [-10, 8], [-14, 0], [0, -2], [3, 5], [-5, 4], [10, 8], [-8, 13]] as $i => [$x, $y])
                    <g transform="translate({{ $x }} {{ $y }})"><path class="sa-dot" style="--i: {{ $i }}" d="M0 -2.6l2 2.6l-2 2.6l-2 -2.6Z"/></g>
                @endforeach
            </g>
        @else
            <path class="sa-reveal" d="{{ $gear }}" fill="#F7E39B" opacity=".55"/>
        @endif
        <g clip-path="url(#{{ $id }}-gear)"><rect class="sa-sweep" x="-34" y="-24" width="11" height="48" fill="#FFFFFF" opacity="{{ $tone === 'black' || $phosphate ? '.35' : '.8' }}" transform="skewX(-18)"/></g>
        <g class="sa-finish">
            @if ($oil)
                <g transform="translate(23 -22)"><path d="M0 -8L7 -5.5V1C7 5 3.5 7.5 0 9C-3.5 7.5 -7 5 -7 1V-5.5Z" fill="#4F46E5"/><path d="M-3 0L-.8 2.4L3.4 -2" fill="none" stroke="#FFFFFF" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></g>
            @endif
            <path class="sa-spark" style="--i: 0" d="M-20 -13l1 -3l1 3l3 1l-3 1l-1 3l-1 -3l-3 -1Z" fill="#FFC933"/>
            <path class="sa-spark" style="--i: 1" d="M20 8l1 -3l1 3l3 1l-3 1l-1 3l-1 -3l-3 -1Z" fill="#FFFFFF" stroke="#FFC933" stroke-width=".6"/>
        </g>
    </g>
</g>
@include('components.process.animation._tank', ['layer' => 'liquid'])
<g class="sa-fx">
    @foreach ([[106, 126], [116, 134], [128, 124], [136, 130], [112, 112], [124, 110]] as $i => [$x, $y])
        <circle class="sa-b" style="--i: {{ $i }}" cx="{{ $x }}" cy="{{ $y }}" r="{{ 1.3 + ($i % 3) * .6 }}" fill="#FFFFFF" fill-opacity=".5" stroke="#FFFFFF" stroke-width=".8"/>
    @endforeach
    @if ($film || $phosphate)
        @foreach ([[102, 120], [138, 124], [120, 138]] as $i => [$x, $y])
            <g transform="translate({{ $x }} {{ $y }})"><path class="sa-spark" style="--i: {{ $i }}" d="M0 -4l1.2 -2.8l1.2 2.8l2.8 1.2l-2.8 1.2l-1.2 2.8l-1.2 -2.8l-2.8 -1.2Z" fill="#FFFFFF"/></g>
        @endforeach
    @endif
</g>
@include('components.process.animation._tank', ['layer' => 'front'])
