<?php

declare(strict_types=1);

namespace App\Actions\Histories;

use App\Models\History;
use App\Services\Histories\HistoryFileStore;

class DeleteHistory
{
    public function __construct(private readonly HistoryFileStore $files) {}

    public function execute(History $history): void
    {
        /** @var list<string> $paths */
        $paths = $history->files()->pluck('path')->all();

        $history->delete();

        $this->files->delete($paths);
    }
}
