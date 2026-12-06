<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Enums\Role;
use App\Models\History;
use App\Services\Histories\HistoryFileStore;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\Form;

class HistoryForm extends Form
{
    /** The kind of account this form is for (`customer` or `distributor`); set by the page from its route, not by the user. */
    public string $kind = 'customer';

    public string $customerId = '';

    public string $typeId = '';

    public string $title = '';

    public string $description = '';

    public string $occurredAt = '';

    public string $productId = '';

    public string $serviceId = '';

    /**
     * The question rows. `key` only identifies a row on the page.
     *
     * @var list<array{key: string, question: string, answer: string}>
     */
    public array $questions = [];

    /** @var list<TemporaryUploadedFile> */
    public array $files = [];

    /** @var list<int> */
    public array $removedFileIds = [];

    public int $keptFiles = 0;

    public function initialize(?History $history): void
    {
        if ($history === null) {
            $this->occurredAt = now()->toDateString();

            return;
        }

        $this->customerId = (string) $history->customer_id;
        $this->typeId = (string) $history->history_type_id;
        $this->title = $history->title;
        $this->description = (string) $history->description;
        $this->occurredAt = $history->occurred_at->toDateString();
        $this->productId = (string) $history->product_id;
        $this->serviceId = (string) $history->service_id;
        $this->questions = array_values($history->questions->map(fn ($row): array => [
            'key' => Str::random(8),
            'question' => $row->question,
            'answer' => $row->answer,
        ])->all());
        $this->keptFiles = $history->files->count();
    }

    /**
     * @return array{key: string, question: string, answer: string}
     */
    public function blankQuestion(): array
    {
        return ['key' => Str::random(8), 'question' => '', 'answer' => ''];
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'customerId' => ['required', 'integer', Rule::exists('users', 'id')->where('role', in_array($this->kind, [Role::Customer->value, Role::Distributor->value], true) ? $this->kind : Role::Customer->value)],
            'typeId' => ['required', 'integer', Rule::exists('history_types', 'id')],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'occurredAt' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'productId' => ['nullable', 'integer', Rule::exists('products', 'id')],
            'serviceId' => ['nullable', 'integer', Rule::exists('services', 'id')],
            'questions' => ['array', 'max:'.History::MAX_QUESTIONS],
            'questions.*.question' => ['required', 'string', 'max:2000'],
            'questions.*.answer' => ['required', 'string', 'max:5000'],
            'files' => ['array', function (string $attribute, mixed $value, \Closure $fail): void {
                if ($this->remainingFiles() + count($this->files) > History::MAX_FILES) {
                    $fail(__('histories.messages.too_many_files', ['max' => History::MAX_FILES]));
                }
            }],
            'files.*' => self::fileRules(),
        ];
    }

    /**
     * Images, PDF, Word, Excel and video. Videos may be up to 50 MB, every other file up to 10 MB.
     *
     * @return list<mixed>
     */
    public static function fileRules(): array
    {
        return [
            'file',
            'mimes:'.implode(',', HistoryFileStore::EXTENSIONS),
            'max:'.HistoryFileStore::MAX_VIDEO_KB,
            function (string $attribute, mixed $value, \Closure $fail): void {
                if ($value instanceof UploadedFile
                    && ! str_starts_with((string) $value->getMimeType(), 'video/')
                    && (int) $value->getSize() > HistoryFileStore::MAX_OTHER_KB * 1024) {
                    $fail(__('histories.messages.file_too_large', ['max' => HistoryFileStore::MAX_OTHER_KB / 1024]));
                }
            },
        ];
    }

    /**
     * How many saved files stay after the removals.
     */
    public function remainingFiles(): int
    {
        return max(0, $this->keptFiles - count($this->removedFileIds));
    }

    /**
     * @return array<string, string>
     */
    public function validationAttributes(): array
    {
        return [
            'customerId' => __('histories.kinds.'.$this->kind.'.owner'),
            'typeId' => __('histories.fields.type'),
            'title' => __('histories.fields.title'),
            'description' => __('histories.fields.description'),
            'occurredAt' => __('histories.fields.occurred_at'),
            'productId' => __('histories.fields.product'),
            'serviceId' => __('histories.fields.service'),
            'questions' => __('histories.fields.questions'),
            'questions.*.question' => __('histories.fields.question'),
            'questions.*.answer' => __('histories.fields.answer'),
            'files' => __('histories.fields.files'),
            'files.*' => __('histories.fields.file'),
        ];
    }

    public function normalize(): void
    {
        $this->title = trim($this->title);
        $this->description = trim($this->description);
        $this->questions = array_map(fn (array $row): array => [...$row, 'question' => trim($row['question']), 'answer' => trim($row['answer'])], $this->questions);
    }
}
