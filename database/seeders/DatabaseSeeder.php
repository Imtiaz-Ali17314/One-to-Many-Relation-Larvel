<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Book;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 100 students create karo
        Student::factory(100)->create();

        // 100 books create karo, har book random student ke liye
        Book::factory(100)->create();
    }
}