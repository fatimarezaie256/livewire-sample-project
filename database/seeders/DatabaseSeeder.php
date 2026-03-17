<?php

namespace Database\Seeders;

use App\Models\booksTable;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        booksTable::factory(10)->create();
    }
}