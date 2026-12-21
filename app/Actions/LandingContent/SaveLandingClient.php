<?php

declare(strict_types=1);

namespace App\Actions\LandingContent;

use App\Models\LandingClient;
use App\Services\Landing\LandingLogoStore;
use Illuminate\Http\UploadedFile;

/**
 * Saves the logo of a client or a partner. A new one goes last in the admin's order of its kind and starts active. A new logo
 * file replaces the old one, which is deleted from the disk once the change is saved.
 */
class SaveLandingClient
{
    public function __construct(private readonly LandingLogoStore $logos) {}

    public function execute(?LandingClient $client, string $kind, string $name, ?UploadedFile $logo): LandingClient
    {
        $old = $client?->logo_path;
        $path = $logo === null ? null : $this->logos->store($logo);

        if ($client === null) {
            $last = LandingClient::query()->where('kind', $kind)->max('position');
            $client = new LandingClient(['kind' => $kind, 'position' => is_numeric($last) ? (int) $last + 1 : 0, 'is_active' => true]);
        }

        $client->name = $name;

        if ($path !== null) {
            $client->logo_path = $path;
        }

        $client->save();

        if ($path !== null) {
            $this->logos->delete($old);
        }

        return $client;
    }
}
