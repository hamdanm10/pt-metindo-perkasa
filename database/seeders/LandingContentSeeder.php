<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\LandingBubble;
use App\Models\LandingClient;
use App\Models\LandingMarketplace;
use App\Models\LandingOffice;
use App\Models\LandingText;
use App\Services\Landing\LandingBubbleImageStore;
use App\Services\Landing\LandingLogoStore;
use App\Services\Landing\LandingPhotoStore;
use App\Services\Landing\LandingTexts;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * The first content of the landing: every text of `config/landing_content.php` in all five languages (from `lang/<locale>`, and the
 * company details from `config/landing.php`), the photos and the client and partner logos (copied from `public/images/landing`),
 * the offices, the online stores, and the speech bubbles of the hero professor. The landing shows only what the database holds, so run this once on a new database:
 * `php artisan db:seed --class=LandingContentSeeder`. It only adds what is missing and never changes what the admin has saved.
 * Testimonials are not seeded: the admin adds the real ones.
 */
class LandingContentSeeder extends Seeder
{
    /** Where each photo slot takes its first file from, in `public/images/landing/photos`. */
    private const PHOTO_SOURCES = [
        'photo.gallery-celebration' => 'gallery-celebration',
        'photo.gallery-teamwork' => 'gallery-teamwork',
        'photo.gallery-togetherness' => 'gallery-togetherness',
        'photo.video-thumbnail' => 'video-thumbnail',
        'photo.about-company' => 'gallery-teamwork',
        'photo.about-facilities' => 'service-electroplating',
    ];

    /** The sources of the search engine descriptions: the intro of each page. */
    private const SEO_SOURCES = [
        'home' => 'home.hero.text',
        'about' => 'pages.about.intro',
        'processes' => 'pages.processes.intro',
        'services' => 'pages.services.intro',
        'articles' => 'pages.articles.intro',
        'contact' => 'pages.contact.intro',
    ];

    public function __construct(private readonly LandingPhotoStore $photos, private readonly LandingLogoStore $logos, private readonly LandingBubbleImageStore $bubbleImages, private readonly LandingTexts $texts) {}

    public function run(): void
    {
        $this->seed(true);
    }

    /**
     * @param  bool  $withFiles  false only in tests: photos and logos get a made-up path and no file is read or written
     */
    public function seed(bool $withFiles): void
    {
        $this->seedTexts($withFiles);
        $this->bubbles($withFiles);
        $this->offices();
        $this->marketplaces();
        $this->clients(LandingClient::CLIENT, $withFiles);
        $this->clients(LandingClient::PARTNER, $withFiles);

        $this->texts->flush();
    }

    /**
     * Only the texts and the photo slots, without the offices, stores, and logos.
     */
    public function seedTexts(bool $withFiles): void
    {
        $existing = LandingText::query()->get(['key', 'locale'])->map(fn (LandingText $row): string => $row->key.'|'.$row->locale)->flip()->all();
        $locales = config()->array('locales.landing');
        $rows = [];
        $now = now();

        foreach (config()->array('landing_content.pages') as $page) {
            foreach ($page['fields'] as $key => $field) {
                if ($field['type'] === 'image') {
                    if (! isset($existing["{$key}|*"]) && ($path = $this->photo($key, $withFiles)) !== null) {
                        $rows[] = ['key' => $key, 'locale' => '*', 'value' => $path, 'created_at' => $now, 'updated_at' => $now];
                    }

                    continue;
                }

                foreach ($field['translatable'] ? $locales : ['*'] as $locale) {
                    $value = $this->textFor($key, (string) $locale);

                    if (! isset($existing["{$key}|{$locale}"]) && $value !== null && $value !== '') {
                        $rows[] = ['key' => $key, 'locale' => $locale, 'value' => $value, 'created_at' => $now, 'updated_at' => $now];
                    }
                }
            }
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            LandingText::query()->insert($chunk);
        }

        $this->texts->flush();
    }

    private function textFor(string $key, string $locale): ?string
    {
        if (str_starts_with($key, 'contact.') && in_array($key, ['contact.email', 'contact.address', 'contact.hours'], true)) {
            $value = config('landing.contact.'.substr($key, 8));

            return is_string($value) ? $value : null;
        }

        if ($key === 'intro.video_id') {
            $value = config('landing.intro_video_id');

            return is_string($value) ? $value : null;
        }

        if (preg_match('/^seo\.([a-z]+)\.(title|description)$/', $key, $match) === 1) {
            return $match[2] === 'title' ? $this->seoTitle($match[1], $locale) : $this->seoDescription($match[1], $locale);
        }

        return $this->lang($key, $locale);
    }

    private function seoTitle(string $page, string $locale): string
    {
        return $page === 'home' ? 'PT Metindo Perkasa' : $this->lang("landing.nav.{$page}", $locale).' | PT Metindo Perkasa';
    }

    private function seoDescription(string $page, string $locale): ?string
    {
        $text = $this->lang(self::SEO_SOURCES[$page], $locale);

        if ($text === null || mb_strlen($text) <= 160) {
            return $text;
        }

        $cut = mb_substr($text, 0, 157);

        return rtrim(str_contains($cut, ' ') && in_array($locale, ['en', 'id', 'ar'], true) ? mb_substr($cut, 0, (int) mb_strrpos($cut, ' ')) : $cut, ' ,;:').'…';
    }

    private function lang(string $key, string $locale): ?string
    {
        $text = trans($key, [], $locale);

        if ($text === $key) {
            $text = trans($key, [], config()->string('locales.default'));
        }

        return is_string($text) && $text !== $key ? $text : null;
    }

    private function photo(string $key, bool $withFiles): ?string
    {
        $name = self::PHOTO_SOURCES[$key] ?? null;

        if ($name === null) {
            return null;
        }

        if (! $withFiles) {
            return "landing/photos/seed-{$name}.webp";
        }

        foreach (['webp', 'jpg', 'jpeg', 'png'] as $extension) {
            $path = public_path("images/landing/photos/{$name}.{$extension}");

            if (is_file($path)) {
                return $this->photos->store(new UploadedFile($path, basename($path), null, null, true));
            }
        }

        return null;
    }

    /**
     * The first speech bubbles of the hero professor: the lines of `home.hero.bubble` in every language, each with its picture.
     */
    private function bubbles(bool $withFiles): void
    {
        if (LandingBubble::query()->exists()) {
            return;
        }

        $pictures = ['metal', 'process', 'team'];
        $lines = array_values((array) trans('home.hero.bubble', [], config()->string('locales.default')));

        foreach ($lines as $position => $line) {
            $texts = [];

            foreach (config()->array('locales.landing') as $locale) {
                $text = trans("home.hero.bubble.{$position}", [], $locale);

                if (is_string($text) && $text !== "home.hero.bubble.{$position}") {
                    $texts[$locale] = $text;
                }
            }

            $picture = $pictures[$position % 3];
            $source = public_path("images/landing/bubble/{$picture}.svg");
            $path = "landing/bubbles/seed-{$picture}.svg";

            if ($withFiles) {
                $path = is_file($source) ? $this->bubbleImages->store(new UploadedFile($source, "{$picture}.svg", 'image/svg+xml', null, true)) : null;
            }

            LandingBubble::query()->create(['texts' => $texts, 'image_path' => $path, 'position' => $position, 'is_active' => true]);
        }
    }

    private function offices(): void
    {
        if (LandingOffice::query()->exists()) {
            return;
        }

        foreach (array_values(config()->array('landing.subsidiaries')) as $position => $office) {
            $descriptions = [];

            foreach (config()->array('locales.landing') as $locale) {
                $descriptions[$locale] = (string) trans("pages.about.subsidiaries.items.{$office['key']}", [], $locale);
            }

            LandingOffice::query()->create([
                'city' => ucfirst($office['key']),
                'name' => $office['name'],
                'descriptions' => $descriptions,
                'latitude' => $office['lat'],
                'longitude' => $office['lng'],
                'timezone' => $office['timezone'],
                'position' => $position,
                'is_active' => true,
            ]);
        }
    }

    private function marketplaces(): void
    {
        if (LandingMarketplace::query()->exists()) {
            return;
        }

        foreach (array_values(config()->array('landing.marketplaces')) as $position => $store) {
            LandingMarketplace::query()->create(['name' => $store['name'], 'url' => $store['url'], 'color' => $store['color'], 'position' => $position, 'is_active' => true]);
        }
    }

    private function clients(string $kind, bool $withFiles): void
    {
        if (LandingClient::query()->where('kind', $kind)->exists()) {
            return;
        }

        $files = glob(config()->string('landing.logo_directory').'/'.$kind.'s/*') ?: [];
        sort($files);

        foreach (array_values(array_filter($files, fn (string $file): bool => is_file($file) && in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['webp', 'png', 'jpg', 'jpeg'], true))) as $position => $file) {
            $stem = pathinfo($file, PATHINFO_FILENAME);

            LandingClient::query()->create([
                'kind' => $kind,
                'name' => ucwords(str_replace(['-', '_'], ' ', $stem)),
                'logo_path' => $withFiles ? $this->logos->store(new UploadedFile($file, basename($file), null, null, true)) : "landing/logos/seed-{$kind}-".Str::slug($stem).'.webp',
                'position' => $position,
                'is_active' => true,
            ]);
        }
    }
}
