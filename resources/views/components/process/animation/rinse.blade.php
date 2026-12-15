{{-- Rinse: a shower pipe sprays the part while it dips, and fresh water rolls over the tank. --}}
@include('components.process.animation._tank', ['layer' => 'back'])
@include('components.process.animation._rail')
<g>
    <rect x="62" y="24" width="116" height="7" rx="3.5" fill="#6E78AE"/>
    <rect x="58" y="22" width="9" height="11" rx="3" fill="#4C54A0"/>
    @foreach ([76, 98, 120, 142, 164] as $i => $x)
        <rect x="{{ $x - 2.4 }}" y="31" width="4.8" height="5" rx="1.6" fill="#4C54A0"/>
    @endforeach
</g>
<g class="sa-hang">
    <g transform="translate(120 58)">
        @include('components.process.animation._gear')
        <g class="sa-fade"><path d="{{ $gear }}" fill="#B9A97F" opacity=".8"/><g fill="#7A6A3C" opacity=".55"><circle cx="-8" cy="-6" r="3"/><circle cx="7" cy="6" r="3.6"/></g></g>
        <g clip-path="url(#{{ $id }}-gear)"><rect class="sa-sweep" x="-34" y="-24" width="11" height="48" fill="#FFFFFF" opacity=".75" transform="skewX(-18)"/></g>
        <g class="sa-finish">
            <path class="sa-spark" style="--i: 0" d="M16 -22l1.5 -4l1.5 4l4 1.5l-4 1.5l-1.5 4l-1.5 -4l-4 -1.5Z" fill="#FFC933"/>
            <path class="sa-spark" style="--i: 2" d="M-20 -13l1 -3l1 3l3 1l-3 1l-1 3l-1 -3l-3 -1Z" fill="#FFC933"/>
        </g>
    </g>
</g>
@include('components.process.animation._tank', ['layer' => 'liquid'])
<g>
    @foreach ([76, 98, 120, 142, 164] as $i => $x)
        <path class="sa-flow sa-spray" style="--i: {{ $i }}" d="M{{ $x }} 38V94" fill="none" stroke="{{ $tone === 'ro' ? '#7ED3E8' : '#4FA9E8' }}" stroke-width="2.2" stroke-linecap="round" stroke-opacity=".85"/>
    @endforeach
    @foreach ([76, 98, 142, 164] as $i => $x)
        <ellipse class="sa-ripple" style="--i: {{ $i }}" cx="{{ $x }}" cy="96.8" rx="7" ry="1.6" fill="none" stroke="#FFFFFF" stroke-width="1.2"/>
    @endforeach
</g>
<g class="sa-fx">
    @foreach ([[108, 124], [130, 120], [118, 132], [122, 110]] as $i => [$x, $y])
        <circle class="sa-b" style="--i: {{ $i }}" cx="{{ $x }}" cy="{{ $y }}" r="1.6" fill="#FFFFFF" fill-opacity=".55" stroke="#FFFFFF" stroke-width=".8"/>
    @endforeach
</g>
@include('components.process.animation._tank', ['layer' => 'front'])
