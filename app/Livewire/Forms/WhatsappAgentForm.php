<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\WhatsappAgent;
use Illuminate\Validation\Rule;
use Livewire\Form;

class WhatsappAgentForm extends Form
{
    public ?WhatsappAgent $agent = null;

    public string $name = '';

    public string $number = '';

    /**
     * The text of the contact's page, per landing language. English is the fallback for the others.
     *
     * @var array<string, string>
     */
    public array $descriptions = [];

    public function setAgent(WhatsappAgent $agent): void
    {
        $this->agent = $agent;
        $this->name = $agent->name;
        $this->number = '+'.$agent->number;
        $this->fillDescriptions($agent->descriptions ?? []);
    }

    /**
     * @param  array<string, string>  $saved
     */
    public function fillDescriptions(array $saved = []): void
    {
        $this->descriptions = [];

        foreach (config()->array('locales.landing') as $locale) {
            $this->descriptions[$locale] = $saved[$locale] ?? '';
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            // Digits only after normalizing: the country code first (no leading zero), 8 to 15 digits in all.
            'number' => ['required', 'regex:/^[1-9]\d{7,14}$/', Rule::unique('whatsapp_agents', 'number')->ignore($this->agent?->id)],
            'descriptions.*' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function validationAttributes(): array
    {
        return [
            'name' => __('whatsapp_manager.fields.name'),
            'number' => __('whatsapp_manager.fields.number'),
            'descriptions.*' => __('whatsapp_manager.fields.description'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'number.regex' => __('whatsapp_manager.messages.bad_number'),
        ];
    }

    /**
     * Trims the name and keeps only the digits of the number, so "+62 812-0000-0001" is stored as 628120000001.
     */
    public function normalize(): void
    {
        $this->name = trim($this->name);
        $this->number = preg_replace('/\D+/', '', $this->number) ?? '';
        $this->descriptions = array_map(trim(...), array_intersect_key($this->descriptions, array_flip(config()->array('locales.landing'))));
    }
}
