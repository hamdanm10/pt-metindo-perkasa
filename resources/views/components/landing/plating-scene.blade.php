@php
    $uid = 'scene-'.substr(md5(uniqid('', true)), 0, 6);
    $c = fn (string $token): string => "var(--color-{$token})";
    $ink = $c('ink');
    $gold = $c('plating-gold');

    // A wave from $from for $width units with the baseline at $y, closed down to the bottom. The period is 60, and the css slides the group by 60, so the loop has no seam.
    $wave = function (float $from, float $width, float $y): string {
        $d = 'M'.$from.' '.$y.'Q'.($from + 15).' '.($y - 10).' '.($from + 30).' '.$y;

        for ($x = $from + 30; $x < $from + $width; $x += 30) {
            $d .= 'T'.($x + 30).' '.$y;
        }

        return $d.'V230H'.$from.'Z';
    };

    $star = fn (float $x, float $y, float $r): string => "M{$x} ".($y - $r)."Q{$x} {$y} ".($x + $r)." {$y}Q{$x} {$y} {$x} ".($y + $r)."Q{$x} {$y} ".($x - $r)." {$y}Q{$x} {$y} {$x} ".($y - $r).'Z';

    // wash, rinse and plating tank: left edge, liquid colour, opacity
    $tanks = [[12, 'accent-blue', 0.55], [207, 'accent-blue', 1], [402, 'accent-indigo', 1]];
@endphp

{{-- Decorative electroplating scene for the video section, in the language of the hero scene and with no box around it: a hoist rail with a carriage lowering a gold part into a bath, wash, rinse and plating tanks with rolling liquid and rising bubbles, copper anodes, and gold sparkles. Free-standing on the page; the css moves it (transform and opacity only) and stops with reduced motion. Hidden from assistive technology. --}}
<svg {{ $attributes->class(['plating-scene block']) }} viewBox="0 0 560 230" fill="none" aria-hidden="true" focusable="false" data-plating-scene>
    <defs>
        @foreach ($tanks as $i => [$x])
            <clipPath id="{{ $uid }}-{{ $i }}"><path d="M{{ $x + 3 }} 100V186Q{{ $x + 3 }} 211 {{ $x + 31 }} 211H{{ $x + 115 }}Q{{ $x + 143 }} 211 {{ $x + 143 }} 186V100Z"/></clipPath>
        @endforeach
    </defs>

    <rect x="4" y="10" width="552" height="12" rx="6" fill="{{ $ink }}"/>

    {{-- The part on its rod. The rod starts above the drawing so it still meets the carriage when it is lowered. --}}
    <g class="plating-dip">
        <rect x="278" y="-40" width="4" height="132" rx="2" fill="{{ $ink }}"/>
        <x-landing.plating-gear :cx="280" :cy="94" :r="26" :fill="$gold" />
    </g>

    {{-- The carriage on the rail. --}}
    <rect x="246" y="2" width="68" height="30" rx="15" fill="{{ $c('brand-600') }}"/>
    <circle cx="264" cy="16" r="6" fill="#fff"/>
    <circle cx="296" cy="16" r="6" fill="#fff"/>

    @foreach ($tanks as $i => [$x, $liquid, $opacity])
        <g clip-path="url(#{{ $uid }}-{{ $i }})">
            <g class="plating-wave" style="animation-delay: -{{ $i * 1.3 }}s">
                <path d="{{ $wave($x - 60, 270, 134) }}" fill="{{ $c($liquid) }}" fill-opacity="{{ $opacity }}"/>
            </g>
        </g>
        <path d="M{{ $x }} 118V186Q{{ $x }} 214 {{ $x + 28 }} 214H{{ $x + 118 }}Q{{ $x + 146 }} 214 {{ $x + 146 }} 186V118" stroke="{{ $ink }}" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
    @endforeach

    {{-- Copper anodes in the plating tank. --}}
    <rect x="420" y="94" width="10" height="64" rx="5" fill="{{ $c('plating-copper') }}"/>
    <rect x="520" y="94" width="10" height="64" rx="5" fill="{{ $c('plating-copper') }}"/>

    @foreach ([[56, 196, 4, 0], [92, 190, 3, 1.1], [32, 186, 2.5, 2], [248, 198, 3.5, 0.6], [316, 194, 4.5, 1.7], [446, 198, 4, 0.3], [474, 192, 3, 1.4], [500, 200, 5, 2.2]] as [$x, $y, $r, $delay])
        <circle class="plating-bubble" cx="{{ $x }}" cy="{{ $y }}" r="{{ $r }}" fill="#fff" fill-opacity="0.8" style="animation-delay: -{{ $delay }}s"/>
    @endforeach

    @foreach ([[120, 74, 11, 0], [440, 58, 13, 1.1], [352, 92, 8, 0.6], [52, 66, 8, 1.8]] as [$x, $y, $r, $delay])
        <path class="plating-spark" d="{{ $star($x, $y, $r) }}" fill="{{ $gold }}" style="animation-delay: -{{ $delay }}s"/>
    @endforeach
</svg>
