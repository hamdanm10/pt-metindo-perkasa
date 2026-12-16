@props(['label', 'active', 'written' => [], 'errored' => [], 'required' => true])

{{-- One tab per landing language, saying which are written. The component switches them with selectLocale. --}}
<nav aria-label="{{ $label }}">
    <ul class="flex flex-wrap gap-2">
        @foreach (config('locales.landing') as $code)
            <li>
                <button type="button" wire:click="selectLocale('{{ $code }}')" @if ($active === $code) aria-current="true" @endif
                        class="flex min-h-14 flex-col items-start justify-center rounded-lg border-2 px-4 {{ $active === $code ? 'border-ink bg-ink text-white' : (in_array($code, $errored, true) ? 'border-brand-600' : 'border-ink/20 hover:border-ink') }}">
                    <span class="font-bold">{{ config("locales.locales.{$code}.name") }}</span>
                    <span class="text-xs font-semibold opacity-80">
                        @if (in_array($code, $errored, true))
                            ! {{ __('forms.has_error') }}
                        @elseif (in_array($code, $written, true))
                            ✓ {{ __('forms.written') }}
                        @elseif ($required && $code === config('locales.default'))
                            {{ __('forms.required') }}
                        @else
                            {{ __('forms.not_written') }}
                        @endif
                    </span>
                </button>
            </li>
        @endforeach
    </ul>
</nav>
