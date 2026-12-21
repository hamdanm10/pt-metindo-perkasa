@extends('landing.layouts.app')

@section('title', $agent['name'].' | '.__('landing.nav.contact'))

@section('content')
    @php
        $email = $contact['email'] ?? null;
    @endphp

    {{-- Opening: the contact's name as the headline, and the quickest way to reach them. --}}
    <section class="bg-ink text-white" style="--focus-ring: #ffffff">
        <div class="container-site pb-[clamp(3rem,6.67vw,8rem)] pt-[clamp(2.5rem,6vw,7.5rem)]">
            <a href="{{ route('landing.contact') }}" data-anim="hero-item" class="uline inline-flex items-center gap-2 text-[clamp(0.8rem,0.9vw,1.1rem)] font-extrabold uppercase tracking-wide text-brand-300"><span aria-hidden="true" class="rtl:-scale-x-100">←</span>{{ __('pages.contact.all') }}</a>
            <h1 data-anim="hero-title" class="mt-5 max-w-[12em] text-balance text-[clamp(2.34rem,6.12vw,7.65rem)] font-black uppercase leading-[0.92] tracking-tight">{{ $agent['name'] }}</h1>
            <div class="mt-[3vw] grid items-end gap-8 max-lg:mt-8 lg:grid-cols-[1fr_auto]">
                <p data-anim="hero-item" class="max-w-[34em] text-[clamp(1.05rem,1.5vw,1.9rem)] leading-[1.4] text-white/85">{{ $texts->text('pages.contact.intro') }}</p>
                <div data-anim="hero-item" class="flex flex-wrap gap-4">
                    <x-landing.button :href="'https://wa.me/'.$agent['number'].'?text='.rawurlencode(__('chat.whatsapp.message'))" target="_blank" rel="noopener noreferrer">{{ __('pages.contact.whatsapp') }}</x-landing.button>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-lavender text-ink">
        <div class="container-site section-y">
            <div class="grid items-start gap-[2.5vw] max-lg:gap-10 lg:grid-cols-[5fr_7fr]">
                <div class="grid gap-[1.2vw] max-lg:gap-4">
                    {{-- The contact: who it is, the number, and the ways to reach them. --}}
                    <div data-contact-view class="relative overflow-hidden rounded-lg bg-ink p-[clamp(1.4rem,2.2vw,2.75rem)] text-white" style="--focus-ring: #ffffff">
                        <span class="pointer-events-none absolute inset-x-0 top-0 h-1.5 bg-brand-600" aria-hidden="true"></span>
                        <span class="pointer-events-none absolute -end-16 -top-16 size-56 rounded-full bg-brand-600/30 blur-3xl" aria-hidden="true"></span>
                        <p class="relative text-[clamp(0.8rem,0.85vw,1.05rem)] font-extrabold uppercase tracking-wide text-white/60">{{ __('pages.contact.phone') }}</p>
                        <h2 class="relative mt-2 text-[clamp(1.6rem,2.4vw,3rem)] font-black uppercase leading-[0.95] tracking-tight">{{ $agent['name'] }}</h2>
                        @if ($agent['description'])
                            <p data-contact-description class="relative mt-[clamp(1.4rem,2vw,2.5rem)] max-w-[32em] text-[clamp(0.95rem,1.1vw,1.4rem)] leading-snug text-white/85" dir="auto">{{ $agent['description'] }}</p>
                        @endif
                        <div class="relative mt-[clamp(1.25rem,2vw,2.5rem)] flex flex-wrap items-center gap-x-4 gap-y-2">
                            <a href="tel:+{{ $agent['number'] }}" class="text-[clamp(1.25rem,1.9vw,2.4rem)] font-black leading-tight tracking-tight hover:text-brand-300" dir="ltr">{{ $agent['display'] }}</a>
                            <button type="button" data-copy-link="{{ $agent['display'] }}" data-copied="{{ __('pages.contact.copied') }}" class="inline-flex min-h-9 items-center rounded-full border border-white/30 px-3 text-xs font-bold transition-colors hover:bg-white hover:text-ink"><span data-copy-label>{{ __('pages.contact.copy') }}</span></button>
                        </div>
                        <div class="relative mt-[clamp(1.25rem,2vw,2.5rem)] flex flex-wrap gap-3">
                            <x-landing.button :href="'https://wa.me/'.$agent['number'].'?text='.rawurlencode(__('chat.whatsapp.message'))" target="_blank" rel="noopener noreferrer">{{ __('pages.contact.whatsapp') }}</x-landing.button>
                            <x-landing.button :href="'tel:+'.$agent['number']" variant="outline" :arrow="false">{{ __('pages.contact.call') }}</x-landing.button>
                        </div>
                    </div>

                    @include('landing.pages.contact._tiles')
                </div>

                {{-- The message: written for the visitor in WhatsApp or the email app. Nothing is kept on this site. --}}
                <div data-contact-card class="rounded-lg bg-white p-[clamp(1.25rem,2.6vw,3.25rem)] shadow-[0_30px_80px_-40px_rgba(27,31,59,0.45)]">
                    <h2 class="text-[clamp(1.5rem,2.6vw,3.25rem)] font-black uppercase leading-[0.98] tracking-tight">{{ $texts->text('pages.contact.form.title') }}</h2>
                    <p class="mt-[0.8vw] max-w-[34em] text-[clamp(0.9rem,1.05vw,1.3rem)] leading-snug text-ink/70 max-lg:mt-3">{{ $texts->text('pages.contact.form.intro') }}</p>

                    <form data-contact-form novalidate class="mt-[2vw] space-y-[1.6vw] max-lg:mt-6 max-lg:space-y-6"
                          data-greeting="{{ __('pages.contact.compose.greeting') }}" data-name-label="{{ __('pages.contact.compose.name') }}" data-email-label="{{ __('pages.contact.compose.email') }}" data-subject="{{ __('pages.contact.compose.subject') }}"
                          data-mail="{{ $email }}" data-required="{{ __('pages.contact.form.required') }}" data-invalid="{{ __('pages.contact.form.invalid_email') }}">
                        @foreach ([['name', 'text', 'name', 'name'], ['email', 'email', 'email', 'email']] as [$field, $type, $key, $auto])
                            <div class="field">
                                <label for="contact-{{ $field }}" class="field__label">{{ $texts->text("pages.contact.form.{$key}") }}<span class="text-brand-600" aria-hidden="true"> *</span></label>
                                <div class="field__control"><input id="contact-{{ $field }}" name="{{ $field }}" type="{{ $type }}" autocomplete="{{ $auto }}" required aria-describedby="contact-{{ $field }}-error" class="field__input" @if ($field === 'email') dir="ltr" @endif></div>
                                <p id="contact-{{ $field }}-error" data-error class="field__error" role="alert"></p>
                            </div>
                        @endforeach
                        <div class="field">
                            <label for="contact-message" class="field__label">{{ __('pages.contact.form.message') }}<span class="text-brand-600" aria-hidden="true"> *</span></label>
                            <div class="field__control"><textarea id="contact-message" name="message" rows="5" required aria-describedby="contact-message-error" class="field__input resize-none"></textarea></div>
                            <p id="contact-message-error" data-error class="field__error" role="alert"></p>
                        </div>

                        <div class="flex flex-wrap items-center gap-4 pt-2">
                            <x-landing.button :href="'https://wa.me/'.$agent['number']" target="_blank" rel="noopener noreferrer" data-send="whatsapp" data-wa="{{ $agent['number'] }}">{{ __('pages.contact.form.whatsapp') }}</x-landing.button>
                            @if ($email)
                                <x-landing.button :href="'mailto:'.$email" variant="dark" data-send="mail">{{ __('pages.contact.form.mail') }}</x-landing.button>
                            @endif
                        </div>
                        <p data-form-status role="status" class="min-h-6 text-sm font-semibold text-brand-700"></p>
                        <p data-done hidden>{{ __('pages.contact.form.done') }}</p>
                    </form>
                </div>
            </div>
        </div>
    </section>

    @include('landing.pages.contact._map')
@endsection
