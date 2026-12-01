<?php

declare(strict_types=1);

namespace App\Actions\Processes;

use App\Models\Process;
use App\Services\Landing\LandingProcesses;
use App\Services\Processes\ProcessVideoStore;

/**
 * Deletes a process with its translations and steps (the database cascades), and its uploaded video file.
 */
class DeleteProcess
{
    public function __construct(
        private readonly LandingProcesses $landing,
        private readonly ProcessVideoStore $videos,
    ) {}

    public function execute(Process $process): void
    {
        $path = $process->video_path;

        $process->delete();

        $this->videos->delete($path);
        $this->landing->flush();
    }
}
