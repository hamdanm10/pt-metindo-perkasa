@props(['kind', 'fluid' => false, 'onBrand' => false])

@php
    $uid = 'art-'.$kind.'-'.substr(md5(uniqid('', true)), 0, 6);
    $gold = 'var(--color-plating-gold)';

    // A wave across [$from, $to] with the baseline at $y, closed down to the bottom of the drawing. The period is 290 / 3, so sliding the group by 290 units lands on the same picture and the loop has no seam.
    $wave = function (float $from, float $to, float $y, float $amplitude, float $shift = 0): string {
        $period = 290 / 3;
        $d = 'M'.($from + $shift).' '.$y.'Q'.round($from + $shift + $period / 4, 2).' '.round($y - 2 * $amplitude, 2).' '.round($from + $shift + $period / 2, 2).' '.$y;

        for ($x = $from + $shift + $period / 2; $x < $to; $x += $period / 2) {
            $d .= 'T'.round($x + $period / 2, 2).' '.$y;
        }

        return $d.'V100H'.($from + $shift).'Z';
    };
@endphp

{{-- Decorative electroplating graphics for the About headline, sized in em so they follow the headline, with no box behind them: a plating bath with a part dipping into it, a plated layer growing, and plated gears that mesh. Colours are those of the hero scene. They are still pictures at rest; on hover (about.js) the chart flips, the bath waves slide, and the gears turn against each other. --}}
<svg data-about-art {{ $attributes->class($fluid ? ['block h-auto w-full'] : ['hidden h-[0.705em] w-[3.69em] shrink-0 md:block']) }} viewBox="0 0 481 92" fill="none" aria-hidden="true" focusable="false">
    @if ($kind === 'bar')
        <defs><clipPath id="{{ $uid }}"><rect width="481" height="92" rx="46"/></clipPath></defs>
        <g clip-path="url(#{{ $uid }})">
            {{-- The back wave, the part on its hanger, then a front wave that is slightly see-through so the part looks dipped into the bath. --}}
            <g data-art-bar>
                <path d="{{ $wave(-300, 520, 40, 7) }}" fill="{{ $onBrand ? 'var(--color-ink)' : 'var(--color-accent-blue)' }}"/>
            </g>
            <rect x="328" y="-4" width="5" height="40" fill="{{ $onBrand ? 'var(--color-lavender)' : 'var(--color-ink)' }}"/>
            <x-landing.plating-gear :cx="330" :cy="46" :r="26" :fill="$gold" />
            <g data-art-bar>
                <path d="{{ $wave(-300, 520, 62, 6, 20) }}" fill="{{ $onBrand ? 'var(--color-lavender)' : 'var(--color-accent-indigo)' }}" fill-opacity="0.88"/>
            </g>
            @foreach ([[70, 74, 4], [140, 80, 3], [214, 70, 5], [420, 76, 4], [118, 62, 2.5]] as [$x, $y, $r])
                <circle cx="{{ $x }}" cy="{{ $y }}" r="{{ $r }}" fill="#fff" fill-opacity="0.55"/>
            @endforeach
        </g>
    @elseif ($kind === 'chart')
        {{-- A plated layer building up. The hover flips the area, so it is one path. --}}
        <defs><clipPath id="{{ $uid }}"><rect width="481" height="92" rx="46"/></clipPath></defs>
        <g clip-path="url(#{{ $uid }})">
            <rect width="481" height="92" fill="{{ $onBrand ? 'var(--color-brand-700)' : 'var(--color-accent-blue)' }}" fill-opacity="{{ $onBrand ? 1 : 0.16 }}"/>
            @foreach ([[70, 26], [130, 44], [200, 18], [270, 34], [350, 14], [420, 26]] as [$x, $y])
                <circle cx="{{ $x }}" cy="{{ $y }}" r="4" fill="{{ $onBrand ? '#fff' : 'var(--color-accent-blue)' }}" fill-opacity="0.45"/>
            @endforeach
            <path data-art-chart d="M0 92V80C110 80 150 52 240 52S380 14 481 10V92Z" fill="{{ $gold }}"/>
        </g>
    @else
        {{-- Plated gears in a row, teeth meshing (82 units apart). On hover the row shifts and neighbours turn in opposite directions. --}}
        <g data-art-hex>
            @foreach ([-72, 10, 92, 174, 256, 338, 420, 502] as $i => $cx)
                <x-landing.plating-gear :cx="$cx" :cy="46" :r="44" :phase="$i % 2 === 0 ? 9 : 27" :fill="$onBrand ? ['var(--color-plating-gold)', 'var(--color-lavender)', 'var(--color-ink)'][$i % 3] : ['var(--color-plating-gold)', 'var(--color-accent-indigo)', 'var(--color-brand-600)'][$i % 3]" />
            @endforeach
        </g>
    @endif
</svg>
