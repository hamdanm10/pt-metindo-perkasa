<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\LandingClient;
use App\Models\LandingTestimonial;
use Illuminate\Validation\Rule;
use Livewire\Form;

class LandingTestimonialForm extends Form
{
    public string $kind = LandingClient::CLIENT;

    public string $name = '';

    /**
     * The quote per landing language. English is the fallback for the others.
     *
     * @var array<string, string>
     */
    public array $quotes = [];

    /** @var array<string, string> */
    public array $roles = [];

    public function setTestimonial(LandingTestimonial $testimonial): void
    {
        $this->kind = $testimonial->kind;
        $this->name = $testimonial->name;
        $this->fillTexts($testimonial->quotes, $testimonial->roles ?? []);
    }

    /**
     * @param  array<string, string>  $quotes
     * @param  array<string, string>  $roles
     */
    public function fillTexts(array $quotes = [], array $roles = []): void
    {
        $this->quotes = [];
        $this->roles = [];

        foreach (config()->array('locales.landing') as $locale) {
            $this->quotes[$locale] = $quotes[$locale] ?? '';
            $this->roles[$locale] = $roles[$locale] ?? '';
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'kind' => ['required', Rule::in(LandingClient::KINDS)],
            'name' => ['required', 'string', 'max:100'],
            'quotes.'.config()->string('locales.default') => ['required', 'string', 'max:500'],
            'quotes.*' => ['nullable', 'string', 'max:500'],
            'roles.*' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function validationAttributes(): array
    {
        return [
            'kind' => __('landing_lists.testimonials.fields.kind'),
            'name' => __('landing_lists.testimonials.fields.name'),
            'quotes.*' => __('landing_lists.testimonials.fields.quote'),
            'roles.*' => __('landing_lists.testimonials.fields.role'),
            'quotes.'.config()->string('locales.default') => __('landing_lists.testimonials.fields.quote'),
        ];
    }

    public function normalize(): void
    {
        $locales = array_flip(config()->array('locales.landing'));

        $this->name = trim($this->name);
        $this->quotes = array_map(trim(...), array_intersect_key($this->quotes, $locales));
        $this->roles = array_map(trim(...), array_intersect_key($this->roles, $locales));
    }
}
