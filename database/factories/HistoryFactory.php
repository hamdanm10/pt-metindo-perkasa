<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\History;
use App\Models\HistoryType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<History>
 */
class HistoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => User::factory()->customer(),
            'history_type_id' => HistoryType::factory(),
            'title' => fake()->sentence(4),
            'description' => null,
            'occurred_at' => fake()->dateTimeBetween('-1 year')->format('Y-m-d'),
            'product_id' => null,
            'service_id' => null,
            'created_by' => null,
        ];
    }
}
