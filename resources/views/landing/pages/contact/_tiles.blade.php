@php
    $tile = 'contact-tile group relative flex min-h-[clamp(6.5rem,8vw,10rem)] flex-col justify-between overflow-hidden rounded-lg border border-ink/15 bg-white p-[clamp(1.1rem,1.6vw,2rem)] transition-colors duration-500 hover:border-ink hover:bg-ink hover:text-white focus-within:border-ink focus-within:bg-ink focus-within:text-white';
    $label = 'text-[clamp(0.8rem,0.85vw,1.05rem)] font-extrabold uppercase text-brand-600 transition-colors duration-500 group-hover:text-brand-300 group-focus-within:text-brand-300';
    $value = 'mt-3 block text-[clamp(1.15rem,1.7vw,2.1rem)] font-black leading-tight tracking-tight';
    $copy = 'absolute end-[clamp(1rem,1.4vw,1.75rem)] top-[clamp(0.9rem,1.2vw,1.5rem)] z-10 inline-flex min-h-9 items-center rounded-full border border-current/30 px-3 text-xs font-bold transition-colors hover:bg-white hover:text-ink';
    $email = $contact['email'] ?? null;
    $address = $contact['address'] ?? null;
    $hours = $contact['hours'] ?? null;
@endphp

{{-- The details every contact shares, as tiles. The ones that can be used turn dark on hover, and the whole tile is the link. --}}
@if ($contact !== [])
    <ul data-contact-tiles class="grid gap-[1.2vw] max-lg:gap-4 {{ $grid ?? 'sm:grid-cols-2 lg:grid-cols-1' }}">
        @if ($email)
            <li class="{{ $tile }}">
                <div>
                    <p class="{{ $label }}">{{ __('pages.contact.email') }}</p>
                    <a href="mailto:{{ $email }}" class="{{ $value }} break-all before:absolute before:inset-0" dir="ltr">{{ $email }}</a>
                </div>
                <button type="button" data-copy-link="{{ $email }}" data-copied="{{ __('pages.contact.copied') }}" class="{{ $copy }}"><span data-copy-label>{{ __('pages.contact.copy') }}</span></button>
            </li>
        @endif
        @if ($address)
            <li class="{{ $tile }}">
                <div>
                    <p class="{{ $label }}">{{ __('pages.contact.address') }}</p>
                    <a href="https://www.google.com/maps/search/?api=1&query={{ rawurlencode($address) }}" target="_blank" rel="noopener noreferrer" class="{{ $value }} before:absolute before:inset-0" dir="auto">{{ $address }}</a>
                </div>
                <span class="inline-flex items-center gap-2 text-xs font-bold"><span class="uline">{{ __('pages.contact.open_map') }}</span><span aria-hidden="true" class="transition-transform duration-500 group-hover:translate-x-1 rtl:-scale-x-100 rtl:group-hover:-translate-x-1">↗</span></span>
            </li>
        @endif
        @if ($hours)
            <li class="{{ $tile }}">
                <div>
                    <p class="{{ $label }}">{{ __('pages.contact.hours') }}</p>
                    <p class="{{ $value }}" dir="auto">{{ $hours }}</p>
                </div>
            </li>
        @endif
    </ul>
@endif
