{{-- Drag-out: the part is lifted just above the tank and the bath drips off it back into the tank. --}}
@include('components.process.animation._tank', ['layer' => 'back'])
@include('components.process.animation._rail')
<g class="sa-hang sa-hover">
    <g transform="translate(120 58)">
        @include('components.process.animation._gear')
        <path d="{{ $gear }}" fill="{{ $p['liq'] }}" opacity=".28"/>
        <g clip-path="url(#{{ $id }}-gear)"><rect class="sa-sweep" x="-34" y="-24" width="11" height="48" fill="#FFFFFF" opacity=".7" transform="skewX(-18)"/></g>
        @foreach ([[-12, 16], [0, 20], [11, 16]] as $i => [$x, $y])
            <path class="sa-hang-drop" style="--i: {{ $i }}" d="M{{ $x }} {{ $y }}c-2 3 -2 5 0 5.4c2 -.4 2 -2.4 0 -5.4Z" fill="{{ $p['liq'] }}"/>
        @endforeach
    </g>
</g>
@include('components.process.animation._tank', ['layer' => 'liquid'])
@include('components.process.animation._tank', ['layer' => 'front'])
<g>
    @foreach ([[108, 0], [120, 1], [131, 2], [114, 3], [126, 4]] as [$x, $i])
        <path class="sa-fall" style="--i: {{ $i }}" d="M{{ $x }} 86c-2.2 3.4 -2.2 5.6 0 6c2.2 -.4 2.2 -2.6 0 -6Z" fill="{{ $p['liq'] }}" stroke="#FFFFFF" stroke-width=".7"/>
    @endforeach
    @foreach ([108, 126, 117] as $i => $x)
        <ellipse class="sa-ripple" style="--i: {{ $i }}" cx="{{ $x }}" cy="96.8" rx="7" ry="1.6" fill="none" stroke="#FFFFFF" stroke-width="1.2"/>
    @endforeach
</g>
<g><path class="sa-nudge" d="M176 56l8 -8l8 8M184 48v26" fill="none" stroke="#4F46E5" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></g>
