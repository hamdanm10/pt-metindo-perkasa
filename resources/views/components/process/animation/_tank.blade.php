@if ($layer === 'back')
    <ellipse cx="120" cy="157" rx="92" ry="5" fill="#1B1F3B" opacity=".14"/>
    <rect x="40" y="84" width="160" height="72" rx="8" fill="#FFFFFF" opacity=".5"/>
@elseif ($layer === 'liquid')
    <g clip-path="url(#{{ $id }}-tank)">
        <rect x="44" y="96" width="152" height="58" fill="url(#{{ $id }}-liq)"/>
        <g class="sa-wave"><path d="M40 96q10-3.6 20 0t20 0t20 0t20 0t20 0t20 0t20 0t20 0t20 0t20 0V104H40Z" fill="{{ $p['liq'] }}" opacity=".5"/></g>
        <path d="M44 96.4H196" stroke="#FFFFFF" stroke-opacity=".75" stroke-width="1.4"/>
    </g>
@else
    <path d="M50 90L76 90L50 148Z" fill="#FFFFFF" opacity=".17"/>
    <path d="M86 90L94 90L66 154L58 154Z" fill="#FFFFFF" opacity=".11"/>
    <rect x="37" y="82" width="166" height="7" rx="3.5" fill="#4C54A0"/>
    <rect x="37" y="84" width="7" height="74" rx="3" fill="#6E78AE"/>
    <rect x="196" y="84" width="7" height="74" rx="3" fill="#6E78AE"/>
    <rect x="37" y="150" width="166" height="8" rx="4" fill="#4C54A0"/>
    @if ($p['chip'] !== '')
        <g><rect x="{{ 120 - 3.6 * mb_strlen($p["chip"]) - 7 }}" y="136" width="{{ 7.2 * mb_strlen($p["chip"]) + 14 }}" height="13" rx="6.5" fill="#1B1F3B" opacity=".86"/><text x="120" y="145.4" text-anchor="middle" font-size="7.4" font-weight="800" fill="#FFFFFF" font-family="sans-serif" letter-spacing=".4">{{ $p['chip'] }}</text></g>
    @endif
@endif
