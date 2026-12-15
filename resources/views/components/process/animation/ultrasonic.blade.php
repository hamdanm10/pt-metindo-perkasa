{{-- Ultrasonic rinse: the transducer under the tank sends sound waves up, and tiny cavitation bubbles scrub the part. --}}
@include('components.process.animation._tank', ['layer' => 'back'])
@include('components.process.animation._rail')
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
<g class="sa-fx">
    @foreach ([0, 1, 2] as $i)
        <path class="sa-wavefront" style="--i: {{ $i }}" d="M82 140Q120 {{ 112 - $i * 0 }} 158 140" fill="none" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-opacity=".8"/>
    @endforeach
    @foreach ([[104, 112], [136, 116], [112, 128], [128, 130], [120, 106], [100, 128], [140, 126], [124, 118]] as $i => [$x, $y])
        <circle class="sa-cavity" style="--i: {{ $i }}" cx="{{ $x }}" cy="{{ $y }}" r="2.4" fill="none" stroke="#FFFFFF" stroke-width="1.2"/>
    @endforeach
</g>
<g>
    <rect x="76" y="142" width="88" height="7" rx="3" fill="#4C54A0"/>
    @foreach ([88, 104, 120, 136, 152] as $x)
        <rect x="{{ $x - 5 }}" y="143.5" width="10" height="4" rx="1.6" fill="#8E92C9"/>
    @endforeach
</g>
<g><rect x="205" y="120" width="34" height="38" rx="5" fill="#3A4080"/><rect x="205" y="120" width="34" height="8" rx="4" fill="#4C54A0"/><path class="sa-sound" d="M210 142h24M212 148h20M215 136h14" stroke="#8CB4FF" stroke-width="2.2" stroke-linecap="round"/><circle class="sa-led" cx="212" cy="124" r="1.9" fill="#5BFFA0"/></g>
<path d="M196 150H205" stroke="#1B1F3B" stroke-width="2" stroke-linecap="round"/>
@include('components.process.animation._tank', ['layer' => 'front'])
