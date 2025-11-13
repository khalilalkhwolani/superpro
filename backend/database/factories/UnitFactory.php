<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Unit>
 */
class UnitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $units = [
            ['name' => 'Piece', 'abbreviation' => 'pc'],
            ['name' => 'Kilogram', 'abbreviation' => 'kg'],
            ['name' => 'Gram', 'abbreviation' => 'g'],
            ['name' => 'Liter', 'abbreviation' => 'L'],
            ['name' => 'Milliliter', 'abbreviation' => 'ml'],
            ['name' => 'Meter', 'abbreviation' => 'm'],
            ['name' => 'Centimeter', 'abbreviation' => 'cm'],
            ['name' => 'Box', 'abbreviation' => 'box'],
            ['name' => 'Pack', 'abbreviation' => 'pack'],
            ['name' => 'Dozen', 'abbreviation' => 'dz'],
            ['name' => 'Ton', 'abbreviation' => 'ton'],
            ['name' => 'Ounce', 'abbreviation' => 'oz'],
            ['name' => 'Pound', 'abbreviation' => 'lb'],
            ['name' => 'Gallon', 'abbreviation' => 'gal'],
            ['name' => 'Square Meter', 'abbreviation' => 'm²'],
            ['name' => 'Cubic Meter', 'abbreviation' => 'm³'],
            ['name' => 'Hectare', 'abbreviation' => 'ha'],
            ['name' => 'Acre', 'abbreviation' => 'ac'],
            ['name' => 'Barrel', 'abbreviation' => 'bbl'],
            ['name' => 'Carton', 'abbreviation' => 'ctn'],
            ['name' => 'Case', 'abbreviation' => 'cs'],
            ['name' => 'Pallet', 'abbreviation' => 'plt'],
            ['name' => 'Roll', 'abbreviation' => 'rl'],
            ['name' => 'Sheet', 'abbreviation' => 'sht'],
            ['name' => 'Tube', 'abbreviation' => 'tb'],
        ];

        $unit = fake()->randomElement($units);

        return [
            'name' => $unit['name'],
            'abbreviation' => $unit['abbreviation'],
            'is_base_unit' => fake()->boolean(30), // 30% chance of being base unit
        ];
    }

    /**
     * Indicate that the unit is a base unit.
     */
    public function baseUnit(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_base_unit' => true,
        ]);
    }
}