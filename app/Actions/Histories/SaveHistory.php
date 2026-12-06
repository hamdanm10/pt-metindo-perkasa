<?php

declare(strict_types=1);

namespace App\Actions\Histories;

use App\Models\History;
use App\Models\User;
use App\Services\Histories\HistoryFileStore;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class SaveHistory
{
    public function __construct(private readonly HistoryFileStore $files) {}

    /**
     * The question rows replace the saved ones.
     *
     * @param  array{customer_id: int, history_type_id: int, title: string, description: string|null, occurred_at: string, product_id: int|null, service_id: int|null}  $data
     * @param  list<array{question: string, answer: string}>  $questions
     * @param  list<UploadedFile>  $newFiles
     * @param  list<int>  $removeFileIds  Ids of files to remove; ids that are not this record's are ignored.
     */
    public function execute(?History $history, User $actor, array $data, array $questions, array $newFiles, array $removeFileIds): History
    {
        $stored = array_map(fn (UploadedFile $file): array => $this->files->store($file), $newFiles);

        try {
            /** @var list<string> $removedPaths */
            $removedPaths = [];

            $saved = DB::transaction(function () use ($history, $actor, $data, $questions, $stored, $removeFileIds, &$removedPaths): History {
                $history ??= new History(['created_by' => $actor->id]);
                $history->fill($data)->save();

                $history->questions()->delete();
                foreach ($questions as $row) {
                    $history->questions()->create($row);
                }

                $removed = $history->files()->whereIn('id', $removeFileIds)->get();
                $removedPaths = $removed->pluck('path')->all();
                $history->files()->whereIn('id', $removed->modelKeys())->delete();

                foreach ($stored as $file) {
                    $history->files()->create($file);
                }

                return $history;
            });
        } catch (\Throwable $exception) {
            $this->files->delete(array_column($stored, 'path'));

            throw $exception;
        }

        $this->files->delete($removedPaths);

        return $saved;
    }
}
