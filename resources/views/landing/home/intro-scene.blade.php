{{-- The plating line behind the way in, drawn on a 1440 x 600 stage that may spill past both sides. The colours are in landing.css. --}}
<svg viewBox="0 0 1440 600" class="absolute inset-0 size-full overflow-visible" aria-hidden="true" focusable="false">
    <defs>
        <linearGradient id="intro-metal" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" class="intro-stop-light" />
            <stop offset=".45" class="intro-stop-mid" />
            <stop offset=".6" class="intro-stop-light" />
            <stop offset="1" class="intro-stop-dark" />
        </linearGradient>
        <radialGradient id="intro-glow">
            <stop offset="0" class="intro-stop-light" stop-opacity=".16" />
            <stop offset="1" class="intro-stop-light" stop-opacity="0" />
        </radialGradient>
    </defs>

    <ellipse cx="720" cy="240" rx="460" ry="250" fill="url(#intro-glow)" />

    {{-- The overhead rail and the two trolleys of the hoist. --}}
    <path class="intro-rail" d="M-900 30H2340" />
    <path class="intro-line" d="M-900 46H2340" />
    @foreach ([655, 840] as $x)
        <g transform="translate({{ $x }} 30)"><rect class="intro-solid" x="-22" y="-12" width="44" height="30" rx="6" /><circle class="intro-wheel" cx="-11" cy="-10" r="7" /><circle class="intro-wheel" cx="11" cy="-10" r="7" /></g>
    @endforeach

    {{-- Work waiting and drying on the rail: a gear, a flange, a hex nut and a pipe elbow. --}}
    @foreach ([[-160, 150, 'nut'], [130, 190, 'gear'], [325, 130, 'elbow'], [1115, 150, 'flange'], [1310, 215, 'nut'], [1600, 160, 'gear']] as $i => [$x, $y, $part])
        <g transform="translate({{ $x }} 40)">
            <g class="intro-sway" style="animation-delay: -{{ $i * 1.3 }}s">
                <path class="intro-line" d="M0 0V{{ $y - 36 }}" />
                <g transform="translate(0 {{ $y }})">
                    @if ($part === 'gear')
                        <circle r="44" class="intro-teeth" /><circle r="40" fill="url(#intro-metal)" /><circle r="17" class="intro-hole" />
                    @elseif ($part === 'flange')
                        <circle r="48" fill="url(#intro-metal)" /><circle r="25" class="intro-bore" /><circle r="14" class="intro-hole" />
                        @foreach ([[0, -37], [32, -18], [32, 18], [0, 37], [-32, 18], [-32, -18]] as [$cx, $cy])<circle cx="{{ $cx }}" cy="{{ $cy }}" r="5" class="intro-hole" />@endforeach
                    @elseif ($part === 'nut')
                        <path d="M0 -46L40 -23V23L0 46L-40 23V-23Z" fill="url(#intro-metal)" /><circle r="21" class="intro-hole" />
                    @else
                        <path d="M-6 -40C-6 6 16 26 56 26" fill="none" stroke="url(#intro-metal)" stroke-width="30" /><path class="intro-collar" d="M-24 -40H12M58 8V44" />
                    @endif
                </g>
            </g>
        </g>
    @endforeach

    <path class="intro-line" d="M-900 572H2340" />

    {{-- Rinse tanks on both sides. --}}
    @foreach ([-380, -140, 55, 250, 1035, 1230, 1425, 1665] as $i => $x)
        <g transform="translate({{ $x }} 0)">
            <rect class="intro-tank" x="0" y="408" width="160" height="164" rx="8" />
            <rect class="intro-rinse intro-rinse--{{ $i % 3 }}" x="8" y="432" width="144" height="132" rx="4" />
            <path class="intro-surface-line" d="M8 432H152" />
            <path class="intro-rim" d="M-5 408H165" />
        </g>
    @endforeach

    {{-- The plating bath: anodes hung from the bus bars at both ends, the liquid and its bubbles. --}}
    <rect class="intro-tank" x="456" y="380" width="528" height="192" rx="10" />
    <rect class="intro-bath" x="466" y="402" width="508" height="162" rx="5" />
    @foreach ([492, 904] as $x)
        <path class="intro-line" d="M{{ $x + 10 }} 372V420M{{ $x + 34 }} 372V420" />
        <rect class="intro-anode" x="{{ $x }}" y="418" width="44" height="112" rx="3" />
        <path class="intro-bus" d="M{{ $x - 8 }} 372H{{ $x + 52 }}" />
    @endforeach
    <g class="intro-bubbles">
        @foreach ([552, 588, 640, 676, 758, 800, 846, 884] as $i => $x)
            <circle cx="{{ $x }}" cy="548" r="{{ 2 + $i % 3 }}" style="animation-delay: -{{ ($i * 7 % 11) / 3 }}s" />
        @endforeach
    </g>
    <path class="intro-surface-line" d="M466 402H974" />
    @foreach ([0, 1, 2] as $ring)
        <ellipse data-intro-ripple class="intro-ripple" cx="720" cy="402" rx="190" ry="7" />
    @endforeach
    <path class="intro-rim" d="M446 380H994" />

    {{-- The ammeter of the rectifier, on the front of the bath. --}}
    <g transform="translate(720 520)">
        <rect class="intro-solid" x="-58" y="-44" width="116" height="74" rx="10" />
        <path class="intro-line" d="M-38 8A40 40 0 0 1 38 8" />
        <path class="intro-accent" d="M22 -23A40 40 0 0 1 38 8" />
        <path data-intro-needle class="intro-needle" d="M0 12L-30 -10" />
        <circle class="intro-wheel" cy="12" r="6" />
    </g>
</svg>
