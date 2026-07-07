<?php

namespace Database\Factories;

use App\Models\ActivityDefinition;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ActivityDefinition>
 */
class ActivityDefinitionFactory extends Factory
{
    protected $model = ActivityDefinition::class;

    public function definition(): array
    {
        return [
            'name' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'recurring' => fake()->randomElement(['daily', 'weekly', 'monthly', 'none']),
            'category' => fake()->randomElement(['Support', 'Monitoring', 'System', 'Reporting']),
            'is_active' => true,
        ];
    }
}
