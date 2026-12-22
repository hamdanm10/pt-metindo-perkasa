<?php

declare(strict_types=1);

namespace App\Livewire\LandingContent;

use App\Actions\LandingContent\MoveListItem;
use App\Models\LandingBubble;
use App\Models\LandingClient;
use App\Models\LandingMarketplace;
use App\Models\LandingOffice;
use App\Models\LandingSocialLink;
use App\Models\LandingTestimonial;
use App\Models\LandingText;
use Livewire\Component;

/**
 * The list page of an ordered landing list: switch an item on or off, move it up or down, and delete it. Only the admin.
 */
abstract class ListIndex extends Component
{
    /**
     * @return class-string<LandingOffice|LandingMarketplace|LandingClient|LandingTestimonial|LandingBubble|LandingSocialLink>
     */
    abstract protected function model(): string;

    abstract protected function deletedMessage(): string;

    public function mount(): void
    {
        $this->authorize('update', LandingText::class);
    }

    public function move(MoveListItem $moveListItem, int $id, string $direction): void
    {
        $this->authorize('update', LandingText::class);

        $moveListItem->execute($this->model()::query()->findOrFail($id), $direction === 'up');
    }

    public function toggle(int $id): void
    {
        $this->authorize('update', LandingText::class);

        $item = $this->model()::query()->findOrFail($id);
        $item->update(['is_active' => ! $item->is_active]);
    }

    public function delete(int $id): void
    {
        $this->authorize('update', LandingText::class);

        $this->model()::query()->findOrFail($id)->delete();

        session()->now('status', $this->deletedMessage());
    }
}
