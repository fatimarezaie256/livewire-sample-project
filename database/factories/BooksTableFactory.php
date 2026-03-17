<?php

namespace Database\Factories;

use App\Models\booksTable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<booksTable>
 */
class BooksTableFactory extends Factory
{
    protected $model = booksTable::class;

    public function definition(): array
    {
        return [
            "title" => fake()->sentence(4),
            "rating" => fake()->numberBetween(1,10),
            "author" => fake()->name(),
        ];
    }
}