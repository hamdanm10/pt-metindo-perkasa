<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\LandingMarketplace;
use Livewire\Form;

class LandingMarketplaceForm extends Form
{
    public string $name = '';

    public string $url = 'https://';

    public string $color = '#000000';

    public function setStore(LandingMarketplace $store): void
    {
        $this->name = $store->name;
        $this->url = $store->url;
        $this->color = $store->color;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'url' => ['required', 'string', 'max:2048', 'url:https'],
            'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function validationAttributes(): array
    {
        return [
            'name' => __('landing_lists.marketplaces.fields.name'),
            'url' => __('landing_lists.marketplaces.fields.url'),
            'color' => __('landing_lists.marketplaces.fields.color'),
        ];
    }

    public function normalize(): void
    {
        $this->name = trim($this->name);
        $this->url = trim($this->url);
        $this->color = trim($this->color);
    }
}
