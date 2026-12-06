<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\HistoryType;
use Livewire\Form;

class HistoryTypeForm extends Form
{
    public string $nameEn = '';

    public string $nameId = '';

    public function setType(HistoryType $type): void
    {
        $this->nameEn = $type->names['en'] ?? '';
        $this->nameId = $type->names['id'] ?? '';
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nameEn' => ['required', 'string', 'max:100'],
            'nameId' => ['nullable', 'string', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function validationAttributes(): array
    {
        return [
            'nameEn' => __('history_types.fields.name_en'),
            'nameId' => __('history_types.fields.name_id'),
        ];
    }

    public function normalize(): void
    {
        $this->nameEn = trim($this->nameEn);
        $this->nameId = trim($this->nameId);
    }
}
