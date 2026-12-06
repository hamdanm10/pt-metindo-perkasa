<?php

declare(strict_types=1);

namespace App\Actions\HistoryTypes;

use App\Models\HistoryType;

class DeleteHistoryType
{
    /**
     * Deletes the type unless history records still use it.
     *
     * @return bool False when the type is in use and was kept.
     */
    public function execute(HistoryType $type): bool
    {
        if ($type->histories()->exists()) {
            return false;
        }

        $type->delete();

        return true;
    }
}
