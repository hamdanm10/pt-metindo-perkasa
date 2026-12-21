<?php

declare(strict_types=1);

namespace App\Services\Landing;

/**
 * The slides of the full-screen gallery. Each slide is one team photo at
 * public/images/landing/photos/gallery-<key>.{webp,jpg,jpeg,png,svg} with a label and a caption
 * that describe the photo (the admin's texts, else lang/<locale>/home.php, `gallery.slides`). A slide whose photo is
 * missing is skipped.
 *
 * @phpstan-type Slide array{key: string, label: string, caption: string}
 */
class LandingGallery
{
    /**
     * @var list<string>
     */
    public const KEYS = ['celebration', 'teamwork', 'togetherness'];

    public function __construct(private readonly LandingTexts $texts) {}

    /**
     * @return list<Slide>
     */
    public function slides(): array
    {
        $texts = $this->texts;
        $slides = [];

        foreach (self::KEYS as $key) {
            if (! $this->hasPhoto($key)) {
                continue;
            }

            $slides[] = [
                'key' => $key,
                'label' => $texts->text("home.gallery.slides.{$key}.label"),
                'caption' => $texts->text("home.gallery.slides.{$key}.caption"),
            ];
        }

        return $slides;
    }

    private function hasPhoto(string $key): bool
    {
        if ($this->texts->imageUrl("photo.gallery-{$key}") !== null) {
            return true;
        }

        foreach (['webp', 'svg', 'jpg', 'jpeg', 'png'] as $extension) {
            if (is_file(public_path("images/landing/photos/gallery-{$key}.{$extension}"))) {
                return true;
            }
        }

        return false;
    }
}
