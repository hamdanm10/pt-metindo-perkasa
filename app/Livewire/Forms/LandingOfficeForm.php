<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\LandingOffice;
use Illuminate\Validation\Rule;
use Livewire\Form;

class LandingOfficeForm extends Form
{
    /** The time zones of Indonesia (WIB, WITA, WIT), which the map's local clock uses. */
    public const TIMEZONES = ['Asia/Jakarta', 'Asia/Makassar', 'Asia/Jayapura'];

    public string $city = '';

    public string $name = '';

    public string $latitude = '';

    public string $longitude = '';

    public string $timezone = 'Asia/Jakarta';

    /**
     * The line under the name, per landing language. English is the fallback for the others.
     *
     * @var array<string, string>
     */
    public array $descriptions = [];

    public function setOffice(LandingOffice $office): void
    {
        $this->city = $office->city;
        $this->name = $office->name;
        $this->latitude = (string) $office->latitude;
        $this->longitude = (string) $office->longitude;
        $this->timezone = $office->timezone;
        $this->fillDescriptions($office->descriptions ?? []);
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
            'city' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:150'],
            // Inside the drawing of the map of Indonesia, so the pin never falls off it.
            'latitude' => ['required', 'numeric', 'between:-11.5,6.5'],
            'longitude' => ['required', 'numeric', 'between:94.5,141.5'],
            'timezone' => ['required', Rule::in(self::TIMEZONES)],
            'descriptions.*' => ['nullable', 'string', 'max:200'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function validationAttributes(): array
    {
        return [
            'city' => __('landing_lists.offices.fields.city'),
            'name' => __('landing_lists.offices.fields.name'),
            'latitude' => __('landing_lists.offices.fields.latitude'),
            'longitude' => __('landing_lists.offices.fields.longitude'),
            'timezone' => __('landing_lists.offices.fields.timezone'),
            'descriptions.*' => __('landing_lists.offices.fields.description'),
        ];
    }

    public function normalize(): void
    {
        $this->city = trim($this->city);
        $this->name = trim($this->name);
        $this->latitude = str_replace(',', '.', trim($this->latitude));
        $this->longitude = str_replace(',', '.', trim($this->longitude));
        $this->descriptions = array_map(trim(...), array_intersect_key($this->descriptions, array_flip(config()->array('locales.landing'))));
    }
}
