@props(['cx', 'cy', 'r', 'fill', 'phase' => 9])

@php
    // A flat gear, the plated part from the hero scene: ten trapezoid teeth around a body with a real hole in it (even-odd), so whatever is behind shows through. `phase` turns the teeth (degrees); neighbouring gears use 9 and 27 so their teeth mesh when the centres are 82 units apart at r 44.
    $teeth = 10;
    $step = 2 * M_PI / $teeth;
    $inner = $r * 0.8;
    $hole = round($r * 0.3, 1);
    $points = [];

    for ($i = 0; $i < $teeth; $i++) {
        foreach ([[0, $inner], [0.14, $r], [0.36, $r], [0.5, $inner]] as [$offset, $radius]) {
            $angle = ($i + $offset) * $step - M_PI / 2 + deg2rad($phase);
            $points[] = round($cx + $radius * cos($angle), 1).' '.round($cy + $radius * sin($angle), 1);
        }
    }

    $d = 'M'.implode('L', $points).'Z'
        .'M'.($cx + $hole).' '.$cy.'a'.$hole.' '.$hole.' 0 1 0 '.(-2 * $hole).' 0a'.$hole.' '.$hole.' 0 1 0 '.(2 * $hole).' 0Z';
@endphp

<g>
    <path d="{{ $d }}" fill="{{ $fill }}" fill-rule="evenodd" stroke="{{ $fill }}" stroke-width="2" stroke-linejoin="round"/>
</g>
