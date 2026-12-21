<?php

declare(strict_types=1);

namespace App\Livewire\LandingClients;

use App\Actions\LandingContent\SaveLandingClient;
use App\Livewire\Concerns\ClearsCorrectedErrors;
use App\Livewire\Forms\LandingClientForm;
use App\Models\LandingClient;
use App\Models\LandingText;
use App\Services\Landing\LandingLogoStore;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

class Editor extends Component
{
    use ClearsCorrectedErrors;
    use WithFileUploads;

    #[Locked]
    public string $kind = LandingClient::CLIENT;

    #[Locked]
    public ?LandingClient $client = null;

    public LandingClientForm $form;

    public function mount(string $kind = LandingClient::CLIENT, ?LandingClient $client = null): void
    {
        $this->authorize('update', LandingText::class);
        abort_unless(in_array($kind, LandingClient::KINDS, true), 404);

        $this->kind = $kind;

        if ($client?->exists) {
            abort_unless($client->kind === $kind, 404);

            $this->client = $client;
            $this->form->setClient($client);
        }
    }

    /**
     * A chosen logo is checked as soon as it is picked, so the admin sees a wrong type or size before saving.
     */
    public function updatedForm(mixed $value, string $key): void
    {
        if ($key === 'logo') {
            $this->form->validateOnly('logo');
        }
    }

    public function save(SaveLandingClient $saveLandingClient): void
    {
        $this->authorize('update', LandingText::class);

        $this->form->normalize();
        $this->form->validate();

        $saveLandingClient->execute($this->client, $this->kind, $this->form->name, $this->form->logo);

        session()->flash('status', __($this->client === null ? 'landing_lists.clients.messages.created' : 'landing_lists.clients.messages.updated'));

        $this->redirectRoute('app.landing-'.$this->kind.'s.index');
    }

    public function render(LandingLogoStore $logos): View
    {
        return view('livewire.landing-clients.editor', [
            'currentLogo' => $this->client === null ? null : $logos->url($this->client->logo_path),
            'routes' => 'app.landing-'.$this->kind.'s',
        ])->layout('components.dashboard.layout', ['title' => __($this->client === null ? "landing_lists.clients.kinds.{$this->kind}.create_title" : "landing_lists.clients.kinds.{$this->kind}.edit_title")]);
    }
}
