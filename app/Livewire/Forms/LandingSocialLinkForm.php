<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\LandingSocialLink;
use Illuminate\Validation\Rule;
use Livewire\Form;

class LandingSocialLinkForm extends Form
{
    public string $platform = 'instagram';

    public string $url = 'https://';

    public function setLink(LandingSocialLink $link): void
    {
        $this->platform = $link->platform;
        $this->url = $link->url;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'platform' => ['required', Rule::in(array_keys(LandingSocialLink::PLATFORMS))],
            'url' => ['required', 'string', 'max:2048', 'url:https'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function validationAttributes(): array
    {
        return [
            'platform' => __('landing_lists.social_links.fields.platform'),
            'url' => __('landing_lists.social_links.fields.url'),
        ];
    }

    public function normalize(): void
    {
        $this->url = trim($this->url);
    }
}
