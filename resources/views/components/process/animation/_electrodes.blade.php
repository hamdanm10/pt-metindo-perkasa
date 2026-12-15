{{-- The two electrode plates, their bus bars, the cables and the rectifier that feeds them. $plate is the colour of the plates. --}}
<path d="M222 122V73H62V78M178 73V78" fill="none" stroke="#D6283A" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M230 122V11H134" fill="none" stroke="#1B1F3B" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
@foreach ([[52, 58], [168, 174]] as [$bus, $plateX])
    <rect x="{{ $bus }}" y="77" width="20" height="5" rx="2.2" fill="#B9793C"/>
    <rect x="{{ $plateX + 2.6 }}" y="81" width="2.4" height="9" fill="#7B84B3"/>
    <rect x="{{ $plateX }}" y="88" width="7" height="58" rx="1.6" fill="{{ $plate ?? '#7E86A6' }}"/>
    <rect x="{{ $plateX + 1 }}" y="90" width="1.6" height="54" rx=".8" fill="#FFFFFF" opacity=".35"/>
@endforeach
<g>
    <rect x="205" y="120" width="34" height="38" rx="5" fill="#3A4080"/>
    <rect x="205" y="120" width="34" height="8" rx="4" fill="#4C54A0"/>
    <circle cx="222" cy="141" r="8.5" fill="#E3E5F5"/>
    <path class="sa-needle" d="M222 141L227 135" stroke="#D6283A" stroke-width="1.8" stroke-linecap="round"/>
    <circle cx="222" cy="141" r="1.6" fill="#1B1F3B"/>
    <circle class="sa-led" cx="212" cy="124" r="1.9" fill="#5BFFA0"/>
    <circle cx="222" cy="124" r="1.9" fill="#D6283A"/><circle cx="230" cy="124" r="1.9" fill="#1B1F3B"/>
</g>
