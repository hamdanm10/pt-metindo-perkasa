{{-- The part that rides the line: a small gear, drawn around its own centre. --}}
<path d="{{ $gear }}" fill="url(#{{ $id }}-steel)"/>
<circle r="13.4" fill="none" stroke="#FFFFFF" stroke-opacity=".55" stroke-width="1.3"/>
<circle r="5.2" fill="#E4E5F8" stroke="#7B84B3" stroke-width="1.3"/>
<g fill="#E4E5F8" stroke="#7B84B3" stroke-width=".9"><circle cx="0" cy="-9.4" r="2.2"/><circle cx="8.1" cy="4.7" r="2.2"/><circle cx="-8.1" cy="4.7" r="2.2"/></g>
<path d="M-13 -9A15.8 15.8 0 0 1 -3 -15" fill="none" stroke="#FFFFFF" stroke-opacity=".8" stroke-width="1.6" stroke-linecap="round"/>
@if ($ring ?? true)
    <circle cx="0" cy="-24.6" r="3.4" fill="none" stroke="#1B1F3B" stroke-width="1.6"/>
@endif
