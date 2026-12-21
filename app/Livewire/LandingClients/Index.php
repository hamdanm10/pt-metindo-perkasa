<?php

declare(strict_types=1);

namespace App\Livewire\LandingClients;

use App\Livewire\LandingContent\ListIndex;
use App\Models\LandingClient;
use App\Models\LandingText;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;

/**
 * The logos of one kind (clients or partners), taken from the route.
 */
class Index extends ListIndex
{
    #[Locked]
    public string $kind = LandingClient::CLIENT;

    public function mount(string $kind = LandingClient::CLIENT): void
    {
        parent::mount();

        abort_unless(in_array($kind, LandingClient::KINDS, true), 404);

        $this->kind = $kind;
    }

    protected function model(): string
    {
        return LandingClient::class;
    }

    protected function deletedMessage(): string
    {
        return __('landing_lists.clients.messages.deleted');
    }

    public function render(): View
    {
        $this->authorize('update', LandingText::class);

        return view('livewire.landing-clients.index', [
            'clients' => LandingClient::query()->where('kind', $this->kind)->orderBy('position')->orderBy('id')->get(),
            'kind' => $this->kind,
            'routes' => 'app.landing-'.$this->kind.'s',
        ])->layout('components.dashboard.layout', ['title' => __("landing_lists.clients.kinds.{$this->kind}.title")]);
    }
}
