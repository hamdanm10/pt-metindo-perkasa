<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\LandingClient;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;

class LandingClientForm extends Form
{
    /** The largest logo upload, in kilobytes (2 MB). */
    public const MAX_LOGO_KB = 2048;

    public ?LandingClient $client = null;

    public string $name = '';

    public ?TemporaryUploadedFile $logo = null;

    public function setClient(LandingClient $client): void
    {
        $this->client = $client;
        $this->name = $client->name;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'logo' => [$this->client === null ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.self::MAX_LOGO_KB],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function validationAttributes(): array
    {
        return [
            'name' => __('landing_lists.clients.fields.name'),
            'logo' => __('landing_lists.clients.fields.logo'),
        ];
    }

    public function normalize(): void
    {
        $this->name = trim($this->name);
    }
}
