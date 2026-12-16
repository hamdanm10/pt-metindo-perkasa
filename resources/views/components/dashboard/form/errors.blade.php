@props(['linked' => true])

{{-- All mistakes in one place. In a stepped form each one is a button that opens the field it belongs to. --}}
@if ($errors->any())
    <div {{ $attributes->class('rounded-lg border-2 border-brand-600 bg-brand-50 p-5') }} role="alert" data-form-errors>
        <p class="text-lg font-bold text-brand-800">{{ $linked ? __('forms.errors_title') : __('forms.errors_title_plain') }}</p>
        <ul class="mt-2 space-y-1">
            @foreach ($errors->getMessages() as $key => $messages)
                <li>
                    @if ($linked)
                        <button type="button" wire:click="goToError('{{ $key }}')" class="min-h-9 text-start font-semibold text-ink underline underline-offset-4 hover:text-brand-700">{{ $messages[0] }}</button>
                    @else
                        <span class="font-semibold">{{ $messages[0] }}</span>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
@endif
