<?php

declare(strict_types=1);

namespace App\Livewire\Concerns;

use Illuminate\Validation\ValidationException;

/**
 * A long form split into numbered sections. Every section stays in the page, so nothing typed is lost;
 * only the current one shows. Moving on checks the fields of the section being left, and a refused save
 * opens the first section that has a mistake.
 */
trait HasFormSections
{
    use ClearsCorrectedErrors;

    public int $section = 1;

    abstract protected function sectionCount(): int;

    /** The section that holds a field, given its error key (for example `form.name`). */
    abstract protected function sectionOf(string $key): int;

    /** Checks the whole form and throws when something is wrong. */
    abstract protected function checkForm(): void;

    /** Runs when a section with a mistake is opened, so a component can unfold the field itself. */
    protected function revealError(string $key): void {}

    public function goToSection(int $section): void
    {
        $this->section = max(1, min($section, $this->sectionCount()));
        $this->dispatch('form-section-changed');
    }

    public function previousSection(): void
    {
        $this->goToSection($this->section - 1);
    }

    public function nextSection(): void
    {
        try {
            $this->checkForm();
        } catch (ValidationException $exception) {
            $here = array_filter($exception->errors(), fn (string $key): bool => $this->sectionOf($key) === $this->section, ARRAY_FILTER_USE_KEY);

            if ($here !== []) {
                $this->revealError((string) array_key_first($here));

                throw ValidationException::withMessages($here);
            }
        }

        $this->resetErrorBag();
        $this->goToSection($this->section + 1);
    }

    /** Saving: checks everything, and opens the first mistake when something is refused. */
    protected function checkBeforeSaving(): void
    {
        try {
            $this->checkForm();
        } catch (ValidationException $exception) {
            $this->openFirstError($exception);

            throw $exception;
        }
    }

    /**
     * @return list<int> the sections that hold a mistake
     */
    protected function erroredSections(): array
    {
        return array_values(array_unique(array_map(fn (string $key): int => $this->sectionOf($key), $this->getErrorBag()->keys())));
    }

    /** Opens the place of the first mistake, by section order. */
    protected function openFirstError(ValidationException $exception): void
    {
        $keys = array_keys($exception->errors());
        usort($keys, fn (string $a, string $b): int => $this->sectionOf($a) <=> $this->sectionOf($b));

        if ($keys !== []) {
            $this->goToSection($this->sectionOf($keys[0]));
            $this->revealError($keys[0]);
        }
    }

    public function goToError(string $key): void
    {
        $this->goToSection($this->sectionOf($key));
        $this->revealError($key);
    }
}
