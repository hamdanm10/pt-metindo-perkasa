<div>
    <x-dashboard.page-header :title="$history->title" :description="__('histories.occurred_on', ['date' => $history->occurred_at->isoFormat('LL')])" />

    <x-dashboard.flash />

    <x-dashboard.card class="max-w-3xl">
        <dl class="grid gap-4 sm:grid-cols-2">
            <div>
                <dt class="field-label">{{ __('histories.fields.type') }}</dt>
                <dd class="mt-1"><x-dashboard.badge>{{ $history->type->label() }}</x-dashboard.badge></dd>
            </div>
            @if ($staffArea)
                <div>
                    <dt class="field-label">{{ __('histories.kinds.'.$kind.'.owner') }}</dt>
                    <dd class="mt-1 font-semibold">{{ $history->customer->name }}</dd>
                </div>
            @endif
            @if ($history->product)
                <div>
                    <dt class="field-label">{{ __('histories.fields.product') }}</dt>
                    <dd class="mt-1">{{ $history->product->name }}</dd>
                </div>
            @endif
            @if ($history->service)
                <div>
                    <dt class="field-label">{{ __('histories.fields.service') }}</dt>
                    <dd class="mt-1">{{ $history->service->name }}</dd>
                </div>
            @endif
        </dl>

        @if ($history->description)
            <div class="mt-6">
                <h3 class="field-label">{{ __('histories.fields.description') }}</h3>
                <p class="mt-1 whitespace-pre-line">{{ $history->description }}</p>
            </div>
        @endif

        @if ($history->questions->isNotEmpty())
            <div class="mt-8 border-t border-ink/10 pt-6">
                <h3 class="field-label">{{ __('histories.fields.questions') }}</h3>
                <dl class="mt-3 space-y-5">
                    @foreach ($history->questions as $row)
                        <div wire:key="question-{{ $row->id }}" class="rounded-lg bg-lavender p-4">
                            <dt class="font-bold whitespace-pre-line">{{ $row->question }}</dt>
                            <dd class="mt-2 whitespace-pre-line">{{ $row->answer }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        @endif

        <div class="mt-8 border-t border-ink/10 pt-6">
            <h3 class="field-label">{{ __('histories.fields.files') }}</h3>
            @if ($history->files->isEmpty())
                <p class="mt-2 text-muted">{{ __('histories.no_files') }}</p>
            @else
                <ul class="mt-3 divide-y divide-ink/10 rounded-lg border border-ink/10">
                    @foreach ($history->files as $file)
                        <li wire:key="file-{{ $file->id }}" class="flex items-center justify-between gap-4 p-3">
                            <span class="min-w-0">
                                <span class="block truncate font-semibold" title="{{ $file->name }}">{{ $file->name }}</span>
                                <span class="text-xs text-muted">{{ \Illuminate\Support\Number::fileSize($file->size) }}</span>
                            </span>
                            <a href="{{ route($area.'.history-files.show', $file) }}" class="row-action shrink-0">{{ __('histories.download') }}<span class="sr-only"> {{ $file->name }}</span></a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        @if ($staffArea)
            <p class="mt-8 text-sm text-muted">{{ __('histories.added_by', ['name' => $history->creator?->name ?? __('histories.unknown_author')]) }}</p>
        @endif

        <div class="mt-8 flex flex-wrap gap-3">
            <x-dashboard.button variant="secondary" :href="route($routes.'.index')">{{ __('histories.back') }}</x-dashboard.button>
            @if ($canUpdate)
                <x-dashboard.button :href="route($routes.'.edit', $history)">{{ __('histories.edit') }}</x-dashboard.button>
            @endif
        </div>
    </x-dashboard.card>
</div>
