<?php

declare(strict_types=1);

namespace App\Actions\LandingContent;

use App\Models\LandingBubble;
use App\Services\Landing\LandingBubbleImageStore;
use Illuminate\Http\UploadedFile;

/**
 * Saves a speech bubble of the hero professor. A new one goes last in the admin's order and starts active. A new picture replaces the
 * old one, and `$removeImage` takes the picture away; the old file is deleted from the disk once the change is saved.
 */
class SaveLandingBubble
{
    public function __construct(private readonly LandingBubbleImageStore $images) {}

    /**
     * @param  array<string, string>  $texts  locale => text, only the languages with a text
     */
    public function execute(?LandingBubble $bubble, array $texts, ?UploadedFile $image, bool $removeImage = false): LandingBubble
    {
        $old = $bubble?->image_path;
        $path = $image === null ? null : $this->images->store($image);

        if ($bubble === null) {
            $last = LandingBubble::query()->max('position');
            $bubble = new LandingBubble(['position' => is_numeric($last) ? (int) $last + 1 : 0, 'is_active' => true]);
        }

        $bubble->texts = $texts;

        if ($path !== null) {
            $bubble->image_path = $path;
        } elseif ($removeImage) {
            $bubble->image_path = null;
        }

        $bubble->save();

        if ($old !== null && $bubble->image_path !== $old) {
            $this->images->delete($old);
        }

        return $bubble;
    }
}
