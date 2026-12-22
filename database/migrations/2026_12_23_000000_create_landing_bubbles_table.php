<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

return new class extends Migration
{
    /** The pictures the three old lines took in turn, from `public/images/landing/bubble`. */
    private const OLD_PICTURES = ['metal', 'process', 'team'];

    /**
     * The lines of the speech bubble of the hero professor. `texts` is per landing language (locale => text), `image_path` is the
     * optional small picture left of the text. The three fixed texts the admin could write (`home.hero.bubble.0` to `2`) become the
     * first three bubbles, each with the picture it showed, and are removed from `landing_contents`.
     */
    public function up(): void
    {
        Schema::create('landing_bubbles', function (Blueprint $table): void {
            $table->id();
            $table->json('texts');
            $table->string('image_path')->nullable();
            $table->unsignedInteger('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'position']);
        });

        $rows = DB::table('landing_contents')->where('key', 'like', 'home.hero.bubble.%')->get(['key', 'locale', 'value']);
        $texts = [];

        foreach ($rows as $row) {
            if (preg_match('/^home\.hero\.bubble\.(\d+)$/', $row->key, $match) === 1 && $row->value !== '') {
                $texts[(int) $match[1]][$row->locale] = $row->value;
            }
        }

        ksort($texts);
        $now = now();

        foreach (array_values($texts) as $position => $byLocale) {
            $picture = self::OLD_PICTURES[$position % 3];
            $source = public_path("images/landing/bubble/{$picture}.svg");
            $path = null;

            if (is_file($source)) {
                $path = 'landing/bubbles/'.Str::random(40).'.svg';
                Storage::disk('public')->put($path, (string) file_get_contents($source));
            }

            DB::table('landing_bubbles')->insert([
                'texts' => json_encode($byLocale, JSON_UNESCAPED_UNICODE),
                'image_path' => $path,
                'position' => $position,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        DB::table('landing_contents')->where('key', 'like', 'home.hero.bubble.%')->delete();
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_bubbles');
    }
};
