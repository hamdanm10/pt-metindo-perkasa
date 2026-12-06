<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\HistoryType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HistoryType>
 */
class HistoryTypeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'key' => str_replace(' ', '_', $name),
            'names' => ['en' => ucfirst($name), 'id' => ucfirst($name)],
            'position' => 0,
        ];
    }
}
