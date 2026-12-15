@props(['name', 'class' => ''])

@php
    $animation = \App\Enums\StepAnimation::tryFrom((string) $name);
    $scene = $animation?->scene();
    $tone = $animation?->tone() ?? 'plain';

    // liq: the bath, metal: what lands on the part, chip: the label on the tank, dye: the dyes the coloring bath cycles through.
    $palettes = [
        'plain' => ['liq' => '#B7C4F2', 'metal' => '#C9D0E6', 'chip' => ''],
        'load' => ['liq' => '#B7C4F2', 'metal' => '#C9D0E6', 'chip' => ''],
        'unload' => ['liq' => '#B7C4F2', 'metal' => '#C9D0E6', 'chip' => ''],
        'soak' => ['liq' => '#A8E0BF', 'metal' => '#E3E7F5', 'chip' => 'CLEAN'],
        'electro' => ['liq' => '#B4E6C9', 'metal' => '#E3E7F5', 'chip' => 'ELECTRO'],
        'activation' => ['liq' => '#FFE3A3', 'metal' => '#E3E7F5', 'chip' => 'ACID'],
        'etching' => ['liq' => '#CDBFF2', 'metal' => '#E3E7F5', 'chip' => 'ETCH'],
        'neutral' => ['liq' => '#B9E8D6', 'metal' => '#E3E7F5', 'chip' => 'pH 7'],
        'catalyst' => ['liq' => '#F6D79C', 'metal' => '#D9A441', 'chip' => 'Pd'],
        'pickle' => ['liq' => '#F4B6AD', 'metal' => '#E3E7F5', 'chip' => 'HCl'],
        'city' => ['liq' => '#8FD0F7', 'metal' => '#E3E7F5', 'chip' => 'CITY'],
        'ro' => ['liq' => '#B6EAF3', 'metal' => '#E3E7F5', 'chip' => 'RO'],
        'hot' => ['liq' => '#9DD6F5', 'metal' => '#E3E7F5', 'chip' => '80°C'],
        'electroless' => ['liq' => '#B5E3A8', 'metal' => '#CBD3DE', 'chip' => 'Ni'],
        'copper' => ['liq' => '#7FB6E6', 'metal' => '#D9834C', 'chip' => 'Cu'],
        'nickel' => ['liq' => '#9ADBA9', 'metal' => '#CCD4DF', 'chip' => 'Ni'],
        'chrome' => ['liq' => '#F4C873', 'metal' => '#EAF3FF', 'chip' => 'Cr'],
        'hardchrome' => ['liq' => '#F4C873', 'metal' => '#C3D0E2', 'chip' => 'HARD Cr'],
        'zinc' => ['liq' => '#CFE2F6', 'metal' => '#A7B8CC', 'chip' => 'Zn'],
        'tin' => ['liq' => '#E2E4F4', 'metal' => '#EEF0F7', 'chip' => 'Sn'],
        'anodize' => ['liq' => '#D1CCF7', 'metal' => '#E8CFA2', 'chip' => 'H₂SO₄'],
        'color' => ['liq' => '#F4A1A8', 'metal' => '#E8CFA2', 'chip' => 'DYE'],
        'seal' => ['liq' => '#BCE3F6', 'metal' => '#E8CFA2', 'chip' => 'SEAL'],
        'blue' => ['liq' => '#A9C8FF', 'metal' => '#5B8CFF', 'chip' => 'Cr³⁺ BLUE'],
        'yellow' => ['liq' => '#FFE08A', 'metal' => '#F2BF3A', 'chip' => 'Cr³⁺ YELLOW'],
        'black' => ['liq' => '#59607F', 'metal' => '#272B49', 'chip' => 'Cr³⁺ BLACK'],
        'phosphate' => ['liq' => '#9AA3C4', 'metal' => '#4D5578', 'chip' => 'Mn PO₄'],
        'oil' => ['liq' => '#F3CB5E', 'metal' => '#F7E39B', 'chip' => 'PROTECT'],
    ];
    $p = $palettes[$tone] ?? $palettes['plain'];
    $id = 'sa'.substr(md5(uniqid('', true)), 0, 8);
    $gear = 'M-4.4 -15.8 L-3 -19.8 L3 -19.8 L4.4 -15.8 L5.8 -15.4 L9.2 -17.8 L14 -14.2 L12.8 -10.2 L13.7 -9 L17.9 -9 L19.7 -3.3 L16.4 -0.7 L16.4 0.7 L19.7 3.3 L17.9 9 L13.7 9 L12.8 10.2 L14 14.2 L9.2 17.8 L5.8 15.4 L4.4 15.8 L3 19.8 L-3 19.8 L-4.4 15.8 L-5.8 15.4 L-9.2 17.8 L-14 14.2 L-12.8 10.2 L-13.7 9 L-17.9 9 L-19.7 3.3 L-16.4 0.7 L-16.4 -0.7 L-19.7 -3.3 L-17.9 -9 L-13.7 -9 L-12.8 -10.2 L-14 -14.2 L-9.2 -17.8 L-5.8 -15.4Z';
@endphp

@if ($animation !== null)
    {{-- Decorative drawing of one station of the plating line, moved by resources/css/step-animation.css (and still when the visitor prefers reduced motion). --}}
    <svg viewBox="0 0 240 180" xmlns="http://www.w3.org/2000/svg" class="sa sa-{{ $scene }} {{ $class }}" aria-hidden="true" focusable="false" data-step-animation="{{ $animation->value }}" style="--liq: {{ $p['liq'] }}; --metal: {{ $p['metal'] }}">
        <defs>
            <linearGradient id="{{ $id }}-bg" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#F8F7FF"/><stop offset="1" stop-color="#E3E4F8"/></linearGradient>
            <linearGradient id="{{ $id }}-liq" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="{{ $p['liq'] }}" stop-opacity=".3"/><stop offset="1" stop-color="{{ $p['liq'] }}" stop-opacity=".52"/></linearGradient>
            <linearGradient id="{{ $id }}-steel" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#E4E8F6"/><stop offset=".55" stop-color="#B2BAD8"/><stop offset="1" stop-color="#8F99BF"/></linearGradient>
            <linearGradient id="{{ $id }}-metal" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFFFFF"/><stop offset=".35" stop-color="{{ $p['metal'] }}"/><stop offset="1" stop-color="{{ $p['metal'] }}" stop-opacity=".78"/></linearGradient>
            <clipPath id="{{ $id }}-tank"><rect x="44" y="84" width="152" height="70" rx="6"/></clipPath>
            <clipPath id="{{ $id }}-gear"><path d="{{ $gear }}"/></clipPath>
            <clipPath id="{{ $id }}-lens"><circle cx="36" cy="44" r="19.5"/></clipPath>
        </defs>

        @include('components.process.animation._stage')
        @include('components.process.animation.'.$scene)
    </svg>
@endif
