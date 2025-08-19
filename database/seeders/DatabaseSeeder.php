<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Factories\BookFactory;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
    //     // User::factory(10)->create();

    //     User::factory()->create([
    //         'name' => 'Test User',
    //         'email' => 'test@example.com',
    //     ]);

        // $this->call([
        //     BookSeeder::class,
        // ]);

        // $this->call([
            // CategorySeeder::class,
            // BookSeeder::class,
            // PhoneSeeder::class,
            // SupplierSeeder::class,
            // SupplierBookSeeder::class,
            // CategorySeeder::class,
            // BookSeeder::class,
        // ]);

        Book::factory(50)->create();
    }
}
